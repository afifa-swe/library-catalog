<?php

namespace app\controllers;

use Yii;
use app\jobs\NotifySubscribersJob;
use app\models\Author;
use app\models\Book;
use app\models\BookSearch;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class BookController extends Controller
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ]);
    }

    public function actionIndex()
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new Book();
        if ($this->handleSave($model, true)) {
            Yii::$app->session->setFlash('success', 'Книга добавлена.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
            'authors' => Author::find()->orderBy('full_name')->all(),
        ]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);
        if ($this->handleSave($model, false)) {
            Yii::$app->session->setFlash('success', 'Книга обновлена.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', [
            'model' => $model,
            'authors' => Author::find()->orderBy('full_name')->all(),
        ]);
    }

    public function actionDelete(int $id)
    {
        $model = $this->findModel($id);
        $year = (int)$model->year;
        $this->deleteCover($model->cover_path);
        $model->delete();
        Yii::$app->cache->delete('report.top_authors.' . $year);
        Yii::$app->session->setFlash('success', 'Книга удалена.');
        return $this->redirect(['index']);
    }

    private function handleSave(Book $model, bool $isNew): bool
    {
        $request = Yii::$app->request;
        if (!$request->isPost) {
            return false;
        }
        $model->load($request->post());
        $model->coverFile = UploadedFile::getInstance($model, 'coverFile');

        if (!$model->validate()) {
            return false;
        }

        $previousCover = $model->getOldAttribute('cover_path');
        $previousYear = (int)$model->getOldAttribute('year');
        $newCoverPath = null;

        $tx = Yii::$app->db->beginTransaction();
        try {
            if ($model->coverFile) {
                $newCoverPath = $this->storeCover($model->coverFile);
                $model->cover_path = $newCoverPath;
            }
            if (!$model->save(false)) {
                $tx->rollBack();
                return false;
            }
            $model->syncAuthors($model->authorIds);
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            if ($newCoverPath) {
                $this->deleteCover($newCoverPath);
            }
            throw $e;
        }

        if ($newCoverPath && $previousCover && $previousCover !== $newCoverPath) {
            $this->deleteCover($previousCover);
        }

        Yii::$app->cache->delete('report.top_authors.' . (int)$model->year);
        if ($previousYear && $previousYear !== (int)$model->year) {
            Yii::$app->cache->delete('report.top_authors.' . $previousYear);
        }

        if ($isNew) {
            Yii::$app->queue->push(new NotifySubscribersJob(['bookId' => (int)$model->id]));
        }

        return true;
    }

    private function storeCover(UploadedFile $file): string
    {
        $subdir = date('Y/m');
        $absDir = Yii::getAlias('@webroot/uploads/covers/' . $subdir);
        FileHelper::createDirectory($absDir);
        $name = bin2hex(random_bytes(8)) . '.' . strtolower($file->extension);
        $relativePath = $subdir . '/' . $name;
        if (!$file->saveAs($absDir . '/' . $name)) {
            throw new \RuntimeException('Не удалось сохранить файл обложки.');
        }
        return $relativePath;
    }

    private function deleteCover(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }
        $abs = Yii::getAlias('@webroot/uploads/covers/' . $relativePath);
        if (is_file($abs)) {
            @unlink($abs);
        }
    }

    private function findModel(int $id): Book
    {
        $model = Book::find()->with('authors')->where(['id' => $id])->one();
        if ($model === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }
        return $model;
    }
}

<?php

namespace app\controllers;

use Yii;
use app\models\Author;
use app\models\AuthorSearch;
use app\models\Subscription;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class AuthorController extends Controller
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
                        'actions' => ['create', 'update', 'delete', 'list'],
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
        $searchModel = new AuthorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id)
    {
        $model = $this->findModel($id);

        $booksProvider = new ActiveDataProvider([
            'query' => $model->getBooks()->orderBy(['{{%book}}.year' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);

        $subscription = new Subscription(['author_id' => $model->id]);

        return $this->render('view', [
            'model' => $model,
            'booksProvider' => $booksProvider,
            'subscription' => $subscription,
        ]);
    }

    public function actionCreate()
    {
        $model = new Author();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Автор добавлен.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Автор обновлён.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Автор удалён.');
        return $this->redirect(['index']);
    }

    public function actionList(string $q = '')
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $query = Author::find()->select(['id', 'full_name'])->orderBy('full_name')->limit(50);
        $q = trim($q);
        if ($q !== '') {
            $query->andWhere(['like', 'full_name', $q]);
        }
        return array_map(
            static fn(Author $a) => ['id' => (int)$a->id, 'text' => $a->full_name],
            $query->all()
        );
    }

    private function findModel(int $id): Author
    {
        $model = Author::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Автор не найден.');
        }
        return $model;
    }
}

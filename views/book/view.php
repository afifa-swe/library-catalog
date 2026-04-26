<?php

/** @var yii\web\View $this */
/** @var app\models\Book $model */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Удалить книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <?php if ($model->cover_path): ?>
                <img src="<?= Html::encode($model->getCoverUrl()) ?>" alt="<?= Html::encode($model->title) ?>" class="img-fluid rounded shadow-sm">
            <?php else: ?>
                <div class="bg-light text-center text-muted p-5 rounded">Нет обложки</div>
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'title',
                    'year',
                    'isbn',
                    [
                        'label' => 'Авторы',
                        'format' => 'raw',
                        'value' => static function ($m) {
                            $links = [];
                            foreach ($m->authors as $a) {
                                $links[] = Html::a(Html::encode($a->full_name), Url::to(['/author/view', 'id' => $a->id]));
                            }
                            return implode(', ', $links);
                        },
                    ],
                    'description:ntext',
                    'created_at:datetime',
                    'updated_at:datetime',
                ],
            ]) ?>
        </div>
    </div>
</div>

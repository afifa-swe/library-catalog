<?php

/** @var yii\web\View $this */
/** @var app\models\BookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Book;
use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => ['class' => 'row g-2 mb-3'],
    ]); ?>
        <div class="col-md-4">
            <?= $form->field($searchModel, 'title', ['template' => '{input}'])->textInput(['placeholder' => 'Название']) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($searchModel, 'year', ['template' => '{input}'])->textInput(['placeholder' => 'Год']) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($searchModel, 'isbn', ['template' => '{input}'])->textInput(['placeholder' => 'ISBN']) ?>
        </div>
        <div class="col-md-3 d-flex">
            <?= Html::submitButton('Найти', ['class' => 'btn btn-primary me-2']) ?>
            <?= Html::a('Сброс', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    <?php ActiveForm::end(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => static fn(Book $model) => Html::a(Html::encode($model->title), ['view', 'id' => $model->id]),
            ],
            'year:integer',
            'isbn',
            [
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => static function (Book $model) {
                    $links = [];
                    foreach ($model->authors as $author) {
                        $links[] = Html::a(Html::encode($author->full_name), ['/author/view', 'id' => $author->id]);
                    }
                    return implode(', ', $links);
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'visible' => !Yii::$app->user->isGuest,
                'urlCreator' => static function (string $action, Book $model) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]); ?>
</div>

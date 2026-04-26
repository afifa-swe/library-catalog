<?php

/** @var yii\web\View $this */
/** @var app\models\AuthorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Author;
use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Добавить автора', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => ['class' => 'row g-2 mb-3'],
    ]); ?>
        <div class="col-md-6">
            <?= $form->field($searchModel, 'full_name', ['template' => '{input}'])->textInput(['placeholder' => 'ФИО']) ?>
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
                'attribute' => 'full_name',
                'format' => 'raw',
                'value' => static fn(Author $a) => Html::a(Html::encode($a->full_name), ['view', 'id' => $a->id]),
            ],
            [
                'label' => 'Книг',
                'value' => static fn(Author $a) => $a->getBooks()->count(),
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'visible' => !Yii::$app->user->isGuest,
                'urlCreator' => static fn(string $action, Author $a) => Url::toRoute([$action, 'id' => $a->id]),
            ],
        ],
    ]); ?>
</div>

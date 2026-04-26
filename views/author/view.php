<?php

/** @var yii\web\View $this */
/** @var app\models\Author $model */
/** @var yii\data\ActiveDataProvider $booksProvider */
/** @var app\models\Subscription $subscription */

use app\models\Book;
use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Удалить автора и все его связи?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => ['id', 'full_name', 'created_at:datetime'],
    ]) ?>

    <h2 class="mt-4">Книги автора</h2>
    <?= GridView::widget([
        'dataProvider' => $booksProvider,
        'columns' => [
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => static fn(Book $b) => Html::a(Html::encode($b->title), Url::to(['/book/view', 'id' => $b->id])),
            ],
            'year:integer',
            'isbn',
        ],
    ]) ?>

    <h2 class="mt-4">Подписаться на новые книги</h2>
    <p class="text-muted">При выходе новой книги вам придёт SMS.</p>

    <?php $form = ActiveForm::begin([
        'action' => Url::to(['/subscription/create']),
        'method' => 'post',
        'options' => ['class' => 'row g-2'],
    ]); ?>
        <?= Html::activeHiddenInput($subscription, 'author_id', ['value' => $model->id]) ?>
        <div class="col-md-5">
            <?= $form->field($subscription, 'phone', ['template' => '{input}{error}'])->textInput([
                'placeholder' => '+71234567890',
                'autocomplete' => 'tel',
            ]) ?>
        </div>
        <div class="col-md-3">
            <?= Html::submitButton('Подписаться', ['class' => 'btn btn-primary']) ?>
        </div>
    <?php ActiveForm::end(); ?>
</div>

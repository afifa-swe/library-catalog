<?php

/** @var yii\web\View $this */
/** @var app\models\Book $model */
/** @var app\models\Author[] $authors */

use app\assets\AuthorsPickerAsset;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$pickerBundle = Yii::getAlias('@webroot/widgets/authors-picker/dist/authors-picker.js');
$useVuePicker = is_file($pickerBundle);
if ($useVuePicker) {
    AuthorsPickerAsset::register($this);
}
?>
<div class="book-form">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'year')->textInput(['type' => 'number', 'min' => 1450, 'max' => (int)date('Y') + 1]) ?>
    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'coverFile')->fileInput() ?>
    <?php if ($model->cover_path): ?>
        <div class="mb-3">
            <small class="text-muted">Текущая обложка:</small><br>
            <img src="<?= Html::encode($model->getCoverUrl()) ?>" style="max-height: 150px" class="rounded shadow-sm">
        </div>
    <?php endif; ?>

    <?= $form->field($model, 'authorIds')->dropDownList(
        ArrayHelper::map($authors, 'id', 'full_name'),
        ['multiple' => true, 'size' => 8, 'id' => 'book-authorids-select']
    ) ?>

    <div id="authors-picker"
         data-target="#book-authorids-select"
         data-list-url="<?= \yii\helpers\Url::to(['/author/list']) ?>"></div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

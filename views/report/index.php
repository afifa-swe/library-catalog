<?php

/** @var yii\web\View $this */
/** @var int $year */
/** @var array $rows */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Топ-10 авторов за ' . $year . ' год';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-index">
    <h1>Топ-10 авторов</h1>

    <form action="<?= Url::to(['/report/index']) ?>" method="get" class="row g-2 mb-4">
        <div class="col-md-3">
            <input type="number" name="year" value="<?= (int)$year ?>" class="form-control" min="1450" max="<?= (int)date('Y') + 1 ?>">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Показать</button>
        </div>
    </form>

    <?php if (!$rows): ?>
        <div class="alert alert-info">За <?= (int)$year ?> год книг не найдено.</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Автор</th>
                    <th>Книг за год</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= Html::a(Html::encode($row['full_name']), Url::to(['/author/view', 'id' => $row['id']])) ?></td>
                    <td><?= (int)$row['books_count'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="text-muted small">Результат закэширован в Redis на <?= (int)(Yii::$app->params['reportCacheTtl'] ?? 600) ?> секунд.</p>
    <?php endif; ?>
</div>

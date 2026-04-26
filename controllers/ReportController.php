<?php

namespace app\controllers;

use Yii;
use yii\db\Query;
use yii\web\Controller;

class ReportController extends Controller
{
    public function actionIndex()
    {
        $year = (int)Yii::$app->request->get('year');
        if ($year < 1450 || $year > (int)date('Y') + 1) {
            $year = (int)date('Y');
        }

        $cacheKey = 'report.top_authors.' . $year;
        $ttl = (int)(Yii::$app->params['reportCacheTtl'] ?? 600);

        $rows = Yii::$app->cache->getOrSet($cacheKey, static function () use ($year) {
            return (new Query())
                ->select([
                    'a.id',
                    'a.full_name',
                    'books_count' => 'COUNT(DISTINCT b.id)',
                ])
                ->from(['a' => '{{%author}}'])
                ->innerJoin(['ba' => '{{%book_author}}'], 'ba.author_id = a.id')
                ->innerJoin(['b' => '{{%book}}'], 'b.id = ba.book_id')
                ->where(['b.year' => $year])
                ->groupBy(['a.id', 'a.full_name'])
                ->orderBy(['books_count' => SORT_DESC, 'a.full_name' => SORT_ASC])
                ->limit(10)
                ->all();
        }, $ttl);

        return $this->render('index', [
            'year' => $year,
            'rows' => $rows,
        ]);
    }
}

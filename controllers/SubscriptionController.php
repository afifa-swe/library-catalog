<?php

namespace app\controllers;

use Yii;
use app\models\Subscription;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

class SubscriptionController extends Controller
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['create' => ['POST']],
            ],
        ]);
    }

    public function actionCreate(): Response
    {
        $subscription = new Subscription();
        $subscription->load(Yii::$app->request->post());

        if ($subscription->save()) {
            Yii::$app->session->setFlash(
                'success',
                'Подписка оформлена. Вы получите SMS, как только у автора выйдет новая книга.'
            );
        } else {
            Yii::$app->session->setFlash(
                'error',
                'Не удалось оформить подписку: ' . implode(' ', $subscription->getFirstErrors())
            );
        }

        $authorId = (int)$subscription->author_id;
        return $authorId
            ? $this->redirect(['/author/view', 'id' => $authorId])
            : $this->redirect(['/site/index']);
    }
}

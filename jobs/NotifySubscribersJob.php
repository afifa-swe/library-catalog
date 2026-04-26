<?php

namespace app\jobs;

use Yii;
use app\models\Book;
use app\models\Subscription;
use yii\base\BaseObject;
use yii\queue\JobInterface;

class NotifySubscribersJob extends BaseObject implements JobInterface
{
    public int $bookId;

    public function execute($queue): void
    {
        $book = Book::findOne($this->bookId);
        if ($book === null) {
            Yii::warning("NotifySubscribersJob: book {$this->bookId} not found", __METHOD__);
            return;
        }

        $authorIds = array_map(static fn($a) => (int)$a->id, $book->authors);
        if (!$authorIds) {
            return;
        }

        $phones = Subscription::find()
            ->select('phone')
            ->distinct()
            ->where(['author_id' => $authorIds])
            ->column();

        if (!$phones) {
            return;
        }

        $message = sprintf('Новая книга: «%s» (%d)', $book->title, $book->year);

        foreach ($phones as $phone) {
            Yii::$app->smsPilot->send($phone, $message);
        }
    }
}

<?php

namespace app\components;

use Yii;
use yii\base\Component;
use yii\httpclient\Client;

class SmsPilot extends Component
{
    public string $apiKey = 'эмулятор';
    public string $sender = 'INFORM';
    public string $endpoint = 'https://smspilot.ru/api.php';
    public int $timeout = 5;

    public function send(string $phone, string $text): bool
    {
        try {
            $response = (new Client())->createRequest()
                ->setMethod('GET')
                ->setUrl($this->endpoint)
                ->setData([
                    'send' => $text,
                    'to' => ltrim($phone, '+'),
                    'from' => $this->sender,
                    'apikey' => $this->apiKey,
                    'format' => 'json',
                ])
                ->setOptions(['timeout' => $this->timeout])
                ->send();

            if (!$response->isOk) {
                Yii::warning("SmsPilot HTTP {$response->statusCode} for {$phone}", __METHOD__);
                return false;
            }

            $data = $response->data;
            if (is_array($data) && isset($data['error'])) {
                Yii::warning('SmsPilot error: ' . json_encode($data['error']), __METHOD__);
                return false;
            }

            Yii::info("SmsPilot sent to {$phone}", __METHOD__);
            return true;
        } catch (\Throwable $e) {
            Yii::error('SmsPilot exception: ' . $e->getMessage(), __METHOD__);
            return false;
        }
    }
}

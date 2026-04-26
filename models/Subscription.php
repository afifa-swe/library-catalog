<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Subscription extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%subscription}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['author_id', 'phone'], 'required'],
            [['author_id'], 'integer'],
            [['author_id'], 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
            [['phone'], 'trim'],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'match', 'pattern' => '/^\+?[0-9]{10,15}$/', 'message' => 'Телефон в формате +71234567890 (10–15 цифр).'],
            [['phone'], 'unique', 'targetAttribute' => ['author_id', 'phone'], 'message' => 'Подписка на этого автора с таким телефоном уже оформлена.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'author_id' => 'Автор',
            'phone' => 'Телефон',
            'created_at' => 'Создана',
        ];
    }

    public function beforeValidate(): bool
    {
        if (is_string($this->phone)) {
            $this->phone = $this->normalizePhone($this->phone);
        }
        return parent::beforeValidate();
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    private function normalizePhone(string $value): string
    {
        $digits = preg_replace('/[^\d+]/', '', $value);
        if ($digits !== '' && $digits[0] !== '+' && str_starts_with($digits, '8') && strlen($digits) === 11) {
            $digits = '+7' . substr($digits, 1);
        }
        return $digits;
    }
}

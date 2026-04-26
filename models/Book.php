<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

class Book extends ActiveRecord
{
    public ?UploadedFile $coverFile = null;

    public array $authorIds = [];

    public static function tableName(): string
    {
        return '{{%book}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['title', 'year', 'isbn'], 'required'],
            [['title'], 'string', 'max' => 255],
            [['title', 'isbn', 'description'], 'trim'],
            [['year'], 'integer', 'min' => 1450, 'max' => (int)date('Y') + 1],
            [['description'], 'string'],
            [['isbn'], 'string', 'max' => 32],
            [['isbn'], 'match', 'pattern' => '/^[0-9Xx\-\s]{10,17}$/', 'message' => 'ISBN должен содержать 10–17 символов: цифры, X, дефисы.'],
            [['isbn'], 'unique'],
            [['cover_path'], 'string', 'max' => 255],
            [['authorIds'], 'each', 'rule' => ['integer']],
            [['authorIds'], 'required', 'message' => 'Укажите хотя бы одного автора.'],
            [['coverFile'], 'file', 'extensions' => 'jpg, jpeg, png, webp', 'maxSize' => 5 * 1024 * 1024, 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год издания',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_path' => 'Обложка',
            'coverFile' => 'Обложка (файл)',
            'authorIds' => 'Авторы',
            'created_at' => 'Создана',
            'updated_at' => 'Обновлена',
        ];
    }

    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id'])
            ->orderBy(['{{%author}}.full_name' => SORT_ASC]);
    }

    public function afterFind(): void
    {
        parent::afterFind();
        $this->authorIds = array_map(
            static fn(Author $a) => (int)$a->id,
            $this->authors
        );
    }

    public function syncAuthors(array $authorIds): void
    {
        $this->unlinkAll('authors', true);
        $unique = array_unique(array_map('intval', $authorIds));
        if (!$unique) {
            return;
        }
        $authors = Author::find()->where(['id' => $unique])->all();
        foreach ($authors as $author) {
            $this->link('authors', $author);
        }
    }

    public function getCoverUrl(): ?string
    {
        if (!$this->cover_path) {
            return null;
        }
        return Yii::getAlias('@web/uploads/covers/' . $this->cover_path);
    }
}

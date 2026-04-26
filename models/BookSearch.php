<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class BookSearch extends Model
{
    public ?string $title = null;
    public ?string $isbn = null;
    public ?int $year = null;
    public ?int $authorId = null;

    public function rules(): array
    {
        return [
            [['year', 'authorId'], 'integer'],
            [['title', 'isbn'], 'safe'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Book::find()->with('authors');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 12],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => ['id', 'title', 'year', 'isbn'],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'isbn', $this->isbn])
            ->andFilterWhere(['year' => $this->year]);

        if ($this->authorId) {
            $query->joinWith('authors a')->andWhere(['a.id' => $this->authorId]);
        }

        return $dataProvider;
    }
}

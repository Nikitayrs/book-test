<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Book extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%book}}';
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->via('bookAuthors');
    }

    public function getBookAuthors()
    {
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id']);
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }

    public function rules()
    {
        return [
            [['title', 'publication_year'], 'required'],
            [['title'], 'string', 'max' => 255],
            [['publication_year'], 'integer'],
            [['description'], 'string'],
            [['isbn'], 'string', 'max' => 20],
            [['cover_url'], 'string', 'max' => 500],
        ];
    }

    public function fields()
    {
        return ['id', 'title', 'publication_year', 'description', 'isbn', 'cover_url', 'created_at', 'updated_at'];
    }

    public function extraFields()
    {
        return ['authors'];
    }

    public function getAuthorIds()
    {
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id'])->select('author_id');
    }
}
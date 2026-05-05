<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Subscription extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%subscription}}';
    }

    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
            ],
        ];
    }

    public function rules()
    {
        return [
            [['author_id', 'phone_number'], 'required'],
            [['author_id'], 'integer'],
            [['phone_number'], 'string', 'max' => 20],
            [['phone_number'], 'match', 'pattern' => '/^\+?[0-9]{10,15}$/', 'message' => 'Некорректный номер телефона'],
            [['author_id', 'phone_number'], 'unique', 'targetAttribute' => ['author_id', 'phone_number']],
        ];
    }

    public function fields()
    {
        return ['id', 'author_id', 'phone_number', 'created_at'];
    }
}
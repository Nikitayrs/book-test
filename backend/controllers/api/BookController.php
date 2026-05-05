<?php

namespace app\controllers\api;

use Yii;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use app\models\Book;
use app\models\BookAuthor;
use app\models\Subscription;

class BookController extends ActiveController
{
    public $modelClass = Book::class;

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => \yii\filters\auth\HttpBearerAuth::class,
            'except' => ['index', 'view', 'options'],
        ];
        return $behaviors;
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['create', 'update', 'delete'])) {
            if (Yii::$app->user->isGuest) {
                throw new ForbiddenHttpException('Authentication required');
            }
        }
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete']);
        return $actions;
    }

    public function actionCreate()
    {
        $model = new Book();
        $model->load(Yii::$app->request->getBodyParams(), '');
        
        if ($model->save()) {
            $authorIds = Yii::$app->request->post('author_ids', []);
            foreach ($authorIds as $authorId) {
                $bookAuthor = new BookAuthor([
                    'book_id' => $model->id,
                    'author_id' => $authorId,
                ]);
                $bookAuthor->save();
            }
            
            foreach ($model->authors as $author) {
                $subs = Subscription::find()->where(['author_id' => $author->id])->all();
                foreach ($subs as $sub) {
                    Yii::$app->db->createCommand()
                        ->insert('{{%sms_log}}', [
                            'phone' => $sub->phone_number,
                            'text' => "Новая книга от {$author->full_name}: {$model->title}",
                            'created_at' => time(),
                        ])->execute();
                }
            }
            
            return $model;
        }
        
        return $model;
    }

    public function actionUpdate($id)
    {
        $model = Book::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Book not found');
        }
        
        $model->load(Yii::$app->request->getBodyParams(), '');
        
        if ($model->save()) {
            BookAuthor::deleteAll(['book_id' => $id]);
            $authorIds = Yii::$app->request->post('author_ids', []);
            foreach ($authorIds as $authorId) {
                $bookAuthor = new BookAuthor([
                    'book_id' => $model->id,
                    'author_id' => $authorId,
                ]);
                $bookAuthor->save();
            }
            return $model;
        }
        
        return $model;
    }

    public function actionDelete($id)
    {
        $model = Book::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Book not found');
        }
        
        BookAuthor::deleteAll(['book_id' => $id]);
        $model->delete();
        return ['status' => 'deleted'];
    }
}
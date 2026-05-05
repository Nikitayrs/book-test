<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Subscription;

class SubscriptionController extends Controller
{
    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    public function actionSubscribe($author_id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $body = Yii::$app->request->getBodyParams();
        $phone = $body['phone'] ?? null;

        if (!$phone) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Phone number is required'];
        }

        $author = \app\models\Author::findOne($author_id);
        if (!$author) {
            Yii::$app->response->statusCode = 404;
            return ['error' => 'Author not found'];
        }

        $subscription = Subscription::find()
            ->where(['author_id' => $author_id, 'phone_number' => $phone])
            ->one();

        if ($subscription) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Already subscribed'];
        }

        $subscription = new Subscription();
        $subscription->author_id = $author_id;
        $subscription->phone_number = $phone;
        $subscription->created_at = time();

        if ($subscription->save()) {
            return [
                'status' => 'success',
                'message' => 'Subscribed to author',
                'author_id' => $author_id,
                'phone' => $phone
            ];
        }

        Yii::$app->response->statusCode = 400;
        return ['error' => 'Failed to subscribe', 'details' => $subscription->getErrors()];
    }
}
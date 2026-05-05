<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\User;

class SiteController extends Controller
{
    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['status' => 'ok', 'message' => 'Book Catalog API v1'];
    }

    public function actionLogin()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $body = Yii::$app->request->getBodyParams();
        $username = $body['username'] ?? null;
        $password = $body['password'] ?? null;
        
        if (!$username || !$password) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Username and password are required'];
        }
        
        $user = User::findByUsername($username);
        
        if ($user && $user->validatePassword($password)) {
            return [
                'token' => $user->auth_key,
                'username' => $user->username,
                'email' => $user->email
            ];
        }
        
        Yii::$app->response->statusCode = 401;
        return ['error' => 'Invalid credentials'];
    }

    public function actionRegister()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $body = Yii::$app->request->getBodyParams();
        $username = $body['username'] ?? null;
        $password = $body['password'] ?? null;
        $email = $body['email'] ?? null;
        
        if (!$username || !$password) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Username and password are required'];
        }
        
        if (User::findByUsername($username)) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Username already exists'];
        }
        
        $user = new User();
        $user->username = $username;
        $user->email = $email ?: $username . '@localhost';
        $user->setPassword($password);
        $user->generateAuthKey();
        $user->status = 10;
        
        if ($user->save()) {
            return [
                'token' => $user->auth_key,
                'username' => $user->username,
                'email' => $user->email
            ];
        }
        
        Yii::$app->response->statusCode = 400;
        return ['error' => 'Registration failed', 'details' => $user->getErrors()];
    }
}
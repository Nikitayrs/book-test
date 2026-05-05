<?php

namespace app\controllers\api;

use Yii;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use app\models\Author;

class AuthorController extends ActiveController
{
    public $modelClass = Author::class;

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
        $model = new Author();
        $model->load(Yii::$app->request->getBodyParams(), '');
        
        if ($model->save()) {
            return $model;
        }
        
        return $model;
    }

    public function actionUpdate($id)
    {
        $model = Author::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Author not found');
        }
        
        $model->load(Yii::$app->request->getBodyParams(), '');
        
        if ($model->save()) {
            return $model;
        }
        
        return $model;
    }

    public function actionDelete($id)
    {
        $model = Author::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Author not found');
        }
        
        $model->delete();
        return ['status' => 'deleted'];
    }
}
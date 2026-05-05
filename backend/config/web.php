<?php

$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'book-catalog',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'request' => [
            'cookieValidationKey' => getenv('COOKIE_VALIDATION_KEY') ?: 'book-catalog-secret-key-2024',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'response' => [
            'class' => 'yii\web\Response',
            'on beforeSend' => function ($event) {
                $response = $event->sender;
                if ($response->format === \yii\web\Response::FORMAT_JSON) {
                    $response->headers->set('Access-Control-Allow-Origin', '*');
                    $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
                    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
                }
            },
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'session' => [
            'class' => 'yii\web\Session',
        ],
        'user' => [
            'class' => 'yii\web\User',
            'identityClass' => 'app\models\User',
            'enableSession' => false,
            'enableAutoLogin' => false,
        ],
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'logFile' => '@runtime/logs/app.log',
                    'levels' => ['error', 'warning', 'info'],
                ],
                [
                    'class' => 'yii\log\FileTarget',
                    'logFile' => 'php://stdout',
                    'levels' => ['error', 'warning', 'info'],
                ],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'GET /' => 'site/index',
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/book'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/author'],
                'GET api/report' => 'report/index',
                'POST api/subscribe/<author_id:\d+>' => 'subscription/subscribe',
                'POST api/login' => 'site/login',
                'POST api/register' => 'site/register',
                'OPTIONS api/<endpoint:.+>' => 'site/options',
            ],
        ],
        'db' => $db,
    ],
    'params' => [
        'smsApiKey' => getenv('SMS_API_KEY') ?: 'эмулятор',
        'smsApiUrl' => getenv('SMS_API_URL') ?: 'https://smspilot.ru/api.php',
    ],
];

return $config;
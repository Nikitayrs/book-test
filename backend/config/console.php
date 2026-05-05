<?php

$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'book-catalog-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'app\commands',
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'log' => [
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
        'db' => $db,
    ],
    'params' => [
        'smsApiKey' => getenv('SMS_API_KEY') ?: 'эмулятор',
        'smsApiUrl' => getenv('SMS_API_URL') ?: 'https://smspilot.ru/api.php',
    ],
];

return $config;
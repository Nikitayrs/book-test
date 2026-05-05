<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\db\Query;

class ReportController extends Controller
{
    public function actionIndex($year = null)
    {
        $year = $year ?: date('Y');
        
        $results = (new Query())
            ->select([
                'a.id',
                'a.full_name',
                'COUNT(b.id) as book_count'
            ])
            ->from('{{%author}} a')
            ->innerJoin('{{%book_author}} ba', 'a.id = ba.author_id')
            ->innerJoin('{{%book}} b', 'ba.book_id = b.id')
            ->where(['b.publication_year' => $year])
            ->groupBy('a.id', 'a.full_name')
            ->orderBy(['book_count' => SORT_DESC, 'a.full_name' => SORT_ASC])
            ->limit(10)
            ->all();
        
        return [
            'year' => (int)$year,
            'authors' => $results
        ];
    }
}
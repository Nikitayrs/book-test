<?php

use yii\db\Migration;

class m230501_000005_create_subscription_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone_number' => $this->string(20)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-subscription-author',
            '{{%subscription}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE'
        );

        $this->createIndex(
            'idx-subscription-author-phone',
            '{{%subscription}}',
            ['author_id', 'phone_number'],
            true
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-subscription-author', '{{%subscription}}');
        $this->dropTable('{{%subscription}}');
    }
}
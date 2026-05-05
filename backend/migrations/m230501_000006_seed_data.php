<?php

use yii\db\Migration;

class m230501_000006_seed_data extends Migration
{
    public function safeUp()
    {
        $time = time();

        $this->batchInsert('{{%author}}', ['id', 'full_name', 'created_at', 'updated_at'], [
            [1, 'Иванов Иван', $time, $time],
            [2, 'Пушкин Александр', $time, $time],
            [3, 'Толстой Лев', $time, $time],
            [4, 'Достоевский Фёдор', $time, $time],
            [5, 'Чехов Антон', $time, $time],
            [6, 'Гоголь Николай', $time, $time],
            [7, 'Тургенев Иван', $time, $time],
        ]);

        $this->batchInsert('{{%book}}', ['id', 'title', 'publication_year', 'description', 'isbn', 'created_at', 'updated_at'], [
            [1, 'Война и мир', 1869, 'Роман-эпопея Льва Толстого', '978-5-17-089796-1', $time, $time],
            [2, 'Анна Каренина', 1877, 'Роман о замужней даме', '978-5-17-983132-4', $time, $time],
            [3, 'Евгений Онегин', 1833, 'Роман в стихах', '978-5-17-104389-8', $time, $time],
            [4, 'Капитанская дочка', 1836, 'Историческая повесть', '978-5-17-096544-2', $time, $time],
            [5, 'Преступление и наказание', 1866, 'Психологический роман', '978-5-17-091245-4', $time, $time],
            [6, 'Идиот', 1869, 'Роман о князе Мышкине', '978-5-17-104387-4', $time, $time],
            [7, 'Вишнёвый сад', 1904, 'Драма', '978-5-17-098765-8', $time, $time],
            [8, 'Мёртвые души', 1842, 'Поэма', '978-5-17-102345-4', $time, $time],
            [9, 'Отцы и дети', 1862, 'Роман', '978-5-17-097654-7', $time, $time],
            [10, 'Мастер и Маргарита', 1967, 'Роман', '978-5-17-111222-3', $time, $time],
        ]);

        $this->batchInsert('{{%book_author}}', ['book_id', 'author_id'], [
            [1, 1],
            [1, 3],
            [2, 1],
            [3, 2],
            [4, 2],
            [5, 4],
            [6, 4],
            [7, 5],
            [8, 6],
            [9, 7],
            [10, 6],
        ]);
    }

    public function safeDown()
    {
        $this->execute('DELETE FROM {{%book_author}}');
        $this->execute('DELETE FROM {{%book}}');
        $this->execute('DELETE FROM {{%author}}');
    }
}
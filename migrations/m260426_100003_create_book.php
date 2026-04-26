<?php

use yii\db\Migration;

class m260426_100003_create_book extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'year' => $this->smallInteger()->notNull(),
            'description' => $this->text()->null(),
            'isbn' => $this->string(32)->notNull()->unique(),
            'cover_path' => $this->string(255)->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $this->tableOptions());

        $this->createIndex('idx-book-year', '{{%book}}', 'year');
        $this->createIndex('idx-book-title', '{{%book}}', 'title');
    }

    public function safeDown()
    {
        $this->dropTable('{{%book}}');
    }

    private function tableOptions(): ?string
    {
        return $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB'
            : null;
    }
}

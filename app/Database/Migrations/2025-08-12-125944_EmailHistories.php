<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EmailHistories extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'constraint' => 20,
                'unsigned' => true,
                'auto_increment' => true,
                'null' => false,
                'comment' => '' 
            ],
            'code' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
                'comment' => ''
            ],
            'recipient' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
                'comment' => ''
            ],
            'cc' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => ''
            ],
            'bcc' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => ''
            ],
            'subject' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
                'comment' => ''
            ],
            'body' => [
                'type' => 'TEXT',
                'null' => false,
                'comment' => ''
            ],
            'error_message' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => ''
            ],
            'status' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'null' => false,
                'comment' => ''
            ],
            'sent_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'comment' => ''
            ],
            'resent_times' => [
                'type' => 'INT',
                'constraint' => 10,
                'null' => false,
                'default' => 0,
                'comment' => ''
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'comment' => ''
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'comment' => ''
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'comment' => ''
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('email_histories');
    }

    public function down()
    {
        $this->forge->dropTable('email_histories');
    }
}
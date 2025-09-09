<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FeedbackWp extends Migration
{
    public function up()
    {
        $this->forge->addField([
        'id' => [
            'type'           => 'INT',
            'unsigned'       => TRUE,
            'auto_increment' => TRUE
        ],
        'feedback' => [
            'type' 
            => 'TEXT',
            'null' => FALSE
        ],
        'sentiment' => [
            'type'       => "ENUM('Positif','Negatif','Netral')",
            'default'    => 'Netral',
            'null'       => FALSE
        ],
        'created_at' => [
            'type' => 'DATETIME',
            'null' => TRUE
        ]
    ]);
    $this->forge->addPrimaryKey('id');
    $this->forge->createTable('feedback_wp');
    }

    public function down()
    {
        $this->forge->dropTable('feedback_wp');
    }
}
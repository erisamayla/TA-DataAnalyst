<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class Admins extends Migration
{
    public function up()
    {
        $this->forge->addField([ 
            'admin_id' => [ 
                'type' => 'INT', 
                'unsigned' => TRUE, 
                'auto_increment' => TRUE 
            ], 
            'name' => [ 
                'type' => 'VARCHAR', 
                'constraint' => 100, 
                'null' => FALSE 
            ], 
            'email' => [ 
                'type' => 'VARCHAR', 
                'constraint' => 100, 
                'null' => FALSE 
            ], 
            'password' => [ 
                'type' => 'VARCHAR', 
                'constraint' => 100, 
                'null' => FALSE 
            ], 
            'created_at' => [ 
                'type' => 'DATETIME', 
                'null' => TRUE 
            ], 
            'updated_at' => [ 
                'type' => 'DATETIME', 
                'null' => TRUE 
            ] 
        ]); 
        $this->forge->addKey('admin_id', TRUE); 
        $this->forge->createTable('admins'); 
    }

    public function down() { 
        $this->forge->dropTable('admins'); 
    } 
}
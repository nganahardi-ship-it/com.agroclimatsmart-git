<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateParcelleTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'dimension' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'date_creation' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'date_modification' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'date_suppression' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('parcelle');
    }

    public function down(): void
    {
        $this->forge->dropTable('parcelle');
    }
}

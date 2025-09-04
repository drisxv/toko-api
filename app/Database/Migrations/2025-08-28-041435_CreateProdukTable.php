<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProdukTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_produk'  => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'nama_produk'  => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'harga'        => [
                'type' => 'INT',
            ],
        ]);

        $this->forge->addKey('id', true); // PRIMARY KEY
        $this->forge->createTable('produk');
    }

    public function down()
    {
        $this->forge->dropTable('produk');
    }
}

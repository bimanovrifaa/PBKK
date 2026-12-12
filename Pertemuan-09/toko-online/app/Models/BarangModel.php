<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table         = 'tb_barang';
    protected $primaryKey    = 'id_brg';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_brg', 'keterangan', 'kategori', 'harga', 'stok', 'gambar'];
}

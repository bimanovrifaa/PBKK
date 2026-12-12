<?php

namespace App\Models;

use CodeIgniter\Model;

class InformasiModel extends Model
{
    protected $table         = 'informasi';
    protected $primaryKey    = 'id_info';
    protected $returnType    = 'array';
    protected $allowedFields = ['judul_info', 'isi_info'];
}

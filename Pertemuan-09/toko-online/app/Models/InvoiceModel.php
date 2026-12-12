<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table         = 'tb_invoice';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'alamat', 'jasa_kirim', 'bank', 'tgl_pesan', 'batas_bayar'];
}

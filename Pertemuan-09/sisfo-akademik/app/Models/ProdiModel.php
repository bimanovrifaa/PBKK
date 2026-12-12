<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdiModel extends Model
{
    protected $table         = 'prodi';
    protected $primaryKey    = 'id_prodi';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode_prodi', 'nama_prodi', 'id_jurusan'];

    public function getWithJurusan(): array
    {
        return $this->select('prodi.*, jurusan.nama_jurusan')
            ->join('jurusan', 'jurusan.id_jurusan = prodi.id_jurusan')
            ->orderBy('prodi.nama_prodi', 'ASC')
            ->findAll();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'nim';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nim', 'nama_lengkap', 'alamat', 'email', 'telepon',
        'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'id_prodi',
    ];

    public function getWithProdi(): array
    {
        return $this->select('mahasiswa.*, prodi.nama_prodi')
            ->join('prodi', 'prodi.id_prodi = mahasiswa.id_prodi')
            ->orderBy('mahasiswa.nim', 'ASC')
            ->findAll();
    }

    public function findWithProdi(string $nim): ?array
    {
        return $this->select('mahasiswa.*, prodi.nama_prodi')
            ->join('prodi', 'prodi.id_prodi = mahasiswa.id_prodi')
            ->where('mahasiswa.nim', $nim)
            ->first();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table         = 'krs';
    protected $primaryKey    = 'id_krs';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_thn_akad', 'nim', 'kode_matakuliah', 'nilai'];

    public function getKrsMahasiswa(string $nim, int $idThnAkad): array
    {
        return $this->select('krs.*, matakuliah.nama_matakuliah, matakuliah.sks, matakuliah.semester')
            ->join('matakuliah', 'matakuliah.kode_matakuliah = krs.kode_matakuliah')
            ->where('krs.nim', $nim)
            ->where('krs.id_thn_akad', $idThnAkad)
            ->orderBy('krs.kode_matakuliah', 'ASC')
            ->findAll();
    }

    public function getTranskripMahasiswa(string $nim): array
    {
        return $this->select('krs.*, matakuliah.nama_matakuliah, matakuliah.sks, tahun_akademik.tahun_akademik, tahun_akademik.semester')
            ->join('matakuliah', 'matakuliah.kode_matakuliah = krs.kode_matakuliah')
            ->join('tahun_akademik', 'tahun_akademik.id_thn_akad = krs.id_thn_akad')
            ->where('krs.nim', $nim)
            ->orderBy('tahun_akademik.id_thn_akad', 'ASC')
            ->orderBy('krs.kode_matakuliah', 'ASC')
            ->findAll();
    }

    public function getPesertaMatakuliah(string $kodeMk, int $idThnAkad): array
    {
        return $this->select('krs.*, mahasiswa.nama_lengkap')
            ->join('mahasiswa', 'mahasiswa.nim = krs.nim')
            ->where('krs.kode_matakuliah', $kodeMk)
            ->where('krs.id_thn_akad', $idThnAkad)
            ->orderBy('krs.nim', 'ASC')
            ->findAll();
    }
}

<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\JurusanModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;
use App\Models\ProdiModel;
use App\Models\TahunAkademikModel;

class MasterController extends BaseController
{
    public function jurusan(): string
    {
        return view('master/jurusan', [
            'title'   => 'Data Jurusan — SISFO Akademik',
            'jurusan' => (new JurusanModel())->orderBy('kode_jurusan', 'ASC')->findAll(),
        ]);
    }

    public function storeJurusan()
    {
        $kode = strtoupper(trim((string) $this->request->getPost('kode_jurusan')));
        $nama = trim((string) $this->request->getPost('nama_jurusan'));
        if ($kode === '' || $nama === '') {
            return redirect()->back()->with('error', 'Kode dan nama jurusan wajib diisi.');
        }

        try {
            (new JurusanModel())->insert(['kode_jurusan' => $kode, 'nama_jurusan' => $nama]);
            return redirect()->to('/jurusan')->with('success', 'Jurusan ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Kode jurusan sudah digunakan.');
        }
    }

    public function deleteJurusan(int $id)
    {
        try {
            (new JurusanModel())->delete($id);
            return redirect()->to('/jurusan')->with('success', 'Jurusan dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/jurusan')->with('error', 'Jurusan tidak bisa dihapus karena masih dipakai Program Studi.');
        }
    }

    public function prodi(): string
    {
        return view('master/prodi', [
            'title'   => 'Program Studi — SISFO Akademik',
            'prodi'   => (new ProdiModel())->getWithJurusan(),
            'jurusan' => (new JurusanModel())->orderBy('nama_jurusan', 'ASC')->findAll(),
        ]);
    }

    public function storeProdi()
    {
        $kode      = strtoupper(trim((string) $this->request->getPost('kode_prodi')));
        $nama      = trim((string) $this->request->getPost('nama_prodi'));
        $idJurusan = (int) $this->request->getPost('id_jurusan');
        if ($kode === '' || $nama === '' || $idJurusan < 1) {
            return redirect()->back()->with('error', 'Semua kolom Program Studi wajib diisi.');
        }

        try {
            (new ProdiModel())->insert(['kode_prodi' => $kode, 'nama_prodi' => $nama, 'id_jurusan' => $idJurusan]);
            return redirect()->to('/prodi')->with('success', 'Program Studi ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Kode Prodi sudah digunakan.');
        }
    }

    public function deleteProdi(int $id)
    {
        try {
            (new ProdiModel())->delete($id);
            return redirect()->to('/prodi')->with('success', 'Program Studi dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/prodi')->with('error', 'Prodi tidak bisa dihapus karena masih terhubung dengan Mahasiswa atau Mata Kuliah.');
        }
    }

    public function matakuliah(): string
    {
        return view('master/matakuliah', [
            'title'      => 'Mata Kuliah — SISFO Akademik',
            'matakuliah' => (new MatakuliahModel())->getWithProdi(),
            'prodi'      => (new ProdiModel())->orderBy('nama_prodi', 'ASC')->findAll(),
        ]);
    }

    public function storeMatakuliah()
    {
        $data = [
            'kode_matakuliah' => strtoupper(trim((string) $this->request->getPost('kode_matakuliah'))),
            'nama_matakuliah' => trim((string) $this->request->getPost('nama_matakuliah')),
            'sks'             => (int) $this->request->getPost('sks'),
            'semester'        => (int) $this->request->getPost('semester'),
            'id_prodi'        => (int) $this->request->getPost('id_prodi'),
        ];

        if ($data['kode_matakuliah'] === '' || $data['nama_matakuliah'] === '' || $data['sks'] < 1 || $data['id_prodi'] < 1) {
            return redirect()->back()->with('error', 'Lengkapi semua kolom Mata Kuliah dengan benar.');
        }

        try {
            (new MatakuliahModel())->insert($data);
            return redirect()->to('/matakuliah')->with('success', 'Mata Kuliah ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Kode Mata Kuliah sudah ada.');
        }
    }

    public function deleteMatakuliah(string $kode)
    {
        (new MatakuliahModel())->delete($kode);
        return redirect()->to('/matakuliah')->with('success', 'Mata Kuliah dihapus.');
    }

    public function mahasiswa(): string
    {
        return view('master/mahasiswa', [
            'title'     => 'Data Mahasiswa — SISFO Akademik',
            'mahasiswa' => (new MahasiswaModel())->getWithProdi(),
            'prodi'     => (new ProdiModel())->orderBy('nama_prodi', 'ASC')->findAll(),
        ]);
    }

    public function storeMahasiswa()
    {
        $data = [
            'nim'           => trim((string) $this->request->getPost('nim')),
            'nama_lengkap'  => trim((string) $this->request->getPost('nama_lengkap')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
            'email'         => trim((string) $this->request->getPost('email')),
            'telepon'       => trim((string) $this->request->getPost('telepon')),
            'tempat_lahir'  => trim((string) $this->request->getPost('tempat_lahir')),
            'tanggal_lahir' => (string) $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => (string) $this->request->getPost('jenis_kelamin'),
            'id_prodi'      => (int) $this->request->getPost('id_prodi'),
        ];

        if ($data['nim'] === '' || $data['nama_lengkap'] === '' || $data['id_prodi'] < 1) {
            return redirect()->back()->with('error', 'NIM, Nama Lengkap, dan Prodi wajib diisi.');
        }

        try {
            (new MahasiswaModel())->insert($data);
            return redirect()->to('/mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'NIM sudah terdaftar atau format tanggal lahir tidak valid.');
        }
    }

    public function deleteMahasiswa(string $nim)
    {
        (new MahasiswaModel())->delete($nim);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa dihapus.');
    }

    public function dosen(): string
    {
        return view('master/dosen', [
            'title' => 'Data Dosen — SISFO Akademik',
            'dosen' => (new DosenModel())->orderBy('nama_dosen', 'ASC')->findAll(),
        ]);
    }

    public function storeDosen()
    {
        $data = [
            'nidn'          => trim((string) $this->request->getPost('nidn')),
            'nama_dosen'    => trim((string) $this->request->getPost('nama_dosen')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
            'jenis_kelamin' => (string) $this->request->getPost('jenis_kelamin'),
            'email'         => trim((string) $this->request->getPost('email')),
            'telp'          => trim((string) $this->request->getPost('telp')),
        ];

        if ($data['nidn'] === '' || $data['nama_dosen'] === '') {
            return redirect()->back()->with('error', 'NIDN dan Nama Dosen wajib diisi.');
        }

        try {
            (new DosenModel())->insert($data);
            return redirect()->to('/dosen')->with('success', 'Data dosen ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'NIDN sudah terdaftar.');
        }
    }

    public function deleteDosen(string $nidn)
    {
        (new DosenModel())->delete($nidn);
        return redirect()->to('/dosen')->with('success', 'Data dosen dihapus.');
    }

    public function tahunAkademik(): string
    {
        return view('master/tahun_akademik', [
            'title' => 'Tahun Akademik — SISFO Akademik',
            'years' => (new TahunAkademikModel())->orderBy('id_thn_akad', 'DESC')->findAll(),
        ]);
    }

    public function storeTahunAkademik()
    {
        $tahun    = trim((string) $this->request->getPost('tahun_akademik'));
        $semester = (string) $this->request->getPost('semester');
        if ($tahun === '' || ! in_array($semester, ['Ganjil', 'Genap'], true)) {
            return redirect()->back()->with('error', 'Tahun akademik dan semester wajib diisi.');
        }

        (new TahunAkademikModel())->insert([
            'tahun_akademik' => $tahun,
            'semester'       => $semester,
            'status'         => 'Tidak Aktif',
        ]);

        return redirect()->to('/tahun-akademik')->with('success', 'Tahun akademik ditambahkan.');
    }

    public function activateTahunAkademik(int $id)
    {
        $model = new TahunAkademikModel();
        $model->where('id_thn_akad >', 0)->set(['status' => 'Tidak Aktif'])->update();
        $model->update($id, ['status' => 'Aktif']);

        return redirect()->to('/tahun-akademik')->with('success', 'Tahun akademik aktif diperbarui.');
    }
}

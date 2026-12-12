<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\InformasiModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;
use App\Models\ProdiModel;
use App\Models\TahunAkademikModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $activeYear = (new TahunAkademikModel())->where('status', 'Aktif')->first();

        return view('dashboard', [
            'title'          => 'Dashboard — SISFO Akademik',
            'totalMahasiswa' => (new MahasiswaModel())->countAllResults(),
            'totalProdi'     => (new ProdiModel())->countAllResults(),
            'totalMk'        => (new MatakuliahModel())->countAllResults(),
            'totalDosen'     => (new DosenModel())->countAllResults(),
            'activeYear'     => $activeYear,
            'informasi'      => (new InformasiModel())->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function storeInfo()
    {
        $judul = trim((string) $this->request->getPost('judul_info'));
        $isi   = trim((string) $this->request->getPost('isi_info'));

        if ($judul === '' || $isi === '') {
            return redirect()->back()->with('error', 'Judul dan isi pengumuman wajib diisi.');
        }

        (new InformasiModel())->insert(['judul_info' => $judul, 'isi_info' => $isi]);
        return redirect()->to('/')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function deleteInfo(int $id)
    {
        (new InformasiModel())->delete($id);
        return redirect()->to('/')->with('success', 'Pengumuman dihapus.');
    }
}

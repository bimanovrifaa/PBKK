<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;
use App\Models\TahunAkademikModel;

class AkademikController extends BaseController
{
    public function krs(): string
    {
        $nim      = trim((string) $this->request->getGet('nim'));
        $idThn    = (int) $this->request->getGet('id_thn_akad');
        $years    = (new TahunAkademikModel())->orderBy('id_thn_akad', 'DESC')->findAll();
        $mhs      = $nim !== '' ? (new MahasiswaModel())->findWithProdi($nim) : null;
        $krsItems = ($mhs && $idThn > 0) ? (new KrsModel())->getKrsMahasiswa($nim, $idThn) : [];
        $mkList   = (new MatakuliahModel())->orderBy('kode_matakuliah', 'ASC')->findAll();

        return view('akademik/krs', [
            'title'    => 'Kartu Rencana Studi (KRS) — SISFO Akademik',
            'years'    => $years,
            'nim'      => $nim,
            'idThn'    => $idThn,
            'mhs'      => $mhs,
            'krsItems' => $krsItems,
            'mkList'   => $mkList,
        ]);
    }

    public function addKrs()
    {
        $nim    = trim((string) $this->request->getPost('nim'));
        $idThn  = (int) $this->request->getPost('id_thn_akad');
        $kodeMk = trim((string) $this->request->getPost('kode_matakuliah'));

        if ($nim === '' || $idThn < 1 || $kodeMk === '') {
            return redirect()->back()->with('error', 'Data KRS tidak lengkap.');
        }

        try {
            (new KrsModel())->insert([
                'id_thn_akad'     => $idThn,
                'nim'             => $nim,
                'kode_matakuliah' => $kodeMk,
            ]);
            return redirect()->to("/krs?nim={$nim}&id_thn_akad={$idThn}")->with('success', 'Mata kuliah ditambahkan ke KRS.');
        } catch (\Throwable $e) {
            return redirect()->to("/krs?nim={$nim}&id_thn_akad={$idThn}")->with('error', 'Mata kuliah tersebut sudah diambil pada semester ini.');
        }
    }

    public function deleteKrs(int $idKrs)
    {
        $krsModel = new KrsModel();
        $row      = $krsModel->find($idKrs);
        if ($row) {
            $krsModel->delete($idKrs);
            return redirect()->to("/krs?nim={$row['nim']}&id_thn_akad={$row['id_thn_akad']}")
                ->with('success', 'Mata kuliah dihapus dari KRS.');
        }
        return redirect()->to('/krs');
    }

    public function nilai(): string
    {
        $kodeMk = trim((string) $this->request->getGet('kode_matakuliah'));
        $idThn  = (int) $this->request->getGet('id_thn_akad');
        $years  = (new TahunAkademikModel())->orderBy('id_thn_akad', 'DESC')->findAll();
        $mkList = (new MatakuliahModel())->orderBy('kode_matakuliah', 'ASC')->findAll();
        $rows   = ($kodeMk !== '' && $idThn > 0) ? (new KrsModel())->getPesertaMatakuliah($kodeMk, $idThn) : [];

        return view('akademik/nilai', [
            'title'  => 'Input Nilai — SISFO Akademik',
            'years'  => $years,
            'mkList' => $mkList,
            'kodeMk' => $kodeMk,
            'idThn'  => $idThn,
            'rows'   => $rows,
        ]);
    }

    public function saveNilai()
    {
        $kodeMk = trim((string) $this->request->getPost('kode_matakuliah'));
        $idThn  = (int) $this->request->getPost('id_thn_akad');
        $grades = (array) $this->request->getPost('nilai');

        $krsModel = new KrsModel();
        foreach ($grades as $idKrs => $huruf) {
            $val = strtoupper(trim((string) $huruf));
            if (in_array($val, ['', 'A', 'AB', 'B', 'BC', 'C', 'D', 'E'], true)) {
                $krsModel->update((int) $idKrs, ['nilai' => $val !== '' ? $val : null]);
            }
        }

        return redirect()->to("/nilai?kode_matakuliah={$kodeMk}&id_thn_akad={$idThn}")
            ->with('success', 'Nilai mahasiswa berhasil disimpan.');
    }

    public function khs(): string
    {
        $nim   = trim((string) $this->request->getGet('nim'));
        $idThn = (int) $this->request->getGet('id_thn_akad');
        $years = (new TahunAkademikModel())->orderBy('id_thn_akad', 'DESC')->findAll();
        $mhs   = $nim !== '' ? (new MahasiswaModel())->findWithProdi($nim) : null;
        $items = ($mhs && $idThn > 0) ? (new KrsModel())->getKrsMahasiswa($nim, $idThn) : [];

        $totalSks   = 0;
        $totalBobot = 0.0;
        foreach ($items as &$item) {
            $bobot               = bobot_nilai($item['nilai']);
            $item['bobot']       = $bobot;
            $item['mutu']        = $bobot * (int) $item['sks'];
            $totalSks           += (int) $item['sks'];
            $totalBobot         += $item['mutu'];
        }
        unset($item);

        return view('akademik/khs', [
            'title'      => 'Kartu Hasil Studi (KHS) — SISFO Akademik',
            'years'      => $years,
            'nim'        => $nim,
            'idThn'      => $idThn,
            'mhs'        => $mhs,
            'items'      => $items,
            'totalSks'   => $totalSks,
            'totalBobot' => $totalBobot,
            'ips'        => $totalSks > 0 ? $totalBobot / $totalSks : 0.0,
        ]);
    }

    public function transkrip(): string
    {
        $nim   = trim((string) $this->request->getGet('nim'));
        $mhs   = $nim !== '' ? (new MahasiswaModel())->findWithProdi($nim) : null;
        $items = $mhs ? (new KrsModel())->getTranskripMahasiswa($nim) : [];

        $totalSks   = 0;
        $totalBobot = 0.0;
        foreach ($items as &$item) {
            $bobot         = bobot_nilai($item['nilai']);
            $item['bobot'] = $bobot;
            $item['mutu']  = $bobot * (int) $item['sks'];
            $totalSks     += (int) $item['sks'];
            $totalBobot   += $item['mutu'];
        }
        unset($item);

        return view('akademik/transkrip', [
            'title'      => 'Transkrip Nilai — SISFO Akademik',
            'nim'        => $nim,
            'mhs'        => $mhs,
            'items'      => $items,
            'totalSks'   => $totalSks,
            'totalBobot' => $totalBobot,
            'ipk'        => $totalSks > 0 ? $totalBobot / $totalSks : 0.0,
        ]);
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BarangModel;

class BarangController extends BaseController
{
    public function index(): string
    {
        return view('admin/barang', [
            'title'        => 'Data Barang — Admin Toko Online',
            'barang'       => (new BarangModel())->orderBy('id_brg', 'DESC')->findAll(),
            'kategoriList' => self::KATEGORI_LIST,
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_brg' => 'required|min_length[2]|max_length[150]',
            'kategori' => 'required|max_length[60]',
            'harga'    => 'required|numeric|greater_than_equal_to[0]',
            'stok'     => 'required|is_natural',
            'gambar'   => 'permit_empty|max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $gambarName = null;
        $file       = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $gambarName = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $gambarName);
        }

        (new BarangModel())->insert([
            'nama_brg'   => trim((string) $this->request->getPost('nama_brg')),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'kategori'   => trim((string) $this->request->getPost('kategori')),
            'harga'      => (float) $this->request->getPost('harga'),
            'stok'       => (int) $this->request->getPost('stok'),
            'gambar'     => $gambarName,
        ]);

        return redirect()->to('/admin/barang')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        try {
            (new BarangModel())->delete($id);
            return redirect()->to('/admin/barang')->with('success', 'Barang dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/barang')->with('error', 'Barang tidak dapat dihapus karena sudah tercatat pada invoice pesanan.');
        }
    }
}

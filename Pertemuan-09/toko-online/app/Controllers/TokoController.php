<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\InvoiceModel;
use App\Models\PesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class TokoController extends BaseController
{
    public function index(): string
    {
        $kategori = trim((string) $this->request->getGet('kategori'));
        $search   = trim((string) $this->request->getGet('q'));

        $model = new BarangModel();
        if ($kategori !== '') {
            $model->where('kategori', $kategori);
        }
        if ($search !== '') {
            $model->groupStart()
                ->like('nama_brg', $search)
                ->orLike('keterangan', $search)
                ->groupEnd();
        }

        return view('toko/index', [
            'title'         => $kategori !== '' ? $kategori . ' — Toko Online' : 'Katalog — Toko Online',
            'barang'        => $model->orderBy('id_brg', 'DESC')->findAll(),
            'kategoriList'  => self::KATEGORI_LIST,
            'activeKat'     => $kategori,
            'search'        => $search,
            'cartCount'     => $this->cartCount(),
        ]);
    }

    public function detail(int $id): string
    {
        $item = (new BarangModel())->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Barang tidak ditemukan.');
        }

        return view('toko/detail', [
            'title'        => $item['nama_brg'] . ' — Toko Online',
            'item'         => $item,
            'kategoriList' => self::KATEGORI_LIST,
            'activeKat'    => $item['kategori'],
            'cartCount'    => $this->cartCount(),
        ]);
    }

    public function addToCart(int $id)
    {
        $item = (new BarangModel())->find($id);
        if (! $item || (int) $item['stok'] < 1) {
            return redirect()->back()->with('error', 'Barang tidak tersedia atau stok habis.');
        }

        $cart = (array) (session()->get('toko_cart') ?? []);
        $qty  = isset($cart[$id]) ? $cart[$id]['qty'] + 1 : 1;

        if ($qty > (int) $item['stok']) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia (' . $item['stok'] . ').');
        }

        $cart[$id] = [
            'id_brg'   => (int) $item['id_brg'],
            'nama_brg' => $item['nama_brg'],
            'harga'    => (float) $item['harga'],
            'qty'      => $qty,
        ];

        session()->set('toko_cart', $cart);
        return redirect()->back()->with('success', $item['nama_brg'] . ' ditambahkan ke keranjang.');
    }

    public function cart(): string
    {
        $cart  = (array) (session()->get('toko_cart') ?? []);
        $total = 0.0;
        foreach ($cart as $c) {
            $total += (float) $c['harga'] * (int) $c['qty'];
        }

        return view('toko/cart', [
            'title'        => 'Keranjang Belanja — Toko Online',
            'cart'         => $cart,
            'total'        => $total,
            'kategoriList' => self::KATEGORI_LIST,
            'activeKat'    => '',
            'cartCount'    => $this->cartCount(),
        ]);
    }

    public function clearCart()
    {
        session()->remove('toko_cart');
        return redirect()->to('/keranjang')->with('success', 'Keranjang belanja dikosongkan.');
    }

    public function checkoutForm()
    {
        $cart = (array) (session()->get('toko_cart') ?? []);
        if (empty($cart)) {
            return redirect()->to('/')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $total = 0.0;
        foreach ($cart as $c) {
            $total += (float) $c['harga'] * (int) $c['qty'];
        }

        return view('toko/checkout', [
            'title'        => 'Pembayaran — Toko Online',
            'cart'         => $cart,
            'total'        => $total,
            'kategoriList' => self::KATEGORI_LIST,
            'activeKat'    => '',
            'cartCount'    => $this->cartCount(),
        ]);
    }

    public function processOrder()
    {
        $cart = (array) (session()->get('toko_cart') ?? []);
        if (empty($cart)) {
            return redirect()->to('/')->with('error', 'Keranjang kosong.');
        }

        $nama   = trim((string) $this->request->getPost('nama'));
        $alamat = trim((string) $this->request->getPost('alamat'));
        $jasa   = trim((string) $this->request->getPost('jasa_kirim'));
        $bank   = trim((string) $this->request->getPost('bank'));

        if ($nama === '' || $alamat === '') {
            return redirect()->back()->withInput()->with('error', 'Nama lengkap dan alamat pengiriman wajib diisi.');
        }

        $db          = Database::connect();
        $barangModel = new BarangModel();
        $db->transBegin();

        try {
            $invoiceId = (new InvoiceModel())->insert([
                'nama'        => $nama,
                'alamat'      => $alamat,
                'jasa_kirim'  => $jasa ?: 'JNE',
                'bank'        => $bank ?: 'BCA',
                'tgl_pesan'   => date('Y-m-d H:i:s'),
                'batas_bayar' => date('Y-m-d H:i:s', strtotime('+1 day')),
            ], true);

            $pesananModel = new PesananModel();
            foreach ($cart as $item) {
                $barang = $barangModel->find((int) $item['id_brg']);
                if (! $barang || (int) $barang['stok'] < (int) $item['qty']) {
                    throw new \RuntimeException('Stok tidak mencukupi untuk: ' . $item['nama_brg']);
                }

                $pesananModel->insert([
                    'id_invoice' => $invoiceId,
                    'id_brg'     => (int) $barang['id_brg'],
                    'nama_brg'   => $barang['nama_brg'],
                    'jumlah'     => (int) $item['qty'],
                    'harga'      => (float) $barang['harga'],
                ]);

                $barangModel->update($barang['id_brg'], ['stok' => (int) $barang['stok'] - (int) $item['qty']]);
            }

            $db->transCommit();
            session()->remove('toko_cart');
            return redirect()->to('/')->with('success', 'Pesanan berhasil diproses! Nomor Invoice #' . $invoiceId . '.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->to('/keranjang')->with('error', $e->getMessage());
        }
    }
}

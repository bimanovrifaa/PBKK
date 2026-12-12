<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InvoiceModel;
use App\Models\PesananModel;

class InvoiceController extends BaseController
{
    public function index(): string
    {
        return view('admin/invoice', [
            'title'    => 'Invoice Pesanan — Admin Toko Online',
            'invoices' => (new InvoiceModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function detail(int $id)
    {
        $invoice = (new InvoiceModel())->find($id);
        if (! $invoice) {
            return redirect()->to('/admin/invoice')->with('error', 'Invoice tidak ditemukan.');
        }

        $items = (new PesananModel())->where('id_invoice', $id)->findAll();
        $total = 0.0;
        foreach ($items as $it) {
            $total += (float) $it['harga'] * (int) $it['jumlah'];
        }

        return view('admin/invoice_detail', [
            'title'   => 'Detail Invoice #' . $id . ' — Admin Toko Online',
            'invoice' => $invoice,
            'items'   => $items,
            'total'   => $total,
        ]);
    }
}

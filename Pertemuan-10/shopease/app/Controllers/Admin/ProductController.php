<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function index(): string
    {
        $search = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');

        $productModel = new ProductModel();
        $productModel->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->orderBy('products.created_at', 'DESC');

        if ($search !== '') {
            $productModel->like('products.name', $search);
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $productModel->where('products.status', $status);
        }

        $products = $productModel->paginate(10);

        return view('admin/products/index', $this->sharedViewData([
            'title'          => 'Kelola Produk — Admin ShopEase',
            'products'       => $products,
            'pager'          => $productModel->pager,
            'search'         => $search,
            'selectedStatus' => $status,
        ]));
    }

    public function create(): string
    {
        return view('admin/products/form', $this->sharedViewData([
            'title'      => 'Tambah Produk — Admin ShopEase',
            'product'    => null,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]));
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'name'        => 'required|min_length[3]|max_length[150]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'image'       => 'permit_empty|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $this->handleImageUpload();
        $name      = trim((string) $this->request->getPost('name'));
        $slug      = url_title($name, '-', true) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);

        (new ProductModel())->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => (float) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = (new ProductModel())->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/products/form', $this->sharedViewData([
            'title'      => 'Edit Produk — Admin ShopEase',
            'product'    => $product,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]));
    }

    public function update(int $id)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'name'        => 'required|min_length[3]|max_length[150]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'image'       => 'permit_empty|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newImage = $this->handleImageUpload();
        $data     = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => (float) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'status'      => (string) $this->request->getPost('status'),
        ];

        if ($newImage !== null) {
            $data['image'] = $newImage;
        }

        $productModel->update($id, $data);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $productModel = new ProductModel();
        $referenced   = (new OrderItemModel())->where('product_id', $id)->countAllResults() > 0;

        // Jika sudah direferensikan oleh transaksi, nonaktifkan (BR/PRD 11.1)
        if ($referenced) {
            $productModel->update($id, ['status' => 'inactive']);
            return redirect()->to('/admin/products')
                ->with('success', 'Produk sudah pernah dipesan sehingga dinonaktifkan agar histori transaksi tetap utuh.');
        }

        $productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk dihapus.');
    }

    private function handleImageUpload(): ?string
    {
        $file = $this->request->getFile('image');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $randomName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/products', $randomName);
        return $randomName;
    }
}

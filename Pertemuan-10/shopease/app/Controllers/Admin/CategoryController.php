<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/categories/index', $this->sharedViewData([
            'title'      => 'Kelola Kategori — Admin ShopEase',
            'categories' => $categories,
        ]));
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = url_title($name, '-', true) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);

        (new CategoryModel())->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        (new CategoryModel())->update($id, [
            'name'        => $name,
            'description' => trim((string) $this->request->getPost('description')),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori diperbarui.');
    }

    public function delete(int $id)
    {
        $productCount = (new ProductModel())->where('category_id', $id)->countAllResults();
        if ($productCount > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh ' . $productCount . ' produk. Nonaktifkan saja.');
        }

        (new CategoryModel())->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori dihapus.');
    }
}

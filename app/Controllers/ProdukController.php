<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Controllers\RestfulController;
use App\Models\MProduk;

class ProdukController extends RestfulController
{
    protected $format = 'json';

    // Fungsi Create Produk
    public function create()
    {
        $data = [
            'kode_produk' => $this->request->getVar('kode_produk'),
            'nama_produk' => $this->request->getVar('nama_produk'),
            'harga' => $this->request->getVar('harga')
        ];
        $model = new MProduk();
        $model->insert($data);
        $produk = $model->find($model->getInsertID());
        return $this->respondCreated($produk);
    }

    // Fungsi List Produk
    public function list()
    {
        $model = new MProduk();
        $produk = $model->findAll();
        return $this->respond($produk);
    }

    // Fungsi Tampil Produk
    public function detail($id)
    {
        $model = new MProduk();
        $produk = $model->find($id);
        if ($produk != null) {
            return $this->respond($produk);
        } else {
            return $this->fail("Data Tidak Ditemukan");
        }
    }

    // Fungsi Update Produk
    public function ubah($id)
    {
        $data = [
            'kode_produk' => $this->request->getVar('kode_produk'),
            'nama_produk' => $this->request->getVar('nama_produk'),
            'harga' => $this->request->getVar('harga')
        ];
        $model = new MProduk();
        $model->update($id, $data);
        $produk = $model->find($id);
        return $this->respond($produk);
    }

    // Fungsi Delete Produk
    public function
    hapus($id)
    {
        $model = new MProduk();
        $produk = $model->delete($id);
        return $this->respondDeleted($produk);
    }
}

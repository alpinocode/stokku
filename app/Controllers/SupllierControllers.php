<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\SupllierModels;

final class SupllierControllers
{
    public function showSuppliers(): void
    {
        require BASE_PATH . '/views/dashboard/supplier.php';
    }

    public function createSupplier(): void
    {
        $supplier_name = trim($_POST['supplier_name'] ?? '');
        $name_company  = trim($_POST['name_company'] ?? '');
        $phone_number  = trim($_POST['phone_number'] ?? '');

        $product_id = $_POST['product_id'] ?? [];

        if ($supplier_name === '') {
            $this->response(false, 'Nama kontak wajib diisi');
            return;
        }

        if ($name_company === '') {
            $this->response(false, 'Nama perusahaan wajib diisi');
            return;
        }

        if ($phone_number === '') {
            $this->response(false, 'Nomor telepon wajib diisi');
            return;
        }

        if (!is_array($product_id) || count($product_id) === 0) {
            $this->response(false, 'Minimal pilih satu barang yang dipasok');
            return;
        }

        $product_id = array_map('intval', $product_id);

        $product_id = array_filter(
            $product_id,
            fn($id) => $id > 0
        );

        if (count($product_id) === 0) {
            $this->response(false, 'Product tidak valid');
            return;
        }


        try {
            $supllierModel = new SupllierModels();
            $result = $supllierModel->createSupplier(
                $supplier_name,
                $name_company,
                $phone_number,
                $product_id
            );

            if ($result) {
                $this->response(true, 'Supplier berhasil ditambahkan');
                return;
            }

            $this->response(false, 'Gagal menambahkan supplier');
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            http_response_code(500);
        }
        
    }

    public function updateSupplier(int $supplier_id): void
    {

        // if (!isset($_SESSION['user'])) {
        //     http_response_code(401);
        //     echo 'Anda harus login terlebih dahulu.';
        //     return;
        // }

        // if ($_SESSION['user']['role'] !== 'owner') {
        //     http_response_code(403);
        //     echo 'Anda tidak memiliki izin untuk mengubah supplier.';
        //     return;
        // }

        // if ($supplier_id <= 0) {
        //     http_response_code(400);
        //     echo 'ID supplier tidak valid.';
        //     return;
        // }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method tidak diizinkan.';
            return;
        }

        $supplier_name = trim($_POST['supplier_name'] ?? '');
        $name_company = trim($_POST['name_company'] ?? '');
        $phone_number = trim($_POST['phone_number'] ?? '');

        $product_ids = $_POST['product_id'] ?? [];

        if (!is_array($product_ids)) {
            $product_ids = [];
        }

        if ($supplier_name === '') {
            http_response_code(422);
            echo 'Nama supplier wajib diisi.';
            return;
        }

        if ($name_company === '') {
            http_response_code(422);
            echo 'Nama perusahaan wajib diisi.';
            return;
        }

        if ($phone_number === '') {
            http_response_code(422);
            echo 'Nomor telepon wajib diisi.';
            return;
        }

        $product_ids = array_map(
            'intval',
            $product_ids
        );

        $product_ids = array_values(
            array_unique($product_ids)
        );

        try {
            $supplierModel = new SupllierModels();

            $updated = $supplierModel->updateSupplier(
                $supplier_id,
                $supplier_name,
                $name_company,
                $phone_number,
                $product_ids
            );

            if (!$updated) {
                http_response_code(500);
                echo 'Supplier gagal diperbarui.';
                return;
            }

            header('Location: /suppliers');
            exit;
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            http_response_code(500);
        }
      
    }

    
   

    public function deleteSupplier(int $supplier_id): void
    {
        // if (!isset($_SESSION['user'])) {
        //     http_response_code(401);
        //     echo 'Anda harus login terlebih dahulu.';
        //     return;
        // }

        // if ($_SESSION['user']['role'] !== 'owner') {
        //     http_response_code(403);
        //     echo 'Anda tidak memiliki izin untuk menghapus supplier.';
        //     return;
        // }

        // if ($supplier_id <= 0) {
        //     http_response_code(400);
        //     echo 'ID supplier tidak valid.';
        //     return;
        // }

        $supplierModel = new SupllierModels();

        $deleted = $supplierModel->deleteSupplier($supplier_id);

        if (!$deleted) {
            http_response_code(404);
            echo 'Supplier tidak ditemukan atau gagal dihapus.';
            return;
        }

        header('Location: /suppliers');
        exit;
    }

     private function response(bool $success, string $message): void
    {
        header('Content-Type: application/json');

        echo json_encode([
            'success' => $success,
            'message' => $message
        ]);
    }
}

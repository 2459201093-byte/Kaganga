<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use CodeIgniter\RESTful\ResourceController;

class BaseApi extends ResourceController
{
    protected $format = 'json';

    /** Mengambil pengguna dari header "Authorization: Bearer <token>". */
    protected function user(): ?array
    {
        $header = $this->request->getHeaderLine('Authorization');
        if (! preg_match('/Bearer\s+(\S+)/', $header, $m)) {
            return null;
        }
        return (new PenggunaModel())->where('token', $m[1])->first();
    }

    protected function ok($data = null, int $code = 200)
    {
        return $this->respond(['status' => 'success', 'data' => $data], $code);
    }

    protected function gagal(string $pesan, int $code = 400)
    {
        return $this->respond(['status' => 'error', 'message' => $pesan], $code);
    }

    protected function urlGambar(?string $file): ?string
    {
        return $file ? base_url('uploads/' . $file) : null;
    }
}

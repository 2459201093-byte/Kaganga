<?php

namespace App\Controllers;

use App\Models\KataModel;

class Kata extends BaseApi
{
    public function index()
    {
        if (! $this->user()) {
            return $this->gagal('Silakan login dulu.', 401);
        }

        $model = new KataModel();
        $cari  = trim((string) $this->request->getGet('q'));
        if ($cari !== '') {
            $model->groupStart()->like('kata_lampung', $cari)->orLike('arti', $cari)->groupEnd();
        }

        $rows = $model->orderBy('kata_lampung')->findAll();
        foreach ($rows as &$r) {
            $r['gambar'] = $this->urlGambar($r['gambar']);
        }
        return $this->ok($rows);
    }
}

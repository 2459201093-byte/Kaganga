<?php

namespace App\Controllers;

use App\Models\HurufModel;

class Huruf extends BaseApi
{
    public function index()
    {
        if (! $this->user()) {
            return $this->gagal('Silakan login dulu.', 401);
        }

        $rows = (new HurufModel())->orderBy('id_huruf')->findAll();
        foreach ($rows as &$r) {
            $r['gambar'] = $this->urlGambar($r['gambar']);
        }
        return $this->ok($rows);
    }
}

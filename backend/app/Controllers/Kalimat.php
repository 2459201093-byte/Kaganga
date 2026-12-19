<?php

namespace App\Controllers;

use App\Models\KalimatModel;

class Kalimat extends BaseApi
{
    public function index()
    {
        if (! $this->user()) {
            return $this->gagal('Silakan login dulu.', 401);
        }
        return $this->ok((new KalimatModel())->findAll());
    }
}

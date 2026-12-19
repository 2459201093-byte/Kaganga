<?php

namespace App\Controllers;

use App\Models\SkorModel;

class Skor extends BaseApi
{
    private const NILAI_LULUS = 70;

    public function index()
    {
        $user = $this->user();
        if (! $user) {
            return $this->gagal('Silakan login dulu.', 401);
        }

        $rows = (new SkorModel())
            ->where('id_pengguna', $user['id_pengguna'])
            ->orderBy('tanggal', 'DESC')
            ->findAll(50);
        return $this->ok($rows);
    }

    public function create()
    {
        $user = $this->user();
        if (! $user) {
            return $this->gagal('Silakan login dulu.', 401);
        }

        $in    = $this->request->getJSON(true) ?? [];
        $jenis = $in['jenis'] ?? '';
        $nilai = (int) ($in['nilai'] ?? -1);

        if (! in_array($jenis, ['kuis', 'ujian'], true) || $nilai < 0 || $nilai > 100) {
            return $this->gagal('Data nilai tidak valid.');
        }

        $status = $nilai >= self::NILAI_LULUS ? 'lulus' : 'belum';
        (new SkorModel())->insert([
            'id_pengguna' => $user['id_pengguna'],
            'jenis'       => $jenis,
            'nilai'       => $nilai,
            'status'      => $status,
        ]);

        return $this->ok(['nilai' => $nilai, 'status' => $status], 201);
    }
}

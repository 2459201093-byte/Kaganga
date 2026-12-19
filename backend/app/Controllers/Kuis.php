<?php

namespace App\Controllers;

use App\Models\HurufModel;
use App\Models\KalimatModel;
use App\Models\KataModel;
use App\Models\SoalUjianModel;

/**
 * Membuat soal pilihan ganda secara otomatis dari tabel materi.
 * Format satu soal: jenis, pertanyaan, gambar (boleh null), pilihan[], jawaban (indeks mulai 0).
 */
class Kuis extends BaseApi
{
    public function soal(string $jenis)
    {
        if (! $this->user()) {
            return $this->gagal('Silakan login dulu.', 401);
        }

        switch ($jenis) {
            case 'kata':
                $soal = $this->soalKata(10);
                break;
            case 'kalimat':
                $soal = $this->soalKalimat(10);
                break;
            case 'huruf':
                $soal = $this->soalHuruf(10);
                break;
            default:
                return $this->gagal('Jenis kuis tidak dikenal.', 404);
        }
        return $this->ok($soal);
    }

    public function ujian()
    {
        if (! $this->user()) {
            return $this->gagal('Silakan login dulu.', 401);
        }

        $soal = array_merge(
            $this->soalHuruf(4),
            $this->soalKata(4),
            $this->soalKalimat(2),
            $this->soalManual(2)
        );
        shuffle($soal);
        return $this->ok(array_slice($soal, 0, 10));
    }

    private function soalHuruf(int $n): array
    {
        $rows = (new HurufModel())->where('gambar IS NOT NULL', null, false)->findAll();
        if (count($rows) < 4) {
            return [];
        }
        shuffle($rows);
        $hasil = [];
        foreach (array_slice($rows, 0, $n) as $r) {
            $hasil[] = $this->susun(
                'huruf',
                'Aksara ini dibaca apa?',
                $this->urlGambar($r['gambar']),
                $r['bunyi'],
                array_column($rows, 'bunyi')
            );
        }
        return $hasil;
    }

    private function soalKata(int $n): array
    {
        $rows = (new KataModel())->findAll();
        if (count($rows) < 4) {
            return [];
        }
        shuffle($rows);
        $hasil = [];
        foreach (array_slice($rows, 0, $n) as $r) {
            $tanya = $r['gambar']
                ? 'Apa kata Lampung untuk gambar ini?'
                : 'Apa kata Lampung untuk "' . $r['arti'] . '"?';
            $hasil[] = $this->susun(
                'kata',
                $tanya,
                $this->urlGambar($r['gambar']),
                $r['kata_lampung'],
                array_column($rows, 'kata_lampung')
            );
        }
        return $hasil;
    }

    private function soalKalimat(int $n): array
    {
        $rows = (new KalimatModel())->findAll();
        shuffle($rows);
        $hasil = [];
        foreach (array_slice($rows, 0, $n) as $r) {
            $pilihan = array_values(array_filter([
                $r['terjemahan'], $r['pengecoh_1'], $r['pengecoh_2'], $r['pengecoh_3'],
            ]));
            if (count($pilihan) < 2) {
                continue;
            }
            shuffle($pilihan);
            $hasil[] = [
                'jenis'      => 'kalimat',
                'pertanyaan' => 'Apa arti kalimat "' . $r['kalimat_lampung'] . '"?',
                'gambar'     => null,
                'pilihan'    => $pilihan,
                'jawaban'    => (int) array_search($r['terjemahan'], $pilihan, true),
            ];
        }
        return $hasil;
    }

    /** Soal tambahan yang diketik manual oleh admin di tabel soal_ujian. */
    private function soalManual(int $n): array
    {
        $rows = (new SoalUjianModel())->findAll();
        shuffle($rows);
        $hasil = [];
        foreach (array_slice($rows, 0, $n) as $r) {
            $hasil[] = [
                'jenis'      => $r['jenis'],
                'pertanyaan' => $r['pertanyaan'],
                'gambar'     => null,
                'pilihan'    => [$r['pilihan_a'], $r['pilihan_b'], $r['pilihan_c'], $r['pilihan_d']],
                'jawaban'    => strpos('abcd', $r['jawaban_benar']),
            ];
        }
        return $hasil;
    }

    /** Menyusun satu soal: jawaban benar + 3 pengecoh acak dari nilai lain. */
    private function susun(string $jenis, string $tanya, ?string $gambar, string $benar, array $semua): array
    {
        $pengecoh = array_values(array_unique(array_diff($semua, [$benar])));
        shuffle($pengecoh);
        $pilihan = array_merge([$benar], array_slice($pengecoh, 0, 3));
        shuffle($pilihan);

        return [
            'jenis'      => $jenis,
            'pertanyaan' => $tanya,
            'gambar'     => $gambar,
            'pilihan'    => $pilihan,
            'jawaban'    => (int) array_search($benar, $pilihan, true),
        ];
    }
}

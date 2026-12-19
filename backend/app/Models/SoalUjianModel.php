<?php

namespace App\Models;

use CodeIgniter\Model;

class SoalUjianModel extends Model
{
    protected $table         = 'soal_ujian';
    protected $primaryKey    = 'id_soal';
    protected $returnType    = 'array';
    protected $allowedFields = ['jenis', 'pertanyaan', 'pilihan_a', 'pilihan_b', 'pilihan_c', 'pilihan_d', 'jawaban_benar'];
}

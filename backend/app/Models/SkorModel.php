<?php

namespace App\Models;

use CodeIgniter\Model;

class SkorModel extends Model
{
    protected $table         = 'skor';
    protected $primaryKey    = 'id_skor';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_pengguna', 'jenis', 'nilai', 'status'];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class KalimatModel extends Model
{
    protected $table         = 'kalimat';
    protected $primaryKey    = 'id_kalimat';
    protected $returnType    = 'array';
    protected $allowedFields = ['kalimat_lampung', 'terjemahan', 'pengecoh_1', 'pengecoh_2', 'pengecoh_3'];
}

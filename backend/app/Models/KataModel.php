<?php

namespace App\Models;

use CodeIgniter\Model;

class KataModel extends Model
{
    protected $table         = 'kata';
    protected $primaryKey    = 'id_kata';
    protected $returnType    = 'array';
    protected $allowedFields = ['kata_lampung', 'tulisan_aksara', 'arti', 'kategori', 'gambar', 'audio'];
}

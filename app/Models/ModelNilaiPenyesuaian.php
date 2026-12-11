<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelNilaiPenyesuaian extends Model
{
    protected $table          = 'tbl_nilaipenyesuaian';
    protected $primaryKey     = 'id_nilaipenyesuaian';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = ['id_penyesuaian', 'kode_akun3', 'debit', 'kredit', 'id_status'];
}

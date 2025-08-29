<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiDosenModel extends Model
{
  /**
   * table name
   */
  protected $table = "absensi_dosen";

  /**
   * allowed Field
   */
  protected $protectFields = false;
  // protected $allowedFields = [
  //   'id',
  //   'nama_obat',
  // ];
}

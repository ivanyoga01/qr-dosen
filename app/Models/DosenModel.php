<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
  /**
   * table name
   */
  protected $table = "users";

  /**
   * allowed Field
   */
  protected $protectFields = false;
  // protected $allowedFields = [
  //   'id',
  //   'nama_obat',
  // ];
}

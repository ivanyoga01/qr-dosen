<?php

namespace App\Models;

use CodeIgniter\Model;

class AgendaModel extends Model
{
  /**
   * table name
   */
  protected $table = "agenda";

  /**
   * allowed Field
   */
  protected $protectFields = false;
  // protected $allowedFields = [
  //   'id',
  //   'nama_obat',
  // ];
}

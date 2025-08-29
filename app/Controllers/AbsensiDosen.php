<?php

namespace App\Controllers;

use App\Models\AbsensiDosenModel;

class AbsensiDosen extends BaseController
{
  protected $absensiDosenModel;

  public function __construct()
  {
    $this->absensiDosenModel = new AbsensiDosenModel();
    helper(['form', 'url']); // Load helpers here to make them available in all methods
  }

  public function index()
  {
    // Start building the query with joins
    $query = $this->absensiDosenModel
      ->select('agenda.*,
                  (SELECT COUNT(id) FROM absensi_dosen WHERE id_agenda = agenda.id) AS total_present,
                  (SELECT COUNT(id) FROM users WHERE id NOT IN (SELECT id_dosen FROM absensi_dosen WHERE id_agenda = agenda.id) AND role = \'dosen\') AS total_absent')
      ->join('agenda', 'agenda.id = absensi_dosen.id_agenda')
      ->join('users', 'users.id = absensi_dosen.id_dosen');


    if (session()->get('role') === 'dosen') {
      $query = $query->where('id_dosen', session()->get('user_id'));
    }

    // Fetch all records
    $absensiDosenData = $query->groupBy('agenda.id')->findAll();

    // Prepare data for the view
    $data = [
      'absensiDosen' => $absensiDosenData
    ];

    // Return the view with the data
    return view('absensi-dosen/absensi-dosen', $data);
  }

  public function detail($id_agenda)
  {
    // Start building the query with joins
    $query = $this->absensiDosenModel
      ->join('agenda', 'agenda.id = absensi_dosen.id_agenda')
      ->join('users', 'users.id = absensi_dosen.id_dosen');

    // Check user role and apply conditions accordingly
    if (session()->get('role') === 'admin') {
      // Admin can see all records
      $absensiDosenData = $query
        ->where('id_agenda', $id_agenda)
        ->findAll(); // Fetch all records
    } else {
      // Non-admin users see their own records
      $absensiDosenData = $query
        ->where('id_dosen', session()->get('user_id'))
        ->where('id_agenda', $id_agenda)
        ->findAll(); // Fetch records for the logged-in user
    }

    // Prepare data for the view
    $data = [
      'absensiDosen' => $absensiDosenData
    ];

    // Return the view with the data
    return view('absensi-dosen/detail', $data);
  }
}

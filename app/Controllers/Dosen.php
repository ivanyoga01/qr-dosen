<?php

namespace App\Controllers;

date_default_timezone_set('Asia/Jakarta');

use App\Models\DosenModel;
use Endroid\QrCode\QrCode;
use App\Models\AgendaModel;
use App\Models\AbsensiDosenModel;
use Endroid\QrCode\Writer\PngWriter;

class Dosen extends BaseController
{
  protected $dosenModel;
  protected $absensiDosenModel;
  protected $agendaModel;

  public function __construct()
  {
    $this->dosenModel = new DosenModel();
    $this->absensiDosenModel = new AbsensiDosenModel();
    $this->agendaModel = new AgendaModel();
    helper(['form', 'url']); // Load helpers here to make them available in all methods
  }

  public function index()
  {
    $dosenData = $this->dosenModel
      ->where('role', 'dosen')
      ->findAll(); // Fetch all records from the model

    $data = [
      'dosen' => $dosenData
    ];
    return view('dosen/dosen', $data);
  }

  public function create()
  {
    return view('dosen/create');
  }

  /**
   * Store function
   */
  public function store()
  {
    // Define validation
    $validation = $this->validate([
      'nama_dosen' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Nama Dosen.'
        ]
      ],
    ]);

    if (!$validation) {
      // Render view with error validation message
      return view('dosen/create', [
        'validation' => $this->validator
      ]);
    } else {
      // Insert data into database
      $this->dosenModel->insert([
        'nama_dosen' => $this->request->getPost('nama_dosen'),
        'username' => strtolower(preg_replace('/\s+/', '', $this->request->getPost('nama_dosen'))),
        'password' => password_hash('password', PASSWORD_BCRYPT), // Hash the actual password
        'role' => 'dosen'
      ]);

      // Flash message
      session()->setFlashdata('message', 'Dosen Berhasil Ditambahkan');

      return redirect()->to(base_url('dosen'));
    }
  }

  public function edit($id)
  {
    $dosen = $this->dosenModel->find($id);

    if (!$dosen) {
      // Handle case where the dosen is not found
      session()->setFlashdata('message', 'Data tidak ditemukan');
      return redirect()->to(base_url('dosen'));
    }

    $data = [
      'id' => $dosen['id'],
      'nama_dosen' => $dosen['nama_dosen'],
    ];

    return view('dosen/edit', $data);
  }

  /**
   * Update function
   */
  public function update($id)
  {
    // Define validation
    $validation = $this->validate([
      'nama_dosen' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Nama Dosen.'
        ]
      ],
    ]);

    if (!$validation) {
      $dosen = $this->dosenModel->find($id);

      $data = [
        'id' => $dosen['id'],
        'nama_dosen' => $dosen['nama_dosen'],
        'validation' => $this->validator
      ];

      // Render view with error validation message
      return view('dosen/edit', $data);
    } else {
      // Update data in database
      $this->dosenModel->update($id, [
        'nama_dosen' => $this->request->getPost('nama_dosen'),
      ]);

      // Flash message
      session()->setFlashdata('message', 'Dosen Berhasil Diupdate');
      return redirect()->to(base_url('dosen'));
    }
  }

  /**
   * Delete function
   */
  public function delete($id)
  {
    $dosen = $this->dosenModel->find($id);

    if ($dosen) {
      $this->dosenModel->delete($id);

      // Flash message
      session()->setFlashdata('message', 'Dosen Berhasil Dihapus');

      return redirect()->to(base_url('dosen'));
    } else {
      // Flash message
      session()->setFlashdata('message', 'Data tidak ditemukan');
      return redirect()->to(base_url('dosen'));
    }
  }

  public function generateQr($id)
  {
    // Fetch dosen data
    $dosen = $this->dosenModel->find($id);

    if (!$dosen) {
      session()->setFlashdata('message', 'Data dosen tidak ditemukan');
      return redirect()->to(base_url('dosen'));
    }

    // Create QR code
    $qrCode = new QrCode(base_url('dosen/checkIn/' . $dosen['id']));
    $writer = new PngWriter();
    $result = $writer->write($qrCode);

    // Save QR code to a file (optional)
    // $result->saveToFile(WRITEPATH . 'uploads/qr_codes/' . $dosen['id'] . '.png');

    // Pass QR code data to the view
    $data = [
      'dosen' => $dosen,
      'qrCode' => $result->getDataUri() // Get the data URI for the QR code
    ];

    return view('dosen/qr_view', $data);
  }

  public function checkIn($id)
  {
    $dosen = $this->dosenModel->find($id);

    if (!$dosen) {
      return view('checkin/failure');
    }

    // Get today's date
    $today = date('Y-m-d');

    // Retrieve the agenda for today's date
    $agenda = $this->agendaModel->where('tanggal', $today)->first();

    // Check if the agenda exists
    if (!$agenda) {
      return view('checkin/failure');
    }

    // Check if the lecturer has already checked in today
    $existingCheckIn = $this->absensiDosenModel->where('id_dosen', $id)
      ->where('id_agenda', $agenda['id'])
      ->first();

    if ($existingCheckIn) {
      // If already checked in, redirect to the already checked in view
      return view('checkin/already_checked_in');
    }

    // Set the timezone to UTC+7 (Asia/Jakarta)
    $timezone = new \DateTimeZone('Asia/Jakarta');
    $currentDateTime = new \DateTime('now', $timezone);
    $currentTime = $currentDateTime->format('H:i:s');

    // Determine the status based on the current time
    $status = ($currentTime > $agenda['jam_mulai']) ? 'Terlambat' : 'Tepat Waktu';

    // Insert the check-in record
    $this->absensiDosenModel->insert([
      'id_dosen' => $id,
      'id_agenda' => $agenda['id'],
      'jam_checkin' => $currentTime,
      'status' => $status,
    ]);

    // Redirect to the success landing page
    return view('checkin/success');
  }
}

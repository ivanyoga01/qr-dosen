<?php

namespace App\Controllers;

use App\Models\AgendaModel;

class Agenda extends BaseController
{
  protected $agendaModel;

  public function __construct()
  {
    $this->agendaModel = new AgendaModel();
    helper(['form', 'url']); // Load helpers here to make them available in all methods
  }

  public function index()
  {
    $agendaData = $this->agendaModel->findAll(); // Fetch all records from the model

    $data = [
      'agenda' => $agendaData
    ];
    return view('agenda/agenda', $data);
  }

  public function create()
  {
    return view('agenda/create');
  }

  /**
   * Store function
   */
  public function store()
  {
    // Define validation
    $validation = $this->validate([
      'nama_agenda' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Nama Agenda.'
        ]
      ],
      'tanggal' => [
        'rules'  => 'required|is_unique[agenda.tanggal]',
        'errors' => [
          'required' => 'Masukkan Tanggal Agenda.',
          'is_unique' => 'Tanggal Agenda sudah ada, pilih tanggal lain.'
        ]
      ],
      'jam_mulai' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Jam Mulai Agenda.'
        ]
      ],
      'jam_selesai' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Jam Selesai Agenda.'
        ]
      ],
    ]);

    if (!$validation) {
      // Render view with error validation message
      return view('agenda/create', [
        'validation' => $this->validator
      ]);
    } else {
      // Insert data into database
      $this->agendaModel->insert([
        'nama_agenda' => $this->request->getPost('nama_agenda'),
        'tanggal' => $this->request->getPost('tanggal'),
        'jam_mulai' => $this->request->getPost('jam_mulai'),
        'jam_selesai' => $this->request->getPost('jam_selesai'),
      ]);

      // Flash message
      session()->setFlashdata('message', 'Agenda Berhasil Ditambahkan');

      return redirect()->to(base_url('agenda'));
    }
  }

  public function edit($id)
  {
    $agenda = $this->agendaModel->find($id);

    if (!$agenda) {
      // Handle case where the agenda is not found
      session()->setFlashdata('message', 'Data tidak ditemukan');
      return redirect()->to(base_url('agenda'));
    }

    $data = [
      'id' => $agenda['id'],
      'nama_agenda' => $agenda['nama_agenda'],
      'tanggal' => $agenda['tanggal'],
      'jam_mulai' => $agenda['jam_mulai'],
      'jam_selesai' => $agenda['jam_selesai'],
    ];

    return view('agenda/edit', $data);
  }

  /**
   * Update function
   */
  public function update($id)
  {
    // Get the current record to check its existing 'tanggal' value
    $currentData = $this->agendaModel->find($id);

    // Define validation rules, allowing the same 'tanggal' if it hasn't changed
    $validation = $this->validate([
      'nama_agenda' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan Nama Agenda.'
        ]
      ],
      'tanggal' => [
        'rules' => 'required|is_unique[agenda.tanggal,id,' . $id . ']', // Ignore the current record's ID
        'errors' => [
          'required' => 'Masukkan Tanggal Agenda.',
          'is_unique' => 'Tanggal Agenda sudah ada, pilih tanggal lain.'
        ]
      ],
      'jam_mulai' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan Jam Mulai Agenda.'
        ]
      ],
      'jam_selesai' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan Jam Selesai Agenda.'
        ]
      ],
    ]);

    if (!$validation) {
      // Pass the current data and validation errors to the view
      return view('agenda/edit', [
        'id' => $currentData['id'],
        'nama_agenda' => $currentData['nama_agenda'],
        'tanggal' => $currentData['tanggal'],
        'jam_mulai' => $currentData['jam_mulai'],
        'jam_selesai' => $currentData['jam_selesai'],
        'validation' => $this->validator
      ]);
    } else {
      // Update data in the database
      $this->agendaModel->update($id, [
        'nama_agenda' => $this->request->getPost('nama_agenda'),
        'tanggal' => $this->request->getPost('tanggal'),
        'jam_mulai' => $this->request->getPost('jam_mulai'),
        'jam_selesai' => $this->request->getPost('jam_selesai'),
      ]);

      // Flash message
      session()->setFlashdata('message', 'Agenda Berhasil Diupdate');
      return redirect()->to(base_url('agenda'));
    }
  }

  /**
   * Delete function
   */
  public function delete($id)
  {
    $agenda = $this->agendaModel->find($id);

    if ($agenda) {
      $this->agendaModel->delete($id);

      // Flash message
      session()->setFlashdata('message', 'Agenda Berhasil Dihapus');

      return redirect()->to(base_url('agenda'));
    } else {
      // Flash message
      session()->setFlashdata('message', 'Data tidak ditemukan');
      return redirect()->to(base_url('agenda'));
    }
  }
}

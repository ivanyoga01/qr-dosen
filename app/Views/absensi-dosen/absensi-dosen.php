<!-- app/Views/home.php -->
<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-12">
          <h1 class="m-0">Absensi Dosen</h1>
          <br>
          <?php if (!empty(session()->getFlashdata('message'))) : ?>
            <div class="alert alert-success">
              <?= session()->getFlashdata('message'); ?>
            </div>
          <?php endif ?>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fcol-lg-4luid">
      <!-- Main row -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Data Absensi Dosen</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Agenda</th>
                    <th>Tanggal Agenda</th>
                    <th>Jam Mulai Agenda</th>
                    <th>Jam Selesai Agenda</th>
                    <?php if (session()->get('role') == 'admin') : ?>
                      <th>Jumlah Hadir</th>
                      <th>Jumlah Absen</th>
                    <?php endif ?>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($absensiDosen as $key => $absensiDosen) : ?>
                    <tr>
                      <td><?= $key + 1 ?></td>
                      <td><?= $absensiDosen['nama_agenda'] ?></td>
                      <td><?= $absensiDosen['tanggal'] ?></td>
                      <td><?= $absensiDosen['jam_mulai'] ?></td>
                      <td><?= $absensiDosen['jam_selesai'] ?></td>
                      <?php if (session()->get('role') == 'admin') : ?>
                        <td><?= $absensiDosen['total_present'] ?></td>
                        <td><?= $absensiDosen['total_absent'] ?></td>
                      <?php endif ?>
                      <td><a href="<?= base_url('absensiDosen/detail/' . $absensiDosen['id']) ?>" class="btn btn-sm btn-success">Detail</a></td>
                    </tr>
                  <?php endforeach ?>
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row (main row) -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<?= $this->endSection() ?>
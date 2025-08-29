<!-- app/Views/home.php -->
<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Agenda</h1>

          <?php if (!empty(session()->getFlashdata('message'))) : ?>

            <div class="alert alert-success">
              <?php echo session()->getFlashdata('message'); ?>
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
          <?php if (isset($validation)) { ?>
            <div class="alert alert-danger" role="alert">
              <?php echo $validation->listErrors() ?>
            </div>
          <?php } ?>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Update Agenda</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <form action="<?php echo base_url('agenda/update/' . $id) ?>" method="POST">
                <div class="form-group">
                  <label>Nama Agenda</label>
                  <input type="text" class="form-control" name="nama_agenda" placeholder="Masukkan Nama Agenda" value="<?= $nama_agenda ?>">
                </div>
                <div class="form-group">
                  <label>Tanggal Agenda</label>
                  <input type="date" class="form-control" name="tanggal" placeholder="Masukkan Tanggal Agenda" value="<?= date('Y-m-d', strtotime($tanggal)) ?>">
                </div>
                <div class="form-group">
                  <label>Jam Mulai Agenda</label>
                  <input type="time" class="form-control" name="jam_mulai" placeholder="Masukkan Jam Mulai Agenda" value="<?= $jam_mulai ?>">
                </div>
                <div class="form-group">
                  <label>Jam Selesai Agenda</label>
                  <input type="time" class="form-control" name="jam_selesai" placeholder="Masukkan Jam Selesai Agenda" value="<?= $jam_selesai ?>">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </form>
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
<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">
<div class="container-fluid mt-4">

<h3>Edit Anggota</h3>

<form method="post" action="<?= base_url('anggota/update/'.$anggota->id) ?>">

  <div class="form-group">
    <label>No Anggota</label>
    <input type="text" name="no_anggota" class="form-control"
           value="<?= $anggota->no_anggota ?>">
  </div>

  <div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control"
           value="<?= $anggota->nama ?>">
  </div>

  <div class="form-group">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control"><?= $anggota->alamat ?></textarea>
  </div>

  <div class="form-group">
    <label>Telepon</label>
    <input type="text" name="telepon" class="form-control"
           value="<?= $anggota->telepon ?>">
  </div>

  <div class="form-group">
    <label>Email</label>
    <input type="email" name="email" class="form-control"
           value="<?= $anggota->email ?>">
  </div>

  <div class="form-group">
    <label>Tanggal Daftar</label>
    <input type="date" name="tgl_daftar" class="form-control"
           value="<?= $anggota->tgl_daftar ?>">
  </div>

  <div class="form-group">
    <label>Status</label>
    <select name="status" class="form-control">
      <option value="aktif" <?= $anggota->status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
      <option value="nonaktif" <?= $anggota->status == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
    </select>
  </div>

  <button type="submit" class="btn btn-success">Update</button>
  <a href="<?= base_url('anggota') ?>" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>
</div>

<?php $this->load->view('templates/footer'); ?>
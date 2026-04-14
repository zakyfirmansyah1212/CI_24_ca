<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">
<div class="container-fluid mt-4">

<h3>Data Anggota</h3>

<a href="<?= base_url('anggota/tambah') ?>" class="btn btn-primary mb-3">
  Tambah Anggota
</a>

<table id="tabelAnggota" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>No</th>
      <th>No Anggota</th>
      <th>Nama</th>
      <th>Alamat</th>
      <th>Telepon</th>
      <th>Email</th>
      <th>Tgl Daftar</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>

  <tbody>
    <?php if(!empty($anggota)): ?>
      <?php $no = 1; foreach($anggota as $a): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $a->no_anggota ?></td>
        <td><?= $a->nama ?></td>
        <td><?= $a->alamat ?></td>
        <td><?= $a->telepon ?></td>
        <td><?= $a->email ?></td>
        <td><?= $a->tgl_daftar ?></td>
        <td><?= $a->status ?></td>
        <td>
          <a href="<?= base_url('anggota/edit/'.$a->id) ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="<?= base_url('anggota/hapus/'.$a->id) ?>" class="btn btn-danger btn-sm"
             onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="9" class="text-center">Data kosong</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

</div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function(){
  $('#tabelAnggota').DataTable();
});
</script>

<?php $this->load->view('templates/footer'); ?>
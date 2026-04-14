<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">
<div class="container-fluid mt-4">

<h3>Data Kategori</h3>

<a href="<?= base_url('kategori/tambah') ?>" class="btn btn-primary mb-3">
  Tambah Kategori
</a>

<table id="tabelKategori" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Kategori</th>
      <th>Aksi</th>
    </tr>
  </thead>

  <tbody>
    <?php if(!empty($kategori)): ?>
      <?php $no = 1; foreach($kategori as $k): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $k->nama_kategori ?></td>
        <td>
          <a href="<?= base_url('kategori/edit/'.$k->id) ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="<?= base_url('kategori/hapus/'.$k->id) ?>" class="btn btn-danger btn-sm"
             onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="3" class="text-center">Data kosong</td>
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
  $('#tabelKategori').DataTable();
});
</script>

<?php $this->load->view('templates/footer'); ?>
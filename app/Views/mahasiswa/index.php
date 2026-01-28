<?= $this->extend('layouts/template') ?>
<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Data Mahasiswa</h5>
            <a href="<?= site_url('mahasiswa/create') ?>" class="btn btn-dark btn-sm">
                + Tambah Data
            </a>
        </div>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">NIM</th>
                    <th class="text-center">Jurusan</th>
                    <th width="20%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($mahasiswa)): ?>
                    <?php $no = 1; foreach ($mahasiswa as $m): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= esc($m['nama']) ?></td>
                            <td><?= esc($m['nim']) ?></td>
                            <td><?= esc($m['jurusan']) ?></td>
                            <td class="text-center">
                                <a href="<?= site_url('mahasiswa/edit/'.$m['id']) ?>" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                <a href="<?= site_url('mahasiswa/delete/'.$m['id']) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Data belum tersedia
                        </td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
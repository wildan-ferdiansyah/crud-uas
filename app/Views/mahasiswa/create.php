<?= $this->extend('layouts/template') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Tambah Mahasiswa
            </div>

            <div class="card-body">
                <form action="<?= site_url('mahasiswa/store') ?>" method="post">
                    <?= csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" required autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" required autocomplete="off">
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="<?= site_url('mahasiswa') ?>" class="btn btn-danger me-2">
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-dark">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layouts/template') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Edit Mahasiswa  
            </div>

            <div class="card-body">
                <form action="<?= site_url('mahasiswa/update/'.$mahasiswa['id']) ?>" method="post">
                    <?= csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text"
                               name="nama"
                               value="<?= esc($mahasiswa['nama']) ?>"
                               class="form-control"
                               required autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text"
                               name="nim"
                               value="<?= esc($mahasiswa['nim']) ?>"
                               class="form-control"
                               required autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text"
                               name="jurusan"
                               value="<?= esc($mahasiswa['jurusan']) ?>"
                               class="form-control"
                               required autocomplete="off">
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="<?= site_url('mahasiswa') ?>" class="btn btn-secondary me-2">
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

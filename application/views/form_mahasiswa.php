<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Form Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Animasi fade-out */
        .fade-out {
            animation: fadeOut 1s forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                visibility: hidden;
            }
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <h3 class="mb-4 text-center">Form Mahasiswa</h3>

                        <!-- Flash message -->
                        <?php if ($msg = $this->session->flashdata('sukses')): ?>
                            <div id="alert-box" class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= $msg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($msg = $this->session->flashdata('gagal')): ?>
                            <div id="alert-box" class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $msg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <!-- End Flash -->

                        <!-- Form -->
                        <form action="<?= site_url('mahasiswa/simpan'); ?>" method="post" autocomplete="off">
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM">
                                <small class="text-danger"><?= form_error('nim'); ?></small>
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama">
                                <small class="text-danger"><?= form_error('nama'); ?></small>
                            </div>

                            <div class="mb-3">
                                <label for="kelas" class="form-label">Kelas</label>
                                <input type="text" class="form-control" id="kelas" name="kelas" placeholder="Masukkan Kelas">
                                <small class="text-danger"><?= form_error('kelas'); ?></small>
                            </div>

                            <div class="mb-3">
                                <label for="program_studi" class="form-label">Program Studi</label>
                                <input type="text" class="form-control" id="program_studi" name="program_studi" placeholder="Masukkan Program Studi">
                                <small class="text-danger"><?= form_error('program_studi'); ?></small>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com">
                                <small class="text-danger"><?= form_error('email'); ?></small>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill">Simpan</button>
                            </div>
                        </form>
                        <!-- End Form -->

                        <div class="text-center mt-3">
                            <a href="<?= site_url('mahasiswa/tampil'); ?>" class="text-decoration-none">Lihat Data Mahasiswa →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto close flash message after 5 seconds
        setTimeout(() => {
            const alertBox = document.getElementById('alert-box');
            if (alertBox) {
                alertBox.classList.add('fade-out');
                setTimeout(() => alertBox.remove(), 1000);
            }
        }, 1000);
    </script>s
</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Data Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Data Mahasiswa</h3>
            <a href="<?= site_url('mahasiswa'); ?>" class="btn btn-success rounded-pill">+ Tambah Data</a>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Program Studi</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($list)): $no = 1;
                                foreach ($list as $row): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= htmlspecialchars($row->nim); ?></td>
                                        <td><?= htmlspecialchars($row->nama); ?></td>
                                        <td><?= htmlspecialchars($row->kelas); ?></td>
                                        <td><?= htmlspecialchars($row->program_studi); ?></td>
                                        <td><?= htmlspecialchars($row->email); ?></td>
                                        <td>
                                            <a href="<?= site_url('mahasiswa/hapus/' . rawurlencode($row->nim)); ?>"
                                                class="btn btn-danger btn-sm rounded-pill"
                                                onclick="return confirm('Hapus data NIM <?= htmlspecialchars($row->nim); ?>?')">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada data.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penilaian Pelayanan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Penilaian Pelayanan KPP Pratama Cibitung</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('feedback/save') ?>" method="post">
                <?= csrf_field() ?>

                <!-- Feedback -->
                <div class="mb-3">
                    <label for="feedback" class="form-label">Penilaian Anda</label>
                    <textarea
                        id="feedback"
                        name="feedback"
                        class="form-control"
                        rows="5"
                        required
                        placeholder="Berikan penilaian Anda terhadap pelayanan di KPP Pratama Cibitung"
                    ><?= old('feedback') ?></textarea>
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Simpan Penilaian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 Trigger -->
<?php if (session()->getFlashdata('success')): ?>
<script>
    Swal.fire({
        title: 'Terima kasih!',
        text: '<?= session()->getFlashdata('success') ?>',
        icon: 'success',
        confirmButtonText: 'OK'
    });
</script>
<?php endif; ?>
</body>
</html>
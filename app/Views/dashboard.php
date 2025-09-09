<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sentimen</title>
    
    <!-- External CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
</head>
<body>

<!-- Sidebar Trigger -->
<div class="sidebar-trigger" id="sidebarTrigger">
    <i class="bi bi-list"></i>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h5><i class="bi bi-person-circle me-2"></i>Admin Panel</h5>
        <small>Selamat datang, Admin!</small>
    </div>
    <div class="sidebar-menu">
        <a href="#" class="sidebar-menu-item" data-bs-toggle="modal" data-bs-target="#editProfileModal">
            <i class="bi bi-person-gear"></i> Edit Profil
        </a>
        <a href="#" class="sidebar-menu-item danger" onclick="deleteAccount()">
            <i class="bi bi-trash"></i> Hapus Akun
        </a>
        <a href="#" class="sidebar-menu-item danger" onclick="logout()">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid">
        
        <!-- Dashboard Title -->
        <div class="dashboard-title">
            <h1><i class="bi bi-graph-up me-3"></i>Dashboard Analisis Sentimen</h1>
            <p>Sistem Monitoring Feedback Wajib Pajak KPP Pratama Cibitung</p>
        </div>

        <!-- Statistik Cards -->
        <div class="row cards-row">
            <div class="col-md-3 col-6">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Feedback</h5>
                        <h3 id="totalCard"><?= $total_feedback ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h5>Positif</h5>
                        <h3 id="positifCard"><?= $sentiment_counts['Positif'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center bg-secondary text-white">
                    <div class="card-body">
                        <h5>Netral</h5>
                        <h3 id="netralCard"><?= $sentiment_counts['Netral'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center bg-danger text-white">
                    <div class="card-body">
                        <h5>Negatif</h5>
                        <h3 id="negatifCard"><?= $sentiment_counts['Negatif'] ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Row - Single View Layout -->
        <div class="row content-row">
            <!-- Tabel Feedback -->
            <div class="col-lg-7 table-col">
                <div class="card table-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Feedback Terbaru</h5>
                        <button class="btn btn-sm btn-outline-secondary" onclick="resetAllFilters()" id="resetBtn" style="display: none;">
                            <i class="bi bi-arrow-clockwise"></i> Reset Filter
                        </button>
                    </div>
                    <div class="card-body">
                        <table id="feedbackTable" class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th width="8%">No</th>
                                    <th>Feedback</th>
                                    <th width="15%">Sentimen</th>
                                    <th width="20%">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Load Data via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Charts - Aligned with Table -->
            <div class="col-lg-5 chart-col">
                <div class="chart-section">
                    <!-- Chart Sentiment -->
                    <div class="card chart-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Distribusi Sentimen</h5>
                            <button class="btn btn-sm btn-outline-secondary" onclick="clearSentimentFilter()" id="clearSentimentBtn" style="display: none;">
                                <i class="bi bi-x"></i> Clear
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="sentimentChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Chart Timeline -->
                    <div class="card chart-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Trend Feedback Bulanan</h5>
                            <button class="btn btn-sm btn-outline-secondary" onclick="clearMonthFilter()" id="clearMonthBtn" style="display: none;">
                                <i class="bi bi-x"></i> Clear
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="timelineChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-gear me-2"></i>Edit Profil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editProfileForm">
                    <div class="mb-3">
                        <label for="editName" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="editName" required>
                    </div>
                    <div class="mb-3">
                        <label for="editEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="editEmail" required>
                    </div>
                    <hr>
                    <h6>Ubah Password (Opsional)</h6>
                    <div class="mb-3">
                        <label for="currentPassword" class="form-label">Password Saat Ini</label>
                        <input type="password" class="form-control" id="currentPassword" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="newPassword" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="confirmPassword" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="updateProfile()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- External JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>

<!-- Custom JS -->
<script src="<?= base_url('assets/js/dashboard.js') ?>"></script>

<!-- Initialize data -->
<script>
// Pass PHP data to JavaScript
window.dashboardData = {
    sentiment_counts: <?= json_encode($sentiment_counts) ?>,
    total_feedback: <?= $total_feedback ?>,
    timeline: <?= json_encode($timeline) ?>,
    feedbacks: <?= json_encode($feedbacks) ?>
};
</script>

</body>
</html>

<?php
// Helper function for the color of the sentiment badge
function getSentimentColor($sentiment) {
    switch($sentiment) {
        case 'Positif': return 'success';
        case 'Negatif': return 'danger'; 
        case 'Netral': return 'secondary';
        default: return 'secondary';
    }
}
?>
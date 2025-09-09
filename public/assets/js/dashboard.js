/**
 * Dashboard.js - Fixed Dashboard Functions
 * Taxpayer Feedback Monitoring System
 */

// Global Variables
let sentimentChart = null;
let timelineChart = null;
let dataTable = null;
let currentFilters = {
    sentiment: null,
    bulan: null
};

// Initialize when document ready
$(document).ready(function() {
    console.log('Dashboard initializing...');
    
    // Setup components
    initSidebar();
    initDataTable();
    initCharts();
    
    // Add window resize handler untuk charts
    window.addEventListener('resize', function() {
        if (sentimentChart) sentimentChart.resize();
        if (timelineChart) timelineChart.resize();
    });
    
    console.log('Dashboard ready!');
});

// ================ SIDEBAR FUNCTIONS ================
function initSidebar() {
    const sidebar = document.getElementById('sidebar');
    const trigger = document.getElementById('sidebarTrigger');
    const overlay = document.getElementById('sidebarOverlay');
    
    let sidebarTimeout;

    // Show sidebar on trigger hover
    trigger.addEventListener('mouseenter', () => {
        clearTimeout(sidebarTimeout);
        sidebar.classList.add('show');
        overlay.classList.add('show');
    });

    // Keep sidebar open when hovering sidebar
    sidebar.addEventListener('mouseenter', () => {
        clearTimeout(sidebarTimeout);
    });

    // Hide sidebar when leaving trigger or sidebar
    function hideSidebar() {
        sidebarTimeout = setTimeout(() => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }, 300);
    }

    trigger.addEventListener('mouseleave', hideSidebar);
    sidebar.addEventListener('mouseleave', hideSidebar);
    
    // Hide on overlay click
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
}

// ================ TABLE FUNCTIONS ================
function initDataTable() {
    // Load data from window.dashboardData and start from DESC
    const tableData = window.dashboardData.feedbacks.map((feedback, index) => {
        const date = new Date(feedback.created_at);
        const formattedDate = date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        const sentimentBadge = `<span class="badge bg-${getSentimentColor(feedback.sentiment)}">${feedback.sentiment}</span>`;
        
        return [
            index + 1,
            feedback.feedback,
            sentimentBadge,
            formattedDate
        ];
    });

    dataTable = $('#feedbackTable').DataTable({
        data: tableData,
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        scrollY: '100%',       // Fill full card
        scrollCollapse: true,  // So that it collapses when the data is a little
        scrollX: false,        // Remove the side scroll
        autoWidth: false,      // So that the width is also defined by css
        columnDefs: [
            { width: "6%", targets: 0 },   // Column No
            { width: "49%", targets: 1 },  // Feedback
            { width: "15%", targets: 2 },  // Sentiment
            { width: "30%", targets: 3 }   // Date time
        ],
        language: {
            "lengthMenu": "Tampilkan _MENU_ data",
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir", 
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });

    console.log('DataTable initialized with', tableData.length, 'rows');
}

// ================ CHART FUNCTIONS ================
function initCharts() {
    initSentimentChart();
    initTimelineChart();
}

function initSentimentChart() {
    const ctx = document.getElementById('sentimentChart').getContext('2d');
    
    sentimentChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Positif', 'Netral', 'Negatif'],
            datasets: [{
                label: 'Jumlah Feedback',
                data: [
                    window.dashboardData.sentiment_counts.Positif,
                    window.dashboardData.sentiment_counts.Netral,
                    window.dashboardData.sentiment_counts.Negatif
                ],
                backgroundColor: ['#28a745', '#6c757d', '#dc3545']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // So that the chart is flexible
            onClick: handleSentimentChartClick,
            onHover: (event, elements) => {
                event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { 
                        precision: 0,
                        font: { size: 10 } // Lowercase for space
                    }
                },
                x: {
                    ticks: {
                        font: { size: 10 }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // Remove legend to save space
                },
                tooltip: {
                    titleFont: { size: 11 },
                    bodyFont: { size: 10 },
                    callbacks: {
                        afterLabel: () => 'Klik untuk filter'
                    }
                }
            }
        }
    });
    
    console.log('Sentiment chart initialized');
}

function initTimelineChart() {
    const ctx = document.getElementById('timelineChart').getContext('2d');
    
    const labels = window.dashboardData.timeline.map(item => item.bulan);
    const data = window.dashboardData.timeline.map(item => item.total);
    
    timelineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Feedback per Bulan',
                data: data,
                borderColor: '#007bff',
                backgroundColor: '#007bff',
                fill: false,
                tension: 0.1,
                pointBackgroundColor: '#007bff',
                pointRadius: 3,
                pointHoverRadius: 6,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // So that the chart is flexible
            onClick: handleTimelineChartClick,
            onHover: (event, elements) => {
                event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { 
                        precision: 0,
                        font: { size: 10 }
                    }
                },
                x: {
                    ticks: {
                        font: { size: 9 },
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // Remove legend to save space
                },
                tooltip: {
                    titleFont: { size: 11 },
                    bodyFont: { size: 10 },
                    callbacks: {
                        afterLabel: () => 'Klik untuk filter'
                    }
                }
            }
        }
    });
    
    console.log('Timeline chart initialized');
}

// ================ CHART CLICK HANDLERS ================
function handleSentimentChartClick(event, elements) {
    if (elements.length > 0) {
        const index = elements[0].index;
        const sentiment = sentimentChart.data.labels[index];
        
        // Toggle filter
        if (currentFilters.sentiment === sentiment) {
            currentFilters.sentiment = null;
        } else {
            currentFilters.sentiment = sentiment;
        }
        
        applyFilters();
    }
}

function handleTimelineChartClick(event, elements) {
    if (elements.length > 0) {
        const index = elements[0].index;
        const bulan = timelineChart.data.labels[index];
        
        // Toggle filter
        if (currentFilters.bulan === bulan) {
            currentFilters.bulan = null;
        } else {
            currentFilters.bulan = bulan;
        }
        
        applyFilters();
    }
}

// ================ FILTER FUNCTIONS ================
function applyFilters() {
    showLoading();
    
    // Build query parameters
    const params = new URLSearchParams();
    if (currentFilters.sentiment) {
        params.append('sentiment', currentFilters.sentiment);
    }
    if (currentFilters.bulan) {
        params.append('bulan', currentFilters.bulan);
    }
    
    // PERBAIKAN: Gunakan endpoint yang benar
    const url = params.toString() ? 
        `/api/filter?${params.toString()}` : 
        '/api/stats'; // Change to /api/stats
    
    console.log('Fetching:', url, 'with filters:', currentFilters);
    
    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Response received:', data);
            if (data.success) {
                updateDashboard(data);
                updateFilterButtons();
                console.log('Filter applied successfully:', currentFilters);
            } else {
                showError('Gagal memfilter data: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Filter error:', error);
            showError('Terjadi kesalahan saat memfilter data: ' + error.message);
        })
        .finally(() => {
            hideLoading();
        });
}

// Function clear filter individual
function clearSentimentFilter() {
    currentFilters.sentiment = null;
    applyFilters();
}

function clearMonthFilter() {
    currentFilters.bulan = null;
    applyFilters();
}

function resetAllFilters() {
    currentFilters = { sentiment: null, bulan: null };
    applyFilters();
}

// ================ UPDATE FUNCTIONS ================
function updateDashboard(data) {
    updateCards(data);
    updateTable(data.feedbacks);
    updateCharts(data);
}

function updateCards(data) {
    document.getElementById('totalCard').textContent = data.total_feedback;
    document.getElementById('positifCard').textContent = data.sentiment_counts.Positif;
    document.getElementById('netralCard').textContent = data.sentiment_counts.Netral;
    document.getElementById('negatifCard').textContent = data.sentiment_counts.Negatif;
}

function updateTable(feedbacks) {
    if (!dataTable) return;
    
    dataTable.clear();
    
    // The data has been sorted DESC from the backend, just show it
    feedbacks.forEach((feedback, index) => {
        const date = new Date(feedback.created_at);
        const formattedDate = date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        const sentimentBadge = `<span class="badge bg-${getSentimentColor(feedback.sentiment)}">${feedback.sentiment}</span>`;
        
        dataTable.row.add([
            index + 1,
            feedback.feedback,
            sentimentBadge,
            formattedDate
        ]);
    });
    
    dataTable.draw();
    console.log('Table updated with', feedbacks.length, 'rows');
}

function updateCharts(data) {
    // Update sentiment chart
    if (sentimentChart) {
        sentimentChart.data.datasets[0].data = [
            data.sentiment_counts.Positif,
            data.sentiment_counts.Netral,
            data.sentiment_counts.Negatif
        ];
        
        // Highlight filtered sentiment
        const colors = ['#28a745', '#6c757d', '#dc3545'];
        if (currentFilters.sentiment) {
            const sentimentIndex = {
                'Positif': 0,
                'Netral': 1,
                'Negatif': 2
            };
            const highlighted = colors.map((color, idx) => 
                idx === sentimentIndex[currentFilters.sentiment] ? color : color + '80'
            );
            sentimentChart.data.datasets[0].backgroundColor = highlighted;
        } else {
            sentimentChart.data.datasets[0].backgroundColor = colors;
        }
        
        sentimentChart.update();
    }
    
    // Update timeline chart
    if (timelineChart && data.timeline) {
        timelineChart.data.labels = data.timeline.map(item => item.bulan);
        timelineChart.data.datasets[0].data = data.timeline.map(item => item.total);
        
        // Highlight filtered month
        const pointColors = timelineChart.data.labels.map(label => 
            label === currentFilters.bulan ? '#dc3545' : '#007bff'
        );
        const pointRadius = timelineChart.data.labels.map(label => 
            label === currentFilters.bulan ? 8 : 4
        );
        
        timelineChart.data.datasets[0].pointBackgroundColor = pointColors;
        timelineChart.data.datasets[0].pointRadius = pointRadius;
        timelineChart.update();
    }
}

// Update button visibility
function updateFilterButtons() {
    const resetBtn = document.getElementById('resetBtn');
    const sentimentBtn = document.getElementById('clearSentimentBtn');
    const monthBtn = document.getElementById('clearMonthBtn');
    
    const hasFilters = currentFilters.sentiment || currentFilters.bulan;
    
    if (resetBtn) resetBtn.style.display = hasFilters ? 'inline-block' : 'none';
    if (sentimentBtn) sentimentBtn.style.display = currentFilters.sentiment ? 'inline-block' : 'none';
    if (monthBtn) monthBtn.style.display = currentFilters.bulan ? 'inline-block' : 'none';
}

// ================ UTILITY FUNCTIONS ================
function getSentimentColor(sentiment) {
    const colors = {
        'Positif': 'success',
        'Negatif': 'danger',
        'Netral': 'secondary'
    };
    return colors[sentiment] || 'secondary';
}

function showLoading() {
    Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
}

function hideLoading() {
    Swal.close();
}

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: message,
        confirmButtonText: 'OK'
    });
}

function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: message,
        timer: 2000,
        showConfirmButton: false
    });
}

// ================ PROFILE FUNCTIONS ================
// Load profile data whe the modal is open
$('#editProfileModal').on('show.bs.modal', async function () {
    try {
        const response = await fetch('/profile/');
        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                document.getElementById('editName').value = data.data.name || '';
                document.getElementById('editEmail').value = data.data.email || '';
            }
        }
    } catch (error) {
        console.error('Error loading profile:', error);
    }
    
    // Clear password fields
    document.getElementById('currentPassword').value = '';
    document.getElementById('newPassword').value = '';
    document.getElementById('confirmPassword').value = '';
});

function updateProfile() {
    const name = document.getElementById('editName').value;
    const email = document.getElementById('editEmail').value;
    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    // Validation
    if (!name || !email) {
        showError('Nama dan email harus diisi!');
        return;
    }
    
    // Password validation if want to change
    if (newPassword && newPassword !== confirmPassword) {
        showError('Konfirmasi password tidak sama!');
        return;
    }
    
    if (newPassword && !currentPassword) {
        showError('Password lama harus diisi untuk mengubah password!');
        return;
    }
    
    showLoading();
    
    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    if (currentPassword) formData.append('current_password', currentPassword);
    if (newPassword) formData.append('new_password', newPassword);
    
    fetch('/profile/update', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('Profil berhasil diupdate!');
            $('#editProfileModal').modal('hide');
            // Clear password fields
            document.getElementById('currentPassword').value = '';
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
        } else {
            showError(data.message || 'Gagal update profil');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Terjadi kesalahan sistem');
    })
    .finally(() => {
        hideLoading();
    });
}

// PDelete account function
function deleteAccount() {
    Swal.fire({
        title: 'Hapus Akun?',
        html: `
            <p>Apakah Anda yakin ingin menghapus akun ini?</p>
            <p class="text-danger"><strong>Tindakan ini tidak dapat dibatalkan!</strong></p>
            <div class="mt-3">
                <input type="password" id="deletePassword" class="form-control" placeholder="Masukkan password untuk konfirmasi">
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            const password = document.getElementById('deletePassword').value;
            if (!password) {
                Swal.showValidationMessage('Password harus diisi');
                return false;
            }
            return password;
        }
    }).then(async (result) => {
        if (result.isConfirmed) {
            showLoading();

            try {
                const formData = new FormData();
                formData.append('password', result.value);

                const response = await fetch('/profile/delete', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        title: 'Akun Dihapus!',
                        text: 'Akun Anda telah berhasil dihapus.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '/login';
                    });
                } else {
                    showError(data.message || 'Gagal menghapus akun');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Terjadi kesalahan sistem');
            } finally {
                hideLoading();
            }
        }
    });
}

function logout() {
    Swal.fire({
        title: 'Logout?',
        text: 'Apakah Anda yakin ingin keluar?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading();
            setTimeout(() => {
                window.location.href = '/logout';
            }, 1000);
        }
    });
}
<?php 
include 'api/koneksi.php'; 
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management - FASAA Field</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        body { background-color: #ffffff; font-family: 'Poppins', sans-serif; }
        .content-section { background: #ffffff; border: 1px solid #dee2e6; border-radius: 20px; padding: 30px; margin-top: 20px; }
        .table-custom { border-radius: 15px; overflow: hidden; background: white; border: 1px solid #ececec; }
        .img-illustrasi { max-width: 180px; height: auto; }
        footer { margin-top: 40px; text-align: center; padding: 20px; font-size: 0.85rem; color: #666; }
        
        @media print {
            .btn, .navbar, .modal, .img-illustrasi { display: none !important; }
            .content-section { border: none !important; margin: 0; padding: 0; }
            footer { display: block !important; position: fixed; bottom: 0; width: 100%; text-align: center; }
            body { background-color: white; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-success shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold"><i class="fas fa-futbol me-2"></i>FASAA FIELD</span>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm px-3">Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="content-section">
            <div class="row align-items-center mb-4">
                <div class="col-md-7">
                    <h2 class="fw-bold text-success mb-1">Riwayat Booking</h2>
                    <p class="text-muted small">Data penyewaan lapangan FASAA Field</p>
                    <button class="btn btn-success btn-sm px-4 fw-bold shadow-sm" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> Cetak Laporan
                    </button>
                </div>
                <div class="col-md-5 text-end d-none d-md-block">
                    <img src="assets/pemain.png" class="img-illustrasi">
                </div>
            </div>

            <div class="table-responsive table-custom">
                <table class="table table-hover align-middle m-0 text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Penyewa</th>
                            <th>Layanan</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($query)) {
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="fw-bold"><?php echo $row['nama_penyewa']; ?></td>
                            <td><span class="badge bg-success-subtle text-success"><?php echo $row['layanan']; ?></span></td>
                            <td><?php echo $row['nama_lapangan']; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal_main'])); ?></td>
                            <td class="text-primary fw-bold">Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm text-white" onclick='openEdit(<?php echo json_encode($row); ?>)'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="deleteBooking(<?php echo $row['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content shadow" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-success">Update Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit">
                    <div class="modal-body py-4">
                        <input type="hidden" name="id" id="editId">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nama Penyewa</label>
                            <input type="text" name="nama_penyewa" id="editNama" class="form-control rounded-pill" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tanggal Main</label>
                            <input type="date" name="tanggal_main" id="editTanggal" class="form-control rounded-pill" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <hr class="w-25 mx-auto border-secondary opacity-25">
        <p class="mb-0">@Copyright by 23552011424_SALMA SALAMAH_TIF 23 RP CNS A_UASWEB1</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const editModal = new bootstrap.Modal(document.getElementById('modalEdit'));
        function openEdit(data) {
            document.getElementById('editId').value = data.id;
            document.getElementById('editNama').value = data.nama_penyewa;
            document.getElementById('editTanggal').value = data.tanggal_main;
            editModal.show();
        }
        function deleteBooking(id) {
            if(confirm("Hapus data ini?")) {
                window.location.href = `api/delete_booking.php?id=${id}`;
            }
        }
        document.getElementById('formEdit').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('api/update_booking.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if(data.status === 'success') location.reload();
            });
        });
    </script>
</body>
</html>
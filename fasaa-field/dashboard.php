<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FASAA Field</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap');
        
        body { 
            background: linear-gradient(135deg, #f4f7f6 0%, #dcedc1 100%); 
            font-family: 'Poppins', sans-serif; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
            position: relative; 
            overflow-x: hidden; 
        }

        .ball-decor { position: absolute; z-index: 0; mix-blend-mode: multiply; opacity: 0.4; animation: float 8s infinite ease-in-out; pointer-events: none; }
        @keyframes float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-30px) rotate(10deg); } }

        .navbar-custom { background-color: #56ab2f; color: white; padding: 15px 30px; z-index: 10; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        .welcome-section { 
            background: rgba(255, 255, 255, 0.9); 
            border-radius: 25px; 
            padding: 40px; 
            margin-top: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.05); 
            backdrop-filter: blur(10px); 
            z-index: 2; 
            position: relative; 
        }

        .stat-card { background: white; border-radius: 15px; padding: 20px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.03); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }

        .table-custom { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.03); }
        .table-custom thead { background-color: #f8f9fa; color: #333; }

        .sosmed-item { display: inline-flex; align-items: center; background: white; padding: 8px 18px; border-radius: 50px; margin: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-decoration: none; color: #4a4a4a; font-size: 0.85rem; transition: 0.3s; }
        .sosmed-item:hover { color: #56ab2f; transform: scale(1.05); }

        .address-box { background: #fdfdfd; padding: 15px; border-radius: 15px; border-left: 5px solid #a8e6cf; max-width: 650px; margin: 0 auto; text-align: left; }
        
        footer { margin-top: auto; background-color: rgba(236, 236, 236, 0.8); text-align: center; padding: 15px 0; border-top: 1px solid #ddd; z-index: 10; }
    </style>
</head>
<body onload="checkLogin()">

    <img src="assets/bola.png" class="ball-decor" style="width: 150px; top: 10%; left: -30px;">
    <img src="assets/bola.png" class="ball-decor" style="width: 220px; bottom: 10%; right: -50px;">
    <img src="assets/bola.png" class="ball-decor" style="width: 100px; top: 20%; right: 10%;">
    <img src="assets/bola.png" class="ball-decor" style="width: 80px; bottom: 20%; left: 5%;">
    <img src="assets/bola.png" class="ball-decor" style="width: 120px; top: 50%; left: 10%;">
    <img src="assets/bola.png" class="ball-decor" style="width: 130px; top: 5%; right: 30%;">
    <img src="assets/bola.png" class="ball-decor" style="width: 70px; bottom: 40%; right: 15%;">
    <img src="assets/bola.png" class="ball-decor" style="width: 90px; top: 60%; right: 5%;">

    <nav class="navbar-custom d-flex justify-content-between align-items-center">
        <h4 class="m-0 fw-bold"><i class="fas fa-futbol me-2"></i>FASAA FIELD</h4>
        <div>
            <a href="booking_list.php" class="btn btn-outline-light btn-sm me-2 px-3" style="border-radius: 10px;">
                <i class="fas fa-list me-1"></i> Riwayat Booking
            </a>
            <button class="btn btn-danger btn-sm px-4 fw-bold shadow-sm" onclick="logout()" style="border-radius: 10px;">LOGOUT</button>
        </div>
    </nav>

    <div class="container text-center mb-5">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="welcome-section">
                    <h1 id="welcomeText" class="fw-bold mb-0">Halo, Admin!</h1>
                    <p class="text-muted small">Panel Pengelolaan Lapangan FASAA Field</p>
                    <hr style="width: 8%; margin: 15px auto; border-top: 4px solid #56ab2f; border-radius: 10px;">

                    <div class="row mb-4 mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="stat-card">
                                <small class="text-muted d-block text-start text-uppercase fw-bold" style="font-size: 0.7rem;">Total Booking</small>
                                <h3 class="fw-bold text-success text-start mb-0" id="statTotal">0</h3>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="stat-card">
                                <small class="text-muted d-block text-start text-uppercase fw-bold" style="font-size: 0.7rem;">Total Pendapatan</small>
                                <h3 class="fw-bold text-primary text-start mb-0" id="statIncome">Rp 0</h3>
                            </div>
                        </div>
                    </div>

                    <h6 class="text-start mb-3 fw-bold"><i class="fas fa-star text-warning me-2"></i> Paket Sewa Lapangan</h6>
                    
                    <div class="table-responsive table-custom">
                        <table class="table table-hover m-0 align-middle">
                            <thead>
                                <tr class="small text-muted text-uppercase">
                                    <th class="text-start ps-4">Layanan</th>
                                    <th class="text-muted">Keterangan</th>
                                    <th>Bonus</th>
                                    <th>Harga /Jam</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabelLayanan"></tbody>
                        </table>
                    </div>

                    <div class="mt-4 mb-3">
                        <a href="#" class="sosmed-item"><i class="fab fa-instagram text-danger me-2"></i> @fasaafield</a>
                        <a href="#" class="sosmed-item"><i class="fab fa-whatsapp text-success me-2"></i> 0812-3456-7890</a>
                        <a href="#" class="sosmed-item"><i class="fab fa-tiktok text-dark me-2"></i> fasaafield</a>
                    </div>

                    <div class="address-box shadow-sm">
                        <small class="fw-bold text-success text-uppercase" style="font-size: 0.7rem;">Lokasi:</small>
                        <p class="mb-0 small text-muted">Jl. Raya Futsal No. 123, Bandung, Jawa Barat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalBooking" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Konfirmasi Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formBooking">
                    <div class="modal-body text-start pt-0">
                        <input type="hidden" id="bookHarga" name="total_harga">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Layanan</label>
                            <input type="text" id="bookLayanan" name="layanan" class="form-control" readonly style="background:#f8f9fa;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Penyewa</label>
                            <input type="text" name="nama_penyewa" class="form-control" placeholder="Nama Pemesan" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pilih Lapangan</label>
                            <select name="nomor_lapangan" class="form-select" required>
                                <option value="1">Lapangan 1 (Sintetis)</option>
                                <option value="2">Lapangan 2 (Sintetis)</option>
                                <option value="3">Lapangan 3 (Matras)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tanggal Main</label>
                            <input type="date" name="tanggal_main" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-success w-100 fw-bold py-2" style="border-radius:12px;">SIMPAN BOOKING</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <small>@Copyright by 23552011424_SALMA SALAMAH_TIF 23 RP CNS A_UASWEB1</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const myModal = new bootstrap.Modal(document.getElementById('modalBooking'));

        function loadStats() {
            fetch('api/dashboard_stats.php')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('statTotal').innerText = data.total_booking;
                    document.getElementById('statIncome').innerText = "Rp " + parseInt(data.total_pendapatan).toLocaleString('id-ID');
                });
        }

        function loadLayanan() {
            fetch('api/get_layanan.php')
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    data.forEach(item => {
                        html += `
                        <tr>
                            <td class="text-start ps-4"><b>${item.nama_layanan}</b></td>
                            <td class="text-muted small">${item.keterangan}</td>
                            <td class="text-info small fw-bold">${item.bonus || '-'}</td>
                            <td class="fw-bold text-success">Rp ${parseInt(item.harga).toLocaleString('id-ID')}</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-success px-3 fw-bold shadow-sm" style="border-radius:20px;" onclick="openBooking('${item.nama_layanan}', ${item.harga})">Pesan</button>
                            </td>
                        </tr>`;
                    });
                    document.getElementById('tabelLayanan').innerHTML = html;
                });
        }

        function openBooking(layanan, harga) {
            document.getElementById('bookLayanan').value = layanan;
            document.getElementById('bookHarga').value = harga;
            myModal.show();
        }

        document.getElementById('formBooking').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('api/create_booking.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if(data.status === 'success') {
                        myModal.hide();
                        this.reset();
                        loadStats();
                    }
                });
        });

        function checkLogin() {
            let user = document.cookie.split('; ').find(row => row.startsWith('session_user='));
            if (!user) {
                window.location.href = "index.html";
            } else { 
                let username = user.split('=')[1];
                document.getElementById('welcomeText').innerText = "Halo, " + decodeURIComponent(username) + "!";
                loadLayanan(); 
                loadStats();
            }
        }

        function logout() {
            document.cookie = "session_user=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            window.location.href = "index.html";
        }
    </script>
</body>
</html>
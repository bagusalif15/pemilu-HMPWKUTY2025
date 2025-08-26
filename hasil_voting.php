<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Voting</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h2>Hasil Pemilihan Calon Ketua</h2>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        // Konfigurasi database SQLite menggunakan PDO
                        $db_file = 'pemilihan.db';
                        $db_path = __DIR__ . '/' . $db_file;
                        
                        try {
                            // Buat koneksi ke database SQLite menggunakan PDO
                            $db = new PDO('sqlite:' . $db_path);
                            // Set mode error PDO ke exception
                            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                            
                            // Query untuk mendapatkan jumlah suara per pasangan calon
                            $sql = "SELECT pilihan, COUNT(*) as jumlah FROM pemilih GROUP BY pilihan ORDER BY pilihan";
                            $stmt = $db->prepare($sql);
                            $stmt->execute();
                            
                            // Inisialisasi array untuk data chart
                            $labels = [];
                            $data = [];
                            $backgroundColor = ['#FF6384', '#36A2EB', '#FFCE56'];
                            $hoverBackgroundColor = ['#FF4D6D', '#2693DA', '#FFB420'];
                            
                            // Nama pasangan calon
                            $paslon_names = [
                                1 => "Vittorio Paskalis Aryanto & Vishnu Brana Lumintu",
                                2 => "Zahra Salsabila & Devano Danindra",
                                3 => "Rifky Cahya Wardna & Eva Siatono"
                            ];
                            
                            // Ambil data dari hasil query
                            $total_suara = 0;
                            $hasil_voting = [];
                            
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $pilihan = $row['pilihan'];
                                $jumlah = $row['jumlah'];
                                $total_suara += $jumlah;
                                
                                $hasil_voting[$pilihan] = $jumlah;
                            }
                            
                            // Pastikan semua paslon memiliki data, meskipun belum ada yang memilih
                            for ($i = 1; $i <= 3; $i++) {
                                $labels[] = $paslon_names[$i];
                                $data[] = isset($hasil_voting[$i]) ? $hasil_voting[$i] : 0;
                            }
                            
                            // Query untuk mendapatkan jumlah suara per angkatan
                            $sql_angkatan = "SELECT angkatan, COUNT(*) as jumlah FROM pemilih GROUP BY angkatan ORDER BY angkatan";
                            $stmt_angkatan = $db->prepare($sql_angkatan);
                            $stmt_angkatan->execute();
                            
                            $angkatan_labels = [];
                            $angkatan_data = [];
                            $angkatan_colors = ['#4BC0C0', '#9966FF', '#FF9F40'];
                            
                            while ($row = $stmt_angkatan->fetch(PDO::FETCH_ASSOC)) {
                                $angkatan_labels[] = 'Angkatan ' . $row['angkatan'];
                                $angkatan_data[] = $row['jumlah'];
                            }
                            
                        } catch (PDOException $e) {
                            die("Error koneksi database: " . $e->getMessage());
                        }
                        ?>
                        
                        <div class="row mb-4">
                            <div class="col-md-12 text-center">
                                <h4>Total Suara: <?php echo $total_suara; ?></h4>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header text-center">
                                        <h5>Perolehan Suara Per Pasangan Calon</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="pieChart"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header text-center">
                                        <h5>Partisipasi Per Angkatan</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="angkatanChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Pasangan Calon</th>
                                                <th>Jumlah Suara</th>
                                                <th>Persentase</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php for ($i = 0; $i < count($labels); $i++): ?>
                                            <tr>
                                                <td><?php echo $labels[$i]; ?></td>
                                                <td><?php echo $data[$i]; ?></td>
                                                <td>
                                                    <?php 
                                                    if ($total_suara > 0) {
                                                        echo number_format(($data[$i] / $total_suara) * 100, 2) . '%';
                                                    } else {
                                                        echo '0%';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php endfor; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <!-- 
                            Untuk mengunduh hasil voting dalam format Excel, gunakan inspect element 
                            pada browser dan cari elemen dengan id="hidden-download-link"
                            -->
                            <a href="download_excel.php" style="display: none;" id="hidden-download-link">Download Excel</a>
                            <a href="form_pemilihan.php" class="btn btn-primary">Kembali ke Form Pemilihan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Data untuk chart
        const pieData = {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                data: <?php echo json_encode($data); ?>,
                backgroundColor: <?php echo json_encode($backgroundColor); ?>,
                hoverBackgroundColor: <?php echo json_encode($hoverBackgroundColor); ?>
            }]
        };
        
        const angkatanData = {
            labels: <?php echo json_encode($angkatan_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($angkatan_data); ?>,
                backgroundColor: <?php echo json_encode($angkatan_colors); ?>,
                hoverBackgroundColor: <?php echo json_encode($angkatan_colors); ?>
            }]
        };
        
        // Konfigurasi chart
        const pieConfig = {
            type: 'pie',
            data: pieData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                                const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                return `${label}: ${value} suara (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        };
        
        const angkatanConfig = {
            type: 'pie',
            data: angkatanData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                                const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                return `${label}: ${value} pemilih (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        };
        
        // Inisialisasi chart
        window.onload = function() {
            const pieCtx = document.getElementById('pieChart').getContext('2d');
            new Chart(pieCtx, pieConfig);
            
            const angkatanCtx = document.getElementById('angkatanChart').getContext('2d');
            new Chart(angkatanCtx, angkatanConfig);
        };
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemilihan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .candidate-card {
            transition: transform 0.3s;
            cursor: pointer;
            height: 100%;
        }
        .candidate-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .candidate-img {
            height: 200px;
            object-fit: cover;
        }
        .selected {
            border: 3px solid #0d6efd;
            box-shadow: 0 0 15px rgba(13, 110, 253, 0.5);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h2>Form Pemilihan Calon Ketua</h2>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        // Inisialisasi session
                        session_start();
                        
                        // Konfigurasi database SQLite menggunakan PDO
                        $db_file = 'pemilihan.db';
                        $db_path = __DIR__ . '/' . $db_file;
                        
                        try {
                            // Buat koneksi ke database SQLite menggunakan PDO
                            $db = new PDO('sqlite:' . $db_path);
                            // Set mode error PDO ke exception
                            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                            
                            // Buat tabel pemilih jika belum ada
                            $sql = "CREATE TABLE IF NOT EXISTS pemilih (
                                id INTEGER PRIMARY KEY AUTOINCREMENT,
                                nama TEXT NOT NULL,
                                npm TEXT NOT NULL UNIQUE,
                                angkatan TEXT NOT NULL,
                                pilihan INTEGER NOT NULL,
                                waktu_pilih DATETIME DEFAULT CURRENT_TIMESTAMP
                            )";
                            
                            $db->exec($sql);
                        } catch (PDOException $e) {
                            die("Error koneksi database: " . $e->getMessage());
                        }
                        
                        // Inisialisasi variabel
                        $nama = $npm = $angkatan = $pilihan = "";
                        $namaErr = $npmErr = $angkatanErr = $pilihanErr = "";
                        $success = $error = "";
                        
                        // Cek apakah form sudah disubmit
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            // Validasi nama
                            if (empty($_POST["nama"])) {
                                $namaErr = "Nama harus diisi";
                            } else {
                                $nama = test_input($_POST["nama"]);
                            }
                            
                            // Validasi NPM
                            if (empty($_POST["npm"])) {
                                $npmErr = "NPM harus diisi";
                            } else {
                                $npm = test_input($_POST["npm"]);
                                
                                // Cek apakah NPM sudah pernah memilih
                                $sql = "SELECT * FROM pemilih WHERE npm = :npm";
                                $stmt = $db->prepare($sql);
                                $stmt->bindParam(':npm', $npm, PDO::PARAM_STR);
                                $stmt->execute();
                                
                                if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $npmErr = "NPM ini sudah digunakan untuk memilih";
                                }
                            }
                            
                            // Validasi angkatan
                            if (empty($_POST["angkatan"])) {
                                $angkatanErr = "Angkatan harus dipilih";
                            } else {
                                $angkatan = test_input($_POST["angkatan"]);
                            }
                            
                            // Validasi pilihan
                            if (empty($_POST["pilihan"])) {
                                $pilihanErr = "Anda harus memilih salah satu pasangan calon";
                            } else {
                                $pilihan = test_input($_POST["pilihan"]);
                            }
                            
                            // Jika tidak ada error, simpan data ke database
                            if (empty($namaErr) && empty($npmErr) && empty($angkatanErr) && empty($pilihanErr)) {
                                try {
                                    $sql = "INSERT INTO pemilih (nama, npm, angkatan, pilihan)
                                            VALUES (:nama, :npm, :angkatan, :pilihan)";
                                    
                                    $stmt = $db->prepare($sql);
                                    $stmt->bindParam(':nama', $nama, PDO::PARAM_STR);
                                    $stmt->bindParam(':npm', $npm, PDO::PARAM_STR);
                                    $stmt->bindParam(':angkatan', $angkatan, PDO::PARAM_STR);
                                    $stmt->bindParam(':pilihan', $pilihan, PDO::PARAM_INT);
                                    
                                    if ($stmt->execute()) {
                                        $success = "Terima kasih! Pilihan Anda telah berhasil disimpan.";
                                        // Reset form
                                        $nama = $npm = $angkatan = $pilihan = "";
                                    } else {
                                        $error = "Error: Gagal menyimpan data ke database.";
                                    }
                                } catch (PDOException $e) {
                                    $error = "Error: " . $e->getMessage();
                                }
                            }
                        }
                        
                        // Fungsi untuk membersihkan input
                        function test_input($data) {
                            $data = trim($data);
                            $data = stripslashes($data);
                            $data = htmlspecialchars($data);
                            return $data;
                        }
                        ?>
                        
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Pemilih</label>
                                <input type="text" class="form-control <?php echo (!empty($namaErr)) ? 'is-invalid' : ''; ?>" id="nama" name="nama" value="<?php echo $nama; ?>">
                                <div class="invalid-feedback"><?php echo $namaErr; ?></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="npm" class="form-label">NPM (Nomor Pokok Mahasiswa)</label>
                                <input type="text" class="form-control <?php echo (!empty($npmErr)) ? 'is-invalid' : ''; ?>" id="npm" name="npm" value="<?php echo $npm; ?>">
                                <div class="invalid-feedback"><?php echo $npmErr; ?></div>
                                <small class="text-muted">NPM yang sudah digunakan untuk memilih tidak dapat digunakan kembali.</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="angkatan" class="form-label">Angkatan</label>
                                <select class="form-select <?php echo (!empty($angkatanErr)) ? 'is-invalid' : ''; ?>" id="angkatan" name="angkatan">
                                    <option value="" <?php echo ($angkatan == "") ? 'selected' : ''; ?>>Pilih Angkatan</option>
                                    <option value="2022" <?php echo ($angkatan == "2022") ? 'selected' : ''; ?>>2022</option>
                                    <option value="2023" <?php echo ($angkatan == "2023") ? 'selected' : ''; ?>>2023</option>
                                    <option value="2024" <?php echo ($angkatan == "2024") ? 'selected' : ''; ?>>2024</option>
                                </select>
                                <div class="invalid-feedback"><?php echo $angkatanErr; ?></div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Pilih Pasangan Calon</label>
                                <?php if (!empty($pilihanErr)): ?>
                                    <div class="text-danger mb-2"><?php echo $pilihanErr; ?></div>
                                <?php endif; ?>
                                
                                <div class="row g-3">
                                    <!-- Paslon 1 -->
                                    <div class="col-md-4">
                                        <div class="card candidate-card h-100 <?php echo ($pilihan == "1") ? 'selected' : ''; ?>">
                                            <img src="images/paslon1.jpg" class="card-img-top candidate-img" alt="Paslon 1">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Paslon 1</h5>
                                                <p class="card-text">Vittorio Paskalis Aryanto & Vishnu Brana Lumintu</p>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="pilihan" id="paslon1" value="1" <?php echo ($pilihan == "1") ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="paslon1">Pilih Paslon 1</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Paslon 2 -->
                                    <div class="col-md-4">
                                        <div class="card candidate-card h-100 <?php echo ($pilihan == "2") ? 'selected' : ''; ?>">
                                            <img src="images/paslon2.jpg" class="card-img-top candidate-img" alt="Paslon 2">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Paslon 2</h5>
                                                <p class="card-text">Zahra Salsabila & Devano Danindra</p>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="pilihan" id="paslon2" value="2" <?php echo ($pilihan == "2") ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="paslon2">Pilih Paslon 2</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Paslon 3 -->
                                    <div class="col-md-4">
                                        <div class="card candidate-card h-100 <?php echo ($pilihan == "3") ? 'selected' : ''; ?>">
                                            <img src="images/paslon3.jpg" class="card-img-top candidate-img" alt="Paslon 3">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Paslon 3</h5>
                                                <p class="card-text">Rifky Cahya Wardna & Eva Siatono</p>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="pilihan" id="paslon3" value="3" <?php echo ($pilihan == "3") ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="paslon3">Pilih Paslon 3</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg mb-3">Kirim Pilihan</button>
                                <a href="hasil_voting.php" class="btn btn-info btn-lg">Lihat Hasil Voting</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk mengubah tampilan kartu saat radio button dipilih
        document.querySelectorAll('input[name="pilihan"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                // Hapus kelas selected dari semua kartu
                document.querySelectorAll('.candidate-card').forEach(function(card) {
                    card.classList.remove('selected');
                });
                
                // Tambahkan kelas selected ke kartu yang dipilih
                if (this.checked) {
                    this.closest('.candidate-card').classList.add('selected');
                }
            });
        });
        
        // Tambahkan event listener untuk kartu
        document.querySelectorAll('.candidate-card').forEach(function(card) {
            card.addEventListener('click', function() {
                // Temukan radio button di dalam kartu ini dan pilih
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                
                // Trigger event change untuk memperbarui tampilan
                const event = new Event('change');
                radio.dispatchEvent(event);
            });
        });
    </script>
</body>
</html>
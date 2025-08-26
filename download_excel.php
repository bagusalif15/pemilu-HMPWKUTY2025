<?php
// Set header untuk download file Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="hasil_voting.xls"');
header('Cache-Control: max-age=0');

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
    
    // Query untuk mendapatkan jumlah suara per angkatan
    $sql_angkatan = "SELECT angkatan, COUNT(*) as jumlah FROM pemilih GROUP BY angkatan ORDER BY angkatan";
    $stmt_angkatan = $db->prepare($sql_angkatan);
    $stmt_angkatan->execute();
    
    $hasil_angkatan = [];
    while ($row = $stmt_angkatan->fetch(PDO::FETCH_ASSOC)) {
        $hasil_angkatan[$row['angkatan']] = $row['jumlah'];
    }
    
    // Query untuk mendapatkan semua data pemilih
    $sql_pemilih = "SELECT nama, npm, angkatan, pilihan, waktu_pilih FROM pemilih ORDER BY waktu_pilih DESC";
    $stmt_pemilih = $db->prepare($sql_pemilih);
    $stmt_pemilih->execute();
    $data_pemilih = $stmt_pemilih->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Error koneksi database: " . $e->getMessage());
}

// Mulai output Excel
?>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <!--[if gte mso 9]>
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Hasil Voting</x:Name>
                    <x:WorksheetOptions>
                        <x:DisplayGridlines/>
                    </x:WorksheetOptions>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    <![endif]-->
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        h1, h2, h3 {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <h1>Hasil Pemilihan Calon Ketua</h1>
    <p>Tanggal Download: <?php echo date('d-m-Y H:i:s'); ?></p>
    <p>Total Suara: <?php echo $total_suara; ?></p>
    
    <h2>Perolehan Suara Per Pasangan Calon</h2>
    <table>
        <tr>
            <th>Pasangan Calon</th>
            <th>Jumlah Suara</th>
            <th>Persentase</th>
        </tr>
        <?php for ($i = 1; $i <= 3; $i++): ?>
        <tr>
            <td><?php echo $paslon_names[$i]; ?></td>
            <td><?php echo isset($hasil_voting[$i]) ? $hasil_voting[$i] : 0; ?></td>
            <td>
                <?php 
                if ($total_suara > 0) {
                    $jumlah = isset($hasil_voting[$i]) ? $hasil_voting[$i] : 0;
                    echo number_format(($jumlah / $total_suara) * 100, 2) . '%';
                } else {
                    echo '0%';
                }
                ?>
            </td>
        </tr>
        <?php endfor; ?>
    </table>
    
    <h2>Partisipasi Per Angkatan</h2>
    <table>
        <tr>
            <th>Angkatan</th>
            <th>Jumlah Pemilih</th>
            <th>Persentase</th>
        </tr>
        <?php foreach ($hasil_angkatan as $angkatan => $jumlah): ?>
        <tr>
            <td>Angkatan <?php echo $angkatan; ?></td>
            <td><?php echo $jumlah; ?></td>
            <td>
                <?php 
                if ($total_suara > 0) {
                    echo number_format(($jumlah / $total_suara) * 100, 2) . '%';
                } else {
                    echo '0%';
                }
                ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <h2>Data Lengkap Pemilih</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Angkatan</th>
            <th>Pilihan</th>
            <th>Waktu Memilih</th>
        </tr>
        <?php $no = 1; foreach ($data_pemilih as $pemilih): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $pemilih['nama']; ?></td>
            <td><?php echo $pemilih['npm']; ?></td>
            <td><?php echo $pemilih['angkatan']; ?></td>
            <td><?php echo $paslon_names[$pemilih['pilihan']]; ?></td>
            <td><?php echo $pemilih['waktu_pilih']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
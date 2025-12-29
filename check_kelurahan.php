<?php
// Script untuk mengecek jumlah kelurahan di database
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$db = 'ban';
$user = 'root';
$pass = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Pengecekan Jumlah Kelurahan</h2>";
    echo "<hr>";
    
    // 1. Total kelurahan di tabel alternatif
    echo "<h3>1. Total Kelurahan di Tabel 'alternatif':</h3>";
    $stmt = $conn->query("SELECT COUNT(*) as total FROM alternatif");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total: <strong>" . $result['total'] . "</strong> kelurahan<br><br>";
    
    // 2. Total DISTINCT alternatif_id di tabel alternatif
    echo "<h3>2. Total DISTINCT alternatif_id di Tabel 'alternatif':</h3>";
    $stmt = $conn->query("SELECT COUNT(DISTINCT alternatif_id) as total FROM alternatif");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total: <strong>" . $result['total'] . "</strong> kelurahan<br><br>";
    
    // 3. Query seperti di Dashboard.php
    echo "<h3>3. Query Dashboard (seperti di Dashboard.php):</h3>";
    $stmt = $conn->query("
        SELECT 
            COUNT(DISTINCT a.alternatif_id) as total_kelurahan,
            SUM(CASE WHEN p.predikat = 'Sangat Rawan' THEN 1 ELSE 0 END) as sangat_rawan_total,
            SUM(CASE WHEN p.predikat = 'Rawan' THEN 1 ELSE 0 END) as rawan_total,
            SUM(CASE WHEN p.predikat = 'Tidak Rawan' THEN 1 ELSE 0 END) as tidak_rawan_total
        FROM alternatif a
        LEFT JOIN predikat p ON a.alternatif_id = p.alternatif_id
        WHERE p.tahun = (SELECT MAX(tahun) FROM predikat)
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total Kelurahan: <strong>" . $result['total_kelurahan'] . "</strong><br>";
    echo "Sangat Rawan: <strong>" . $result['sangat_rawan_total'] . "</strong><br>";
    echo "Rawan: <strong>" . $result['rawan_total'] . "</strong><br>";
    echo "Tidak Rawan: <strong>" . $result['tidak_rawan_total'] . "</strong><br><br>";
    
    // 4. Tahun terbaru
    echo "<h3>4. Tahun Terbaru di Tabel 'predikat':</h3>";
    $stmt = $conn->query("SELECT MAX(tahun) as tahun_terbaru FROM predikat");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Tahun: <strong>" . $result['tahun_terbaru'] . "</strong><br><br>";
    
    // 5. List semua kelurahan
    echo "<h3>5. Daftar Semua Kelurahan:</h3>";
    $stmt = $conn->query("
        SELECT 
            a.alternatif_id, 
            a.alternatif_nama,
            a.alternatif_kode
        FROM alternatif a
        ORDER BY a.alternatif_id
    ");
    $kelurahan = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>No</th><th>ID</th><th>Kode</th><th>Nama Kelurahan</th></tr>";
    $no = 1;
    foreach ($kelurahan as $kel) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . $kel['alternatif_id'] . "</td>";
        echo "<td>" . $kel['alternatif_kode'] . "</td>";
        echo "<td>" . $kel['alternatif_nama'] . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";
    
    // 6. Cek duplikasi
    echo "<h3>6. Cek Duplikasi Nama Kelurahan:</h3>";
    $stmt = $conn->query("
        SELECT 
            alternatif_nama, 
            COUNT(*) as jumlah
        FROM alternatif
        GROUP BY alternatif_nama
        HAVING COUNT(*) > 1
    ");
    $duplicates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($duplicates) > 0) {
        echo "<strong style='color: red;'>DITEMUKAN DUPLIKASI:</strong><br>";
        foreach ($duplicates as $dup) {
            echo "- " . $dup['alternatif_nama'] . " (muncul " . $dup['jumlah'] . " kali)<br>";
        }
    } else {
        echo "<strong style='color: green;'>Tidak ada duplikasi nama kelurahan</strong><br>";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

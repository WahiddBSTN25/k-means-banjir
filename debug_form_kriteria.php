<!DOCTYPE html>
<html>
<head>
    <title>Debug Form Kriteria</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #1a202c; color: #fff; }
        .debug-box { background: #2d3748; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .debug-box h3 { color: #63b3ed; margin-top: 0; }
        .debug-box pre { background: #1a202c; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .warning { background: #742a2a; border-left: 4px solid #fc8181; padding: 15px; margin: 15px 0; border-radius: 4px; }
        .success { background: #22543d; border-left: 4px solid #68d391; padding: 15px; margin: 15px 0; border-radius: 4px; }
        .info { background: #2c5282; border-left: 4px solid #63b3ed; padding: 15px; margin: 15px 0; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        table th { background: #2d3748; padding: 12px; text-align: left; border-bottom: 2px solid #4a5568; }
        table td { padding: 10px; border-bottom: 1px solid #4a5568; }
        table tr:hover { background: #2d3748; }
        .empty-value { color: #fc8181; font-weight: bold; }
        .has-value { color: #68d391; font-weight: bold; }
    </style>
</head>
<body>
    <h1>🔍 Debug Form Input Kriteria Banjir</h1>
    <p>Script ini akan mengecek data yang dikirim dari form dan membantu menemukan kenapa data jadi 0</p>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo '<div class="debug-box">';
    echo '<h3>📋 Data POST yang Diterima:</h3>';
    echo '<pre>';
    print_r($_POST);
    echo '</pre>';
    echo '</div>';

    echo '<div class="debug-box">';
    echo '<h3>📊 Analisis Per Field:</h3>';
    echo '<table>';
    echo '<tr><th>Field Name</th><th>Value</th><th>Type</th><th>Is Empty?</th><th>Status</th></tr>';
    
    foreach ($_POST as $key => $value) {
        $isEmpty = empty($value) && $value !== '0';
        $valueDisplay = $isEmpty ? '<span class="empty-value">(KOSONG)</span>' : '<span class="has-value">' . htmlspecialchars($value) . '</span>';
        $statusClass = $isEmpty ? 'empty-value' : 'has-value';
        $statusText = $isEmpty ? '❌ BERMASALAH - Akan jadi 0 di database!' : '✅ OK';
        
        echo '<tr>';
        echo '<td><strong>' . htmlspecialchars($key) . '</strong></td>';
        echo '<td>' . $valueDisplay . '</td>';
        echo '<td>' . gettype($value) . '</td>';
        echo '<td>' . ($isEmpty ? 'Yes' : 'No') . '</td>';
        echo '<td class="' . $statusClass . '">' . $statusText . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    echo '</div>';

    // Cek field yang seharusnya ada
    $expectedFields = ['alternatif_id', 'banyak_kejadian_banjir', 'korban_jiwa_banjir', 'jumlah_bangunan_di_bantaran_sungai', 'tahun'];
    $missingFields = [];
    $emptyFields = [];
    
    foreach ($expectedFields as $field) {
        if (!isset($_POST[$field])) {
            $missingFields[] = $field;
        } elseif (empty($_POST[$field]) && $_POST[$field] !== '0') {
            $emptyFields[] = $field;
        }
    }

    if (!empty($missingFields)) {
        echo '<div class="warning">';
        echo '<strong>⚠️ Field yang HILANG (tidak dikirim dari form):</strong><br>';
        foreach ($missingFields as $field) {
            echo '- ' . $field . '<br>';
        }
        echo '</div>';
    }

    if (!empty($emptyFields)) {
        echo '<div class="warning">';
        echo '<strong>⚠️ Field yang KOSONG (akan jadi 0 di database):</strong><br>';
        foreach ($emptyFields as $field) {
            echo '- ' . $field . '<br>';
        }
        echo '<br><strong>SOLUSI:</strong> Pastikan user mengisi semua field sebelum submit, atau tambahkan validasi di form.';
        echo '</div>';
    }

    if (empty($missingFields) && empty($emptyFields)) {
        echo '<div class="success">';
        echo '<strong>✅ Semua field terkirim dengan baik dan tidak ada yang kosong!</strong>';
        echo '</div>';
    }

    // Simulasi data yang akan disimpan
    echo '<div class="debug-box">';
    echo '<h3>💾 Simulasi Data yang Akan Disimpan ke Database:</h3>';
    echo '<pre>';
    $dataToSave = [
        'alternatif_id' => isset($_POST['alternatif_id']) ? $_POST['alternatif_id'] : 'NULL',
        'banyak_kejadian_banjir' => isset($_POST['banyak_kejadian_banjir']) ? (int)$_POST['banyak_kejadian_banjir'] : 0,
        'korban_jiwa_banjir' => isset($_POST['korban_jiwa_banjir']) ? (int)$_POST['korban_jiwa_banjir'] : 0,
        'jumlah_bangunan_di_bantaran_sungai' => isset($_POST['jumlah_bangunan_di_bantaran_sungai']) ? (int)$_POST['jumlah_bangunan_di_bantaran_sungai'] : 0,
        'tahun' => isset($_POST['tahun']) ? (int)$_POST['tahun'] : 0,
    ];
    print_r($dataToSave);
    echo '</pre>';
    
    $hasZeros = false;
    foreach ($dataToSave as $key => $val) {
        if ($key !== 'alternatif_id' && $val === 0) {
            $hasZeros = true;
            break;
        }
    }
    
    if ($hasZeros) {
        echo '<div class="warning">';
        echo '<strong>⚠️ ADA FIELD YANG AKAN TERSIMPAN SEBAGAI 0!</strong><br>';
        echo 'Ini masalahnya! Field kosong dari form akan jadi 0 ketika di-cast ke integer.';
        echo '</div>';
    }
    echo '</div>';

} else {
    // Tampilkan form test
    ?>
    <div class="info">
        <strong>ℹ️ Instruksi:</strong><br>
        1. Isi form di bawah ini seperti biasa<br>
        2. Coba submit dengan beberapa field kosong<br>
        3. Lihat hasil debug untuk menemukan masalahnya
    </div>

    <div class="debug-box">
        <h3>📝 Form Test</h3>
        <form method="POST" action="">
            <div style="margin: 15px 0;">
                <label><strong>Alternatif ID:</strong></label><br>
                <input type="number" name="alternatif_id" value="20211" style="padding: 8px; width: 200px; margin-top: 5px;">
            </div>

            <div style="margin: 15px 0;">
                <label><strong>Banyak Kejadian Banjir:</strong></label><br>
                <input type="number" name="banyak_kejadian_banjir" style="padding: 8px; width: 200px; margin-top: 5px;">
            </div>

            <div style="margin: 15px 0;">
                <label><strong>Korban Jiwa Banjir:</strong></label><br>
                <input type="number" name="korban_jiwa_banjir" style="padding: 8px; width: 200px; margin-top: 5px;">
            </div>

            <div style="margin: 15px 0;">
                <label><strong>Jumlah Bangunan di Bantaran Sungai:</strong></label><br>
                <input type="number" name="jumlah_bangunan_di_bantaran_sungai" style="padding: 8px; width: 200px; margin-top: 5px;">
            </div>

            <div style="margin: 15px 0;">
                <label><strong>Tahun:</strong></label><br>
                <input type="number" name="tahun" value="2024" style="padding: 8px; width: 200px; margin-top: 5px;">
            </div>

            <button type="submit" style="padding: 10px 20px; background: #4299e1; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">
                🔍 Test Submit
            </button>
        </form>
    </div>
    <?php
}
?>

<div style="margin-top: 30px; padding: 20px; background: #2d3748; border-radius: 8px;">
    <h3>🛠️ Kemungkinan Penyebab & Solusi:</h3>
    <ol>
        <li><strong>User tidak mengisi field</strong> → Input number kosong akan jadi 0 di database</li>
        <li><strong>Required validation tidak berfungsi</strong> → Browser bypass atau JavaScript error</li>
        <li><strong>Default value tidak diset</strong> → Seharusnya ada value="0" atau min="0"</li>
        <li><strong>JavaScript mengintervensi</strong> → Ada script yang mengubah value sebelum submit</li>
    </ol>
</div>

</body>
</html>

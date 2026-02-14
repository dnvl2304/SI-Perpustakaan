<!-- Quick Test dan Verification Script -->
<!-- Untuk test apakah perbaikan sudah berfungsi dengan baik -->

<!DOCTYPE html>
<html>
<head>
    <title>Test Perbaikan Kelola Data</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .test { margin: 20px 0; padding: 15px; border: 1px solid #ccc; }
        .pass { background: #d4edda; border-color: #28a745; }
        .fail { background: #f8d7da; border-color: #dc3545; }
        .info { background: #d1ecf1; border-color: #17a2b8; }
        h2 { color: #333; }
    </style>
</head>
<body>

<?php
session_start();
if (!isset($_SESSION["ses_username"])) {
    header("Location: login.php");
    exit;
}

include "inc/koneksi.php";

echo "<h1>🔍 Quick Test - Perbaikan Kelola Data</h1>";
echo "<p>Waktu Test: " . date('Y-m-d H:i:s') . "</p>";

// Test 1: Database Connection
echo "<div class='test info'>";
echo "<h2>Test 1: Database Connection</h2>";
if ($koneksi->connect_error) {
    echo "<p class='fail'>❌ GAGAL: " . $koneksi->connect_error . "</p>";
} else {
    echo "<p class='pass'>✓ BERHASIL: Koneksi database OK</p>";
}
echo "</div>";

// Test 2: Check tb_buku structure
echo "<div class='test info'>";
echo "<h2>Test 2: Struktur tb_buku</h2>";
$required_fields = ['id_buku', 'judul_buku', 'pengarang', 'penerbit', 'th_terbit', 'stok', 'cover'];
$result = $koneksi->query("DESCRIBE tb_buku");
$existing_fields = [];
while ($row = $result->fetch_assoc()) {
    $existing_fields[] = $row['Field'];
}

$all_pass = true;
foreach ($required_fields as $field) {
    if (in_array($field, $existing_fields)) {
        echo "<p class='pass'>✓ Field '$field' exist</p>";
    } else {
        echo "<p class='fail'>❌ Field '$field' TIDAK EXIST</p>";
        $all_pass = false;
    }
}

if (!$all_pass) {
    echo "<p><strong>⚠️ SOLUSI:</strong> Jalankan file FIX_DATABASE_STRUCTURE.sql di PhpMyAdmin</p>";
}
echo "</div>";

// Test 3: Check tb_pengguna structure
echo "<div class='test info'>";
echo "<h2>Test 3: Struktur tb_pengguna</h2>";
$required_fields = ['id_pengguna', 'nama_pengguna', 'username', 'password', 'level', 'foto'];
$result = $koneksi->query("DESCRIBE tb_pengguna");
$existing_fields = [];
while ($row = $result->fetch_assoc()) {
    $existing_fields[] = $row['Field'];
}

$all_pass = true;
foreach ($required_fields as $field) {
    if (in_array($field, $existing_fields)) {
        echo "<p class='pass'>✓ Field '$field' exist</p>";
    } else {
        echo "<p class='fail'>❌ Field '$field' TIDAK EXIST</p>";
        $all_pass = false;
    }
}

if (!$all_pass) {
    echo "<p><strong>⚠️ SOLUSI:</strong> Jalankan file FIX_DATABASE_STRUCTURE.sql di PhpMyAdmin</p>";
}
echo "</div>";

// Test 4: Check tb_anggota structure
echo "<div class='test info'>";
echo "<h2>Test 4: Struktur tb_anggota</h2>";
$required_fields = ['id_anggota', 'nama', 'jekel', 'kelas', 'no_hp'];
$result = $koneksi->query("DESCRIBE tb_anggota");
$existing_fields = [];
while ($row = $result->fetch_assoc()) {
    $existing_fields[] = $row['Field'];
}

$all_pass = true;
foreach ($required_fields as $field) {
    if (in_array($field, $existing_fields)) {
        echo "<p class='pass'>✓ Field '$field' exist</p>";
    } else {
        echo "<p class='fail'>❌ Field '$field' TIDAK EXIST</p>";
        $all_pass = false;
    }
}
echo "</div>";

// Test 5: Check folder permissions
echo "<div class='test info'>";
echo "<h2>Test 5: Folder Upload Permissions</h2>";

$folders = [
    'images/covers/' => 'Cover Buku',
    'assets_style/image/pengguna/' => 'Foto Pengguna'
];

foreach ($folders as $path => $label) {
    $full_path = __DIR__ . '/' . $path;
    if (is_dir($full_path)) {
        if (is_writable($full_path)) {
            echo "<p class='pass'>✓ Folder '$label' ($path) exist & writeable</p>";
        } else {
            echo "<p class='fail'>❌ Folder '$label' ($path) exist tapi NOT writeable</p>";
        }
    } else {
        echo "<p class='fail'>❌ Folder '$label' ($path) TIDAK EXIST</p>";
    }
}
echo "</div>";

// Test 6: Test UPDATE Query
echo "<div class='test info'>";
echo "<h2>Test 6: Test UPDATE Query</h2>";

// Test dengan data yang ada
$sql = "SELECT id_buku FROM tb_buku LIMIT 1";
$result = $koneksi->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $test_id = $row['id_buku'];
    
    $sql_test = "UPDATE tb_buku SET judul_buku='TEST " . date('H:i:s') . "' WHERE id_buku='$test_id'";
    
    if ($koneksi->query($sql_test)) {
        $affected = mysqli_affected_rows($koneksi);
        if ($affected > 0) {
            echo "<p class='pass'>✓ UPDATE query berfungsi dengan baik</p>";
            echo "<p>Affected rows: $affected</p>";
        } else {
            echo "<p class='info'>ℹ️ UPDATE query OK tapi 0 rows affected (data sama?)</p>";
        }
    } else {
        echo "<p class='fail'>❌ UPDATE query gagal: " . $koneksi->error . "</p>";
    }
} else {
    echo "<p class='fail'>❌ Tidak ada data tb_buku untuk test</p>";
}
echo "</div>";

// Summary
echo "<div class='test'>";
echo "<h2>📋 Summary</h2>";
echo "<p>Jika semua test PASS (✓), maka perbaikan sudah berfungsi dengan baik.</p>";
echo "<p>Jika ada test yang FAIL (❌), lakukan solusi yang disarankan.</p>";
echo "<p style='text-align: center; margin-top: 20px;'>";
echo "<a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>← Kembali ke Dashboard</a>";
echo "</p>";
echo "</div>";

?>

</body>
</html>

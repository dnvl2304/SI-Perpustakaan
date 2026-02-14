<?php
session_start();
include "inc/koneksi.php";

echo "<h2>===== DATABASE DEBUG TEST =====</h2>";

// Test Koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
} else {
    echo "<p style='color:green;'><strong>✓ Koneksi Database Berhasil</strong></p>";
}

// Check Struktur TB_BUKU
echo "<h3>Struktur tabel tb_buku:</h3>";
$result = $koneksi->query("DESCRIBE tb_buku");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check Struktur TB_PENGGUNA
echo "<h3>Struktur tabel tb_pengguna:</h3>";
$result = $koneksi->query("DESCRIBE tb_pengguna");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check Data TB_BUKU
echo "<h3>Sample Data tb_buku:</h3>";
$result = $koneksi->query("SELECT * FROM tb_buku LIMIT 1");
if ($row = $result->fetch_assoc()) {
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}

// Check Data TB_PENGGUNA
echo "<h3>Sample Data tb_pengguna:</h3>";
$result = $koneksi->query("SELECT * FROM tb_pengguna LIMIT 1");
if ($row = $result->fetch_assoc()) {
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}

// Test Update Query Simulation
echo "<h3>Test Simulasi Query UPDATE pada tb_buku:</h3>";
$test_id = "B001";
$sql_test = "SELECT * FROM tb_buku WHERE id_buku='$test_id'";
$result = $koneksi->query($sql_test);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<p>Data sebelum update:</p>";
    echo "<pre>";
    print_r($row);
    echo "</pre>";
    
    // Simulasi Update
    $sql_update = "UPDATE tb_buku SET judul_buku='TEST UPDATE " . date('Y-m-d H:i:s') . "' WHERE id_buku='$test_id'";
    echo "<p>Query Update: " . $sql_update . "</p>";
    
    if ($koneksi->query($sql_update) === TRUE) {
        echo "<p style='color:green;'><strong>✓ Query Update Berhasil</strong></p>";
        
        // Verify data after update
        $result = $koneksi->query($sql_test);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<p>Data setelah update:</p>";
            echo "<pre>";
            print_r($row);
            echo "</pre>";
        }
    } else {
        echo "<p style='color:red;'><strong>✗ Query Update Gagal: " . $koneksi->error . "</strong></p>";
    }
}

?>

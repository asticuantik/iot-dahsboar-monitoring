<?php
include "koneksi.php";

// Gunakan $_REQUEST agar bisa menerima GET (dari browser) dan POST (dari NodeMCU)

$pesan = $_REQUEST['pesan'] ?? '';
$kelembapan = $_REQUEST['kelembapan'] ?? '';
$timestamp = $_REQUEST['timestamp'] ?? '';

// Debugging: Cek data apa yang sebenarnya diterima (Opsional, bisa dihapus nanti)
// file_put_contents("debug_log.txt", "Pesan: $pesan, Soil: $kelembapan\n", FILE_APPEND);

if ($pesan !== '' && $kelembapan !== '') {

    $sql = "INSERT INTO sensor_fix (pesan, kelembapan, timestamp)
            VALUES ('$pesan', '$kelembapan', '$timestamp')";

    if (mysqli_query($conn, $sql)) {
        echo "OK";
    } else {
        echo "DB_ERROR: " . mysqli_error($conn);
    }

} else {
    echo "EMPTY_DATA"; 
    // Ini muncul karena $pesan atau $kelembapan kosong
}
?>
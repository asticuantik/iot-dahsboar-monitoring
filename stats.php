<?php
include "koneksi.php";

function countMotion($interval) {
    global $conn;
    $q = mysqli_query($conn,
        "SELECT COUNT(*) as total 
         FROM sensor_fix 
         WHERE pesan = 1 
         AND timestamp >= NOW() - INTERVAL $interval"
    );
    return mysqli_fetch_assoc($q)['total'] ?? 0;
}

echo json_encode([
    'pir_24h'  => countMotion('24 HOUR'),
    'pir_7d'   => countMotion('7 DAY'),
    'pir_1m'   => countMotion('1 MONTH'),
]);

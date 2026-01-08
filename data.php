<?php
include "koneksi.php";

$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$limit = max(1, min(100, $limit));

$range = $_GET['range'] ?? 'all';

$where = "";
if ($range === '1h') {
    $where = "WHERE timestamp >= NOW() - INTERVAL 1 HOUR";
} elseif ($range === '24h') {
    $where = "WHERE timestamp >= NOW() - INTERVAL 24 HOUR";
} elseif ($range === '7d') {
    $where = "WHERE timestamp >= NOW() - INTERVAL 7 DAY";
}

$q = mysqli_query($conn,
    "SELECT * FROM sensor_fix $where ORDER BY id DESC LIMIT $limit"
);

$data = [];
while ($row = mysqli_fetch_assoc($q)) {
    // mapping agar JS tetap pakai waktu
    $row['waktu'] = $row['timestamp'];
    $data[] = $row;
}

echo json_encode($data);

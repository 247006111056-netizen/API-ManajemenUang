<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/Database.php';
include_once '../models/Transaksi.php';

$database = new Database();
$db = $database->getConnection();
$transaksi = new Transaksi($db);

$stmt = $transaksi->read();
$num = $stmt->rowCount();

if ($num > 0) {
    $transaksi_arr = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $transaksi_item = [
            "id" => $id,
            "jenis_transaksi" => $jenis_transaksi,
            "jumlah" => $jumlah,
            "tanggal" => $tanggal,
            "deskripsi" => $deskripsi
        ];
        array_push($transaksi_arr, $transaksi_item);
    }
    http_response_code(200);
    echo json_encode($transaksi_arr);
} else {
    http_response_code(404);
    echo json_encode(["message" => "Tidak ada transaksi ditemukan."]);
}

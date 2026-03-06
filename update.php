<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

include_once '../config/Database.php';
include_once '../models/Transaksi.php';

$database = new Database();
$db = $database->getConnection();
$transaksi = new Transaksi($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $transaksi->id = $data->id;
    $transaksi->jenis_transaksi = $data->jenis_transaksi;
    $transaksi->jumlah = $data->jumlah;
    $transaksi->tanggal = $data->tanggal;
    $transaksi->deskripsi = $data->deskripsi;

    if ($transaksi->update()) {
        http_response_code(200);
        echo json_encode(["message" => "Transaksi berhasil diperbarui."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal memperbarui transaksi."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID transaksi diperlukan."]);
}

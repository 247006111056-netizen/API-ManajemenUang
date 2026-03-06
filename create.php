<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/Database.php';
include_once '../models/Transaksi.php';

$database = new Database();
$db = $database->getConnection();
$transaksi = new Transaksi($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->jenis_transaksi) && !empty($data->jumlah) && !empty($data->tanggal)) {
    $transaksi->jenis_transaksi = $data->jenis_transaksi;
    $transaksi->jumlah = $data->jumlah;
    $transaksi->tanggal = $data->tanggal;
    $transaksi->deskripsi = $data->deskripsi;

    if ($transaksi->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Transaksi berhasil ditambahkan."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal menambahkan transaksi."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Data tidak lengkap."]);
}

<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

include_once '../config/Database.php';
include_once '../models/Transaksi.php';

$database = new Database();
$db = $database->getConnection();
$transaksi = new Transaksi($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $transaksi->id = $data->id;

    if ($transaksi->delete()) {
        http_response_code(200);
        echo json_encode(["message" => "Transaksi berhasil dihapus."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal menghapus transaksi."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID transaksi diperlukan."]);
}

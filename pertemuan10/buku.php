<?php
header("Content-Type: application/json; charset=UTF-8");
require __DIR__ . '/config/database.php';
require __DIR__ . '/models/Buku.php';
require __DIR__ . '/auth.php';

function sendResponse(int $status, mixed $data = null): void {
    http_response_code($status);
    if ($data !== null) {
        echo json_encode($data);
    }
    exit;
}

function validasiTahun(mixed $tahun): bool {
    if (is_bool($tahun) || is_array($tahun) || is_null($tahun)) {
        return false;
    }
    if (is_int($tahun)) {
        return preg_match('/^\d{4}$/', (string) $tahun) === 1;
    }
    if (is_string($tahun)) {
        return preg_match('/^\d{4}$/', trim($tahun)) === 1;
    }
    return false;
}

function validasiPayloadBuku(array $body): void {
    foreach (['judul', 'penulis'] as $field) {
        if (!isset($body[$field]) || trim((string) $body[$field]) === '') {
            sendResponse(400, ['error' => "$field wajib diisi"]);
        }
    }

    if (!array_key_exists('tahun', $body) || !validasiTahun($body['tahun'])) {
        sendResponse(422, ['error' => 'Tahun harus berupa 4 digit angka']);
    }
}

function handleGet(Buku $buku, ?int $id): void {
    if ($id === null) {
        sendResponse(200, $buku->semua());
    }

    $row = $buku->cari($id);
    if ($row) {
        sendResponse(200, $row);
    }

    sendResponse(404, ['error' => 'Data tidak ditemukan']);
}

function handlePost(Buku $buku, array $body): void {
    validasiPayloadBuku($body);

    try {
        $newId = $buku->tambah($body);
        sendResponse(201, [
            'id' => $newId,
            'pesan' => 'Data dibuat'
        ]);
    } catch (PDOException $e) {
        sendResponse(500, ['error' => 'Terjadi kesalahan pada basis data saat menambah data']);
    }
}

function handlePut(Buku $buku, ?int $id, array $body): void {
    if (!$id || !$buku->cari($id)) {
        sendResponse(404, ['error' => 'Data tidak ditemukan']);
    }

    validasiPayloadBuku($body);

    try {
        $buku->ubah($id, $body);
        sendResponse(200, ['pesan' => 'Data diubah']);
    } catch (PDOException $e) {
        sendResponse(500, ['error' => 'Terjadi kesalahan pada basis data saat mengubah data']);
    }
}

function handleDelete(Buku $buku, ?int $id): void {
    if (!$id || !$buku->cari($id)) {
        sendResponse(404, ['error' => 'Data tidak ditemukan']);
    }

    try {
        $buku->hapus($id);
        sendResponse(200, ['pesan' => 'Data dihapus']);
    } catch (PDOException $e) {
        sendResponse(500, ['error' => 'Terjadi kesalahan pada basis data saat menghapus data']);
    }
}

try {
    $pdo = (new Database())->connect();
} catch (PDOException $e) {
    sendResponse(500, ['error' => 'Koneksi basis data gagal']);
}

$buku = new Buku($pdo);
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
if (!is_array($body)) {
    $body = [];
}
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        authApiKey();
        handleGet($buku, $id);
        break;
    case 'POST':
        authToken($pdo);
        handlePost($buku, $body);
        break;
    case 'PUT':
        authToken($pdo);
        handlePut($buku, $id, $body);
        break;
    case 'DELETE':
        authToken($pdo);
        handleDelete($buku, $id);
        break;
    default:
        sendResponse(405, ['error' => 'Method tidak diizinkan']);
}

<?php
header("Content-Type: application/json");

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "PUT" &&
    $_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Gunakan metode PUT atau POST"
    ]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    $input = $_POST;
}

$id = $input["id"] ?? "";
$kategori = $input["kategori"] ?? "";
$judul = $input["judul"] ?? "";
$ringkasan = $input["ringkasan"] ?? "";
$isi = $input["isi"] ?? "";
$gambar = $input["gambar"] ?? "";

if ($id === "" || $kategori === "" || $judul === "" ||
    $ringkasan === "" || $isi === "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Semua data wajib diisi, termasuk ID"
    ]);
    exit;
}

try {
    $sql = "UPDATE informasi
            SET kategori = ?, judul = ?, ringkasan = ?, isi = ?, gambar = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$kategori, $judul, $ringkasan, $isi, $gambar, $id]);

    echo json_encode([
        "status" => "success",
        "message" => $stmt->rowCount() > 0
            ? "Informasi berhasil diperbarui"
            : "Tidak ada perubahan atau ID tidak ditemukan"
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>


<?php
header("Content-Type: application/json");

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Gunakan metode POST"
    ]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    $input = $_POST;
}

$kategori = $input["kategori"] ?? "";
$judul = $input["judul"] ?? "";
$ringkasan = $input["ringkasan"] ?? "";
$isi = $input["isi"] ?? "";
$gambar = $input["gambar"] ?? "";

if ($kategori === "" || $judul === "" || $ringkasan === "" || $isi === "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Kategori, judul, ringkasan, dan isi wajib diisi"
    ]);
    exit;
}

try {
    $sql = "INSERT INTO informasi (kategori, judul, ringkasan, isi, gambar)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$kategori, $judul, $ringkasan, $isi, $gambar]);

    echo json_encode([
        "status" => "success",
        "message" => "Informasi berhasil ditambahkan"
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>


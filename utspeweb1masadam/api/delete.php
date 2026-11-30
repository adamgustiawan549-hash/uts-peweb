
<?php
header("Content-Type: application/json");

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "DELETE" &&
    $_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Gunakan metode DELETE atau POST"
    ]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    $input = $_POST;
}

$id = $input["id"] ?? "";

if ($id === "" || !is_numeric($id)) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "ID informasi wajib diisi"
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM informasi WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "Informasi berhasil dihapus"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "ID tidak ditemukan"
        ]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>

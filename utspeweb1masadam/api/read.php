
<?php
header("Content-Type: application/json");

require_once "../config/database.php";

try {
    $query = $conn->query("SELECT * FROM informasi");
    $data = $query->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "data" => $data
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>

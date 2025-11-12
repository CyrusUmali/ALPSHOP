<?php

// Include database connection
include './conn.php'; // Assuming this file contains your database connection

// Handle POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get the raw POST data
    $data = file_get_contents("php://input");

    // Check if data is empty
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(["error" => "No data received."]);
        exit();
    }

    // Decode JSON data
    $postData = json_decode($data, true);

    // Retrieve specific fields from decoded JSON
    $variationId = isset($postData["variation_id"]) ? $postData["variation_id"] : null;
    $size = isset($postData["size"]) ? $postData["size"] : null;
    $color = isset($postData["color"]) ? $postData["color"] : null;
    $stock = isset($postData["stock"]) ? $postData["stock"] : null;
    $price = isset($postData["price"]) ? $postData["price"] : null;
    
    // Check if all required fields are provided
    if ($variationId === null || $size === null || $color === null || $stock === null || $price === null) {
        http_response_code(400);
        echo json_encode(["error" => "All fields are required."]);
        exit();
    }
    

    // Begin transaction
    $conn->begin_transaction();

    // Update variation details
    $updateQuery = "
    UPDATE `$dbname`.variations 
    SET size=?, color=?, stock=?, price=?
    WHERE variation_id=?
";

$updateStatement = $conn->prepare($updateQuery);
$updateStatement->bind_param("ssidi", $size, $color, $stock, $price, $variationId);

    $updateStatement->execute();

    // Commit transaction
    $conn->commit();

    echo json_encode(["success" => true, "message" => "Variation successfully updated", "variation_id" => $variationId]);
}

?>

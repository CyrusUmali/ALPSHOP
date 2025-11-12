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
    $customer_id = isset($postData["customer_id"]) ? $postData["customer_id"] : null;
    $totalPrice = isset($postData["totalPrice"]) ? $postData["totalPrice"] : null;
    $items = isset($postData["items"]) ? $postData["items"] : null;
    $shipment_id_fk = isset($postData["shipment_id_fk"]) ? $postData["shipment_id_fk"] : null;
    $order_date = date("Y-m-d H:i:s"); // Current date and time
    $ord_status = 'Pending'; // Default value for ord_status

    // Check if all required fields are provided
    if (!$customer_id || !$totalPrice || !$items || !$shipment_id_fk) {
        http_response_code(400);
        echo json_encode(["error" => "All fields are required."]);
        exit();
    }

    // Insert order into `$dbname`.order table
    $insertOrderSql = "INSERT INTO `$dbname`.`order` (total_price, customer_id_fk, shipment_id_fk, order_date, ord_status) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertOrderSql);
    $stmt->bind_param("iiiss", $totalPrice, $customer_id, $shipment_id_fk, $order_date, $ord_status);
    $stmt->execute();

    // Check if order insertion was successful
    if ($stmt->affected_rows > 0) {
        $orderId = $stmt->insert_id; // Retrieve the auto-generated order ID

        // Insert each item into `$dbname`.order_item table
        $insertOrderItemSql = "INSERT INTO `$dbname`.order_item (quantity, price, product_id_fk, variation_id_fk, order_id_fk) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertOrderItemSql);
        foreach ($items as $item) {
            $stmt->bind_param("iiiii", $item["quantity"], $item["price"], $item["product_id"], $item["variation_id"], $orderId);
            $stmt->execute();
        }

        // Check if any rows were affected during order item insertion
        if ($stmt->affected_rows > 0) {
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Order placed successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Error inserting data into `$dbname`.order_item table"]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Error inserting data into `$dbname`.order table"]);
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}

?>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve raw POST data
    $data = file_get_contents("php://input");

    // Decode JSON data
    $postData = json_decode($data, true);

    // Retrieve search terms from decoded JSON
    $search_term_1 = isset($postData["search_term_1"]) ? $postData["search_term_1"] : '';
    $search_term_2 = isset($postData["search_term_2"]) ? $postData["search_term_2"] : '';
    $search_term_3 = isset($postData["search_term_3"]) ? $postData["search_term_3"] : '';

    // Include database connection
    include './conn.php'; // Assuming this file contains your database connection

    // SQL query to select the product details along with the price of the first variation
    $sql = "
        SELECT 
            p.*,
            v.price AS variation_price,
            v.stock AS variation_stock
        FROM 
            `$dbname`.product p
        LEFT JOIN 
            (SELECT 
                product_id_fk,
                MIN(price) AS price,
                SUM(stock) AS stock
            FROM 
                `$dbname`.variations
            GROUP BY 
                product_id_fk
            ) v ON p.product_id = v.product_id_fk
    ";

    // Construct the WHERE clause based on the search terms
    $whereClause = [];
    if (!empty($search_term_1)) {
        $search_term_1 = $conn->real_escape_string($search_term_1);
        $whereClause[] = "(p.name LIKE '%$search_term_1%' OR p.description LIKE '%$search_term_1%')";
    }
    if (!empty($search_term_2)) {
        $search_term_2 = $conn->real_escape_string($search_term_2);
        $whereClause[] = "(p.name LIKE '%$search_term_2%' OR p.description LIKE '%$search_term_2%')";
    }
    if (!empty($search_term_3)) {
        $search_term_3 = $conn->real_escape_string($search_term_3);
        $whereClause[] = "(p.name LIKE '%$search_term_3%' OR p.description LIKE '%$search_term_3%')";
    }

    // Add the WHERE clause if search terms are provided
    if (!empty($whereClause)) {
        $sql .= " WHERE " . implode(" OR ", $whereClause);
    }

    // Execute the query
    $result = $conn->query($sql);

    // Check if the query was successful
    if ($result === false) {
        $error = $conn->error;
        echo json_encode(["error" => "Error retrieving data from the database: $error"]);
        http_response_code(500);
        exit();
    }

    // Fetch the retrieved data
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    // Send the retrieved data as response
    echo json_encode(["success" => true, "AllProducts" => $products]);
    http_response_code(200);

    // Close the database connection
    $conn->close();
}

?>

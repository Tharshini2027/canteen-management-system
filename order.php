<?php
// Start the session
session_start();

// Database configuration
$servername = "localhost";
$username = "root"; // Change if necessary
$password = ""; // Your DB password
$dbname = "user_registration"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create the table if it doesn't exist
$table_sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(15) NOT NULL,
    cart_items TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Execute the table creation query
if ($conn->query($table_sql) === FALSE) {
    die("Error creating table: " . $conn->error);
}

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    
    // Get cart data from POST (it could be sent as JSON string)
    $cart_items = $_POST['cart_items']; // Assuming cart_items is a JSON string
    $total = $_POST['total'];

    // Prepare SQL statement to insert the order details
    $stmt = $conn->prepare("INSERT INTO orders (name, address, phone, cart_items, total) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssd", $name, $address, $phone, $cart_items, $total);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Order placed successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

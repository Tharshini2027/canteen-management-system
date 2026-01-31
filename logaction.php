<?php
// Start the session
session_start();

// Database configuration
$servername = "localhost";
$username = "root"; // Adjust this according to your database credentials
$password = ""; // Your database password
$dbname = "user_registration"; // The name of the database

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get username and password from POST request
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare the SQL query to fetch the user with the provided username
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $username);  // Assuming email is used as username
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['username'] = $username;

            // Check if the email domain is .foodlog.com
            if (strpos($username, '@foodlog.com') !== false) {
                // If the user is an admin, redirect to the admin panel
                header("Location: adminpanel.html?message=Admin login successful");
            } else {
                // Otherwise, redirect to the regular menu
                header("Location: menu.html?message=Login successful");
            }
            exit();
        } else {
            // If password doesn't match, redirect with an error message
            header("Location: login.html?error=Incorrect password");
            exit();
        }
    } else {
        // If username doesn't exist, redirect with an error message
        header("Location: login.html?error=User not found");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>

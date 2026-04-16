<?php
// Start a session to track user authentication status
session_start();

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve email and password from the form submission
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate form data (e.g., check for empty fields)

    // Include your database connection file
    include_once "db_connect.php";

    // Prepare a SQL statement to retrieve user information based on the provided email
    $sql = "SELECT * FROM users WHERE email = ?";
    
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    
    // Get the result of the query
    $result = $stmt->get_result();

    // Check if a user with the provided email exists
    if ($result->num_rows == 1) {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Password is correct, user is authenticated

            // Store user data in session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];

            // Check if the "remember me" option is selected
            if (isset($_POST['remember_me']) && $_POST['remember_me'] == 'on') {
                // Set a cookie to remember the user's login (you can implement this part)
            }

            // Redirect the user to the dashboard or another protected page
            header("Location: dashboard.php");
            exit();
        } else {
            // Password is incorrect
            $error_message = "Invalid email or password.";
        }
    } else {
        // User with the provided email does not exist
        $error_message = "Invalid email or password.";
    }

    // Close the database connection and statement
    $stmt->close();
    $conn->close();
}
?>

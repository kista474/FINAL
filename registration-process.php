<?php  
session_start();  
include 'db_connect.php';  
  
if ($_SERVER["REQUEST_METHOD"] == "POST") {  
    $full_name = $_POST['full_name'];  
    $email = $_POST['email']; // Get the email from the form  
    $user_password = $_POST['user_password'];  
    $confirm_password = $_POST['confirm_password'];  
  
    // Check if passwords match  
    if ($user_password != $confirm_password) {  
        echo "<script>alert('Passwords do not match!');</script>";  
    } else {  
        // Check if user already exists (Prepared Statement)  
        $check_user_sql = "SELECT * FROM tbluser WHERE full_name = ?";  
        $check_user_stmt = $conn->prepare($check_user_sql);  
        $check_user_stmt->bind_param("s", $full_name);  
        $check_user_stmt->execute();  
        $check_user_result = $check_user_stmt->get_result();  
  
        if ($check_user_result->num_rows > 0) {  
            echo "<script>alert('User already exists!');</script>";  
        } else {  
            // Hash password for security  
            $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);  
  
            // Insert new user (Prepared Statement)  
            // **IMPORTANT:**  Add the 'email' column to the INSERT statement  
            $insert_sql = "INSERT INTO tbluser (full_name, email, user_password) VALUES (?, ?, ?)";  
            $insert_stmt = $conn->prepare($insert_sql);  
            $insert_stmt->bind_param("sss", $full_name, $email, $hashed_password); // "sss" because we have 3 strings  
  
            if ($insert_stmt->execute()) {  
                echo "<script>alert('Registration successful! Redirecting to login...'); window.location='login.html';</script>";  
            } else {  
                echo "Error: " . $insert_stmt->error; // Show prepared statement error  
            }  
            $insert_stmt->close(); // Close the prepared statement  
        }  
        $check_user_stmt->close();  
    }  
}  
  
$conn->close();  
?>  
<?php  
session_start();  
include 'db_connect.php';  
  
if ($_SERVER["REQUEST_METHOD"] == "POST") {  
    $email = $_POST['email'];  
    $user_password = $_POST['user_password'];  
  
    $sql = "SELECT user_id, full_name, user_password FROM tbluser WHERE email = ?";  
    $stmt = $conn->prepare($sql);  
    $stmt->bind_param("s", $email);  
    $stmt->execute();  
    $result = $stmt->get_result();  
  
    if ($result->num_rows == 1) {  
        $row = $result->fetch_assoc();  
  
        if (password_verify($user_password, $row['user_password'])) {  
            echo "Login successful! Redirecting..."; // Temporary debug line  
            $_SESSION['user_id'] = $row['user_id'];  
            $_SESSION['email'] = $email; // Store the email  
            header("Location: welcome.php");  
            exit();  
        } else {  
            echo "<script>alert('Invalid Email or Password');</script>";  
        }  
    } else {  
        echo "<script>alert('Invalid Email or Password');</script>";  
    }  
  
    $stmt->close();  
}  
  
$conn->close();  
?>  
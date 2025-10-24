<?php  
session_start();  
if (!isset($_SESSION['email'])) {  
    header("Location: login.html");  
    exit();  
}  
?>  
  
<!DOCTYPE html>  
<html>  
<head>  
    <title>Welcome</title>  
    <style>  
        body {  
            font-family: sans-serif;  
            background: url("papel\ de\ parede\ de\ anime.jfif") center/cover fixed;
            text-align: center;  
        }  
  
        .container {  
            width: 500px;  
            margin: 50px auto;  
            padding: 20px;  
            border-radius: 5px;  
            background-color: rgba(100, 100, 255, 0.8);
        }  
  
        h2 {  
            color: #333;  
            margin-bottom: 20px;  
        }  
  
        a {  
            display: inline-block;  
            padding: 10px 20px;  
            background-color: #007bff;  
            color: white;  
            text-decoration: none;  
            border-radius: 5px;  
            margin-top: 10px;  
        }  
  
        a:hover {  
            background-color: #0056b3;  s
        }  
    </style>  
</head>  
<body>  
    <div class="container">  
        <h2>Welcome, <?php echo $_SESSION['email']; ?>!</h2>  
        <h2>The Database Work!</h2>
        <a href="index.html">GO BACK MAIN PAGE</a>  
        <br>
        <a href="logout.php">Logout</a>  
    </div>  
</body>  
</html>  
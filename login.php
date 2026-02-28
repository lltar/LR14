<?php
session_start();

if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);

    if ($name !== "") {
        $_SESSION["user"] = $name;
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Вход</title>
<style>
body {
    margin:0;
    font-family: Arial;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.container {
    background:white;
    padding:30px;
    border-radius:15px;
    width:350px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
input {
    width:100%;
    padding:10px;
    margin-top:15px;
    border-radius:8px;
    border:1px solid #ccc;
}
button {
    margin-top:20px;
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#4e73df;
    color:white;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="container">
<h2>Вход в систему</h2>
<form method="POST">
<input type="text" name="name" placeholder="Введите имя" required>
<button type="submit">Войти</button>
</form>
</div>

</body>
</html>
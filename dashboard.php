<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$file = "tasks.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
}

$data = file_get_contents($file);
$tasks = json_decode($data, true);
if (!$tasks) $tasks = [];

/* Добавление задачи */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $text = trim($_POST["task"]);

    if ($text !== "") {
        $newTask = [
            "id" => time(),
            "user" => $_SESSION["user"],
            "text" => $text
        ];

        $tasks[] = $newTask;
        file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
        header("Location: dashboard.php");
        exit;
    }
}

/* Удаление задачи */
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    foreach ($tasks as $key => $task) {
        if ($task["id"] == $id && $task["user"] === $_SESSION["user"]) {
            unset($tasks[$key]);
        }
    }

    file_put_contents($file, json_encode(array_values($tasks), JSON_PRETTY_PRINT));
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Личный кабинет</title>
<style>
body {
    margin:0;
    font-family: Arial;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}
.container {
    background:white;
    width:600px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
h1 { text-align:center; }
input {
    width:100%;
    padding:10px;
    margin-top:10px;
    border-radius:8px;
    border:1px solid #ccc;
}
button {
    margin-top:10px;
    padding:10px;
    border:none;
    border-radius:8px;
    background:#4e73df;
    color:white;
    cursor:pointer;
}
.task {
    background:#f8f9fc;
    padding:10px;
    border-radius:8px;
    margin-top:10px;
    display:flex;
    justify-content:space-between;
}
a {
    color:red;
    text-decoration:none;
}
.logout {
    text-align:right;
}
</style>
</head>
<body>

<div class="container">

<div class="logout">
<a href="logout.php">Выход</a>
</div>

<h1>Здравствуйте, <?= htmlspecialchars($_SESSION["user"]) ?>!</h1>

<form method="POST">
<input type="text" name="task" placeholder="Введите новую задачу" required>
<button type="submit">Добавить задачу</button>
</form>

<h2>Ваши задачи:</h2>

<?php
$hasTasks = false;
foreach ($tasks as $task):
    if ($task["user"] === $_SESSION["user"]):
        $hasTasks = true;
?>
<div class="task">
<span><?= htmlspecialchars($task["text"]) ?></span>
<a href="?id=<?= $task["id"] ?>">Удалить</a>
</div>
<?php
    endif;
endforeach;

if (!$hasTasks) {
    echo "<p>Задач пока нет.</p>";
}
?>

</div>

</body>
</html>
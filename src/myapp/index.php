<?php
// Informations de connexion à la base de données (à remplacer par vos informations)
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "todolist";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tache = $_POST["tache"];
    $sql = "INSERT INTO tasks (task) VALUES (:tache)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':tache', $tache);
    $stmt->execute();
}

$sql = "SELECT * FROM tasks";
$stmt = $conn->query($sql);
$taches = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ma To-Do Liste</title>
</head>
<body>
    <h1>Ma To-Do Liste</h1>

    <form method="post">
        <input type="text" name="tache" placeholder="Ajouter une tâche">
        <input type="submit" value="Ajouter">
    </form>

    <ul>
        <?php foreach ($taches as $tache) : ?>
            <li><?php echo $tache['task']; ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
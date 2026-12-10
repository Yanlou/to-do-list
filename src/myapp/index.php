<?php
// Informations de connexion à la base de données
$servername = "127.0.0.1";
$username = "todo";
$password = "todopass";
$dbname = "todolist";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . htmlspecialchars($e->getMessage()));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tache = trim($_POST["tache"] ?? "");
    if ($tache !== "") {
        $sql = "INSERT INTO tasks (task) VALUES (:tache)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':tache', $tache);
        $stmt->execute();
    }
    // Redirection pour éviter de renvoyer le formulaire au rafraîchissement
    header("Location: " . $_SERVER["REQUEST_URI"]);
    exit;
}

$stmt = $conn->query("SELECT * FROM tasks ORDER BY id");
$taches = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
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
            <li><?php echo htmlspecialchars($tache['task']); ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>

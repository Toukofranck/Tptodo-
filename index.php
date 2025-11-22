<?php
session_start();

// Initialiser la liste si elle n'existe pas
if (!isset($_SESSION['todos'])) {
    $_SESSION['todos'] = [];
}

// Ajouter une tâche
if (isset($_POST['task']) && !empty($_POST['task'])) {
    $_SESSION['todos'][] = $_POST['task'];
}

// Supprimer une tâche
if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    unset($_SESSION['todos'][$index]);
    $_SESSION['todos'] = array_values($_SESSION['todos']); // Réindexer
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Todo List en PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        ul { list-style-type: none; padding: 0; }
        li { margin: 5px 0; }
        .delete { color: red; text-decoration: none; margin-left: 10px; }
    </style>
</head>
<body>
    <h1>📝 Ma Todo List</h1>

    <!-- Formulaire pour ajouter une tâche -->
    <form method="post">
        <input type="text" name="task" placeholder="Nouvelle tâche..." required>
        <button type="submit">Ajouter</button>
    </form>

    <!-- Affichage des tâches -->
    <ul>
        <?php foreach ($_SESSION['todos'] as $index => $task): ?>
            <li>
                <?= htmlspecialchars($task) ?>
                <a class="delete" href="?delete=<?= $index ?>">❌ Supprimer</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>

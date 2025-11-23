<?php
// ... Constantes DB ...

// Fonction de connexion à la base de données
function db_connect() {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME;
    try {
        return new PDO($dsn, DB_USER, DB_PASS);
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}

$pdo = db_connect();

// Traitement des actions (Formulaires POST) [cite: 58, 64]
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'new': // Ajouter une nouvelle tâche [cite: 60]
            if (isset($_POST['title']) && !empty(trim($_POST['title']))) {
                $title = trim($_POST['title']);
                $stmt = $pdo->prepare("INSERT INTO todo (title) VALUES (?)");
                $stmt->execute([$title]);
            }
            break;
        case 'delete': // Supprimer une tâche [cite: 61]
            if (isset($_POST['id'])) {
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("DELETE FROM todo WHERE id = ?");
                $stmt->execute([$id]);
            }
            break;
        case 'toggle': // Basculer l'état 'done' [cite: 62]
            if (isset($_POST['id'])) {
                $id = (int)$_POST['id'];
                // Utilisation de la formule recommandée: 1 - done [cite: 63]
                $stmt = $pdo->prepare("UPDATE todo SET done = 1 - done WHERE id = ?");
                $stmt->execute([$id]);
            }
            break;
    }

    // Redirection pour éviter la soumission multiple au rechargement
    header('Location: index.php');
    exit;
}

// Lire la liste des tâches [cite: 55]
// Trier par date de création du plus récent au plus ancien [cite: 57]
$stmt = $pdo->query("SELECT * FROM todo ORDER BY created_at DESC");
$taches = $stmt->fetchAll(PDO::FETCH_OBJ); // Enregistrer dans la variable $taches [cite: 56]

// ... Le reste du fichier index.php (structure HTML) suit.
?>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">TodoList [cite: 7]</a>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Gestion des Tâches</h2>

        <form method="POST" action="index.php" class="mb-4">
            <div class="input-group">
                <input type="text" name="title" class="form-control" placeholder="Task Title" required>
                <button type="submit" name="action" value="new" class="btn btn-primary">Add</button>
            </div>
        </form>

        <ul class="list-group">
            <?php foreach ($taches as $tache): ?>
                <?php
                // Déterminer la classe CSS en fonction de l'état 'done' [cite: 75]
                $class = $tache->done ? 'list-group-item-success' : 'list-group-item-warning';
                $button_text = $tache->done ? 'Undo' : 'Done';
                ?>
                
                <li class="list-group-item d-flex justify-content-between align-items-center <?php echo $class; ?>">
                    <span><?php echo htmlspecialchars($tache->title); ?></span>

                    <form method="POST" action="index.php" class="d-inline-flex">
                        <input type="hidden" name="id" value="<?php echo $tache->id; ?>">
                        
                        <button type="submit" name="action" value="toggle" class="btn btn-sm btn-info me-2">
                            <?php echo $button_text; ?>
                        </button>
                        
                        <button type="submit" name="action" value="delete" class="btn btn-sm btn-danger">
                            X
                        </button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
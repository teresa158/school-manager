<?php
// Connexion à la base de données
require_once 'config/config.php';

$message = "";

// --- Ajouter une classe ---
if (isset($_POST['ajouter'])) {
    $nom    = $_POST['nom'];
    $niveau = $_POST['niveau'];

    $sql = "INSERT INTO classes (nom, niveau) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $niveau]);
    $message = "✅ Classe ajoutée avec succès.";
}

// --- Supprimer une classe ---
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
    $stmt->execute([$id]);
    $message = "✅ Classe supprimée.";
}

// --- Charger une classe pour modification ---
$classe_modif = null;
if (isset($_GET['modifier'])) {
    $id = $_GET['modifier'];
    $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
    $stmt->execute([$id]);
    $classe_modif = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- Enregistrer la modification ---
if (isset($_POST['enregistrer'])) {
    $id     = $_POST['id'];
    $nom    = $_POST['nom'];
    $niveau = $_POST['niveau'];

    $sql = "UPDATE classes SET nom=?, niveau=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $niveau, $id]);
    $message = "✅ Classe modifiée avec succès.";
    $classe_modif = null;
}

// --- Récupérer toutes les classes ---
$classes = $pdo->query("SELECT * FROM classes ORDER BY niveau, nom")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container">

    <?php if ($message): ?>
        <div class="message-ok"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="card">
        <?php if ($classe_modif): ?>
            <h2>✏️ Modifier une classe</h2>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $classe_modif['id']; ?>">
                <div class="form-group">
                    <label>Nom de la classe :</label>
                    <input type="text" name="nom" value="<?php echo $classe_modif['nom']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Niveau :</label>
                    <input type="text" name="niveau" value="<?php echo $classe_modif['niveau']; ?>">
                </div>
                <button type="submit" name="enregistrer" class="btn btn-blue">💾 Enregistrer</button>
                <a href="classes.php" class="btn btn-red">Annuler</a>
            </form>
        <?php else: ?>
            <h2>➕ Ajouter une classe</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nom de la classe :</label>
                    <input type="text" name="nom" placeholder="ex: 3ème A" required>
                </div>
                <div class="form-group">
                    <label>Niveau :</label>
                    <input type="text" name="niveau" placeholder="ex: Collège, Lycée...">
                </div>
                <button type="submit" name="ajouter" class="btn btn-green">➕ Ajouter</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>🏛️ Liste des classes</h2>
        <?php if (count($classes) == 0): ?>
            <p>Aucune classe enregistrée.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Niveau</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($classes as $classe): ?>
                <tr>
                    <td><?php echo $classe['id']; ?></td>
                    <td><?php echo htmlspecialchars($classe['nom']); ?></td>
                    <td><?php echo htmlspecialchars($classe['niveau']); ?></td>
                    <td>
                        <a href="classes.php?modifier=<?php echo $classe['id']; ?>" class="btn btn-blue">✏️ Modifier</a>
                        <a href="classes.php?supprimer=<?php echo $classe['id']; ?>" class="btn btn-red" onclick="return confirm('Supprimer cette classe ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

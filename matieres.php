<?php
// Connexion à la base de données
require_once 'config/config.php';

$message = "";

// --- Ajouter une matière ---
if (isset($_POST['ajouter'])) {
    $nom         = $_POST['nom'];
    $description = $_POST['description'];

    $sql = "INSERT INTO matieres (nom, description) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $description]);
    $message = "✅ Matière ajoutée avec succès.";
}

// --- Supprimer une matière ---
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM matieres WHERE id = ?");
    $stmt->execute([$id]);
    $message = "✅ Matière supprimée.";
}

// --- Charger une matière pour modification ---
$matiere_modif = null;
if (isset($_GET['modifier'])) {
    $id = $_GET['modifier'];
    $stmt = $pdo->prepare("SELECT * FROM matieres WHERE id = ?");
    $stmt->execute([$id]);
    $matiere_modif = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- Enregistrer la modification ---
if (isset($_POST['enregistrer'])) {
    $id          = $_POST['id'];
    $nom         = $_POST['nom'];
    $description = $_POST['description'];

    $sql = "UPDATE matieres SET nom=?, description=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $description, $id]);
    $message = "✅ Matière modifiée avec succès.";
    $matiere_modif = null;
}

// --- Récupérer toutes les matières ---
$matieres = $pdo->query("SELECT * FROM matieres ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container">

    <?php if ($message): ?>
        <div class="message-ok"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="card">
        <?php if ($matiere_modif): ?>
            <h2>✏️ Modifier une matière</h2>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $matiere_modif['id']; ?>">
                <div class="form-group">
                    <label>Nom de la matière :</label>
                    <input type="text" name="nom" value="<?php echo $matiere_modif['nom']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Description :</label>
                    <textarea name="description" rows="3"><?php echo $matiere_modif['description']; ?></textarea>
                </div>
                <button type="submit" name="enregistrer" class="btn btn-blue">💾 Enregistrer</button>
                <a href="matieres.php" class="btn btn-red">Annuler</a>
            </form>
        <?php else: ?>
            <h2>➕ Ajouter une matière</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nom de la matière :</label>
                    <input type="text" name="nom" placeholder="ex: Mathématiques" required>
                </div>
                <div class="form-group">
                    <label>Description :</label>
                    <textarea name="description" rows="3" placeholder="Courte description..."></textarea>
                </div>
                <button type="submit" name="ajouter" class="btn btn-green">➕ Ajouter</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>📚 Liste des matières</h2>
        <?php if (count($matieres) == 0): ?>
            <p>Aucune matière enregistrée.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($matieres as $matiere): ?>
                <tr>
                    <td><?php echo $matiere['id']; ?></td>
                    <td><?php echo htmlspecialchars($matiere['nom']); ?></td>
                    <td><?php echo htmlspecialchars($matiere['description']); ?></td>
                    <td>
                        <a href="matieres.php?modifier=<?php echo $matiere['id']; ?>" class="btn btn-blue">✏️ Modifier</a>
                        <a href="matieres.php?supprimer=<?php echo $matiere['id']; ?>" class="btn btn-red" onclick="return confirm('Supprimer cette matière ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

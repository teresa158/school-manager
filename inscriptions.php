<?php
// Connexion à la base de données
require_once 'config/config.php';

$message = "";

// --- Ajouter une inscription ---
if (isset($_POST['ajouter'])) {
    $id_eleve  = $_POST['id_eleve'];
    $id_classe = $_POST['id_classe'];
    $annee     = $_POST['annee_scolaire'];

    // Vérifier si l'inscription existe déjà
    $check = $pdo->prepare("SELECT COUNT(*) FROM inscriptions WHERE id_eleve=? AND id_classe=? AND annee_scolaire=?");
    $check->execute([$id_eleve, $id_classe, $annee]);
    if ($check->fetchColumn() > 0) {
        $message = "⚠️ Cet élève est déjà inscrit dans cette classe pour cette année.";
    } else {
        $sql = "INSERT INTO inscriptions (id_eleve, id_classe, annee_scolaire) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_eleve, $id_classe, $annee]);
        $message = "✅ Inscription ajoutée avec succès.";
    }
}

// --- Supprimer une inscription ---
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM inscriptions WHERE id = ?");
    $stmt->execute([$id]);
    $message = "✅ Inscription supprimée.";
}

// --- Récupérer les élèves et classes pour le formulaire ---
$eleves  = $pdo->query("SELECT * FROM eleves ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$classes = $pdo->query("SELECT * FROM classes ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

// --- Récupérer toutes les inscriptions avec les noms ---
$sql = "SELECT i.id, e.nom AS eleve_nom, e.prenom AS eleve_prenom,
               c.nom AS classe_nom, i.annee_scolaire
        FROM inscriptions i
        JOIN eleves e ON i.id_eleve = e.id
        JOIN classes c ON i.id_classe = c.id
        ORDER BY i.annee_scolaire DESC, e.nom";
$inscriptions = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container">

    <?php if ($message): ?>
        <div class="message-ok"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Formulaire d'ajout -->
    <div class="card">
        <h2>➕ Ajouter une inscription</h2>
        <form method="POST">
            <div class="form-group">
                <label>Élève :</label>
                <select name="id_eleve" required>
                    <option value="">-- Choisir un élève --</option>
                    <?php foreach ($eleves as $eleve): ?>
                        <option value="<?php echo $eleve['id']; ?>">
                            <?php echo htmlspecialchars($eleve['nom'] . ' ' . $eleve['prenom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Classe :</label>
                <select name="id_classe" required>
                    <option value="">-- Choisir une classe --</option>
                    <?php foreach ($classes as $classe): ?>
                        <option value="<?php echo $classe['id']; ?>">
                            <?php echo htmlspecialchars($classe['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Année scolaire :</label>
                <input type="text" name="annee_scolaire" placeholder="ex: 2024-2025" required>
            </div>
            <button type="submit" name="ajouter" class="btn btn-green">➕ Inscrire</button>
        </form>
    </div>

    <!-- Liste des inscriptions -->
    <div class="card">
        <h2>📋 Liste des inscriptions</h2>
        <?php if (count($inscriptions) == 0): ?>
            <p>Aucune inscription enregistrée.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Élève</th>
                    <th>Classe</th>
                    <th>Année scolaire</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($inscriptions as $insc): ?>
                <tr>
                    <td><?php echo $insc['id']; ?></td>
                    <td><?php echo htmlspecialchars($insc['eleve_nom'] . ' ' . $insc['eleve_prenom']); ?></td>
                    <td><?php echo htmlspecialchars($insc['classe_nom']); ?></td>
                    <td><?php echo htmlspecialchars($insc['annee_scolaire']); ?></td>
                    <td>
                        <a href="inscriptions.php?supprimer=<?php echo $insc['id']; ?>" class="btn btn-red" onclick="return confirm('Supprimer cette inscription ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

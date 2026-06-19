<?php
// Connexion à la base de données
require_once 'config/config.php';

$message = "";

// --- Ajouter une affectation ---
if (isset($_POST['ajouter'])) {
    $id_enseignant = $_POST['id_enseignant'];
    $id_matiere    = $_POST['id_matiere'];
    $id_classe     = $_POST['id_classe'];

    // Vérifier si l'affectation existe déjà
    $check = $pdo->prepare("SELECT COUNT(*) FROM affectations WHERE id_enseignant=? AND id_matiere=? AND id_classe=?");
    $check->execute([$id_enseignant, $id_matiere, $id_classe]);
    if ($check->fetchColumn() > 0) {
        $message = "⚠️ Cette affectation existe déjà.";
    } else {
        $sql = "INSERT INTO affectations (id_enseignant, id_matiere, id_classe) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_enseignant, $id_matiere, $id_classe]);
        $message = "✅ Affectation ajoutée avec succès.";
    }
}

// --- Supprimer une affectation ---
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM affectations WHERE id = ?");
    $stmt->execute([$id]);
    $message = "✅ Affectation supprimée.";
}

// --- Récupérer les données pour le formulaire ---
$enseignants = $pdo->query("SELECT * FROM enseignants ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$matieres    = $pdo->query("SELECT * FROM matieres ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$classes     = $pdo->query("SELECT * FROM classes ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

// --- Récupérer toutes les affectations avec les noms ---
$sql = "SELECT a.id,
               CONCAT(ens.nom, ' ', ens.prenom) AS enseignant_nom,
               m.nom AS matiere_nom,
               c.nom AS classe_nom
        FROM affectations a
        JOIN enseignants ens ON a.id_enseignant = ens.id
        JOIN matieres m ON a.id_matiere = m.id
        JOIN classes c ON a.id_classe = c.id
        ORDER BY c.nom, ens.nom";
$affectations = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container">

    <?php if ($message): ?>
        <div class="message-ok"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Formulaire d'ajout -->
    <div class="card">
        <h2>➕ Ajouter une affectation</h2>
        <form method="POST">
            <div class="form-group">
                <label>Enseignant :</label>
                <select name="id_enseignant" required>
                    <option value="">-- Choisir un enseignant --</option>
                    <?php foreach ($enseignants as $ens): ?>
                        <option value="<?php echo $ens['id']; ?>">
                            <?php echo htmlspecialchars($ens['nom'] . ' ' . $ens['prenom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Matière :</label>
                <select name="id_matiere" required>
                    <option value="">-- Choisir une matière --</option>
                    <?php foreach ($matieres as $mat): ?>
                        <option value="<?php echo $mat['id']; ?>">
                            <?php echo htmlspecialchars($mat['nom']); ?>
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
            <button type="submit" name="ajouter" class="btn btn-green">➕ Affecter</button>
        </form>
    </div>

    <!-- Liste des affectations -->
    <div class="card">
        <h2>📌 Liste des affectations</h2>
        <?php if (count($affectations) == 0): ?>
            <p>Aucune affectation enregistrée.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Enseignant</th>
                    <th>Matière</th>
                    <th>Classe</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($affectations as $aff): ?>
                <tr>
                    <td><?php echo $aff['id']; ?></td>
                    <td><?php echo htmlspecialchars($aff['enseignant_nom']); ?></td>
                    <td><?php echo htmlspecialchars($aff['matiere_nom']); ?></td>
                    <td><?php echo htmlspecialchars($aff['classe_nom']); ?></td>
                    <td>
                        <a href="affectations.php?supprimer=<?php echo $aff['id']; ?>" class="btn btn-red" onclick="return confirm('Supprimer cette affectation ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

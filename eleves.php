<?php
// Connexion à la base de données
require_once 'config/config.php';

$message = "";

// --- Ajouter un élève ---
if (isset($_POST['ajouter'])) {
    $nom    = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email  = $_POST['email'];
    $dob    = $_POST['date_naissance'];

    $sql = "INSERT INTO eleves (nom, prenom, email, date_naissance) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $email, $dob]);
    $message = "✅ Élève ajouté avec succès.";
}

// --- Supprimer un élève ---
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM eleves WHERE id = ?");
    $stmt->execute([$id]);
    $message = "✅ Élève supprimé.";
}

// --- Charger un élève pour modification ---
$eleve_modif = null;
if (isset($_GET['modifier'])) {
    $id = $_GET['modifier'];
    $stmt = $pdo->prepare("SELECT * FROM eleves WHERE id = ?");
    $stmt->execute([$id]);
    $eleve_modif = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- Enregistrer la modification ---
if (isset($_POST['enregistrer'])) {
    $id     = $_POST['id'];
    $nom    = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email  = $_POST['email'];
    $dob    = $_POST['date_naissance'];

    $sql = "UPDATE eleves SET nom=?, prenom=?, email=?, date_naissance=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $email, $dob, $id]);
    $message = "✅ Élève modifié avec succès.";
    $eleve_modif = null;
}

// --- Récupérer tous les élèves ---
$eleves = $pdo->query("SELECT * FROM eleves ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container">

    <!-- Message de confirmation -->
    <?php if ($message): ?>
        <div class="message-ok"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Formulaire d'ajout ou de modification -->
    <div class="card">
        <?php if ($eleve_modif): ?>
            <h2>✏️ Modifier un élève</h2>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $eleve_modif['id']; ?>">
                <div class="form-group">
                    <label>Nom :</label>
                    <input type="text" name="nom" value="<?php echo $eleve_modif['nom']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom :</label>
                    <input type="text" name="prenom" value="<?php echo $eleve_modif['prenom']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" name="email" value="<?php echo $eleve_modif['email']; ?>">
                </div>
                <div class="form-group">
                    <label>Date de naissance :</label>
                    <input type="date" name="date_naissance" value="<?php echo $eleve_modif['date_naissance']; ?>">
                </div>
                <button type="submit" name="enregistrer" class="btn btn-blue">💾 Enregistrer</button>
                <a href="eleves.php" class="btn btn-red">Annuler</a>
            </form>
        <?php else: ?>
            <h2>➕ Ajouter un élève</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nom :</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="form-group">
                    <label>Prénom :</label>
                    <input type="text" name="prenom" required>
                </div>
                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" name="email">
                </div>
                <div class="form-group">
                    <label>Date de naissance :</label>
                    <input type="date" name="date_naissance">
                </div>
                <button type="submit" name="ajouter" class="btn btn-green">➕ Ajouter</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Liste des élèves -->
    <div class="card">
        <h2>👨‍🎓 Liste des élèves</h2>
        <?php if (count($eleves) == 0): ?>
            <p>Aucun élève enregistré.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Date de naissance</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($eleves as $eleve): ?>
                <tr>
                    <td><?php echo $eleve['id']; ?></td>
                    <td><?php echo htmlspecialchars($eleve['nom']); ?></td>
                    <td><?php echo htmlspecialchars($eleve['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($eleve['email']); ?></td>
                    <td><?php echo $eleve['date_naissance']; ?></td>
                    <td>
                        <a href="eleves.php?modifier=<?php echo $eleve['id']; ?>" class="btn btn-blue">✏️ Modifier</a>
                        <a href="eleves.php?supprimer=<?php echo $eleve['id']; ?>" class="btn btn-red" onclick="return confirm('Supprimer cet élève ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

<?php
// Connexion à la base de données
require_once 'config/config.php';

$message = "";

// --- Ajouter un enseignant ---
if (isset($_POST['ajouter'])) {
    $nom    = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email  = $_POST['email'];
    $matiere = $_POST['specialite'];

    $sql = "INSERT INTO enseignants (nom, prenom, email, specialite) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $email, $matiere]);
    $message = "✅ Enseignant ajouté avec succès.";
}

// --- Supprimer un enseignant ---
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM enseignants WHERE id = ?");
    $stmt->execute([$id]);
    $message = "✅ Enseignant supprimé.";
}

// --- Charger un enseignant pour modification ---
$enseignant_modif = null;
if (isset($_GET['modifier'])) {
    $id = $_GET['modifier'];
    $stmt = $pdo->prepare("SELECT * FROM enseignants WHERE id = ?");
    $stmt->execute([$id]);
    $enseignant_modif = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- Enregistrer la modification ---
if (isset($_POST['enregistrer'])) {
    $id      = $_POST['id'];
    $nom     = $_POST['nom'];
    $prenom  = $_POST['prenom'];
    $email   = $_POST['email'];
    $matiere = $_POST['specialite'];

    $sql = "UPDATE enseignants SET nom=?, prenom=?, email=?, specialite=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $email, $matiere, $id]);
    $message = "✅ Enseignant modifié avec succès.";
    $enseignant_modif = null;
}

// --- Récupérer tous les enseignants ---
$enseignants = $pdo->query("SELECT * FROM enseignants ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container">

    <?php if ($message): ?>
        <div class="message-ok"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Formulaire d'ajout ou de modification -->
    <div class="card">
        <?php if ($enseignant_modif): ?>
            <h2>✏️ Modifier un enseignant</h2>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $enseignant_modif['id']; ?>">
                <div class="form-group">
                    <label>Nom :</label>
                    <input type="text" name="nom" value="<?php echo $enseignant_modif['nom']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom :</label>
                    <input type="text" name="prenom" value="<?php echo $enseignant_modif['prenom']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" name="email" value="<?php echo $enseignant_modif['email']; ?>">
                </div>
                <div class="form-group">
                    <label>Spécialité :</label>
                    <input type="text" name="specialite" value="<?php echo $enseignant_modif['specialite']; ?>">
                </div>
                <button type="submit" name="enregistrer" class="btn btn-blue">💾 Enregistrer</button>
                <a href="enseignants.php" class="btn btn-red">Annuler</a>
            </form>
        <?php else: ?>
            <h2>➕ Ajouter un enseignant</h2>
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
                    <label>Spécialité :</label>
                    <input type="text" name="specialite">
                </div>
                <button type="submit" name="ajouter" class="btn btn-green">➕ Ajouter</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Liste des enseignants -->
    <div class="card">
        <h2>👨‍🏫 Liste des enseignants</h2>
        <?php if (count($enseignants) == 0): ?>
            <p>Aucun enseignant enregistré.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Spécialité</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($enseignants as $ens): ?>
                <tr>
                    <td><?php echo $ens['id']; ?></td>
                    <td><?php echo htmlspecialchars($ens['nom']); ?></td>
                    <td><?php echo htmlspecialchars($ens['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($ens['email']); ?></td>
                    <td><?php echo htmlspecialchars($ens['specialite']); ?></td>
                    <td>
                        <a href="enseignants.php?modifier=<?php echo $ens['id']; ?>" class="btn btn-blue">✏️ Modifier</a>
                        <a href="enseignants.php?supprimer=<?php echo $ens['id']; ?>" class="btn btn-red" onclick="return confirm('Supprimer cet enseignant ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

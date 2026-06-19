<?php
// Connexion à la base de données
require_once 'config/config.php';

// Compter le nombre d'élèves
$nb_eleves = $pdo->query("SELECT COUNT(*) FROM eleves")->fetchColumn();

// Compter le nombre d'enseignants
$nb_enseignants = $pdo->query("SELECT COUNT(*) FROM enseignants")->fetchColumn();

// Compter le nombre de classes
$nb_classes = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();

// Compter le nombre de matières
$nb_matieres = $pdo->query("SELECT COUNT(*) FROM matieres")->fetchColumn();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container">

    <div class="card">
        <h2>📊 Tableau de bord</h2>
        <p>Bienvenue dans le système de gestion de l'école.</p>
    </div>

    <!-- Statistiques générales -->
    <div class="stats-grid">
        <div class="stat-box">
            <div class="nombre"><?php echo $nb_eleves; ?></div>
            <div class="label">👨‍🎓 Élèves</div>
        </div>
        <div class="stat-box">
            <div class="nombre"><?php echo $nb_enseignants; ?></div>
            <div class="label">👨‍🏫 Enseignants</div>
        </div>
        <div class="stat-box">
            <div class="nombre"><?php echo $nb_classes; ?></div>
            <div class="label">🏛️ Classes</div>
        </div>
        <div class="stat-box">
            <div class="nombre"><?php echo $nb_matieres; ?></div>
            <div class="label">📚 Matières</div>
        </div>
    </div>

    <!-- Liens rapides -->
    <div class="card">
        <h2>🔗 Accès rapide</h2>
        <p>
            <a href="eleves.php" class="btn btn-blue">Voir les élèves</a>
            &nbsp;
            <a href="enseignants.php" class="btn btn-blue">Voir les enseignants</a>
            &nbsp;
            <a href="classes.php" class="btn btn-blue">Voir les classes</a>
            &nbsp;
            <a href="matieres.php" class="btn btn-blue">Voir les matières</a>
        </p>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

<?php
require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $lieu = $_POST['lieu'];
    $theme = $_POST['theme'];
    
    $sql = "INSERT INTO camps (nom, date_debut, date_fin, lieu, theme) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$nom, $date_debut, $date_fin, $lieu, $theme])) {
        header('Location: index.php?success=1');
        exit();
    } else {
        $error = "Erreur lors de l'ajout";
    }
}

include '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Créer un nouveau camp</h5>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du camp</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_debut" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_fin" class="form-label">Date de fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="lieu" class="form-label">Lieu</label>
                    <input type="text" class="form-control" id="lieu" name="lieu" value="Antsirabe Ambohimena - Mandritsara">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="theme" class="form-label">Thème</label>
                    <input type="text" class="form-control" id="theme" name="theme">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Créer le camp
            </button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

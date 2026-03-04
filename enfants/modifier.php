<?php
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $adresse = $_POST['adresse'];
    $parent_nom = $_POST['parent_nom'];
    $parent_telephone = $_POST['parent_telephone'];
    
    $sql = "UPDATE enfants SET nom=?, prenom=?, date_naissance=?, adresse=?, parent_nom=?, parent_telephone=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$nom, $prenom, $date_naissance, $adresse, $parent_nom, $parent_telephone, $id])) {
        header('Location: index.php?success=1');
        exit();
    } else {
        $error = "Erreur lors de la modification";
    }
}

// Récupérer les données de l'enfant
$stmt = $pdo->prepare("SELECT * FROM enfants WHERE id = ?");
$stmt->execute([$id]);
$enfant = $stmt->fetch();

if(!$enfant) {
    header('Location: index.php');
    exit();
}

include '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Modifier un enfant</h5>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($enfant['nom']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($enfant['prenom']) ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="date_naissance" class="form-label">Date de naissance</label>
                <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="<?= $enfant['date_naissance'] ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="adresse" class="form-label">Adresse</label>
                <textarea class="form-control" id="adresse" name="adresse" rows="2"><?= htmlspecialchars($enfant['adresse']) ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="parent_nom" class="form-label">Nom du parent/tuteur</label>
                    <input type="text" class="form-control" id="parent_nom" name="parent_nom" value="<?= htmlspecialchars($enfant['parent_nom']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="parent_telephone" class="form-label">Téléphone du parent</label>
                    <input type="tel" class="form-control" id="parent_telephone" name="parent_telephone" value="<?= htmlspecialchars($enfant['parent_telephone']) ?>">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Mettre à jour
            </button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<?php
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $date_arrivee = $_POST['date_arrivee'];
    $role = $_POST['role'];
    
    $sql = "UPDATE moniteurs SET nom=?, prenom=?, date_naissance=?, telephone=?, email=?, date_arrivee=?, role=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$nom, $prenom, $date_naissance, $telephone, $email, $date_arrivee, $role, $id])) {
        header('Location: index.php?success=1');
        exit();
    } else {
        $error = "Erreur lors de la modification";
    }
}

// Récupérer les données du moniteur
$stmt = $pdo->prepare("SELECT * FROM moniteurs WHERE id = ?");
$stmt->execute([$id]);
$moniteur = $stmt->fetch();

if(!$moniteur) {
    header('Location: index.php');
    exit();
}

include '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Modifier un moniteur</h5>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($moniteur['nom']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($moniteur['prenom']) ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_naissance" class="form-label">Date de naissance</label>
                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="<?= $moniteur['date_naissance'] ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_arrivee" class="form-label">Date d'arrivée</label>
                    <input type="date" class="form-control" id="date_arrivee" name="date_arrivee" value="<?= $moniteur['date_arrivee'] ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="tel" class="form-control" id="telephone" name="telephone" value="<?= htmlspecialchars($moniteur['telephone']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($moniteur['email']) ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="role" class="form-label">Rôle</label>
                <select class="form-select" id="role" name="role">
                    <option value="Moniteur" <?= $moniteur['role'] == 'Moniteur' ? 'selected' : '' ?>>Moniteur</option>
                    <option value="Monitrice" <?= $moniteur['role'] == 'Monitrice' ? 'selected' : '' ?>>Monitrice</option>
                    <option value="Responsable" <?= $moniteur['role'] == 'Responsable' ? 'selected' : '' ?>>Responsable</option>
                    <option value="Animateur" <?= $moniteur['role'] == 'Animateur' ? 'selected' : '' ?>>Animateur</option>
                    <option value="Animatrice" <?= $moniteur['role'] == 'Animatrice' ? 'selected' : '' ?>>Animatrice</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Mettre à jour
            </button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<?php
require_once '../config/database.php';

// Récupérer la liste des moniteurs
$stmt = $pdo->query("SELECT id, nom, prenom FROM moniteurs ORDER BY nom, prenom");
$moniteurs = $stmt->fetchAll();

// Récupérer la liste des camps
$stmt = $pdo->query("SELECT id, nom, date_debut FROM camps ORDER BY date_debut DESC");
$camps = $stmt->fetchAll();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $moniteur_id = $_POST['moniteur_id'] ?: null;
    $camp_id = $_POST['camp_id'] ?: null;
    
    $sql = "INSERT INTO groupes (nom, moniteur_id, camp_id) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$nom, $moniteur_id, $camp_id])) {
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
        <h5 class="mb-0">Créer un nouveau groupe</h5>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du groupe</label>
                <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: Les Écureuils, Groupe A, ..." required>
            </div>
            
            <div class="mb-3">
                <label for="moniteur_id" class="form-label">Moniteur responsable</label>
                <select class="form-select" id="moniteur_id" name="moniteur_id">
                    <option value="">-- Sélectionner un moniteur --</option>
                    <?php foreach($moniteurs as $moniteur): ?>
                        <option value="<?= $moniteur['id'] ?>">
                            <?= htmlspecialchars($moniteur['prenom'] . ' ' . $moniteur['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="camp_id" class="form-label">Camp associé</label>
                <select class="form-select" id="camp_id" name="camp_id">
                    <option value="">-- Sélectionner un camp --</option>
                    <?php foreach($camps as $camp): ?>
                        <option value="<?= $camp['id'] ?>">
                            <?= htmlspecialchars($camp['nom']) ?> (<?= date('d/m/Y', strtotime($camp['date_debut'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Créer le groupe
            </button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

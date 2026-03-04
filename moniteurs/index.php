<?php
require_once '../config/database.php';

// Récupérer tous les moniteurs
$stmt = $pdo->query("SELECT * FROM moniteurs ORDER BY nom, prenom");
$moniteurs = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Liste des moniteurs</h5>
        <a href="ajouter.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouveau moniteur
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom complet</th>
                        <th>Âge</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date arrivée</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($moniteurs as $moniteur): 
                        $age = date_diff(date_create($moniteur['date_naissance']), date_create('today'))->y;
                    ?>
                    <tr>
                        <td><?= $moniteur['id'] ?></td>
                        <td><?= htmlspecialchars($moniteur['prenom'] . ' ' . $moniteur['nom']) ?></td>
                        <td><?= $age ?> ans</td>
                        <td><?= htmlspecialchars($moniteur['telephone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($moniteur['email'] ?? '-') ?></td>
                        <td>
                            <span class="badge bg-info"><?= htmlspecialchars($moniteur['role'] ?? 'Moniteur') ?></span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($moniteur['date_arrivee'])) ?></td>
                        <td>
                            <a href="modifier.php?id=<?= $moniteur['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="supprimer.php?id=<?= $moniteur['id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce moniteur ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

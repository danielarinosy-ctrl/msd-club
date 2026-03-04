<?php
require_once '../config/database.php';

// Récupérer tous les groupes avec moniteurs et camps
$sql = "SELECT g.*, 
               m.nom as moniteur_nom, m.prenom as moniteur_prenom,
               c.nom as camp_nom,
               (SELECT COUNT(*) FROM inscriptions WHERE groupe_id = g.id) as nb_enfants
        FROM groupes g
        LEFT JOIN moniteurs m ON g.moniteur_id = m.id
        LEFT JOIN camps c ON g.camp_id = c.id
        ORDER BY c.date_debut DESC, g.nom";
$stmt = $pdo->query($sql);
$groupes = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Gestion des groupes</h5>
        <a href="ajouter.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouveau groupe
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Groupe</th>
                        <th>Camp</th>
                        <th>Moniteur responsable</th>
                        <th>Nombre d'enfants</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($groupes as $groupe): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($groupe['nom']) ?></strong></td>
                        <td><?= htmlspecialchars($groupe['camp_nom'] ?? '-') ?></td>
                        <td>
                            <?php if($groupe['moniteur_prenom']): ?>
                                <span class="badge bg-primary">
                                    <?= htmlspecialchars($groupe['moniteur_prenom'] . ' ' . $groupe['moniteur_nom']) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-secondary">Non assigné</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-info"><?= $groupe['nb_enfants'] ?> enfants</span>
                        </td>
                        <td>
                            <a href="modifier.php?id=<?= $groupe['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="voir.php?id=<?= $groupe['id'] ?>" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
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

<?php
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

// Récupérer les infos du camp
$stmt = $pdo->prepare("SELECT * FROM camps WHERE id = ?");
$stmt->execute([$id]);
$camp = $stmt->fetch();

if(!$camp) {
    header('Location: index.php');
    exit();
}

// Récupérer les inscriptions avec détails
$sql = "SELECT i.*, e.nom as enfant_nom, e.prenom as enfant_prenom, 
               g.nom as groupe_nom, m.nom as moniteur_nom, m.prenom as moniteur_prenom
        FROM inscriptions i
        JOIN enfants e ON i.enfant_id = e.id
        LEFT JOIN groupes g ON i.groupe_id = g.id
        LEFT JOIN moniteurs m ON g.moniteur_id = m.id
        WHERE i.camp_id = ?
        ORDER BY e.nom, e.prenom";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$inscriptions = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Détails du camp : <?= htmlspecialchars($camp['nom']) ?></h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <strong>Dates :</strong><br>
                <?= date('d/m/Y', strtotime($camp['date_debut'])) ?> - <?= date('d/m/Y', strtotime($camp['date_fin'])) ?>
            </div>
            <div class="col-md-3">
                <strong>Lieu :</strong><br>
                <?= htmlspecialchars($camp['lieu'] ?? '-') ?>
            </div>
            <div class="col-md-3">
                <strong>Thème :</strong><br>
                <span class="badge bg-info"><?= htmlspecialchars($camp['theme'] ?? 'Général') ?></span>
            </div>
            <div class="col-md-3">
                <strong>Participants :</strong><br>
                <?= count($inscriptions) ?> enfants inscrits
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Inscriptions et suivi financier</h5>
        <a href="inscrire.php?camp_id=<?= $id ?>" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle"></i> Inscrire un enfant
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Enfant</th>
                        <th>Groupe</th>
                        <th>Moniteur</th>
                        <th>Cotisation</th>
                        <th>Payé</th>
                        <th>Solde</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_cotisation = 0;
                    $total_paye = 0;
                    foreach($inscriptions as $inscription): 
                        $solde = $inscription['montant_cotisation'] - $inscription['montant_paye'];
                        $total_cotisation += $inscription['montant_cotisation'];
                        $total_paye += $inscription['montant_paye'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($inscription['prenom'] . ' ' . $inscription['enfant_nom']) ?></td>
                        <td><?= htmlspecialchars($inscription['groupe_nom'] ?? '-') ?></td>
                        <td><?= $inscription['moniteur_prenom'] ? htmlspecialchars($inscription['moniteur_prenom'] . ' ' . $inscription['moniteur_nom']) : '-' ?></td>
                        <td><?= number_format($inscription['montant_cotisation'], 0, ',', ' ') ?> Ar</td>
                        <td><?= number_format($inscription['montant_paye'], 0, ',', ' ') ?> Ar</td>
                        <td>
                            <?php if($solde > 0): ?>
                                <span class="text-danger"><?= number_format($solde, 0, ',', ' ') ?> Ar</span>
                            <?php else: ?>
                                <span class="text-success">Payé</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="paiement.php?inscription_id=<?= $inscription['id'] ?>" class="btn btn-sm btn-success">
                                <i class="bi bi-cash"></i>
                            </a>
                            <a href="modifier_inscription.php?id=<?= $inscription['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-info">
                        <th colspan="3">Totaux</th>
                        <th><?= number_format($total_cotisation, 0, ',', ' ') ?> Ar</th>
                        <th><?= number_format($total_paye, 0, ',', ' ') ?> Ar</th>
                        <th><?= number_format($total_cotisation - $total_paye, 0, ',', ' ') ?> Ar</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

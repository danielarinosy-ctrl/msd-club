
<?php
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

$sql = "DELETE FROM moniteurs WHERE id = ?";
$stmt = $pdo->prepare($sql);

if($stmt->execute([$id])) {
    header('Location: index.php?success=2');
} else {
    header('Location: index.php?error=1');
}
exit();
?>

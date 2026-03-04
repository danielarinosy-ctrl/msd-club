<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSD Club - Gestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/msd-club/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="/msd-club/index.php">
                <i class="bi bi-people-fill"></i> MSD Club
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/msd-club/moniteurs/index.php">
                            <i class="bi bi-person-badge"></i> Moniteurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/msd-club/enfants/index.php">
                            <i class="bi bi-people"></i> Enfants
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/msd-club/camps/index.php">
                            <i class="bi bi-calendar-event"></i> Camps
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/msd-club/groupes/index.php">
                            <i class="bi bi-diagram-3"></i> Groupes
                        </a>
                    </li>
                </ul>
                <div class="d-flex">
                    <button id="theme-toggle" class="btn btn-link nav-link" onclick="toggleTheme()">🌙</button>
                </div>
            </div>
        </div>
    </nav>
    <div class="container mt-4">

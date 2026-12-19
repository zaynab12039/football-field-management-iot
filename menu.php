<!-- menu.php --> 
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Menu</title>
  <!-- Bootstrap CSS + FontAwesome -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <style>
    .navbar {
      background-color: #1e3a8a; /* Bleu foncé */
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 1.3rem;
      display: flex;
      align-items: center;
    }

    .navbar-brand img {
      height: 60px;
      width: auto;
      margin-right: 10px;
      border-radius: 8px;
    }

    .nav-link {
      color: #ffffff !important;
      transition: all 0.2s ease-in-out;
      font-size: 0.95rem;
      padding: 8px 12px;
    }

    .nav-link:hover, .dropdown-item:hover {
      background-color: #3b82f6;
      color: #fff !important;
      border-radius: 4px;
    }

    .dropdown-menu {
      background-color: #1e3a8a;
      border: none;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .dropdown-item {
      color: #ffffff;
      font-size: 0.9rem;
    }

    .navbar-toggler {
      border-color: #ffffff;
    }

    .nav-link.text-warning {
      color: #ffc107 !important;
    }

    .nav-link.text-warning:hover {
      background-color: #ffc107;
      color: #1e3a8a !important;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <img src="images/stip_logo.jpg" alt="Logo"> Stip Tournoi
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mr-auto">

        <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Accueil</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="joueurDropdown" role="button" data-toggle="dropdown">
            <i class="fas fa-calendar-alt"></i> Réservations
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="reservation.php"><i class="fas fa-calendar-alt"></i> Ajouter Réservation</a>
            <a class="dropdown-item" href="liste_reservations.php"><i class="fas fa-list"></i> Liste Réservations</a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="joueurDropdown" role="button" data-toggle="dropdown">
            <i class="fas fa-user"></i> Joueurs
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="ajouter_joueur.php"><i class="fas fa-user-plus"></i> Ajouter joueur</a>
            <a class="dropdown-item" href="liste_joueur.php"><i class="fas fa-list"></i> Liste joueur</a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="joueurDropdown" role="button" data-toggle="dropdown">
            <i class="fas fa-users"></i> Équipes
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="cree_equipe.php"><i class="fas fa-users"></i> Créer Équipes</a>
            <a class="dropdown-item" href="liste_equipes.php"><i class="fas fa-list"></i> Liste des Équipes</a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="tournoiDropdown" role="button" data-toggle="dropdown">
            <i class="fas fa-trophy"></i> Tournois
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="creer_tournoi.php"><i class="fas fa-plus-circle"></i> Créer tournoi</a>
            <a class="dropdown-item" href="liste_tournois.php"><i class="fas fa-list"></i> Liste tournois</a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="utilisateurDropdown" role="button" data-toggle="dropdown">
            <i class="fas fa-user-cog"></i> Utilisateurs
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="user_creation.php"><i class="fas fa-user-plus"></i> Gérer les utilisateurs</a>
            <a class="dropdown-item" href="liste_utilisateur.php"><i class="fas fa-list"></i> Liste des utilisateurs</a>
          </div>
        </li>

        <li class="nav-item"><a class="nav-link" href="organisation.php"><i class="fas fa-calendar-check"></i> Organisation</a></li>
        <li class="nav-item"><a class="nav-link" href="statistiques.php"><i class="fas fa-chart-line"></i> Statistiques</a></li>
        <li class="nav-item"><a class="nav-link" href="heatmap_terrain.php"><i class="fas fa-fire-alt"></i> Carte de chaleur</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>

      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

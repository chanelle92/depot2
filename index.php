<?php
// 🔌 On importe le fichier de connexion à la base de données
require 'config.php';

// 🔍 On récupère les valeurs envoyées par le formulaire (GET)
// Si l'utilisateur ne remplit rien, on met une valeur vide ''
$depart = $_GET['depart'] ?? '';
$arrivee = $_GET['arrivee'] ?? '';
$date = $_GET['date'] ?? '';

// 🧠 Construction de la requête SQL dynamique
// "WHERE 1" permet d'ajouter facilement des conditions après
$sql = "SELECT * FROM trajets WHERE 1";

// 📍 Si l'utilisateur a rempli "départ"
if (!empty($depart)) {
    // LIKE permet de chercher même si c'est partiel
    $sql .= " AND depart LIKE :depart";
}

// 📍 Si l'utilisateur a rempli "arrivée"
if (!empty($arrivee)) {
    $sql .= " AND arrivee LIKE :arrivee";
}

// 📅 Si l'utilisateur a choisi une date
if (!empty($date)) {
    $sql .= " AND date_trajet = :date";
}

// 🔄 Trier les résultats par date + limiter à 6 résultats
$sql .= " ORDER BY date_trajet ASC LIMIT 6";

// 🛡️ Préparation sécurisée (évite les injections SQL)
$stmt = $pdo->prepare($sql);

// 🔗 On associe les valeurs aux paramètres SQL
if (!empty($depart)) {
    $stmt->bindValue(':depart', "%$depart%");
}
if (!empty($arrivee)) {
    $stmt->bindValue(':arrivee', "%$arrivee%");
}
if (!empty($date)) {
    $stmt->bindValue(':date', $date);
}

// ▶️ Exécution de la requête
$stmt->execute();

// 📦 On récupère tous les résultats sous forme de tableau
$trajets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<!-- 🏷️ Titre de la page -->
<title>VoyageCollab</title>

<style>

/* 🎨 Style global du body */
body{
  background:#0b1220; /* couleur sombre */
  color:white;        /* texte blanc */
  font-family:Arial;
  margin:0;
}

/* 🔝 HEADER */
header{
  padding:20px;
  display:flex;
  justify-content:space-between; /* espace entre logo et boutons */
  align-items:center;
  background:#111a2e;
}

/* 🏷️ Titre */
h1{margin:0;}

/* 🎯 Boutons */
.btn{
  padding:10px 15px;
  border:none;
  border-radius:20px;
  cursor:pointer;
}

/* 🌟 Bouton principal */
.btn-primary{
  background:#7c5cff;
  color:white;
}

/* 🔍 FORMULAIRE DE RECHERCHE */
.search{
  display:flex;
  gap:10px;
  padding:20px;
}

/* 🧾 Champs de saisie */
.search input{
  padding:10px;
  border-radius:10px;
  border:none;
}

/* 📦 Grille des trajets */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
  gap:20px;
  padding:20px;
}

/* 🧱 Carte d’un trajet */
.card{
  background:#111a2e;
  padding:15px;
  border-radius:15px;
  transition:0.3s;
}

/* ✨ Effet au survol */
.card:hover{
  transform:scale(1.03);
}

/* 💰 Prix */
.price{
  font-weight:bold;
  color:#37d5ff;
}

</style>
</head>

<body>

<!-- 🔝 HEADER -->
<header>
  <h1>🚗 VoyageCollab</h1>

  <!-- Boutons -->
  <div>
    <a href="connexion.php" class="btn">Connexion</a>
    <a href="inscription.php" class="btn btn-primary">Inscription</a>
  </div>
</header>

<!-- 🔍 FORMULAIRE DE RECHERCHE -->
<form method="GET" class="search">

  <!-- Champ départ -->
  <input type="text" name="depart" placeholder="Départ" value="<?= $depart ?>">

  <!-- Champ arrivée -->
  <input type="text" name="arrivee" placeholder="Arrivée" value="<?= $arrivee ?>">

  <!-- Champ date -->
  <input type="date" name="date" value="<?= $date ?>">

  <!-- Bouton -->
  <button class="btn btn-primary">Rechercher</button>

</form>

<!-- 🔥 Titre -->
<h2 style="padding-left:20px;">🔥 Trajets disponibles</h2>

<!-- 📦 Liste des trajets -->
<div class="grid">

<?php if(empty($trajets)): ?>
  <!-- 😢 Message si aucun résultat -->
  <p style="padding:20px;">Aucun trajet trouvé 😢</p>
<?php endif; ?>

<?php foreach($trajets as $t): ?>
  <!-- 🧱 Carte trajet -->
  <div class="card">

    <!-- 📍 Trajet -->
    <h3><?= $t['depart'] ?> → <?= $t['arrivee'] ?></h3>

    <!-- 📅 Date -->
    <p>📅 <?= $t['date_trajet'] ?></p>

    <!-- ⏰ Heure -->
    <p>⏰ <?= $t['heure'] ?></p>

    <!-- 👥 Places -->
    <p>👥 <?= $t['places'] ?> places</p>

    <!-- 💰 Prix -->
    <p class="price"><?= $t['prix'] ?> FCFA</p>

    <!-- 🎯 Bouton -->
    <button class="btn btn-primary">Réserver</button>

  </div>
<?php endforeach; ?>

</div>

</body>
</html>
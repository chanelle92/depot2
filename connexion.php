<?php
require 'config.php';

// 🟢 Démarrer session
session_start();

// 🟢 Si formulaire envoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // 🔍 Rechercher utilisateur
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    // 🔐 Vérification mot de passe
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];

        header("Location: index.php");
        exit();

    } else {
        $error = "❌ Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion - VoyageCollab</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#0b1220;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:white;
}

/* Carte */
.form-container{
    background:#111a2e;
    padding:40px;
    border-radius:20px;
    width:350px;
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
}

/* Titre */
h2{
    text-align:center;
    margin-bottom:20px;
}

/* Champs */
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:10px;
    outline:none;
}

/* Bouton */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#7c5cff;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#6a4ee6;
}

/* Lien */
a{
    color:#37d5ff;
    text-decoration:none;
}

/* Erreur */
.error{
    background:#ff4d6d;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
    text-align:center;
}

/* petit texte */
.small{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}
</style>

</head>

<body>

<div class="form-container">

    <h2>🔐 Connexion</h2>

    <!-- ⚠️ Message erreur -->
    <?php if(isset($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <!-- 📋 FORMULAIRE -->
    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Mot de passe" required>

        <button type="submit">Se connecter</button>

    </form>

    <div class="small">
        Pas de compte ?
        <a href="inscriptin.php">S'inscrire</a>
    </div>

</div>

</body>
</html>
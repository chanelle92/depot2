<?php
require 'config.php';

// 🟢 Vérifie si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 🔐 Hash mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (nom, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $email, $hashedPassword]);

        header("Location: login.php");
        exit();

    } catch (PDOException $e) {
        $error = "⚠️ Email déjà utilisé";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription - VoyageCollab</title>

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

/* Carte formulaire */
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
    margin-top:10px;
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
</style>

</head>

<body>

<div class="form-container">

    <h2>📝 Inscription</h2>

    <!-- ⚠️ Message d'erreur -->
    <?php if(isset($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <!-- 📋 FORMULAIRE -->
    <form method="POST">

        <input type="text" name="nom" placeholder="Nom complet" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Mot de passe" required>

        <button type="submit">S'inscrire</button>

    </form>

    <p style="text-align:center; margin-top:15px;">
        Déjà un compte ?
        <a href="connexion.php">Se connecter</a>
    </p>

</div>

</body>
</html>
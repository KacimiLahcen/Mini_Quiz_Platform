<?php
session_start();
require '../config/database.php';
require '../config/csrf.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

//check the csrf
    if ( !isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        // die("CSRF TOKEN INVALIDE");
        $errors[] = "Requête invalide.";

    }
 
    
   

    // get and analyse  inputs data
    $nom = trim($_POST['nom']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $role = $_POST['role'];




    // ici la validatiion basique
    if (empty($nom) || empty($email) || empty($password) || empty($role)) {
        $errors[] = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide.";
    }


    //verificaion de role (avoid devtools modifications)
    $allowed_roles = ['etudiant', 'enseignant'];
if (!in_array($role, $allowed_roles, true)) {
    $errors[] = "Rôle invalide.";
}




    // verfy if email already existe 
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND deleted_at IS NULL");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "Email already used.";
    }

// if no erreurs :then go  hash password et insérer user
    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_ARGON2ID);

        $stmt = $pdo->prepare("INSERT INTO users (nom, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$nom, $email, $password_hash, $role]);

        $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";

         // destroy it after validatiion
    
    unset($_SESSION['csrf_token']);

    
    }


}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #fff3e6, #ffffff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-box {
            background-color: #ffffff;
            width: 380px;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(255, 140, 0, 0.25);
        }

        .register-box h2 {
            text-align: center;
            color: #ff8c00;
            margin-bottom: 25px;
            letter-spacing: 0.5px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #444;
            font-weight: 600;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            border-color: #ff8c00;
            outline: none;
            box-shadow: 0 0 4px rgba(255, 140, 0, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #ff8c00;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #ffa733;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #666;
        }

        .login-link a {
            color: #ff8c00;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .message { margin-bottom: 15px; font-weight: 600; text-align: center; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Créer un compte</h2>



    <!-- Display errors or success -->
    <?php
    if (!empty($errors)) {
        foreach ($errors as $err) {
            // echo "<div class='message error'>$err</div>";
            //with xss :
            echo "<div class='message error'>" . htmlspecialchars($err, ENT_QUOTES, 'UTF-8') . "</div>";
        }
    }
    
    if ($success) {
        //with XSS:
        echo "<div class='message success'>" . htmlspecialchars($success, ENT_QUOTES, 'UTF-8') . "</div>";
    }
    ?>











    <form method="POST" action="">
        <!-- csrf token -->
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" placeholder="Votre nom complet"
        value="<?= htmlspecialchars($nom ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="exemple@email.com"
        value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>

        <label for="role">Rôle</label>
        <select id="role" name="role" required>
            <option value="">Sélectionnez votre rôle</option>
            <option value="etudiant" <?= ($role ?? '') === 'etudiant' ? 'selected' : '' ?>>Étudiant</option>
            <option value="enseignant" <?= ($role ?? '') === 'enseignant' ? 'selected' : '' ?>>Enseignant</option>
        </select>

        <button type="submit">S'inscrire</button>
    </form>

    <div class="login-link">
        Déjà inscrit ?
        <a href="login.php">Cliquez ici pour vous connecter</a>
    </div>
</div>



</body>
</html>





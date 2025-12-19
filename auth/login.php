<?php
session_start();

require '../config/database.php';
require '../config/csrf.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF CHECK
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        // die("CSRF TOKEN INVALIDE");
        $errors[] = "Something went wrong (CSRF)";

    }


    // get inputs
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // validation
    if (empty($email) || empty($password)) {
        $errors[] = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide.";
    }

    // check user
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id, nom, password_hash, role FROM users WHERE email = ? AND deleted_at IS NULL");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = "Email ou mot de passe incorrect.";
        } else {
            // LOGIN SUCCESS
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            $_SESSION['last_activity'] = time();


            
    // destroy csrf after use
    unset($_SESSION['csrf_token']);
            

            // redirect by role
            if ($user['role'] === 'enseignant') {
                header('Location: ../enseignant/dashboard.php');
            } else {
                header('Location: ../etudiant/dashboard.php');
            }
            exit;
        }
    }
}
?>














<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #ff9800, #ffb74d);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .login-container h2 {
            color: #ff9800;
            margin-bottom: 20px;
        }

        .login-container input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .login-container input:focus {
            outline: none;
            border-color: #ff9800;
        }

        .login-container button {
            width: 100%;
            padding: 12px;
            background-color: #ff9800;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        .login-container button:hover {
            background-color: #fb8c00;
        }

        .register-link {
            margin-top: 15px;
            font-size: 14px;
        }

        .register-link a {
            color: #ff9800;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <h2>Login</h2>


<?php
// if (!empty($errors)) {
//     foreach ($errors as $err) {
//         echo "<p style='color:red;'>" . htmlspecialchars($err, ENT_QUOTES, 'UTF-8') . "</p>";
//     }
// }
?>

<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $err): ?>
        <p style="color:red;">
            <?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endforeach; ?>
<?php endif; ?>




        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
            
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>    
        </form>

        <div class="register-link">
            Not registered yet?
            <a href="register.php">Create an account</a>
        </div>
    </div>

</body>
</html>

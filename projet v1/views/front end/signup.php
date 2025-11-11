<?php
require_once __DIR__ . '/../../bd.php';
$db = Bd::getConnexion();

if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $check = $db->prepare("SELECT id FROM account WHERE email = ?");
    $check->execute([$email]);
    
    if ($check->fetch()) {
        echo "<script>alert('Cet email est déjà utilisé');</script>";
    } else {
        $stmt = $db->prepare("INSERT INTO account (Fname, email, pass) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $email, $pass])) {
            header("Location: login.php");
            exit;
        } else {
            echo "<script>alert('Erreur lors de l\\'inscription');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inscription - ReUseMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #FF8C00 0%, #FFA500 50%, #FFD700 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
            background-size: cover;
        }
        
        .signup-container {
            display: flex;
            width: 900px;
            height: 550px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            position: relative;
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .brand-section {
            flex: 1;
            background: linear-gradient(135deg, #FF8C00 0%, #FFA500 100%);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .brand-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        }
        
        .brand-logo {
            font-size: 3rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #FFFFFF, #FFF8E1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.2));
        }
        
        .brand-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        
        .brand-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            max-width: 300px;
            line-height: 1.6;
        }
        
        .form-section {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .form-title {
            font-size: 1.8rem;
            color: #FF8C00;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 600;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #FFA500;
            font-size: 1.1rem;
        }
        
        .form-input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #FFE0B2;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #FFF8E1;
        }
        
        .form-input:focus {
            border-color: #FFA500;
            box-shadow: 0 0 0 3px rgba(255, 165, 0, 0.2);
            outline: none;
            background: white;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #FFA500, #FF8C00);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 5px 15px rgba(255, 165, 0, 0.4);
        }
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 165, 0, 0.6);
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #FF8C00;
        }
        
        .login-link a {
            color: #FFA500;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .login-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #FFA500;
            transition: width 0.3s ease;
        }
        
        .login-link a:hover::after {
            width: 100%;
        }
        
        .alert-message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
            background: rgba(255, 107, 107, 0.1);
            border: 1px solid #FF6B6B;
            color: #c33;
            display: none;
        }
        
        @media (max-width: 768px) {
            .signup-container {
                flex-direction: column;
                width: 100%;
                height: auto;
            }
            
            .brand-section {
                padding: 30px;
            }
            
            .form-section {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="brand-section">
            <div class="brand-logo">
                <i class="fas fa-leaf"></i>
            </div>
            <h1 class="brand-title">ReUseMe</h1>
            <p class="brand-subtitle">Rejoignez notre communauté et donnez une seconde vie aux objets et réduisez votre impact environnemental.</p>
        </div>
        
        <div class="form-section">
            <h2 class="form-title">Inscription</h2>
            
            <div class="alert-message" id="alertMessage"></div>
            
            <form method="post">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="Nom complet" class="form-input" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" class="form-input" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Mot de passe" class="form-input" required>
                </div>
                
                <button type="submit" name="signup" class="submit-btn">S'inscrire</button>
            </form>
            
            <div class="profile-link">
                Déjà un compte ? <a href="profile.php">Se connecter</a>
            </div>
        </div>
    </div>

    <script>
        // Gestion des messages d'alerte PHP
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('error')) {
                const errorMessage = urlParams.get('error');
                showAlert(errorMessage);
            }
        };

        function showAlert(message) {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.textContent = message;
            alertDiv.style.display = 'block';
            
            setTimeout(() => {
                alertDiv.style.display = 'none';
            }, 5000);
        }
    </script>
</body>
</html>
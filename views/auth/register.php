<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SuiviBudget - Inscription</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #020817;
            position: relative;
            color: white;
            padding: 40px 20px;
        }

        /* Background effect */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, rgba(37, 99, 235, 0.15), transparent 60%);
            filter: blur(20px);
            top: 0;
            left: 0;
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* Bouton retour */
        .back-home {
            position: fixed;
            top: 25px;
            left: 25px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            padding: 10px 18px;
            border-radius: 40px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.15);
            z-index: 100;
        }

        .back-home:hover {
            background: rgba(37, 99, 235, 0.6);
            transform: translateX(-3px);
        }

        .logo-box {
            width: 58px;
            height: 58px;
            background: #2563eb;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            box-shadow: 0 0 20px rgba(37, 99, 235, .45);
            cursor: pointer;
            transition: 0.3s;
        }

        .logo-box:hover {
            transform: scale(1.05);
        }

        .logo-box i {
            font-size: 24px;
            color: white;
        }

        .brand {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            cursor: pointer;
            background: linear-gradient(135deg, #fff, #60a5fa);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .subtitle {
            color: #94a3b8;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .register-card {
            width: 100%;
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 35px;
            text-align: left;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .35);
        }

        .register-card h2 {
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .register-card p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #cbd5e1;
        }

        .input-box {
            position: relative;
        }

        .input-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 14px 14px 14px 42px;
            border: none;
            outline: none;
            border-radius: 10px;
            background: #1e293b;
            color: white;
            font-size: 14px;
            transition: .3s;
        }

        input:focus {
            border: 1px solid #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .2);
        }

        .btn {
            width: 100%;
            border: none;
            background: #2563eb;
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
            margin-top: 10px;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #94a3b8;
            font-size: 14px;
        }

        .login-link a {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Messages d'erreur/succès */
        .error-message {
            background: rgba(220, 38, 38, 0.2);
            border: 1px solid rgba(220, 38, 38, 0.5);
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
            color: #ef4444;
            font-size: 13px;
            text-align: center;
        }

        .success-message {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.5);
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
            color: #4ade80;
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 480px) {
            body {
                padding: 20px 15px;
            }

            .register-card {
                padding: 25px;
            }

            .brand {
                font-size: 28px;
            }

            .back-home {
                top: 15px;
                left: 15px;
                padding: 6px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- Bouton retour à l'accueil -->
    <a href="<?= BASE_URL ?>/home" class="back-home">
        <i class="fa-solid fa-arrow-left"></i> Retour à l'accueil
    </a>

    <div class="container">

        <a href="<?= BASE_URL ?>/home" style="text-decoration: none;">
            <div class="logo-box">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <div class="brand">SuiviBudget</div>
        </a>

        <div class="subtitle">Créez votre compte pour commencer à gérer vos finances</div>

        <div class="register-card">
            <h2>Inscription</h2>
            <p>Rejoignez des milliers d'utilisateurs.</p>

            <!-- Messages flash -->
            <?php if(isset($_SESSION['error'])): ?>
                <div class="error-message">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION['success'])): ?>
                <div class="success-message">
                    <i class="fa-solid fa-circle-check"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/auth/register">

                <div class="form-group">
                    <label>Nom complet</label>
                    <div class="input-box">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="nom" placeholder="Jean Dupont" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <div class="input-box">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="email" name="email" placeholder="jean@exemple.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Mot de passe</label>
                    <div class="input-box">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirmer le mot de passe</label>
                    <div class="input-box">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="confirm_password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn">
                    S'inscrire →
                </button>

            </form>

            <div class="login-link">
                Déjà un compte ?
                <a href="<?= BASE_URL ?>/auth/login">Se connecter</a>
            </div>

        </div>

    </div>

</body>
</html>
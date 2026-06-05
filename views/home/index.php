<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuiviBudget - Gérez votre budget facilement</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        }

        body {
            background: #050816;
            color: white;
            overflow-x: hidden;
        }

        /* HEADER */
        header {
            width: 100%;
            padding: 20px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #060b1f;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            background: linear-gradient(135deg, #9bb6ff, #667eea);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        nav a {
            text-decoration: none;
            color: #d1d5db;
            margin: 0 15px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #3b82f6;
        }

        .btn {
            background: linear-gradient(135deg, #9bb6ff, #667eea);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            font-size: 14px;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #9bb6ff;
            color: #9bb6ff;
        }

        .btn-outline:hover {
            background: #9bb6ff;
            color: black;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(155, 182, 255, 0.3);
        }

        /* HERO */
        .hero {
            min-height: 100vh;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 80px;
            background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.15), transparent 40%),
                        radial-gradient(circle at right, rgba(59, 130, 246, 0.12), transparent 35%);
        }

        .hero-text {
            width: 45%;
        }

        .hero-text h1 {
            font-size: 65px;
            line-height: 1.3;
            margin-bottom: 25px;
            background: linear-gradient(135deg, #fff, #9bb6ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-text p {
            color: #9ca3af;
            line-height: 1.8;
            margin-bottom: 30px;
            font-size: 18px;
        }

        .hero-image {
            width: 42%;
            position: relative;
        }

        .hero-image img {
            width: 100%;
            border-radius: 20px;
            border: 8px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 40px rgba(0, 255, 255, 0.15);
        }

        .mini-card {
            position: absolute;
            bottom: -15px;
            left: -20px;
            background: #1f2937;
            padding: 15px 20px;
            border-radius: 15px;
            width: 180px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }

        .mini-card p {
            color: #9ca3af;
            font-size: 14px;
        }

        .mini-card h3 {
            margin-top: 5px;
            color: #60a5fa;
        }

        /* FEATURES */
        .modern-features {
            padding: 100px 80px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 42px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #fff, #9bb6ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .section-title p {
            color: #9ca3af;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: #161b28;
            border-radius: 20px;
            padding: 25px;
            transition: 0.3s;
            overflow: hidden;
        }

        .feature-card:hover {
            transform: translateY(-8px);
        }

        .feature-card h3 {
            margin-bottom: 15px;
            font-size: 20px;
            color: #9bb6ff;
        }

        .feature-card p {
            color: #b0b0b0;
            line-height: 1.7;
        }

        .feature-card.large {
            grid-column: span 2;
            min-height: 320px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .feature-card.large img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 15px;
            margin-top: 20px;
        }

        .feature-card.small {
            min-height: 150px;
        }

        .feature-card.blue {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            grid-column: span 2;
        }

        .users {
            display: flex;
            margin-top: 20px;
        }

        .users img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid #161b28;
            margin-left: -10px;
        }

        /* STATS */
        .stats {
            background: #0b1020;
            padding: 70px 20px;
            display: flex;
            justify-content: space-around;
            text-align: center;
            flex-wrap: wrap;
            gap: 40px;
        }

        .stats-box {
            margin: 0 20px;
        }

        .stats-box h2 {
            color: #dbeafe;
            font-size: 44px;
        }

        .stats-box p {
            color: #9ca3af;
            margin-top: 10px;
            font-size: 14px;
            letter-spacing: 2px;
        }

        /* CTA */
        .cta {
            padding: 100px 20px;
        }

        .cta-box {
            width: 70%;
            margin: auto;
            background: linear-gradient(to right, #1f2937, #374151);
            padding: 60px;
            border-radius: 25px;
            text-align: center;
        }

        .cta-box h2 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .cta-box p {
            color: #d1d5db;
            margin-bottom: 30px;
            font-size: 18px;
        }

        /* FOOTER */
        .footer {
            padding: 60px 80px 20px;
            border-top: 2px solid #0ea5ff;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 40px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-box {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .footer-box h2 {
            font-size: 24px;
            background: linear-gradient(135deg, #9bb6ff, #667eea);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .footer-box h3 {
            font-size: 16px;
            color: #9bb6ff;
        }

        .footer-box p {
            color: #9ca3af;
            line-height: 1.7;
            max-width: 300px;
        }

        .footer-box a {
            color: #d1d5db;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer-box a:hover {
            color: #3b82f6;
        }

        .socials {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .socials span {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #1f2937;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .socials span:hover {
            background: #3b82f6;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
        }

        .footer-bottom a {
            margin: 0 10px;
            text-decoration: none;
            color: #9ca3af;
        }

        .footer-bottom a:hover {
            color: #3b82f6;
        }

        .footer-bottom p {
            margin-top: 10px;
            color: #6b7280;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 10px;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                padding: 50px 20px;
            }

            .hero-text, .hero-image {
                width: 100%;
            }

            .hero-text {
                margin-bottom: 50px;
            }

            .hero-text h1 {
                font-size: 45px;
            }

            .modern-features {
                padding: 60px 20px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .feature-card.large,
            .feature-card.blue {
                grid-column: span 1;
            }

            .cta-box {
                width: 95%;
                padding: 40px 20px;
            }

            .cta-box h2 {
                font-size: 28px;
            }

            .footer {
                padding: 40px 20px;
            }

            .footer-container {
                flex-direction: column;
            }

            .stats {
                flex-direction: column;
                gap: 30px;
            }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header>
    <div class="logo">💰 SuiviBudget</div>

    <nav>
        <a href="#accueil">Accueil</a>
        <a href="#features">Fonctionnalités</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="<?= BASE_URL ?>/auth/login">
        <button class="btn btn-outline">Connexion</button>
    </a>
</header>

<!-- HERO -->
<section class="hero" id="accueil">
    <div class="hero-text">
        <h1>نظم فلوسك وعيش مرتاح.</h1>
        <p>
            Gérez votre budget facilement avec une interface moderne
            et des statistiques intelligentes en temps réel.
        </p>
        <div class="hero-buttons">
            <a href="<?= BASE_URL ?>/auth/register">
                <button class="btn">Commencer gratuitement →</button>
            </a>
        </div>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1200" alt="Budget Dashboard">
        <div class="mini-card">
            <p>Économie ce mois</p>
            <h3>+450 TND</h3>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="modern-features" id="features">
    <div class="section-title">
        <h2>Tout ce dont vous avez besoin</h2>
        <p>Une plateforme complète pour maîtriser votre argent sans effort.</p>
    </div>

    <div class="feature-grid">
        <div class="feature-card large">
            <div>
                <h3>Analyses en temps réel</h3>
                <p>
                    Visualisez vos habitudes de consommation avec des graphiques
                    intuitifs et détaillés.
                </p>
            </div>
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=1200" alt="Analyses">
        </div>

        <div class="feature-card">
            <div>
                <h3>Budget Partagé</h3>
                <p>
                    Gérez les dépenses communes avec votre famille ou vos collaborateurs.
                </p>
            </div>
            <div class="users">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="User">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User">
                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="User">
            </div>
        </div>

        <div class="feature-card small">
            <h3>Catégories Smart</h3>
            <p>
                IA qui catégorise vos transactions automatiquement.
            </p>
        </div>

        <div class="feature-card small">
            <h3>Sécurité Bancaire</h3>
            <p>
                Vos données sont protégées avec un chiffrement moderne.
            </p>
        </div>

        <div class="feature-card blue">
            <h3>Objectifs d'Épargne</h3>
            <p>
                Définissez vos projets et économisez plus facilement.
            </p>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats">
    <div class="stats-box">
        <h2>50K+</h2>
        <p>UTILISATEURS ACTIFS</p>
    </div>

    <div class="stats-box">
        <h2>12M+</h2>
        <p>TRANSACTIONS GÉRÉES</p>
    </div>

    <div class="stats-box">
        <h2>98%</h2>
        <p>SATISFACTION CLIENT</p>
    </div>

    <div class="stats-box">
        <h2>24/7</h2>
        <p>SUPPORT EXPERT</p>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="cta-box">
        <h2>Prêt à transformer votre vie financière ?</h2>
        <p>
            Rejoignez des milliers d'utilisateurs et commencez dès aujourd'hui.
        </p>
        <a href="<?= BASE_URL ?>/auth/register">
            <button class="btn">Créer un compte</button>
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer" id="contact">
    <div class="footer-container">
        <div class="footer-box">
            <h2>💰 SuiviBudget</h2>
            <p>
                La solution Tunisienne pour une gestion financière simple,
                intelligente et sécurisée.
            </p>
            <div class="socials">
                <span>📘</span>
                <span>🐦</span>
                <span>📷</span>
                <span>💼</span>
            </div>
        </div>

        <div class="footer-box">
            <h3>PRODUIT</h3>
            <a href="#features">Fonctionnalités</a>
            <a href="#">Budget Partagé</a>
            <a href="#">Sécurité</a>
            <a href="#">Contact</a>
        </div>

        <div class="footer-box">
            <h3>RESSOURCES</h3>
            <a href="#">Blog</a>
            <a href="#">Aide</a>
            <a href="#">API</a>
        </div>

        <div class="footer-box">
            <h3>LÉGAL</h3>
            <a href="#">Confidentialité</a>
            <a href="#">Conditions</a>
            <a href="#">Cookies</a>
        </div>
    </div>

    <div class="footer-bottom">
        <a href="#">Confidentialité</a>
        <a href="#">Conditions</a>
        <a href="#">Cookies</a>
        <p>© 2026 SuiviBudget. Tous droits réservés.</p>
    </div>
</footer>

</body>
</html>
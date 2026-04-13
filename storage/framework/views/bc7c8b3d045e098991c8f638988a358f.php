<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme de cours (LMS)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --bg-soft: #f8f5ef;
            --surface: #fffdf9;
            --surface-strong: #fff8ea;
            --text-main: #1f2937;
            --text-muted: #5b6471;
            --brand: #c44900;
            --brand-dark: #9e3900;
            --accent: #0f766e;
            --line: #efe6d8;
            --shadow: 0 18px 40px rgba(41, 28, 16, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Manrope', sans-serif;
            color: var(--text-main);
            background:
                radial-gradient(circle at 20% 15%, rgba(255, 174, 0, 0.18) 0, rgba(255, 174, 0, 0) 40%),
                radial-gradient(circle at 82% 0%, rgba(15, 118, 110, 0.16) 0, rgba(15, 118, 110, 0) 38%),
                var(--bg-soft);
            line-height: 1.6;
        }

        .wrapper {
            width: min(1180px, 92%);
            margin: 0 auto;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            background: rgba(255, 252, 246, 0.84);
            border-bottom: 1px solid var(--line);
        }

        .topbar .wrapper {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
            font-family: 'Sora', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
        }

        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, var(--brand), #e36a1f);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--brand);
        }

        .btn-login {
            background: #c44900;
            color: #fff;
            border-radius: 999px;
            padding: 11px 18px;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.25s ease, background 0.25s ease;
        }

        .btn-login:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        .hero {
            padding: 78px 0 58px;
        }

        .hero-panel {
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            gap: 26px;
            align-items: stretch;
        }

        .hero-copy,
        .hero-image {
            border-radius: 22px;
            box-shadow: var(--shadow);
        }

        .hero-copy {
            background: var(--surface);
            border: 1px solid var(--line);
            padding: 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            animation: rise 0.75s ease both;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--accent);
            font-weight: 700;
            margin-bottom: 16px;
        }

        .hero h1 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(1.8rem, 4.2vw, 2.8rem);
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .hero p {
            color: var(--text-muted);
            margin-bottom: 22px;
            font-size: 1.03rem;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }


        .btn-primary,
        .btn-secondary {
            text-decoration: none;
            font-weight: 700;
            border-radius: 12px;
            padding: 12px 18px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-primary {
            background: linear-gradient(120deg, var(--brand), #ec7d2c);
            color: #fff;
        }

        .btn-secondary {
            border: 1px solid #d9c8ad;
            color: var(--text-main);
            background: #fff;
        }

        .btn-primary:hover,
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.13);
        }

        .hero-image {
            overflow: hidden;
            min-height: 370px;
            position: relative;
            animation: rise 0.85s ease both;
            animation-delay: 0.08s;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: saturate(1.03);
        }

        .hero-tag {
            position: absolute;
            right: 16px;
            bottom: 16px;
            background: rgba(255, 255, 255, 0.9);
            color: #1f2937;
            font-weight: 700;
            border-radius: 999px;
            padding: 10px 14px;
            font-size: 0.92rem;
        }

        section {
            padding: 24px 0 58px;
        }

        .section-title {
            font-family: 'Sora', sans-serif;
            font-size: clamp(1.4rem, 3.4vw, 2rem);
            margin-bottom: 9px;
        }

        .section-subtitle {
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .feature-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            animation: rise 0.7s ease both;
        }

        .feature-card:nth-child(2) { animation-delay: 0.05s; }
        .feature-card:nth-child(3) { animation-delay: 0.1s; }
        .feature-card:nth-child(4) { animation-delay: 0.15s; }

        .feature-card i {
            font-size: 1.35rem;
            color: var(--accent);
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--surface-strong);
            margin-bottom: 12px;
        }

        .feature-card h3 {
            font-size: 1.05rem;
            margin-bottom: 8px;
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 0.94rem;
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .course-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 22px rgba(16, 24, 40, 0.07);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .course-card:hover,
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 30px rgba(16, 24, 40, 0.13);
        }

        .course-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .course-content {
            padding: 16px;
        }

        .course-content h3 {
            font-size: 1.03rem;
            margin-bottom: 7px;
        }

        .course-content p {
            color: var(--text-muted);
            font-size: 0.92rem;
            margin-bottom: 14px;
        }

        .btn-course {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 10px;
            padding: 10px 13px;
            text-decoration: none;
            color: #fff;
            font-weight: 700;
            background: linear-gradient(120deg, #d97706, #ea580c);
        }

        .about {
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            gap: 24px;
            align-items: center;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 20px;
            box-shadow: var(--shadow);
        }

        .about img {
            width: 100%;
            border-radius: 16px;
            height: 100%;
            object-fit: cover;
            min-height: 260px;
        }

        .about p {
            color: var(--text-muted);
            margin-bottom: 12px;
        }

        footer {
            padding: 28px 0 34px;
            border-top: 1px solid var(--line);
            margin-top: 30px;
            color: #5c6470;
            font-size: 0.95rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 14px;
            align-items: center;
        }

        .footer-links {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #415161;
            text-decoration: none;
        }

        .footer-links a:hover {
            color: var(--brand);
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1040px) {
            .feature-grid,
            .course-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero-panel,
            .about {
                grid-template-columns: 1fr;
            }

            .hero-image {
                min-height: 300px;
            }
        }

        @media (max-width: 700px) {
            .topbar .wrapper {
                flex-wrap: wrap;
                justify-content: center;
                padding: 12px 0;
            }

            .nav-links {
                justify-content: center;
                width: 100%;
                gap: 14px;
            }

            .hero-copy {
                padding: 26px;
            }

            .feature-grid,
            .course-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="wrapper">
            <a href="#accueil" class="brand">
                <span class="brand-badge"><i class="fa-solid fa-graduation-cap"></i></span>
                Plateforme de cours (LMS)
            </a>
            <nav class="nav-links">
                <a href="#accueil">Accueil</a>
                <a href="#services">Service</a>
                <a href="#apropos">A propos</a>
                <a href="<?php echo e(route('inscription')); ?>" class="btn-login">S'inscrire</a>
            </nav>
        </div>
    </header>

    <main id="accueil" class="hero">
        <div class="wrapper hero-panel">
            <article class="hero-copy">
                <span class="eyebrow"><i class="fa-solid fa-sparkles"></i> Apprendre, progresser, reussir</span>
                <h1>Construisez votre avenir avec des cours clairs, pratiques et certifiants</h1>
                <p>
                    Nous vous offrons la possibilite d'apprendre facilement dans plusieurs domaines, a votre rythme,
                    avec des cours de qualite, un suivi personnalise et des certifications reconnues.
                </p>
                <div class="hero-actions">
                    <a class="btn-primary" href="<?php echo e(route('inscription')); ?>">S'inscrire</a>
                    <a class="btn-secondary" href="#cours">Decouvrir les cours</a>
                </div>
            </article>
            <aside class="hero-image">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80" alt="Apprentissage en ligne">
                <span class="hero-tag">+1200 apprenants actifs</span>
            </aside>
        </div>
    </main>

    <section id="services">
        <div class="wrapper">
            <h2 class="section-title">Pourquoi choisir notre plateforme ?</h2>
            <p class="section-subtitle">Un environnement complet pour apprendre en confiance et evoluer durablement.</p>
            <div class="feature-grid">
                <article class="feature-card">
                    <i class="fa-solid fa-brain"></i>
                    <h3>Suivi personnalise</h3>
                    <p>Suivez votre progression en temps reel et recevez des recommandations adaptees a votre niveau.</p>
                </article>
                <article class="feature-card">
                    <i class="fa-solid fa-pen-ruler"></i>
                    <h3>Evaluations</h3>
                    <p>Testez vos connaissances avec des quiz et examens et obtenez vos certificats apres validation.</p>
                </article>
                <article class="feature-card">
                    <i class="fa-solid fa-earth-africa"></i>
                    <h3>Accessibilite</h3>
                    <p>Apprenez ou que vous soyez, sur mobile ou ordinateur, avec une interface simple et intuitive.</p>
                </article>
                <article class="feature-card">
                    <i class="fa-solid fa-briefcase"></i>
                    <h3>Opportunites</h3>
                    <p>Developpez vos competences professionnelles et preparez-vous a de nouvelles opportunites.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="cours">
        <div class="wrapper">
            <h2 class="section-title">Nos cours populaires</h2>
            <p class="section-subtitle">Des parcours concrets qui repondent aux besoins du marche et de votre evolution.</p>
            <div class="course-grid">
                <article class="course-card">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80" alt="Developpement Web Full Stack">
                    <div class="course-content">
                        <h3>Developpement Web Full Stack</h3>
                        <p>Maitrisez Laravel, JavaScript et les bonnes pratiques pour realiser des applications modernes.</p>
                        <a class="btn-course" href="<?php echo e(route('dashboard')); ?>"><i class="fa-solid fa-play"></i> Suivre</a>
                    </div>
                </article>
                <article class="course-card">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="Marketing Digital Strategique">
                    <div class="course-content">
                        <h3>Marketing Digital Strategique</h3>
                        <p>Construisez des campagnes performantes et mesurez vos resultats avec les bons outils.</p>
                        <a class="btn-course" href="<?php echo e(route('dashboard')); ?>"><i class="fa-solid fa-play"></i> Suivre</a>
                    </div>
                </article>
                <article class="course-card">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80" alt="Gestion de Projet Agile">
                    <div class="course-content">
                        <h3>Gestion de Projet Agile</h3>
                        <p>Pilotez vos projets avec des methodes agiles et des pratiques collaboratives efficaces.</p>
                        <a class="btn-course" href="<?php echo e(route('dashboard')); ?>"><i class="fa-solid fa-play"></i> Suivre</a>
                    </div>
                </article>
                <article class="course-card">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=80" alt="Data Analyse et BI">
                    <div class="course-content">
                        <h3>Data Analyse et BI</h3>
                        <p>Transformez vos donnees en decisions strategiques avec des tableaux de bord utiles.</p>
                        <a class="btn-course" href="<?php echo e(route('dashboard')); ?>"><i class="fa-solid fa-play"></i> Suivre</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="apropos">
        <div class="wrapper about">
            <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80" alt="Equipe pedagogique">
            <div>
                <h2 class="section-title">A propos de nous</h2>
                <p>
                    Notre mission est de rendre la formation professionnelle accessible, motivante et orientee vers l'action.
                    Nous accompagnons les apprenants avec des contenus de qualite, des quiz et un suivi de progression personnalise.
                </p>
                <p>
                    La plateforme LMS du Groupe R a pour objectif de publier des cours, gerer les quiz et valoriser les acquis
                    via des certifications reconnues.
                </p>
                <a class="btn-secondary" href="<?php echo e(route('dashboard')); ?>">Voir le tableau de bord</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="wrapper footer-grid">
            <div>
                <strong>Plateforme de cours (LMS)</strong><br>
                Quartier Universite, Conakry | +224 600 00 00 00 | contact@lms-grouper.com
            </div>
            <div class="footer-links">
                <a href="#">Contact</a>
                <a href="#">Mentions legales</a>
                <a href="#">Politique de confidentialite</a>
                <span>Copyright © <?php echo e(date('Y')); ?> LMS Groupe R</span>
            </div>
        </div>
    </footer>

</body>
</html>
<?php /**PATH C:\Users\LENOVO\Documents\base de python django\projet du cours django\Plateforme de cours (LMS)\resources\views/welcome.blade.php ENDPATH**/ ?>
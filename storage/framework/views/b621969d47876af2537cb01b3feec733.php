<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace apprenant - LMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --sidebar: #0f172a;
            --sidebar-soft: #1e293b;
            --page: #f3f5f9;
            --panel: #ffffff;
            --panel-soft: #f8fafc;
            --text-main: #132238;
            --text-muted: #64748b;
            --line: #e5e7eb;
            --blue: #2563eb;
            --green: #16a34a;
            --orange: #ea580c;
            --shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text-main);
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.08), transparent 30%),
                radial-gradient(circle at top right, rgba(234, 88, 12, 0.08), transparent 26%),
                var(--page);
        }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
        }

        .sidebar {
            background: linear-gradient(180deg, var(--sidebar) 0%, #111827 100%);
            color: #fff;
            padding: 20px 14px;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 22px;
            box-shadow: 8px 0 24px rgba(15, 23, 42, 0.14);
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            font-size: 1.2rem;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.32);
        }

        .nav-stack {
            width: 100%;
            display: grid;
            gap: 10px;
            margin-top: 10px;
        }

        .nav-item {
            min-height: 58px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            padding: 10px 12px;
            color: #cbd5e1;
            text-decoration: none;
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .nav-item.active,
        .nav-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            transform: translateY(-1px);
        }

        .nav-item i {
            font-size: 1.15rem;
            width: 18px;
            text-align: center;
        }

        .sidebar-footer {
            margin-top: auto;
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 0.78rem;
            letter-spacing: 0.18em;
            color: #94a3b8;
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.is-active {
            display: block;
        }

        .content {
            padding: 28px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
        }

        .top-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .eyebrow {
            color: var(--text-muted);
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(229, 231, 235, 0.92);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #0f766e);
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(280px, 0.7fr);
            gap: 20px;
            align-items: stretch;
            margin-bottom: 22px;
        }

        .hero-copy,
        .hero-visual,
        .panel,
        .course-card,
        .catalog-card {
            border-radius: 24px;
            background: var(--panel);
            box-shadow: var(--shadow);
            border: 1px solid rgba(229, 231, 235, 0.8);
        }

        .hero-copy {
            padding: 28px;
            display: grid;
            gap: 14px;
            align-content: center;
        }

        .hero-copy h1,
        .section-title,
        .card-title {
            font-family: 'Sora', sans-serif;
        }

        .hero-copy h1 {
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.1;
        }

        .hero-copy p,
        .section-subtitle,
        .card-muted,
        .course-meta,
        .catalog-card p {
            color: var(--text-muted);
        }

        .hero-stamp {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            padding: 8px 12px;
            border-radius: 999px;
            background: #eff6ff;
            color: var(--blue);
            font-weight: 800;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 4px;
        }

        .btn {
            border: 0;
            border-radius: 14px;
            padding: 12px 16px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #0f766e);
        }

        .btn-secondary {
            color: var(--text-main);
            background: #fff;
            border: 1px solid var(--line);
        }

        .btn-ghost {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.65);
            border: 1px solid rgba(229, 231, 235, 0.9);
        }

        .hero-visual {
            position: relative;
            overflow: hidden;
            padding: 24px;
            display: grid;
            align-content: space-between;
            background:
                radial-gradient(circle at top right, rgba(37, 99, 235, 0.18), transparent 35%),
                radial-gradient(circle at bottom left, rgba(234, 88, 12, 0.15), transparent 38%),
                #0f172a;
            color: #fff;
        }

        .hero-visual .icon-art {
            font-size: 4.5rem;
            color: #facc15;
            opacity: 0.95;
        }

        .hero-visual .floating-card {
            align-self: end;
            border-radius: 20px;
            padding: 16px;
            background: rgba(15, 23, 42, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(12px);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            padding: 20px;
            display: grid;
            gap: 12px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 1.1rem;
        }

        .tone-blue { background: linear-gradient(135deg, #2563eb, #60a5fa); }
        .tone-green { background: linear-gradient(135deg, #16a34a, #4ade80); }
        .tone-orange { background: linear-gradient(135deg, #ea580c, #fb923c); }

        .stat-value {
            font-family: 'Sora', sans-serif;
            font-size: 2rem;
            margin-bottom: 4px;
        }

        .panel {
            padding: 22px;
            margin-bottom: 22px;
        }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .section-title {
            font-size: 1.35rem;
            margin-bottom: 6px;
        }

        .course-grid,
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .course-card,
        .catalog-card {
            padding: 18px;
        }

        .course-position {
            margin-top: 8px;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .quiz-cta {
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 999px;
            background: #ecfccb;
            color: #3f6212;
            font-weight: 800;
            font-size: 0.84rem;
        }

        .course-preview {
            height: 120px;
            border-radius: 18px;
            padding: 16px;
            color: #fff;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
            overflow: hidden;
        }

        .course-preview i,
        .catalog-badge i {
            font-size: 1.6rem;
        }

        .course-card h3,
        .catalog-card h3 {
            font-size: 1.05rem;
            margin-bottom: 8px;
        }

        .progress-wrap {
            margin-top: 14px;
        }

        .progress-track {
            height: 10px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 8px;
        }

        .progress-fill {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #2563eb, #0f766e);
        }

        .completed-list {
            display: grid;
            gap: 12px;
        }

        .completed-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 18px;
            background: var(--panel-soft);
            border: 1px solid var(--line);
        }

        .completed-item strong {
            display: block;
            margin-bottom: 4px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 999px;
            background: #dcfce7;
            color: #166534;
            font-weight: 800;
            white-space: nowrap;
        }

        .catalog-card {
            display: grid;
            gap: 12px;
        }

        .catalog-badge {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, #0f172a, #2563eb);
        }

        .catalog-tag {
            display: inline-flex;
            width: fit-content;
            padding: 7px 10px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 0.82rem;
            font-weight: 800;
        }

        .catalog-card .btn {
            width: 100%;
        }

        .footer-note {
            margin-top: 8px;
            color: var(--text-muted);
            font-size: 0.93rem;
        }

        @media (max-width: 1100px) {
            .hero,
            .course-grid,
            .catalog-grid,
            .stat-grid {
                grid-template-columns: 1fr;
            }

            .app-shell {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: sticky;
                top: 0;
                z-index: 20;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding: 14px 18px;
            }

            .nav-stack {
                width: auto;
                display: flex;
                margin-top: 0;
                overflow-x: auto;
                max-width: 100%;
            }

            .nav-item {
                width: auto;
                height: 52px;
                white-space: nowrap;
            }

            .sidebar-footer {
                display: none;
            }
        }

        @media (max-width: 720px) {
            .content {
                padding: 18px;
            }

            .topbar,
            .section-head,
            .completed-item {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand-mark">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <nav class="nav-stack" aria-label="Navigation principale">
                <a class="nav-item active" href="#" data-tab="dashboard" title="Tableau de bord"><i class="fa-solid fa-grid-2"></i> Accueil</a>
                <a class="nav-item" href="#" data-tab="tracked" title="Mes cours suivis"><i class="fa-solid fa-book-open"></i> Suivi</a>
                <a class="nav-item" href="#" data-tab="completed" title="Cours terminés"><i class="fa-solid fa-circle-check"></i> Terminés</a>
                <a class="nav-item" href="#" data-tab="catalog" title="Tous les cours"><i class="fa-solid fa-list"></i> Catalogue</a>
            </nav>

            <div class="sidebar-footer">LMS</div>
        </aside>

        <main class="content" id="dashboard">
            <div class="topbar">
                <div>
                    <div class="eyebrow">Espace apprenant</div>
                    <p class="footer-note">Bienvenue sur votre interface personnelle.</p>
                </div>

                <div class="top-actions">
                    <div class="user-chip">
                        <div class="user-avatar"><i class="fa-solid fa-user"></i></div>
                        <div>
                            <strong><?php echo e($userName); ?></strong>
                            <div class="card-muted">Non-admin · Accès étudiant</div>
                        </div>
                    </div>

                    <form action="<?php echo e(route('logout')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-ghost" type="submit"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
                    </form>
                </div>
            </div>

            <section class="tab-panel is-active" data-panel="dashboard">
                <section class="hero">
                    <div class="hero-copy">
                        <span class="hero-stamp"><i class="fa-regular fa-calendar-days"></i> <?php echo e($today); ?></span>
                        <h1>Salut, <?php echo e($userName); ?></h1>
                        <p>Prêt pour vos nouvelles découvertes ? Continuez votre progression, retrouvez vos cours actifs et explorez le catalogue disponible.</p>
                        <div class="hero-actions">
                            <a href="#" data-switch-tab="tracked" class="btn btn-primary"><i class="fa-solid fa-play"></i> Reprendre mes cours</a>
                            <a href="#" data-switch-tab="catalog" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> Voir le catalogue</a>
                        </div>
                    </div>

                    <div class="hero-visual">
                        <div>
                            <div class="icon-art"><i class="fa-solid fa-book-bookmark"></i></div>
                            <div style="margin-top: 12px; max-width: 240px;">
                                <div style="font-family: 'Sora', sans-serif; font-size: 1.3rem; margin-bottom: 8px;">Votre parcours en un coup d'oeil</div>
                                <p style="color: rgba(255,255,255,0.78);">Suivi de progression, badges de réussite et sélection de cours adaptés à votre niveau.</p>
                            </div>
                        </div>
                        <div class="floating-card">
                            <strong>Objectif de la semaine</strong>
                            <p style="margin-top: 6px; color: rgba(255,255,255,0.76);">Terminer 2 modules et valider un quiz de progression.</p>
                        </div>
                    </div>
                </section>

                <section class="stat-grid" aria-label="Statistiques">
                    <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="panel stat-card">
                            <div class="stat-top">
                                <div>
                                    <div class="stat-value"><?php echo e($stat['value']); ?></div>
                                    <div class="card-muted"><?php echo e($stat['label']); ?></div>
                                </div>
                                <div class="stat-icon tone-<?php echo e($stat['tone']); ?>">
                                    <i class="fa-solid <?php echo e($stat['icon']); ?>"></i>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </section>
            </section>

            <section class="panel tab-panel" data-panel="tracked">
                <div class="section-head">
                    <div>
                        <div class="eyebrow">Mes cours suivis</div>
                        <h2 class="section-title">Progression en cours</h2>
                    </div>
                    <div class="card-muted">Cours avec avancement inférieur à 100%</div>
                </div>

                <div class="course-grid">
                    <?php $__empty_1 = true; $__currentLoopData = $trackedCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <article class="course-card">
                            <div class="course-preview" style="background: <?php echo e($course['accent']); ?>;">
                                <div>
                                    <div class="course-meta"><?php echo e($course['lessons']); ?></div>
                                    <h3 style="margin-top: 6px; color: #fff;"><?php echo e($course['title']); ?></h3>
                                </div>
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <div class="progress-wrap">
                                <div class="stat-top" style="margin-bottom: 6px;">
                                    <span class="card-title" style="font-size: 1rem;">Avancement</span>
                                    <strong class="course-progress-label"><?php echo e($course['progress']); ?>%</strong>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width: <?php echo e($course['progress']); ?>%;"></div>
                                </div>
                                <div class="course-position">Page <?php echo e($course['currentPage']); ?>/<?php echo e($course['totalPages']); ?></div>
                                <a href="<?php echo e(route('student.courses.progress', $course['id'])); ?>" class="btn btn-secondary" style="margin-top: 12px;"><i class="fa-solid fa-play"></i> Ouvrir le suivi</a>
                                <div class="quiz-cta" style="display: <?php echo e($course['progress'] >= 70 ? 'inline-flex' : 'none'); ?>;"><i class="fa-solid fa-list-check"></i> Quiz disponible en fin de cours</div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <article class="course-card">
                            <h3>Aucun cours suivi pour le moment</h3>
                            <p class="card-muted" style="margin-top: 8px;">Quand un cours sera disponible, il apparaîtra ici avec la progression.</p>
                        </article>
                    <?php endif; ?>
                </div>
            </section>

            <section class="panel tab-panel" data-panel="completed">
                <div class="section-head">
                    <div>
                        <div class="eyebrow">Cours terminés</div>
                        <h2 class="section-title">Réussites validées</h2>
                    </div>
                    <div class="card-muted">Progression à 100%</div>
                </div>

                <div class="completed-list">
                    <?php $__empty_1 = true; $__currentLoopData = $completedCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="completed-item">
                            <div>
                                <strong><?php echo e($course['title']); ?></strong>
                                <span class="card-muted"><?php echo e($course['detail']); ?></span>
                            </div>
                            <span class="status-pill"><i class="fa-solid fa-circle-check"></i> Terminé</span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="completed-item">
                            <div>
                                <strong>Aucun cours terminé</strong>
                                <span class="card-muted">Terminez vos leçons et quiz pour voir vos réussites ici.</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="panel tab-panel" data-panel="catalog">
                <div class="section-head">
                    <div>
                        <div class="eyebrow">Tous les cours</div>
                        <h2 class="section-title">Catalogue à suivre</h2>
                    </div>
                    <div class="card-muted">Chaque carte peut être ouverte pour rejoindre le cours</div>
                </div>

                <div class="catalog-grid">
                    <?php $__empty_1 = true; $__currentLoopData = $catalogCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <article class="catalog-card">
                            <div class="stat-top">
                                <div class="catalog-badge"><i class="fa-solid <?php echo e($course['icon']); ?>"></i></div>
                                <span class="catalog-tag"><?php echo e($course['tag']); ?></span>
                            </div>
                            <div>
                                <h3><?php echo e($course['title']); ?></h3>
                                <p><?php echo e($course['description']); ?></p>
                            </div>
                            <a href="<?php echo e(route('student.courses.progress', $course['id'])); ?>" class="btn btn-primary">Suivre le cours</a>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <article class="catalog-card">
                            <h3>Catalogue vide</h3>
                            <p>Aucun cours n'est encore publié par l'administration.</p>
                        </article>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>

    <script>
        const studentTabs = document.querySelectorAll('.nav-item[data-tab]');
        const studentPanels = document.querySelectorAll('.tab-panel[data-panel]');
        const quickSwitchButtons = document.querySelectorAll('[data-switch-tab]');

        function activateStudentTab(tabName) {
            studentTabs.forEach(function (item) {
                item.classList.toggle('active', item.dataset.tab === tabName);
            });

            studentPanels.forEach(function (panel) {
                panel.classList.toggle('is-active', panel.dataset.panel === tabName);
            });
        }

        studentTabs.forEach(function (item) {
            item.addEventListener('click', function (event) {
                event.preventDefault();
                activateStudentTab(item.dataset.tab);
            });
        });

        quickSwitchButtons.forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                activateStudentTab(button.dataset.switchTab);
            });
        });

    </script>
</body>
</html>
<?php /**PATH C:\Users\LENOVO\Documents\base de python django\projet du cours django\Plateforme de cours (LMS)\resources\views/two.blade.php ENDPATH**/ ?>
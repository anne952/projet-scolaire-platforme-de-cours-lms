<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration LMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --bg: #f6fbf8;
            --bg-soft: #ecf7f2;
            --panel: rgba(255, 255, 255, 0.94);
            --line: rgba(22, 101, 52, 0.15);
            --text-main: #193124;
            --text-muted: #5d7a6c;
            --accent: #0ea5a1;
            --success: #16a34a;
            --warning: #d97706;
            --danger: #dc2626;
            --shadow: 0 18px 45px rgba(19, 77, 54, 0.14);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text-main);
            background:
                radial-gradient(circle at top left, rgba(20, 184, 166, 0.2), transparent 32%),
                radial-gradient(circle at top right, rgba(245, 158, 11, 0.14), transparent 27%),
                linear-gradient(180deg, var(--bg) 0%, #e6f3ec 100%);
        }

        .shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
        }

        .sidebar {
            padding: 18px 14px;
            background: rgba(255, 255, 255, 0.88);
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .brand {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #0ea5a1, #22c55e);
            color: #fff;
            font-size: 1.2rem;
            box-shadow: 0 14px 30px rgba(20, 184, 166, 0.25);
        }

        .menu-title {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.11em;
            color: var(--text-muted);
            font-weight: 800;
        }

        .nav {
            width: 100%;
            display: grid;
            gap: 9px;
        }

        .nav a {
            min-height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #2f5442;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.62);
            border: 1px solid transparent;
            font-size: 0.92rem;
            font-weight: 700;
            line-height: 1.25;
            white-space: normal;
        }

        .nav a i {
            width: 20px;
            text-align: center;
            flex: 0 0 auto;
        }

        .nav a.active,
        .nav a:hover {
            background: rgba(20, 184, 166, 0.16);
            border-color: rgba(20, 184, 166, 0.28);
            color: #184e45;
        }

        .sidebar-footer {
            margin-top: auto;
            color: var(--text-muted);
            letter-spacing: 0.16em;
            font-size: 0.74rem;
            font-weight: 700;
        }

        .content {
            padding: 26px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 20px;
        }

        .eyebrow {
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 800;
            font-size: 0.76rem;
        }

        .title {
            font-family: 'Sora', sans-serif;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            margin-top: 8px;
        }

        .subtle {
            color: var(--text-muted);
            margin-top: 6px;
        }

        .header-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid var(--line);
            color: var(--text-main);
        }

        .btn {
            border: 0;
            border-radius: 12px;
            padding: 10px 14px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #0ea5a1, #16a34a);
        }

        .btn-ghost {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid var(--line);
        }

        .alert {
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 12px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: rgba(22, 163, 74, 0.1);
            border-color: rgba(22, 163, 74, 0.25);
            color: #166534;
        }

        .alert-error {
            background: rgba(220, 38, 38, 0.1);
            border-color: rgba(220, 38, 38, 0.25);
            color: #991b1b;
        }

        .tab-panel { display: none; }
        .tab-panel.is-active { display: block; }

        .grid-metrics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .metric {
            border-radius: 18px;
            padding: 16px;
            background: var(--panel);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
            display: grid;
            gap: 10px;
        }

        .metric-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .metric-value {
            font-family: 'Sora', sans-serif;
            font-size: 1.8rem;
        }

        .metric-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
        }

        .icon-blue { background: linear-gradient(135deg, #2563eb, #38bdf8); }
        .icon-green { background: linear-gradient(135deg, #16a34a, #4ade80); }
        .icon-orange { background: linear-gradient(135deg, #ea580c, #fb923c); }
        .icon-violet { background: linear-gradient(135deg, #0ea5a1, #2dd4bf); }

        .panel {
            border-radius: 20px;
            padding: 18px;
            background: var(--panel);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
        }

        .panel h2 {
            font-family: 'Sora', sans-serif;
            font-size: 1.1rem;
            margin-bottom: 12px;
        }

        .split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .stack {
            display: grid;
            gap: 10px;
        }

        .item {
            background: var(--bg-soft);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px;
        }

        .item strong {
            display: block;
            margin-bottom: 4px;
        }

        .form-grid {
            display: grid;
            gap: 8px;
        }

        .form-grid.two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .field {
            display: grid;
            gap: 5px;
        }

        label {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 700;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--text-main);
            border-radius: 10px;
            padding: 9px 10px;
            font: inherit;
        }

        textarea { min-height: 80px; resize: vertical; }

        .activity-list,
        .task-list {
            display: grid;
            gap: 8px;
        }

        @media (max-width: 1200px) {
            .grid-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .split { grid-template-columns: 1fr; }
        }

        @media (max-width: 900px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar {
                position: sticky;
                top: 0;
                z-index: 10;
            }
            .nav { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .sidebar-footer { display: none; }
        }

        @media (max-width: 640px) {
            .content { padding: 16px; }
            .header { flex-direction: column; align-items: flex-start; }
            .grid-metrics,
            .form-grid.two,
            .nav { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="menu-title">Menu admin</div>
            <nav class="nav" aria-label="Navigation admin">
                <a class="active" href="#" data-tab="dashboard"><i class="fa-solid fa-gauge-high"></i> Tableau de bord</a>
                <a href="#" data-tab="courses"><i class="fa-solid fa-book-open"></i> Cours</a>
                <a href="#" data-tab="content"><i class="fa-solid fa-file-lines"></i> Contenus</a>
                <a href="#" data-tab="quiz"><i class="fa-solid fa-list-check"></i> Quiz</a>
                <a href="#" data-tab="users"><i class="fa-solid fa-users"></i> Utilisateurs</a>
                <a href="#" data-tab="stats"><i class="fa-solid fa-chart-line"></i> Statistiques</a>
            </nav>
            <div class="sidebar-footer">ADMIN LMS</div>
        </aside>

        <main class="content" id="dashboard">
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-error"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <div class="header">
                <div>
                    <div class="eyebrow">Espace administration</div>
                    <div class="title">Bonjour <?php echo e($adminName); ?></div>
                    <div class="subtle">Créer, ajouter et modifier les données de la plateforme dans un seul espace.</div>
                </div>

                <div class="header-actions">
                    <div class="badge"><i class="fa-regular fa-calendar-days"></i> <?php echo e($today); ?></div>
                    <a class="btn btn-primary" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Voir l'accueil public</a>
                    <form action="<?php echo e(route('logout')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-ghost" type="submit"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
                    </form>
                </div>
            </div>

            <section class="tab-panel is-active" data-panel="dashboard">
                <section class="grid-metrics" aria-label="Métriques">
                    <?php $__currentLoopData = $metrics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="metric">
                            <div class="metric-top">
                                <div>
                                    <div class="metric-value"><?php echo e($metric['value']); ?></div>
                                    <div class="subtle"><?php echo e($metric['label']); ?></div>
                                </div>
                                <div class="metric-icon <?php echo e(match ($metric['icon']) {
                                    'fa-users' => 'icon-blue',
                                    'fa-book-open' => 'icon-green',
                                    'fa-file-lines' => 'icon-orange',
                                    default => 'icon-violet',
                                }); ?>">
                                    <i class="fa-solid <?php echo e($metric['icon']); ?>"></i>
                                </div>
                            </div>
                            <div class="subtle"><?php echo e($metric['delta']); ?></div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </section>

                <article class="panel">
                    <h2>Actions à traiter</h2>
                    <div class="task-list">
                        <?php $__currentLoopData = $pendingItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="item">
                                <strong><i class="fa-solid fa-circle-notch"></i> <?php echo e($item); ?></strong>
                                <span class="subtle">Suivi global des éléments en attente.</span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </article>
            </section>

            <section class="tab-panel" data-panel="courses">
                <div class="split">
                    <article class="panel">
                        <h2>Créer un cours</h2>
                        <form method="post" action="<?php echo e(route('admin.courses.store')); ?>" class="form-grid">
                            <?php echo csrf_field(); ?>
                            <div class="field">
                                <label for="course_title">Titre</label>
                                <input id="course_title" type="text" name="title" required>
                            </div>
                            <div class="field">
                                <label for="course_description">Description</label>
                                <textarea id="course_description" name="description"></textarea>
                            </div>
                            <div class="field">
                                <label for="course_status">Statut</label>
                                <select id="course_status" name="status" required>
                                    <option value="brouillon">Brouillon</option>
                                    <option value="publie">Publié</option>
                                </select>
                            </div>
                            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-plus"></i> Ajouter le cours</button>
                        </form>
                    </article>

                    <article class="panel">
                        <h2>Modifier les cours</h2>
                        <div class="stack">
                            <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <form method="post" action="<?php echo e(route('admin.courses.update', $course)); ?>" class="item form-grid">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="form-grid two">
                                        <div class="field">
                                            <label>Titre</label>
                                            <input type="text" name="title" value="<?php echo e($course->title); ?>" required>
                                        </div>
                                        <div class="field">
                                            <label>Statut</label>
                                            <select name="status" required>
                                                <option value="brouillon" <?php if($course->status === 'brouillon'): echo 'selected'; endif; ?>>Brouillon</option>
                                                <option value="publie" <?php if($course->status === 'publie'): echo 'selected'; endif; ?>>Publié</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label>Description</label>
                                        <textarea name="description"><?php echo e($course->description); ?></textarea>
                                    </div>
                                    <button class="btn btn-ghost" type="submit"><i class="fa-solid fa-pen"></i> Modifier</button>
                                </form>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="item">Aucun cours pour le moment.</div>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            </section>

            <section class="tab-panel" data-panel="content">
                <div class="split">
                    <article class="panel">
                        <h2>Ajouter un contenu</h2>
                        <form method="post" action="<?php echo e(route('admin.lessons.store')); ?>" class="form-grid" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="field">
                                <label for="lesson_course">Cours</label>
                                <select id="lesson_course" name="course_id" required>
                                    <option value="">Choisir un cours</option>
                                    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($course->id); ?>"><?php echo e($course->title); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="lesson_title">Titre de la leçon</label>
                                <input id="lesson_title" type="text" name="title" required>
                            </div>
                            <div class="field">
                                <label for="lesson_type">Type de contenu</label>
                                <select id="lesson_type" name="type" required>
                                    <option value="pdf">PDF</option>
                                    <option value="word">Word</option>
                                    <option value="video">Vidéo</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="lesson_description">Description</label>
                                <textarea id="lesson_description" name="description"></textarea>
                            </div>
                            <div class="field">
                                <label for="lesson_file">Fichier du contenu (PDF, Word, Video)</label>
                                <input id="lesson_file" type="file" name="content_file" accept=".pdf,.doc,.docx,.mp4,.mov,.avi,.webm" required>
                            </div>
                            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-file-circle-plus"></i> Ajouter le contenu</button>
                        </form>
                    </article>

                    <article class="panel">
                        <h2>Modifier les contenus</h2>
                        <div class="stack">
                            <?php $__empty_1 = true; $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <form method="post" action="<?php echo e(route('admin.lessons.update', $lesson)); ?>" class="item form-grid" enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="form-grid two">
                                        <div class="field">
                                            <label>Cours</label>
                                            <select name="course_id" required>
                                                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($course->id); ?>" <?php if($course->id === $lesson->course_id): echo 'selected'; endif; ?>><?php echo e($course->title); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="field">
                                            <label>Type</label>
                                            <select name="type" required>
                                                <option value="pdf" <?php if($lesson->type === 'pdf'): echo 'selected'; endif; ?>>PDF</option>
                                                <option value="word" <?php if($lesson->type === 'word'): echo 'selected'; endif; ?>>Word</option>
                                                <option value="video" <?php if($lesson->type === 'video'): echo 'selected'; endif; ?>>Vidéo</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label>Titre</label>
                                        <input type="text" name="title" value="<?php echo e($lesson->title); ?>" required>
                                    </div>
                                    <div class="field">
                                        <label>Description</label>
                                        <textarea name="description"><?php echo e($lesson->description); ?></textarea>
                                    </div>
                                    <?php if($lesson->file_path): ?>
                                        <div class="field">
                                            <label>Fichier actuel</label>
                                            <a href="<?php echo e(asset('storage/' . $lesson->file_path)); ?>" target="_blank" rel="noopener">
                                                <?php echo e($lesson->file_original_name ?? 'Ouvrir le fichier'); ?>

                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="field">
                                        <label>Remplacer le fichier (optionnel)</label>
                                        <input type="file" name="content_file" accept=".pdf,.doc,.docx,.mp4,.mov,.avi,.webm">
                                    </div>
                                    <button class="btn btn-ghost" type="submit"><i class="fa-solid fa-pen"></i> Modifier</button>
                                </form>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="item">Aucun contenu pour le moment.</div>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            </section>

            <section class="tab-panel" data-panel="quiz">
                <div class="split">
                    <article class="panel">
                        <h2>Créer un quiz</h2>
                        <form method="post" action="<?php echo e(route('admin.quizzes.store')); ?>" class="form-grid">
                            <?php echo csrf_field(); ?>
                            <div class="field">
                                <label for="quiz_course">Cours lié</label>
                                <select id="quiz_course" name="course_id" required>
                                    <option value="">Choisir un cours</option>
                                    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($course->id); ?>"><?php echo e($course->title); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="quiz_title">Titre</label>
                                <input id="quiz_title" type="text" name="title" required>
                            </div>
                            <div class="field">
                                <label for="quiz_instructions">Consignes</label>
                                <textarea id="quiz_instructions" name="instructions"></textarea>
                            </div>
                            <div class="field">
                                <label for="quiz_active">Statut</label>
                                <select id="quiz_active" name="is_active" required>
                                    <option value="1">Actif</option>
                                    <option value="0">Inactif</option>
                                </select>
                            </div>
                            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-circle-plus"></i> Créer le quiz</button>
                        </form>
                    </article>

                    <article class="panel">
                        <h2>Modifier les quiz</h2>
                        <div class="stack">
                            <?php $__empty_1 = true; $__currentLoopData = $quizzes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quiz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <form method="post" action="<?php echo e(route('admin.quizzes.update', $quiz)); ?>" class="item form-grid">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="form-grid two">
                                        <div class="field">
                                            <label>Cours</label>
                                            <select name="course_id" required>
                                                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($course->id); ?>" <?php if($course->id === $quiz->course_id): echo 'selected'; endif; ?>><?php echo e($course->title); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="field">
                                            <label>Statut</label>
                                            <select name="is_active" required>
                                                <option value="1" <?php if($quiz->is_active): echo 'selected'; endif; ?>>Actif</option>
                                                <option value="0" <?php if(! $quiz->is_active): echo 'selected'; endif; ?>>Inactif</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label>Titre</label>
                                        <input type="text" name="title" value="<?php echo e($quiz->title); ?>" required>
                                    </div>
                                    <div class="field">
                                        <label>Consignes</label>
                                        <textarea name="instructions"><?php echo e($quiz->instructions); ?></textarea>
                                    </div>
                                    <button class="btn btn-ghost" type="submit"><i class="fa-solid fa-pen"></i> Modifier</button>
                                </form>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="item">Aucun quiz pour le moment.</div>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            </section>

            <section class="tab-panel" data-panel="users">
                <div class="split">
                    <article class="panel">
                        <h2>Ajouter un utilisateur</h2>
                        <form method="post" action="<?php echo e(route('admin.users.store')); ?>" class="form-grid">
                            <?php echo csrf_field(); ?>
                            <div class="form-grid two">
                                <div class="field">
                                    <label for="user_name">Nom</label>
                                    <input id="user_name" type="text" name="name" required>
                                </div>
                                <div class="field">
                                    <label for="user_role">Rôle</label>
                                    <select id="user_role" name="role" required>
                                        <option value="apprenant">Apprenant</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="field">
                                <label for="user_email">Email</label>
                                <input id="user_email" type="email" name="email" required>
                            </div>
                            <div class="field">
                                <label for="user_password">Mot de passe</label>
                                <input id="user_password" type="password" name="password" required>
                            </div>
                            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-user-plus"></i> Ajouter l'utilisateur</button>
                        </form>
                    </article>

                    <article class="panel">
                        <h2>Modifier les utilisateurs</h2>
                        <div class="stack">
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <form method="post" action="<?php echo e(route('admin.users.update', $item)); ?>" class="item form-grid">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="form-grid two">
                                        <div class="field">
                                            <label>Nom</label>
                                            <input type="text" name="name" value="<?php echo e($item->name); ?>" required>
                                        </div>
                                        <div class="field">
                                            <label>Rôle</label>
                                            <select name="role" required>
                                                <option value="apprenant" <?php if($item->role === 'apprenant'): echo 'selected'; endif; ?>>Apprenant</option>
                                                <option value="admin" <?php if($item->role === 'admin'): echo 'selected'; endif; ?>>Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label>Email</label>
                                        <input type="email" name="email" value="<?php echo e($item->email); ?>" required>
                                    </div>
                                    <div class="field">
                                        <label>Nouveau mot de passe (optionnel)</label>
                                        <input type="password" name="password">
                                    </div>
                                    <button class="btn btn-ghost" type="submit"><i class="fa-solid fa-user-pen"></i> Modifier</button>
                                </form>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="item">Aucun utilisateur pour le moment.</div>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            </section>

            <section class="tab-panel" data-panel="stats">
                <article class="panel">
                    <h2>Suivi des performances</h2>
                    <div class="activity-list">
                        <?php $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="item">
                                <strong><i class="fa-solid fa-bolt"></i> <?php echo e($item['label']); ?></strong>
                                <span class="subtle"><?php echo e($item['detail']); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </article>
            </section>
        </main>
    </div>

    <script>
        const adminTabs = document.querySelectorAll('.nav a[data-tab]');
        const adminPanels = document.querySelectorAll('.tab-panel[data-panel]');

        function activateAdminTab(tabName) {
            adminTabs.forEach(function (item) {
                item.classList.toggle('active', item.dataset.tab === tabName);
            });

            adminPanels.forEach(function (panel) {
                panel.classList.toggle('is-active', panel.dataset.panel === tabName);
            });
        }

        adminTabs.forEach(function (item) {
            item.addEventListener('click', function (event) {
                event.preventDefault();
                activateAdminTab(item.dataset.tab);
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\LENOVO\Documents\base de python django\projet du cours django\Plateforme de cours (LMS)\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Suivi de cours - {{ $course->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --bg: #f5fbf8;
            --panel: #ffffff;
            --line: #dbe7e1;
            --text: #1b2f25;
            --muted: #60786a;
            --accent: #0f766e;
            --accent-2: #2563eb;
            --success: #166534;
            --shadow: 0 18px 48px rgba(22, 78, 58, 0.12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.1), transparent 30%),
                radial-gradient(circle at top right, rgba(15, 118, 110, 0.12), transparent 30%),
                var(--bg);
            padding: 24px;
        }

        .layout {
            max-width: 1080px;
            margin: 0 auto;
            display: grid;
            gap: 16px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
            padding: 18px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .eyebrow {
            color: var(--muted);
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 0.08em;
            font-size: 0.76rem;
        }

        h1, h2 {
            font-family: 'Sora', sans-serif;
        }

        h1 {
            margin-top: 6px;
            font-size: clamp(1.4rem, 3.1vw, 2rem);
        }

        .muted { color: var(--muted); }

        .btn {
            border: 0;
            border-radius: 12px;
            padding: 10px 14px;
            text-decoration: none;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-2), var(--accent));
            color: #fff;
        }

        .btn-ghost {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--line);
        }

        .progress-track {
            margin-top: 10px;
            height: 12px;
            border-radius: 999px;
            background: #e5efe9;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2563eb, #0f766e);
        }

        .lesson {
            margin-top: 12px;
            border-radius: 14px;
            background: #f6fbf8;
            border: 1px solid var(--line);
            padding: 14px;
            display: grid;
            gap: 8px;
        }

        .badge {
            display: inline-flex;
            width: fit-content;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 7px 11px;
            background: #e8f5f2;
            color: var(--accent);
            font-size: 0.82rem;
            font-weight: 800;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .lesson-file {
            margin-top: 6px;
        }

        .file-frame {
            width: 100%;
            height: min(75vh, 840px);
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
        }

        .file-frame iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        .pdf-scroll {
            width: 100%;
            height: min(75vh, 840px);
            overflow-y: auto;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #f8fafc;
            padding: 12px;
        }

        .pdf-page-wrap {
            margin: 0 auto 14px;
            width: fit-content;
            max-width: 100%;
            background: #fff;
            border: 1px solid #dce4ee;
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        .pdf-page-number {
            margin-top: 6px;
            color: var(--muted);
            font-size: 0.8rem;
            text-align: center;
            font-weight: 700;
        }

        .pdf-page-wrap canvas {
            display: block;
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .quiz-box {
            margin-top: 12px;
            border-radius: 14px;
            border: 1px dashed #93c5fd;
            background: #eff6ff;
            padding: 12px;
            display: grid;
            gap: 8px;
        }

        .success {
            color: var(--success);
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="layout">
        @if (session('success'))
            <div class="panel success">{{ session('success') }}</div>
        @endif

        <section class="panel">
            <div class="top">
                <div>
                    <div class="eyebrow">Suivi de cours</div>
                    <h1>{{ $course->title }}</h1>
                    <p class="muted">
                        @if ($totalPages > 0)
                            Page <span id="stat-current-page">{{ $currentPage }}</span>/{{ $totalPages }} · Pages vues <span id="stat-pages-viewed">{{ $progress->pages_viewed }}</span>/{{ $totalPages }} · Progression <span id="stat-progress">{{ $progress->progress }}</span>%
                        @else
                            Aucun contenu disponible pour ce cours · Progression {{ $progress->progress }}%
                        @endif
                    </p>
                </div>
                <a href="{{ route('student.dashboard') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Retour dashboard</a>
            </div>

            <div class="progress-track">
                <div id="progress-fill" class="progress-fill" style="width: {{ $progress->progress }}%;"></div>
            </div>

            @if ($currentLesson)
                <article class="lesson">
                    <span class="badge"><i class="fa-solid fa-book-open"></i> Contenu actuel</span>
                    <h2>{{ $currentLesson->title }}</h2>
                    <p class="muted">{{ $currentLesson->description ?: 'Aucune description pour cette lecon.' }}</p>
                    @if ($currentLesson->file_path)
                        @if ($isCurrentLessonPdf)
                            <div id="pdf-scroll" class="pdf-scroll" aria-label="Visualisation du document PDF">
                                <p class="muted">Chargement du document...</p>
                            </div>
                        @else
                            <div class="file-frame">
                                <iframe src="{{ route('student.courses.lesson-file', ['course' => $course, 'lesson' => $currentLesson]) }}" title="{{ $currentLesson->title }}"></iframe>
                            </div>
                        @endif
                    @endif
                    @if ($currentLesson->file_path)
                        <div class="lesson-file">
                            <a href="{{ route('student.courses.lesson-file', ['course' => $course, 'lesson' => $currentLesson]) }}" class="btn btn-ghost" target="_blank" rel="noopener"><i class="fa-solid fa-file-arrow-down"></i> Ouvrir dans un nouvel onglet</a>
                        </div>
                    @endif
                </article>

                <div class="actions">
                    <form method="post" action="{{ route('student.courses.previous', $course) }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost" @disabled($currentPage <= 1)><i class="fa-solid fa-arrow-left"></i> Précédent</button>
                    </form>
                    <form method="post" action="{{ route('student.courses.next', $course) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary" @disabled($currentPage >= $totalPages)><i class="fa-solid fa-arrow-right"></i> Suivant</button>
                    </form>
                </div>
            @else
                <article class="lesson">
                    <span class="badge"><i class="fa-solid fa-triangle-exclamation"></i> Cours vide</span>
                    <h2>Aucune lecon n'est encore disponible</h2>
                    <p class="muted">L'administrateur doit ajouter au moins une lecon pour permettre la navigation et le suivi.</p>
                </article>
            @endif

            @if ($hasQuiz && $totalPages > 0 && $progress->pages_viewed >= $totalPages)
                <div class="quiz-box">
                    <strong><i class="fa-solid fa-list-check"></i> Quiz de fin de cours</strong>
                    <p class="muted">Le cours compte pour 70%. Validez le quiz pour atteindre 100%.</p>
                    <form method="post" action="{{ route('student.courses.quiz', $course) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary" @disabled($progress->quiz_passed)>
                            <i class="fa-solid fa-circle-check"></i>
                            {{ $progress->quiz_passed ? 'Quiz deja valide' : 'Marquer quiz reussi' }}
                        </button>
                    </form>
                </div>
            @endif
        </section>
    </div>

    @if ($currentLesson && $currentLesson->file_path && $isCurrentLessonPdf)
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
            (function () {
                const container = document.getElementById('pdf-scroll');

                if (!container || !window.pdfjsLib) {
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const autosaveUrl = @json(route('student.courses.autosave', $course));
                const fileUrl = @json(route('student.courses.lesson-file', ['course' => $course, 'lesson' => $currentLesson]));
                const lessonStartPage = @json($currentLessonStartPage);
                const lessonPageCount = @json($currentLessonPageCount);
                const totalPages = @json($totalPages);
                const initialLessonPage = @json($currentLessonPage);

                const statCurrentPage = document.getElementById('stat-current-page');
                const statPagesViewed = document.getElementById('stat-pages-viewed');
                const statProgress = document.getElementById('stat-progress');
                const progressFill = document.getElementById('progress-fill');

                let lastReportedGlobalPage = @json($currentPage);
                let pendingRequest = null;

                window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                const reportProgress = (lessonPage) => {
                    const clampedLessonPage = Math.min(lessonPageCount, Math.max(1, lessonPage));
                    const globalPage = Math.min(totalPages, Math.max(1, lessonStartPage + clampedLessonPage - 1));

                    if (globalPage === lastReportedGlobalPage || pendingRequest) {
                        return;
                    }

                    pendingRequest = fetch(autosaveUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ page: globalPage })
                    })
                        .then((response) => {
                            if (!response.ok) {
                                throw new Error('Autosave impossible');
                            }

                            return response.json();
                        })
                        .then((payload) => {
                            lastReportedGlobalPage = payload.last_page;

                            if (statCurrentPage) {
                                statCurrentPage.textContent = String(payload.last_page);
                            }

                            if (statPagesViewed) {
                                statPagesViewed.textContent = String(payload.pages_viewed);
                            }

                            if (statProgress) {
                                statProgress.textContent = String(payload.progress);
                            }

                            if (progressFill) {
                                progressFill.style.width = payload.progress + '%';
                            }
                        })
                        .catch(() => {
                            // Le tracking auto reste non bloquant en cas d'erreur reseau.
                        })
                        .finally(() => {
                            pendingRequest = null;
                        });
                };

                const detectCenteredPage = () => {
                    const pages = container.querySelectorAll('.pdf-page-wrap[data-page]');

                    if (!pages.length) {
                        return;
                    }

                    const center = container.scrollTop + (container.clientHeight / 2);
                    let selected = 1;

                    pages.forEach((item) => {
                        const top = item.offsetTop;
                        const bottom = top + item.offsetHeight;
                        const pageNumber = Number(item.getAttribute('data-page'));

                        if (center >= top && center <= bottom) {
                            selected = pageNumber;
                        }
                    });

                    reportProgress(selected);
                };

                let scrollTimeout = null;
                container.addEventListener('scroll', () => {
                    if (scrollTimeout) {
                        window.clearTimeout(scrollTimeout);
                    }

                    scrollTimeout = window.setTimeout(detectCenteredPage, 180);
                });

                window.pdfjsLib.getDocument(fileUrl).promise
                    .then(async (pdfDoc) => {
                        container.innerHTML = '';

                        for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum += 1) {
                            const page = await pdfDoc.getPage(pageNum);
                            const baseViewport = page.getViewport({ scale: 1 });
                            const targetWidth = Math.max(320, container.clientWidth - 36);
                            const scale = Math.max(0.6, targetWidth / baseViewport.width);
                            const viewport = page.getViewport({ scale });

                            const pageWrap = document.createElement('div');
                            pageWrap.className = 'pdf-page-wrap';
                            pageWrap.setAttribute('data-page', String(pageNum));

                            const canvas = document.createElement('canvas');
                            const context = canvas.getContext('2d');
                            canvas.width = Math.floor(viewport.width);
                            canvas.height = Math.floor(viewport.height);

                            if (!context) {
                                continue;
                            }

                            await page.render({ canvasContext: context, viewport }).promise;

                            const label = document.createElement('div');
                            label.className = 'pdf-page-number';
                            label.textContent = 'Page ' + pageNum;

                            pageWrap.appendChild(canvas);
                            pageWrap.appendChild(label);
                            container.appendChild(pageWrap);
                        }

                        const startPage = Math.min(lessonPageCount, Math.max(1, initialLessonPage));
                        const initialElement = container.querySelector('.pdf-page-wrap[data-page="' + startPage + '"]');

                        if (initialElement) {
                            container.scrollTop = initialElement.offsetTop - 8;
                        }

                        detectCenteredPage();
                    })
                    .catch(() => {
                        container.innerHTML = '<p class="muted">Impossible de charger le PDF dans cette vue. Utilisez le bouton "Ouvrir dans un nouvel onglet".</p>';
                    });
            })();
        </script>
    @endif
</body>
</html>

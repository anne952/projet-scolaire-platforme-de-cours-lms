<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Plateforme LMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-soft: #f8f5ef;
            --surface: #fffdf9;
            --text-main: #1f2937;
            --text-muted: #5b6471;
            --brand: #c44900;
            --line: #efe6d8;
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
                radial-gradient(circle at 20% 15%, rgba(255, 174, 0, 0.18) 0, rgba(255, 174, 0, 0) 40%),
                radial-gradient(circle at 82% 0%, rgba(15, 118, 110, 0.16) 0, rgba(15, 118, 110, 0) 38%),
                var(--bg-soft);
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .auth-page {
            width: min(520px, 100%);
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 18px 40px rgba(41, 28, 16, 0.12);
        }

        .top-link {
            display: inline-block;
            margin-bottom: 12px;
            color: var(--brand);
            font-weight: 700;
            text-decoration: none;
        }

        h1 {
            font-family: 'Sora', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--text-muted);
            margin-bottom: 18px;
        }

        .auth-form {
            display: grid;
            gap: 12px;
        }

        .auth-form label {
            display: block;
            font-size: 0.9rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .auth-form input {
            width: 100%;
            border: 1px solid #d8cbb8;
            border-radius: 10px;
            padding: 11px 12px;
            font: inherit;
            color: #0f172a;
            background: #fff;
        }

        .auth-form input:focus {
            outline: 2px solid rgba(196, 73, 0, 0.18);
            border-color: var(--brand);
        }

        .auth-submit {
            border: 0;
            border-radius: 10px;
            padding: 12px 14px;
            font: inherit;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(120deg, var(--brand), #ec7d2c);
            cursor: pointer;
        }

        .switch-text {
            margin-top: 10px;
            font-size: 0.93rem;
            color: var(--text-muted);
        }

        .switch-btn {
            background: none;
            border: 0;
            color: var(--brand);
            font-weight: 800;
            text-decoration: underline;
            cursor: pointer;
            margin-left: 4px;
        }

        .auth-switch {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .auth-switch button {
            flex: 1;
            border: 1px solid var(--line);
            background: #fff;
            border-radius: 999px;
            padding: 10px 12px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .auth-switch button.is-active {
            background: linear-gradient(120deg, var(--brand), #ec7d2c);
            color: #fff;
            border-color: transparent;
        }

        .auth-note {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 16px;
            font-size: 0.94rem;
        }

        .auth-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 16px;
            font-size: 0.94rem;
        }

        .auth-error ul {
            margin: 8px 0 0 18px;
        }

        .field-error {
            margin-top: 6px;
            color: #b91c1c;
            font-size: 0.84rem;
            font-weight: 700;
        }

        .field-help {
            margin-top: 6px;
            font-size: 0.84rem;
            color: var(--text-muted);
        }

        .form-pane.is-hidden {
            display: none;
        }

        .is-hidden {
            display: none;
        }
    </style>
</head>
<body>
    <main class="auth-page">
        <a href="<?php echo e(route('home')); ?>" class="top-link">← Retour a l'accueil</a>
        <h1 id="auth-title">S'inscrire</h1>
        <p class="subtitle">Rejoignez la plateforme LMS en quelques secondes.</p>

        <?php if($errors->any()): ?>
            <div class="auth-error">
                <strong>Le formulaire contient des erreurs.</strong>
                <div style="margin-top: 6px;">Vérifiez les champs saisis et réessayez.</div>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="auth-note">
            Compte administrateur de démonstration : nom complet <strong>admin</strong>, mot de passe <strong>admin123</strong>.
        </div>

        <div class="auth-switch">
            <button id="show-signup" type="button" class="is-active">Inscription</button>
            <button id="show-login" type="button">Connexion</button>
        </div>

        <div class="form-pane" id="signup-pane">
            <form class="auth-form" action="<?php echo e(route('register.submit')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="form_type" value="register">
                <div>
                    <label for="signup-name">Nom complet</label>
                    <input id="signup-name" type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="Entrez votre nom complet" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="field-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="signup-email">Email</label>
                    <input id="signup-email" type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="exemple@email.com" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="field-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="signup-password">Mot de passe</label>
                    <input id="signup-password" type="password" name="password" placeholder="Votre mot de passe" required>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="field-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field-help">Le compte créé sera automatiquement un compte étudiant.</div>
                <button class="auth-submit" type="submit">S'inscrire</button>
            </form>
        </div>

        <div class="form-pane is-hidden" id="login-pane">
            <form class="auth-form" action="<?php echo e(route('login.submit')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="form_type" value="login">
                <div>
                    <label for="login-name">Nom complet</label>
                    <input id="login-name" type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="Entrez votre nom complet" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="field-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="login-password">Mot de passe</label>
                    <input id="login-password" type="password" name="password" placeholder="Votre mot de passe" required>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="field-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field-help">Utilisez exactement le nom complet créé lors de l'inscription.</div>
                <button class="auth-submit" type="submit">Se connecter</button>
            </form>
        </div>
    </main>

    <script>
        const authTitle = document.getElementById('auth-title');
        const signupPane = document.getElementById('signup-pane');
        const loginPane = document.getElementById('login-pane');
        const showSignup = document.getElementById('show-signup');
        const showLogin = document.getElementById('show-login');

        function activatePane(mode) {
            const loginMode = mode === 'login';

            signupPane.classList.toggle('is-hidden', loginMode);
            loginPane.classList.toggle('is-hidden', !loginMode);
            showSignup.classList.toggle('is-active', !loginMode);
            showLogin.classList.toggle('is-active', loginMode);
            authTitle.textContent = loginMode ? 'Se connecter' : "S'inscrire";
        }

        showSignup.addEventListener('click', function () {
            activatePane('register');
        });

        showLogin.addEventListener('click', function () {
            activatePane('login');
        });

        activatePane('<?php echo e(old('form_type', 'register')); ?>');
    </script>
</body>
</html>
<?php /**PATH C:\Users\LENOVO\Documents\base de python django\projet du cours django\Plateforme de cours (LMS)\resources\views/inscription.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSys — Authentification</title>
    <link rel="stylesheet" href="/assets/css/authentification.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-panel-left">
        <div class="auth-grid-bg"></div>
        <div class="auth-logo">
            <div class="dot"></div>
            LabSys
        </div>
        <div class="auth-tagline">
            <h1>Bienvenue<br>sur <span>LabSys</span></h1>
            <p>Connectez-vous pour accéder à votre espace de travail personnalisé selon votre rôle dans le laboratoire.</p>
            <div class="auth-roles">
                <div class="auth-role-item" onclick="fillDemo('alice.martin@lab.com','chercheur123')">
                    <span class="role-icon">🔬</span>
                    <div class="role-info"><strong>Chercheur</strong> Projets, publications, réservations</div>
                    <span class="role-arrow">→</span>
                </div>
                <div class="auth-role-item" onclick="fillDemo('admin.dupuis@lab.com','admin123')">
                    <span class="role-icon">🏛️</span>
                    <div class="role-info"><strong>Administrateur</strong> Gestion globale du laboratoire</div>
                    <span class="role-arrow">→</span>
                </div>
                <div class="auth-role-item" onclick="fillDemo('tech.bernard@lab.com','tech123')">
                    <span class="role-icon">🔧</span>
                    <div class="role-info"><strong>Technicien</strong> Interventions et équipements</div>
                    <span class="role-arrow">→</span>
                </div>
                <div class="auth-role-item" onclick="fillDemo('resp.blanc@lab.com','resp123')">
                    <span class="role-icon">💼</span>
                    <div class="role-info"><strong>Responsable Financier</strong> Budgets et salaires</div>
                    <span class="role-arrow">→</span>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-panel-right">
        <div class="auth-form-container">
            <a href="<?= url('acceuil') ?>" class="auth-back">← Retour à l'accueil</a>

            <div class="auth-form-header">
                <h2>Connexion</h2>
                <p>Entrez vos identifiants pour accéder au système.</p>
            </div>

            <div id="auth-error" class="auth-error">
                Email ou mot de passe incorrect. Veuillez réessayer.
            </div>

            <form class="auth-form" id="login-form" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label class="form-label" for="mail">Adresse email</label>
                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>
                        <input type="email" id="mail" class="form-control"
                               placeholder="votre@email.com" required autocomplete="email"/>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="password" class="form-control"
                               placeholder="••••••••" required autocomplete="current-password"/>
                        <button type="button" class="password-toggle" onclick="togglePassword()">👁</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary auth-submit" id="submit-btn">
                    Se connecter
                </button>
            </form>

            <div class="auth-bottom-links">
                <span>Pas de compte ?</span>
                <a href="<?= url('signup') ?>" class="auth-link">S'inscrire</a>
            </div>

            <div class="auth-divider">Comptes de démonstration</div>
            <div class="demo-accounts">
                <div class="demo-title">Cliquez pour remplir automatiquement</div>
                <div class="demo-item" onclick="fillDemo('alice.martin@lab.com','chercheur123')">
                    <span>alice.martin@lab.com</span>
                    <span class="demo-role">Chercheur</span>
                    <span class="demo-fill">Remplir →</span>
                </div>
                <div class="demo-item" onclick="fillDemo('admin.dupuis@lab.com','admin123')">
                    <span>admin.dupuis@lab.com</span>
                    <span class="demo-role">Admin</span>
                    <span class="demo-fill">Remplir →</span>
                </div>
                <div class="demo-item" onclick="fillDemo('tech.bernard@lab.com','tech123')">
                    <span>tech.bernard@lab.com</span>
                    <span class="demo-role">Technicien</span>
                    <span class="demo-fill">Remplir →</span>
                </div>
                <div class="demo-item" onclick="fillDemo('resp.blanc@lab.com','resp123')">
                    <span>resp.blanc@lab.com</span>
                    <span class="demo-role">Resp. Fin.</span>
                    <span class="demo-fill">Remplir →</span>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="auth-fixed-footer">
    <span class="footer-copy auth-footer-copy">© 2026 <span class="auth-footer-brand">LabSys</span>. Tous droits réservés.</span>
    <div class="footer-status">
        <div class="status-dot"></div>
        <span class="auth-footer-status-text">Système opérationnel</span>
    </div>
</footer>

<script src="/assets/js/auth.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const user = getSession();
        if (user) window.location.href = ROLE_PAGES[user.role] || '/';
    });

    async function handleLogin(e) {
        e.preventDefault();
        const mail     = document.getElementById('mail').value.trim();
        const password = document.getElementById('password').value;
        const btn      = document.getElementById('submit-btn');
        const errorEl  = document.getElementById('auth-error');

        btn.textContent = 'Connexion en cours...';
        btn.disabled    = true;
        errorEl.classList.remove('visible');

        const result = await login(mail, password);

        if (result.success) {
            btn.textContent = '✓ Connecté !';
            showToast('Connexion réussie. Redirection...', 'success');
            setTimeout(() => {
                window.location.href = ROLE_PAGES[result.user.role] || '/';
            }, 800);
        } else {
            errorEl.textContent = result.message;
            errorEl.classList.add('visible');
            btn.textContent = 'Se connecter';
            btn.disabled    = false;
        }
    }

    function fillDemo(mail, password) {
        document.getElementById('mail').value     = mail;
        document.getElementById('password').value = password;
        document.getElementById('auth-error').classList.remove('visible');
    }

    function togglePassword() {
        const input = document.getElementById('password');
        input.type  = input.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>

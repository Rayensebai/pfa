<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSys — Inscription</title>
    <link rel="stylesheet" href="/assets/css/authentification.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-panel-left">
        <div class="auth-grid-bg"></div>
        <div class="auth-logo"><div class="dot"></div>LabSys</div>
        <div class="auth-tagline">
            <h1>Créez votre<br><span>compte LabSys</span></h1>
            <p>Inscrivez-vous pour accéder à votre espace de travail personnalisé.</p>
            <div class="auth-roles">
                <div class="auth-role-item"><span class="role-icon">🔬</span><div class="role-info"><strong>Chercheur</strong> Projets, publications, réservations</div><span class="role-arrow">→</span></div>
                <div class="auth-role-item"><span class="role-icon">🏛️</span><div class="role-info"><strong>Administrateur</strong> Gestion globale du laboratoire</div><span class="role-arrow">→</span></div>
                <div class="auth-role-item"><span class="role-icon">🔧</span><div class="role-info"><strong>Technicien</strong> Interventions et équipements</div><span class="role-arrow">→</span></div>
                <div class="auth-role-item"><span class="role-icon">💼</span><div class="role-info"><strong>Responsable Financier</strong> Budgets et salaires</div><span class="role-arrow">→</span></div>
            </div>
        </div>
    </div>

    <div class="auth-panel-right">
        <div class="auth-form-container">
            <a href="<?= url('acceuil') ?>" class="auth-back">← Retour à l'accueil</a>
            <div class="auth-form-header">
                <h2>Inscription</h2>
                <p>Créez votre compte pour accéder au système.</p>
            </div>

            <div id="auth-error" class="auth-error"></div>
            <div id="auth-success" class="auth-error" style="background:#0d3321;border-color:#22c55e;color:#4ade80;display:none;padding:0.75rem 1rem;border-radius:8px;border:1px solid;margin-bottom:1rem;"></div>

            <form class="auth-form" id="signupForm" onsubmit="handleSignup(event)">
                <div class="form-group">
                    <label class="form-label" for="signup-prenom">Prénom</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input type="text" id="signup-prenom" class="form-control" placeholder="Votre prénom" required/>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="signup-nom">Nom</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input type="text" id="signup-nom" class="form-control" placeholder="Votre nom" required/>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="signup-email">Adresse email</label>
                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>
                        <input type="email" id="signup-email" class="form-control" placeholder="votre@email.com" required/>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="signup-role">Rôle</label>
                    <div class="input-wrapper">
                        <select id="signup-role" class="form-control" required onchange="toggleRoleFields()">
                            <option value="">-- Sélectionnez votre rôle --</option>
                            <option value="chercheur">Chercheur</option>
                            <option value="technicien">Technicien</option>
                            <option value="responsablefin">Responsable Financier</option>
                            <option value="administrateur">Administrateur</option>
                        </select>
                    </div>
                </div>

                <div id="role-extra-fields" style="display:none;">
                    <div class="form-group">
                        <label class="form-label" for="signup-specialite">Spécialité</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🧪</span>
                            <input type="text" id="signup-specialite" class="form-control" placeholder="Ex: Intelligence Artificielle"/>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="signup-grade">Grade</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🎓</span>
                            <input type="text" id="signup-grade" class="form-control" placeholder="Ex: Doctorant, Professeur..."/>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="auth-divider" style="margin:0 0 0.75rem;">Informations spécifiques au rôle</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="signup-password">Mot de passe</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="signup-password" class="form-control"
                               placeholder="Minimum 6 caractères" minlength="6" required/>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary auth-submit" id="signup-btn">
                    Créer mon compte
                </button>
            </form>

            <div class="auth-divider">Déjà inscrit ?</div>
            <a href="<?= url('login') ?>" class="auth-back">Se connecter</a>
        </div>
    </div>
</div>

<footer class="auth-fixed-footer">
    <span class="footer-copy auth-footer-copy">© 2026 <span class="auth-footer-brand">LabSys</span>. Tous droits réservés.</span>
    <div class="footer-status"><div class="status-dot"></div><span class="auth-footer-status-text">Système opérationnel</span></div>
</footer>

<script src="/assets/js/auth.js"></script>
<script>
    function toggleRoleFields() {
        const role = document.getElementById('signup-role').value;
        const extra = document.getElementById('role-extra-fields');
        const specialite = document.getElementById('signup-specialite');
        const grade = document.getElementById('signup-grade');
        const isChercheur = role === 'chercheur';

        extra.style.display = isChercheur ? 'block' : 'none';
        specialite.required = isChercheur;
        grade.required = isChercheur;
        if (!isChercheur) {
            specialite.value = '';
            grade.value = '';
        }
    }

    async function handleSignup(e) {
        e.preventDefault();
        const prenom   = document.getElementById('signup-prenom').value.trim();
        const nom      = document.getElementById('signup-nom').value.trim();
        const mail     = document.getElementById('signup-email').value.trim();
        const role     = document.getElementById('signup-role').value;
        const password = document.getElementById('signup-password').value;
        const specialite = document.getElementById('signup-specialite').value.trim();
        const grade    = document.getElementById('signup-grade').value.trim();
        const btn      = document.getElementById('signup-btn');
        const errEl    = document.getElementById('auth-error');
        const okEl     = document.getElementById('auth-success');

        errEl.classList.remove('visible');
        okEl.style.display = 'none';
        btn.textContent = 'Création en cours...';
        btn.disabled    = true;

        const result = await register(nom, prenom, mail, password, role, { specialite, grade });

        if (result.success) {
            okEl.textContent  = 'Compte créé ! Redirection...';
            okEl.style.display = 'block';
            setTimeout(() => {
                window.location.href = ROLE_PAGES[result.user.role] || '/';
            }, 1200);
        } else {
            errEl.textContent = result.message;
            errEl.classList.add('visible');
            btn.textContent = 'Créer mon compte';
            btn.disabled    = false;
        }
    }

    document.addEventListener('DOMContentLoaded', toggleRoleFields);
</script>
</body>
</html>

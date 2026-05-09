<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSys — Accueil</title>
    <link rel="stylesheet" href="/assets/css/acceuil.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        <div class="dot"></div>
        LabSys
    </div>
    <ul class="navbar-links">
        <li><a href="<?= url('acceuil') ?>">Accueil</a></li>
        <li><a href="#features">Fonctionnalités</a></li>
        <li><a href="#roles">Utilisateurs</a></li>
        <li><a href="<?= url('login') ?>">Connexion</a></li>
        <li><a href="<?= url('signup') ?>">S'inscrire</a></li>
    </ul>
    <div class="hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
    </div>
</nav>

<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="hero-content">
        <span class="hero-tag">Système de Gestion de Laboratoire</span>
        <h1>Gérez votre<br><span>laboratoire</span><br>avec précision</h1>
        <p>Une plateforme centralisée pour les chercheurs, administrateurs, techniciens et responsables financiers. Tout ce dont votre laboratoire a besoin, en un seul endroit.</p>
        <div class="cta-buttons cta-buttons-hero">
            <a href="<?= url('login') ?>" class="btn btn-primary btn-lg">Accéder au système</a>
            <a href="<?= url('signup') ?>" class="btn btn-outline btn-lg">S'inscrire</a>
            <a href="#features" class="btn btn-secondary btn-lg">En savoir plus</a>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat-value">4</span>
                <span class="hero-stat-label">Types d'utilisateurs</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-value">12</span>
                <span class="hero-stat-label">Modules</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-value">100%</span>
                <span class="hero-stat-label">Sécurisé</span>
            </div>
        </div>
    </div>
</section>

<section class="features-section" id="features">
    <span class="section-label">Fonctionnalités</span>
    <h2 class="section-title">Tout ce qu'il vous faut</h2>
    <p class="section-desc">LabSys centralise la gestion de votre laboratoire avec des outils adaptés à chaque utilisateur.</p>

    <div class="features-grid">
        <div class="feature-card">
            <span class="feature-icon">🔬</span>
            <div class="feature-title">Gestion des Projets</div>
            <p class="feature-desc">Suivez vos projets de recherche, gérez les équipes et contrôlez les délais en temps réel.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">📦</span>
            <div class="feature-title">Réservation d'Équipements</div>
            <p class="feature-desc">Réservez les équipements du laboratoire, consultez leur disponibilité et historique de maintenance.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">📄</span>
            <div class="feature-title">Publications Scientifiques</div>
            <p class="feature-desc">Enregistrez et gérez vos publications, thèses, articles et communications de conférences.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">💰</span>
            <div class="feature-title">Gestion Budgétaire</div>
            <p class="feature-desc">Suivez les budgets, validez les dépenses et générez des rapports financiers détaillés.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">🔧</span>
            <div class="feature-title">Interventions Techniques</div>
            <p class="feature-desc">Planifiez et suivez les interventions de maintenance sur les équipements du laboratoire.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">👥</span>
            <div class="feature-title">Gestion du Personnel</div>
            <p class="feature-desc">Administrez les salaires, les rôles et les informations des membres du laboratoire.</p>
        </div>
    </div>
</section>

<section class="roles-section" id="roles">
    <div class="text-center">
        <span class="section-label">Utilisateurs</span>
        <h2 class="section-title section-title-center">Une interface<br>pour chaque rôle</h2>
        <p class="section-desc section-desc-center-no-bottom">Chaque utilisateur accède uniquement aux fonctionnalités correspondant à son rôle.</p>
    </div>
    <div class="roles-grid">
        <div class="role-card">
            <div class="role-avatar">🔬</div>
            <div class="role-name">Chercheur</div>
            <p class="role-desc">Gère ses projets, publications, réservations d'équipements et consulte son budget.</p>
        </div>
        <div class="role-card">
            <div class="role-avatar">🏛️</div>
            <div class="role-name">Administrateur</div>
            <p class="role-desc">Supervise les projets, gère le personnel, les utilisateurs et les paramètres du système.</p>
        </div>
        <div class="role-card">
            <div class="role-avatar">🔧</div>
            <div class="role-name">Technicien</div>
            <p class="role-desc">Gère les interventions techniques, consulte les équipements et planifie la maintenance.</p>
        </div>
        <div class="role-card">
            <div class="role-avatar">💼</div>
            <div class="role-name">Responsable Financier</div>
            <p class="role-desc">Contrôle les budgets, valide les salaires et génère les rapports financiers du laboratoire.</p>
        </div>
    </div>
</section>

<section class="cta-section">
    <span class="section-label">Commencer</span>
    <h2 class="section-title section-title-center text-center">Prêt à accéder<br>au système ?</h2>
    <p class="section-desc section-desc-center text-center">Connectez-vous avec vos identifiants pour accéder à votre espace personnalisé.</p>
    <div class="cta-buttons">
        <a href="<?= url('login') ?>" class="btn btn-primary btn-lg">Se connecter</a>
        <a href="<?= url('signup') ?>" class="btn btn-secondary btn-lg">S'inscrire</a>
    </div>
</section>

<footer>
    <div class="footer-grid">
        <div>
            <div class="footer-brand">⬡ LabSys</div>
            <p class="footer-desc">Système de gestion de laboratoire de recherche. Conçu pour la productivité scientifique.</p>
        </div>
        <div>
            <div class="footer-heading">Navigation</div>
            <ul class="footer-links">
                <li><a href="<?= url('acceuil') ?>">Accueil</a></li>
                <li><a href="#features">Fonctionnalités</a></li>
                <li><a href="#roles">Utilisateurs</a></li>
                <li><a href="<?= url('login') ?>">Connexion</a></li>
                <li><a href="<?= url('signup') ?>">S'inscrire</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-heading">Modules</div>
            <ul class="footer-links">
                <li><a href="#">Projets</a></li>
                <li><a href="#">Équipements</a></li>
                <li><a href="#">Publications</a></li>
                <li><a href="#">Budget</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-heading">À propos</div>
            <p class="footer-desc">LabSys centralise la gestion d’un laboratoire de recherche: projets, équipements, publications, réservations et budgets dans une interface simple pour chaque rôle.</p>
        </div>
    </div>
    <div class="footer-bottom">
        <span class="footer-copy">© 2026 <span>LabSys</span>. Tous droits réservés.</span>
        <div class="footer-status">
            <div class="status-dot"></div>
            Système opérationnel
        </div>
    </div>
</footer>

<script src="/assets/js/auth.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.navbar-links');
        if (hamburger && navLinks) {
            hamburger.addEventListener('click', () => navLinks.classList.toggle('open'));
        }
    });
</script>
</body>
</html>

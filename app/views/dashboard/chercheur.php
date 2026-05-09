<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSys — Espace Chercheur</title>
    <link rel="stylesheet" href="/assets/css/chercheur.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-brand">
        <div class="navbar-logo"></div>
        LabSys
        <span class="role-path">/ chercheur</span>
    </div>
    <ul class="navbar-links">
        <li><a href="/acceuil">Accueil</a></li>
    </ul>
    <div class="navbar-right" id="navbar-user-info"></div>
    <button class="hamburger" class="sidebar-toggle" id="sidebar-toggle" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
</nav>

<!-- DASHBOARD -->
<div class="dashboard-wrap">
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-label">Navigation</div>
            <ul class="sidebar-nav">
                <li><a href="#" class="active" onclick="showSection('dashboard')"><span class="icon">📊</span> Tableau de bord</a></li>
                <li><a href="#" onclick="showSection('projets')"><span class="icon">🔬</span> Mes Projets</a></li>
                <li><a href="#" onclick="showSection('publications')"><span class="icon">📄</span> Publications</a></li>
                <li><a href="#" onclick="showSection('reservations')"><span class="icon">📦</span> Réservations</a></li>
                <li><a href="#" onclick="showSection('budget')"><span class="icon">💰</span> Mon Budget</a></li>
                <li><a href="#" onclick="showSection('salaire')"><span class="icon">💳</span> Mes Salaires</a></li>
            </ul>
        </div>
        <div class="sidebar-section">
            <div class="sidebar-label">Compte</div>
            <ul class="sidebar-nav">
                <li><a href="#" onclick="showSection('profil')"><span class="icon">👤</span> Mon Profil</a></li>
                <li><a href="#" onclick="logout()"><span class="icon">🚪</span> Déconnexion</a></li>
            </ul>
        </div>
    </aside>

    <main class="main-content">
        <section id="section-dashboard">
            <div class="page-header">
                <h1 class="page-title">Tableau de <span>bord</span></h1>
                <span id="welcome-name" class="badge badge-info"></span>
            </div>

            <div class="stats-grid">
                <div class="stat-card"><div class="stat-value">3</div><div class="stat-label">Projets actifs</div></div>
                <div class="stat-card"><div class="stat-value">7</div><div class="stat-label">Publications</div></div>
                <div class="stat-card"><div class="stat-value">2</div><div class="stat-label">Réservations en cours</div></div>
                <div class="stat-card"><div class="stat-value">50K</div><div class="stat-label">Budget alloué (DA)</div></div>
            </div>
        </section>

        <section id="section-projets" class="section-hidden">
            <div class="page-header">
                <h1 class="page-title">Mes <span>Projets</span></h1>
                <button class="btn btn-primary" onclick="openModal('modal-projet')">+ Nouveau projet</button>
                <button class="btn btn-secondary" onclick="openModal('modal-enroll-projet')">S'inscrire</button>
            </div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table>
                    <thead><tr><th>Nom</th><th>Type</th><th>Début</th><th>Fin</th><th>Statut</th><th>Actions</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div></div></div>
        </section>

        <section id="section-publications" class="section-hidden">
            <div class="page-header">
                <h1 class="page-title">Mes <span>Publications</span></h1>
                <button class="btn btn-primary" onclick="openModal('modal-publication')">+ Ajouter</button>
            </div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table>
                    <thead><tr><th>Titre</th><th>Type</th><th>Date</th><th>Projet</th><th>Actions</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div></div></div>
        </section>

        <section id="section-reservations" class="section-hidden">
            <div class="page-header">
                <h1 class="page-title">Mes <span>Réservations</span></h1>
                <button class="btn btn-primary" onclick="openModal('modal-reservation')">+ Réserver</button>
            </div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table>
                    <thead><tr><th>Équipement</th><th>Date début</th><th>Date fin</th><th>Technicien</th><th>Statut</th><th>Actions</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div></div></div>
        </section>

        <section id="section-budget" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Mon <span>Budget</span></h1></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table>
                    <thead><tr><th>Montant</th><th>Date</th><th>Type</th><th>Responsable</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div></div></div>
        </section>

        <section id="section-salaire" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Mes <span>Salaires</span></h1></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table>
                    <thead><tr><th>Montant</th><th>Mois</th><th>Année</th><th>Responsable</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div></div></div>
        </section>

        <section id="section-profil" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Mon <span>Profil</span></h1></div>
            <div class="card profile-card">
                <div class="form-group"><label class="form-label">Nom</label><input class="form-control" id="profil-nom" readonly></div>
                <div class="form-group"><label class="form-label">Prénom</label><input class="form-control" id="profil-prenom" readonly></div>
                <div class="form-group"><label class="form-label">Email</label><input class="form-control" id="profil-mail" readonly></div>
                <div class="form-group"><label class="form-label">Rôle</label><input class="form-control" value="Chercheur" readonly></div>
            </div>
        </section>
    </main>
</div>

<div class="modal-overlay" id="modal-projet"><div class="modal">
    <div class="modal-head"><h3>Nouveau Projet</h3><button class="modal-close" onclick="closeModal('modal-projet')">×</button></div>
    <div class="form-group"><label class="form-label">Nom du projet</label><input class="form-control" placeholder="Nom du projet"></div>
    <div class="form-group"><label class="form-label">Type</label>
        <select class="form-control" id="projet-type"><option value="Recherche">Recherche</option><option value="Développement">Développement</option><option value="Innovation">Innovation</option><option value="Appliqué">Appliqué</option></select>
    </div>
    <div class="form-group"><label class="form-label">Date de début</label><input type="date" class="form-control"></div>
    <div class="form-group"><label class="form-label">Date de fin</label><input type="date" class="form-control"></div>
    <button class="btn btn-primary btn-full">Créer</button>
</div></div>

<div class="modal-overlay" id="modal-publication"><div class="modal">
    <div class="modal-head"><h3>Ajouter une Publication</h3><button class="modal-close" onclick="closeModal('modal-publication')">×</button></div>
    <div class="form-group"><label class="form-label">Titre</label><input class="form-control" placeholder="Titre de la publication"></div>
    <div class="form-group"><label class="form-label">Type</label><select class="form-control" id="publication-type"><option>Article</option><option>Thèse</option><option>Conférence</option></select></div>
    <div class="form-group"><label class="form-label">Date de publication</label><input type="date" class="form-control"></div>
    <div class="form-group"><label class="form-label">Projet lié</label><select class="form-control" id="publication-projet"></select></div>
    <button class="btn btn-primary btn-full" id="publication-submit">Ajouter</button>
</div></div>

<div class="modal-overlay" id="modal-reservation"><div class="modal">
    <div class="modal-head"><h3>Nouvelle Réservation</h3><button class="modal-close" onclick="closeModal('modal-reservation')">×</button></div>
    <div class="form-group"><label class="form-label">Équipement</label><select class="form-control"><option>Microscope</option></select></div>
    <div class="form-group"><label class="form-label">Date de début</label><input type="date" class="form-control"></div>
    <div class="form-group"><label class="form-label">Date de fin</label><input type="date" class="form-control"></div>
    <button class="btn btn-primary btn-full">Réserver</button>
</div></div>

<div class="modal-overlay" id="modal-enroll-projet"><div class="modal">
    <div class="modal-head"><h3>S'inscrire à un projet</h3><button class="modal-close" onclick="closeModal('modal-enroll-projet')">×</button></div>
    <div class="form-group"><label class="form-label">Choisir un projet</label><select class="form-control" id="enroll-projet-select"><option value="">Chargement des projets...</option></select></div>
    <button class="btn btn-primary btn-full" id="enroll-submit">S'inscrire</button>
</div></div>

<script>
    sessionStorage.setItem('labUser', JSON.stringify(<?= json_encode($user, JSON_UNESCAPED_UNICODE) ?>));
    const currentUser = JSON.parse(sessionStorage.getItem('labUser') || 'null');

    document.addEventListener('DOMContentLoaded', () => {
        if (!currentUser) return;
        const w = document.getElementById('welcome-name');
        if (w) w.textContent = currentUser.prenom + ' ' + currentUser.nom;
        const nom = document.getElementById('profil-nom');
        const prenom = document.getElementById('profil-prenom');
        const mail = document.getElementById('profil-mail');
        if (nom) nom.value = currentUser.nom || '';
        if (prenom) prenom.value = currentUser.prenom || '';
        if (mail) mail.value = currentUser.mail || '';
    });

    function showSection(name) {
        document.querySelectorAll('[id^="section-"]').forEach(s => s.style.display = 'none');
        const target = document.getElementById('section-' + name);
        if (target) target.style.display = 'block';
    }
    function openModal(id) { const m = document.getElementById(id); if (m) m.classList.add('active'); }
    function closeModal(id) { const m = document.getElementById(id); if (m) m.classList.remove('active'); }
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', e => { if (e.target === overlay) overlay.classList.remove('active'); });
    });
</script>
<script src="/assets/js/auth.js"></script>
<script src="/assets/js/dashboard.js"></script>
</body>
</html>

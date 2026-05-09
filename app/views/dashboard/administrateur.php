<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSys — Espace Administrateur</title>
    <link rel="stylesheet" href="/assets/css/administrateur.css">
</head>
<body>
<nav class="navbar">
    <div class="navbar-brand">
        <div class="navbar-logo"></div>
        LabSys
        <span class="role-path">/ administrateur</span>
    </div>
    <ul class="navbar-links">
        <li><a href="/acceuil">Accueil</a></li>
    </ul>
    <div class="navbar-right" id="navbar-user-info"></div>
    <button class="hamburger" class="sidebar-toggle" id="sidebar-toggle" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
</nav>

<div class="dashboard-wrap">
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-label">Navigation</div>
            <ul class="sidebar-nav">
                <li><a href="#" class="active" onclick="showSection('dashboard')"><span class="icon">📊</span> Tableau de bord</a></li>
                <li><a href="#" onclick="showSection('projets')"><span class="icon">📁</span> Projets</a></li>
                <li><a href="#" onclick="showSection('personnel')"><span class="icon">👥</span> Personnel</a></li>
                <li><a href="#" onclick="showSection('equipements')"><span class="icon">🔧</span> Équipements</a></li>
                <li><a href="#" onclick="showSection('salaires')"><span class="icon">💳</span> Salaires</a></li>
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
                <span id="welcome-name" class="badge badge-warning"></span>
            </div>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-value">3</div><div class="stat-label">Projets supervisés</div></div>
                <div class="stat-card"><div class="stat-value">9</div><div class="stat-label">Membres du personnel</div></div>
                <div class="stat-card"><div class="stat-value">3</div><div class="stat-label">Équipements</div></div>
                <div class="stat-card"><div class="stat-value">80K</div><div class="stat-label">Budget total (DA)</div></div>
            </div>
            <div class="grid-2">
                <div class="card">
                    <div class="card-head"><span class="card-head-title">Projets actifs</span><span class="card-head-icon">📁</span></div>
                    <div class="card-body"><div class="table-wrap">
                        <table id="admin-projects-table"><thead><tr><th>Nom</th><th>Type</th><th>Statut</th></tr></thead><tbody></tbody></table>
                    </div></div>
                </div>
                <div class="card">
                    <div class="card-head"><span class="card-head-title">Personnel récent</span><span class="card-head-icon">👥</span></div>
                    <div class="card-body"><div class="table-wrap">
                        <table id="admin-users-table"><thead><tr><th>Nom</th><th>Rôle</th></tr></thead><tbody></tbody></table>
                    </div></div>
                </div>
            </div>
        </section>

        <section id="section-projets" class="section-hidden">
            <div class="page-header">
                <h1 class="page-title"><span>Projets</span></h1>
                <button class="btn btn-primary" onclick="openModal('modal-projet')">+ Nouveau projet</button>
            </div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Nom</th><th>Type</th><th>Début</th><th>Fin</th><th>Statut</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-personnel" class="section-hidden">
            <div class="page-header">
                <h1 class="page-title"><span>Personnel</span></h1>
                <button class="btn btn-primary" onclick="openModal('modal-personnel')">+ Ajouter</button>
            </div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Rôle</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-equipements" class="section-hidden">
            <div class="page-header">
                <h1 class="page-title"><span>Équipements</span></h1>
                <button class="btn btn-primary" onclick="openModal('modal-equipement')">+ Ajouter</button>
            </div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Nom</th><th>État</th><th>Date acquisition</th><th>Coût</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-salaires" class="section-hidden">
            <div class="page-header"><h1 class="page-title"><span>Salaires</span></h1></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Employé</th><th>Montant</th><th>Mois</th><th>Année</th><th>Responsable</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-profil" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Mon <span>Profil</span></h1></div>
            <div class="card profile-card">
                <div class="form-group"><label class="form-label">Nom</label><input class="form-control" id="profil-nom" readonly/></div>
                <div class="form-group"><label class="form-label">Prénom</label><input class="form-control" id="profil-prenom" readonly/></div>
                <div class="form-group"><label class="form-label">Email</label><input class="form-control" id="profil-mail" readonly/></div>
                <div class="form-group"><label class="form-label">Rôle</label><input class="form-control" value="Administrateur" readonly/></div>
            </div>
        </section>
    </main>
</div>

<div class="modal-overlay" id="modal-projet"><div class="modal">
    <div class="modal-head"><h3>Nouveau Projet</h3><button class="modal-close" onclick="closeModal('modal-projet')">×</button></div>
    <div class="form-group"><label class="form-label">Nom</label><input class="form-control" placeholder="Nom du projet"/></div>
    <div class="form-group"><label class="form-label">Type</label><select class="form-control"><option>Recherche</option><option>Développement</option><option>Innovation</option></select></div>
    <div class="form-group"><label class="form-label">Date de début</label><input type="date" class="form-control"/></div>
    <div class="form-group"><label class="form-label">Date de fin</label><input type="date" class="form-control"/></div>
    <button class="btn btn-primary btn-full">Créer</button>
</div></div>

<div class="modal-overlay" id="modal-personnel"><div class="modal">
    <div class="modal-head"><h3>Ajouter un membre</h3><button class="modal-close" onclick="closeModal('modal-personnel')">×</button></div>
    <div class="form-group"><label class="form-label">Nom</label><input class="form-control" placeholder="Nom"/></div>
    <div class="form-group"><label class="form-label">Prénom</label><input class="form-control" placeholder="Prénom"/></div>
    <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-control" placeholder="email@lab.com"/></div>
    <div class="form-group"><label class="form-label">Rôle</label>
        <select class="form-control" id="personnel-role">
            <option>Chercheur</option><option>Technicien</option><option>Responsable Financier</option><option>Administrateur</option>
        </select>
    <div id="modal-personnel-extra-fields" style="display:none;">
        <div class="form-group"><label class="form-label">Spécialité</label><input class="form-control" id="personnel-specialite" placeholder="Ex: Intelligence Artificielle"/></div>
        <div class="form-group"><label class="form-label">Grade</label><input class="form-control" id="personnel-grade" placeholder="Ex: Doctorant, Professeur..."/></div>
    </div>
    <button class="btn btn-primary btn-full">Créer</button>
</div></div>

<div class="modal-overlay" id="modal-equipement"><div class="modal">
    <div class="modal-head"><h3>Ajouter un Équipement</h3><button class="modal-close" onclick="closeModal('modal-equipement')">×</button></div>
    <div class="form-group"><label class="form-label">Nom</label><input class="form-control" placeholder="Nom de l'équipement"/></div>
    <div class="form-group"><label class="form-label">État</label><select class="form-control"><option>Disponible</option><option>En maintenance</option><option>En panne</option><option>Hors service</option></select></div>
    <div class="form-group"><label class="form-label">Date d'acquisition</label><input type="date" class="form-control"/></div>
    <div class="form-group"><label class="form-label">Coût (DA)</label><input type="number" class="form-control" placeholder="0"/></div>
    <button class="btn btn-primary btn-full">Ajouter</button>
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

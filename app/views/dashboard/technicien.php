<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSys — Espace Technicien</title>
    <link rel="stylesheet" href="/assets/css/technicien.css">
</head>
<body>
<nav class="navbar">
    <div class="navbar-brand">
        <div class="navbar-logo"></div>
        LabSys
        <span class="role-path">/ technicien</span>
    </div>
    <ul class="navbar-links"><li><a href="/acceuil">Accueil</a></li></ul>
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
                <li><a href="#" onclick="showSection('interventions')"><span class="icon">🔧</span> Mes Interventions</a></li>
                <li><a href="#" onclick="showSection('equipements')"><span class="icon">📦</span> Équipements</a></li>
                <li><a href="#" onclick="showSection('reservations')"><span class="icon">📅</span> Réservations assignées</a></li>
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
                <span id="welcome-name" class="badge badge-success"></span>
            </div>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-value">3</div><div class="stat-label">Interventions ce mois</div></div>
                <div class="stat-card"><div class="stat-value">2</div><div class="stat-label">Réservations assignées</div></div>
                <div class="stat-card"><div class="stat-value">1</div><div class="stat-label">Équipements en maintenance</div></div>
                <div class="stat-card"><div class="stat-value">3</div><div class="stat-label">Équipements supervisés</div></div>
            </div>
            <div class="grid-2">
                <div class="card"><div class="card-head"><span class="card-head-title">Interventions récentes</span><span class="card-head-icon">🔧</span></div><div class="card-body"><div class="table-wrap">
                    <table id="tech-interventions-table"><thead><tr><th>Équipement</th><th>Date</th><th>Type</th></tr></thead><tbody></tbody></table>
                </div></div></div>
                <div class="card"><div class="card-head"><span class="card-head-title">État des équipements</span><span class="card-head-icon">📦</span></div><div class="card-body"><div class="table-wrap">
                    <table id="tech-equipment-table"><thead><tr><th>Équipement</th><th>État</th></tr></thead><tbody></tbody></table>
                </div></div></div>
            </div>
        </section>

        <section id="section-interventions" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Mes <span>Interventions</span></h1><button class="btn btn-primary" onclick="openModal('modal-intervention')">+ Nouvelle intervention</button></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Équipement</th><th>Date</th><th>Description</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-equipements" class="section-hidden">
            <div class="page-header"><h1 class="page-title"><span>Équipements</span></h1></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Nom</th><th>État</th><th>Date acquisition</th><th>Coût</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-reservations" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Réservations <span>assignées</span></h1></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Chercheur</th><th>Équipement</th><th>Début</th><th>Fin</th><th>Statut</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-salaire" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Mes <span>Salaires</span></h1></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Montant</th><th>Mois</th><th>Année</th><th>Responsable</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-profil" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Mon <span>Profil</span></h1></div>
            <div class="card profile-card">
                <div class="form-group"><label class="form-label">Nom</label><input class="form-control" id="profil-nom" readonly/></div>
                <div class="form-group"><label class="form-label">Prénom</label><input class="form-control" id="profil-prenom" readonly/></div>
                <div class="form-group"><label class="form-label">Email</label><input class="form-control" id="profil-mail" readonly/></div>
                <div class="form-group"><label class="form-label">Rôle</label><input class="form-control" value="Technicien" readonly/></div>
            </div>
        </section>
    </main>
</div>

<div class="modal-overlay" id="modal-intervention"><div class="modal">
    <div class="modal-head"><h3>Nouvelle Intervention</h3><button class="modal-close" onclick="closeModal('modal-intervention')">×</button></div>
    <div class="form-group"><label class="form-label">Équipement</label><select class="form-control"><option>Microscope</option><option>Centrifugeuse</option><option>Spectrometre</option></select></div>
    <div class="form-group"><label class="form-label">Date</label><input type="date" class="form-control"/></div>
    <div class="form-group"><label class="form-label">Description</label><textarea class="form-control" rows="4" placeholder="Description de l'intervention..."></textarea></div>
    <button class="btn btn-primary btn-full">Créer</button>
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

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSys — Espace Responsable Financier</title>
    <link rel="stylesheet" href="/assets/css/responsablefin.css">
</head>
<body>
<nav class="navbar">
    <div class="navbar-brand">
        <div class="navbar-logo"></div>
        LabSys
        <span class="role-path">/ responsable financier</span>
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
                <li><a href="#" onclick="showSection('budgets')"><span class="icon">💰</span> Budgets</a></li>
                <li><a href="#" onclick="showSection('salaires')"><span class="icon">💳</span> Salaires</a></li>
                <li><a href="#" onclick="showSection('rapport')"><span class="icon">📈</span> Rapport financier</a></li>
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
                <div class="stat-card"><div class="stat-value">80K</div><div class="stat-label">Budget total géré (DA)</div></div>
                <div class="stat-card"><div class="stat-value">3</div><div class="stat-label">Budgets actifs</div></div>
                <div class="stat-card"><div class="stat-value">9</div><div class="stat-label">Salaires versés</div></div>
                <div class="stat-card"><div class="stat-value">11.5K</div><div class="stat-label">Total salaires (DA)</div></div>
            </div>
            <div class="grid-2">
                <div class="card"><div class="card-head"><span class="card-head-title">Budgets récents</span><span class="card-head-icon">💰</span></div><div class="card-body"><div class="table-wrap">
                    <table id="resp-budgets-table"><thead><tr><th>Montant</th><th>Type</th><th>Projet</th></tr></thead><tbody></tbody></table>
                </div></div></div>
                <div class="card"><div class="card-head"><span class="card-head-title">Salaires récents</span><span class="card-head-icon">💳</span></div><div class="card-body"><div class="table-wrap">
                    <table id="resp-salaries-table"><thead><tr><th>Employé</th><th>Montant</th><th>Mois</th></tr></thead><tbody></tbody></table>
                </div></div></div>
            </div>
        </section>

        <section id="section-budgets" class="section-hidden">
            <div class="page-header"><h1 class="page-title"><span>Budgets</span></h1><button class="btn btn-primary" onclick="openModal('modal-budget')">+ Nouveau budget</button></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Montant</th><th>Date</th><th>Type</th><th>Projet</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-salaires" class="section-hidden">
            <div class="page-header"><h1 class="page-title"><span>Salaires</span></h1><button class="btn btn-primary" onclick="openModal('modal-salaire')">+ Nouveau salaire</button></div>
            <div class="card"><div class="card-body"><div class="table-wrap">
                <table><thead><tr><th>Employé</th><th>Rôle</th><th>Montant</th><th>Mois</th><th>Année</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div></div></div>
        </section>

        <section id="section-rapport" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Rapport <span>Financier</span></h1></div>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-value">80K</div><div class="stat-label">Total budgets (DA)</div></div>
                <div class="stat-card"><div class="stat-value">11.5K</div><div class="stat-label">Total salaires (DA)</div></div>
                <div class="stat-card"><div class="stat-value">68.5K</div><div class="stat-label">Solde disponible (DA)</div></div>
                <div class="stat-card"><div class="stat-value">85%</div><div class="stat-label">Taux utilisation budget</div></div>
            </div>
        </section>

        <section id="section-profil" class="section-hidden">
            <div class="page-header"><h1 class="page-title">Mon <span>Profil</span></h1></div>
            <div class="card profile-card">
                <div class="form-group"><label class="form-label">Nom</label><input class="form-control" id="profil-nom" readonly/></div>
                <div class="form-group"><label class="form-label">Prénom</label><input class="form-control" id="profil-prenom" readonly/></div>
                <div class="form-group"><label class="form-label">Email</label><input class="form-control" id="profil-mail" readonly/></div>
                <div class="form-group"><label class="form-label">Rôle</label><input class="form-control" value="Responsable Financier" readonly/></div>
            </div>
        </section>
    </main>
</div>

<div class="modal-overlay" id="modal-budget"><div class="modal">
    <div class="modal-head"><h3>Nouveau Budget</h3><button class="modal-close" onclick="closeModal('modal-budget')">×</button></div>
    <div class="form-group"><label class="form-label">Montant (DA)</label><input id="budget-montant" type="number" class="form-control" placeholder="0"/></div>
    <div class="form-group"><label class="form-label">Date</label><input id="budget-date" type="date" class="form-control"/></div>
    <div class="form-group"><label class="form-label">Type</label><select id="budget-type" class="form-control"><option value="">-- Sélectionner un type --</option><option value="Annuel">Annuel</option><option value="Semestriel">Semestriel</option><option value="Trimestriel">Trimestriel</option></select></div>
    <div class="form-group"><label class="form-label">Projet</label><select id="budget-projet" class="form-control"></select></div>
    <button class="btn btn-primary btn-full">Créer</button>
</div></div>

<div class="modal-overlay" id="modal-salaire"><div class="modal">
    <div class="modal-head"><h3>Nouveau Salaire</h3><button class="modal-close" onclick="closeModal('modal-salaire')">×</button></div>
    <div class="form-group"><label class="form-label">Employé</label><select class="form-control"></select></div>
    <div class="form-group"><label class="form-label">Montant (DA)</label><input type="number" class="form-control" placeholder="0"/></div>
    <div class="form-group"><label class="form-label">Mois</label><select class="form-control"><option>Janvier</option><option>Février</option><option>Mars</option><option>Avril</option><option>Mai</option><option>Juin</option><option>Juillet</option><option>Août</option><option>Septembre</option><option>Octobre</option><option>Novembre</option><option>Décembre</option></select></div>
    <div class="form-group"><label class="form-label">Année</label><input type="number" class="form-control" value="2024"/></div>
    <button class="btn btn-primary btn-full">Enregistrer</button>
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

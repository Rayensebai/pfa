/* ============================================================
   AUTH.JS — Authentication & Session Management (MVC)
   ============================================================ */

const API_BASE = '/api';

const ROLE_PAGES = {
    chercheur: '/dashboard',
    administrateur: '/dashboard',
    technicien: '/dashboard',
    responsablefin: '/dashboard',
};

const ROLE_LABELS = {
    chercheur: 'Chercheur',
    administrateur: 'Administrateur',
    technicien: 'Technicien',
    responsablefin: 'Responsable Financier',
};

function saveSession(user) {
    sessionStorage.setItem('labUser', JSON.stringify(user));
}

function getSession() {
    const data = sessionStorage.getItem('labUser');
    return data ? JSON.parse(data) : null;
}

function logout() {
    sessionStorage.removeItem('labUser');
    window.location.href = '/login';
}

function requireAuth(allowedRole = null) {
    const user = getSession();
    if (!user) {
        window.location.href = '/login';
        return null;
    }
    if (allowedRole && user.role !== allowedRole) {
        window.location.href = ROLE_PAGES[user.role];
        return null;
    }
    return user;
}

async function apiGet(endpoint) {
    const res = await fetch(`${API_BASE}/${endpoint}`);
    const text = await res.text();
    let payload = null;
    try { payload = text ? JSON.parse(text) : null; } catch (_) { payload = null; }
    if (!res.ok) throw new Error((payload && payload.error) ? payload.error : (text || `HTTP ${res.status}`));
    return payload ?? [];
}

async function apiPost(endpoint, data) {
    try {
        const res = await fetch(`${API_BASE}/${endpoint}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data),
        });
        const text = await res.text();
        try {
            const payload = text ? JSON.parse(text) : {};
            if (!res.ok && !payload.error) payload.error = `HTTP ${res.status}`;
            return payload;
        } catch (_) {
            return { success: false, error: text || `HTTP ${res.status}` };
        }
    } catch (error) {
        return { success: false, error: error?.message || 'Erreur réseau' };
    }
}

async function apiPut(endpoint, data) {
    try {
        const res = await fetch(`${API_BASE}/${endpoint}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data),
        });
        const text = await res.text();
        try {
            const payload = text ? JSON.parse(text) : {};
            if (!res.ok && !payload.error) payload.error = `HTTP ${res.status}`;
            return payload;
        } catch (_) {
            return { success: false, error: text || `HTTP ${res.status}` };
        }
    } catch (error) {
        return { success: false, error: error?.message || 'Erreur réseau' };
    }
}

async function apiDelete(endpoint) {
    try {
        const res = await fetch(`${API_BASE}/${endpoint}`, { method: 'DELETE' });
        const text = await res.text();
        try {
            const payload = text ? JSON.parse(text) : {};
            if (!res.ok && !payload.error) payload.error = `HTTP ${res.status}`;
            return payload;
        } catch (_) {
            return { success: false, error: text || `HTTP ${res.status}` };
        }
    } catch (error) {
        return { success: false, error: error?.message || 'Erreur réseau' };
    }
}

async function login(mail, password) {
    try {
        const data = await apiPost('auth?action=login', { mail, password });
        if (data.success) {
            saveSession(data.user);
            return { success: true, user: data.user };
        }
        return { success: false, message: data.error || 'Email ou mot de passe incorrect.' };
    } catch (_) {
        return { success: false, message: 'Erreur de connexion au serveur. XAMPP est-il lancé ?' };
    }
}

async function register(nom, prenom, mail, password, role, extra = {}) {
    try {
        const data = await apiPost('auth?action=register', { nom, prenom, mail, password, role, ...extra });
        if (data.success) {
            saveSession(data.user);
            return { success: true, user: data.user };
        }
        return { success: false, message: data.error || data.message || "Erreur lors de l'inscription." };
    } catch (_) {
        return { success: false, message: 'Erreur de connexion au serveur. XAMPP est-il lancé ?' };
    }
}

function injectNavbarUser() {
    const user = getSession();
    if (!user) return;
    const el = document.getElementById('navbar-user-info');
    if (el) {
        el.innerHTML = `<span>${user.prenom} ${user.nom}</span><span class="user-badge">${ROLE_LABELS[user.role]}</span><button class="btn btn-sm btn-danger" onclick="logout()">Déconnexion</button>`;
    }
}

function showToast(message, type = 'info') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
}

function initHamburger() {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.navbar-links');
    if (hamburger && navLinks) hamburger.addEventListener('click', () => navLinks.classList.toggle('open'));
}

function initSidebar() {
    const toggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    if (toggle && sidebar) toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
}

function highlightActiveLink() {
    const links = document.querySelectorAll('.sidebar-nav a');
    links.forEach(link => {
        link.addEventListener('click', () => {
            links.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });
    if (links.length > 0) links[0].classList.add('active');
}

document.addEventListener('DOMContentLoaded', () => {
    initHamburger();
    initSidebar();
    highlightActiveLink();
    injectNavbarUser();
});

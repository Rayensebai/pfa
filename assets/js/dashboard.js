/* ============================================================
   dashboard.js — Role dashboards bound to live API data
   ============================================================ */

(function () {
    const user = getSession();
    if (!user) return;
    const userRole = String(user.role || '').trim().toLowerCase();

    const page = (location.pathname.split('/').pop() || '').toLowerCase();
    let technicienRefreshTimer = null;
    let currentChercheurProjects = [];

    const monthNames = [
        '', 'Janvier', 'Fevrier', 'Mars', 'Avril', 'Mai', 'Juin',
        'Juillet', 'Aout', 'Septembre', 'Octobre', 'Novembre', 'Decembre'
    ];

    function h(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function fmtDate(v) {
        if (!v) return '-';
        const d = new Date(v);
        if (Number.isNaN(d.getTime())) return h(v);
        return d.toLocaleDateString('fr-FR');
    }

    function fmtMoney(v) {
        const n = Number(v || 0);
        return n.toLocaleString('fr-FR') + ' DA';
    }

    function setSectionTable(sectionId, html) {
        const tbody = document.querySelector(`#${sectionId} tbody`);
        if (!tbody) return;
        tbody.innerHTML = html || '<tr><td colspan="99">Aucune donnée</td></tr>';
    }

    function closeIfExists(id) {
        if (typeof closeModal === 'function') closeModal(id);
    }

    function populatePublicationProjects(projects) {
        // Clear form fields first
        const titleInput = document.querySelector('#modal-publication input[type="text"].form-control');
        const typeSelect = document.getElementById('publication-type');
        const dateInput = document.querySelector('#modal-publication input[type="date"]');
        const projectSelect = document.getElementById('publication-projet');

        if (titleInput) titleInput.value = '';
        if (dateInput) dateInput.value = '';
        
        // Reset type to first option
        if (typeSelect) {
            typeSelect.value = '';
            if (typeSelect.options && typeSelect.options.length > 0) {
                typeSelect.value = typeSelect.options[0].value;
            }
        }

        // Populate projects
        if (!projectSelect) return;

        if (!projects.length) {
            projectSelect.innerHTML = '<option value="">Aucun projet disponible</option>';
            projectSelect.disabled = true;
            return;
        }

        projectSelect.disabled = false;
        projectSelect.innerHTML = projects.map(p => `<option value="${p.id}">${h(p.nom)}</option>`).join('');
    }

    function resetPublicationForm() {
        const titleInput = document.querySelector('#modal-publication input[type="text"].form-control');
        const typeSelect = document.getElementById('publication-type');
        const dateInput = document.querySelector('#modal-publication input[type="date"]');

        if (titleInput) titleInput.value = '';
        if (typeSelect) typeSelect.value = typeSelect.options[0]?.value || 'Article';
        if (dateInput) dateInput.value = '';
    }

    async function loadAdmin() {
        const [projects, users, equipments, salaires] = await Promise.all([
            apiGet('projets.php').catch(() => []),
            apiGet('utilisateurs.php').catch(() => []),
            apiGet('equipements.php').catch(() => []),
            apiGet('salaires.php').catch(() => []),
        ]);

        // Populate active projects dashboard card
        const adminProjectsTable = document.querySelector('#admin-projects-table tbody');
        if (adminProjectsTable) {
            adminProjectsTable.innerHTML = projects.slice(0, 3).map(p => `
                <tr>
                    <td>${h(p.nom)}</td>
                    <td>${h(p.type || '-')}</td>
                    <td><span class="badge badge-info">${h(p.statut || '-')}</span></td>
                </tr>
            `).join('');
        }

        // Populate recent users dashboard card
        const adminUsersTable = document.querySelector('#admin-users-table tbody');
        if (adminUsersTable) {
            adminUsersTable.innerHTML = users.slice(0, 3).map(u => `
                <tr>
                    <td>${h(u.prenom)} ${h(u.nom)}</td>
                    <td><span class="badge badge-info">${h(u.role)}</span></td>
                </tr>
            `).join('');
        }

        setSectionTable('section-projets', projects.map(p => `
            <tr>
                <td>${h(p.nom)}</td>
                <td>${h(p.type || '-')}</td>
                <td>${fmtDate(p.date_debut)}</td>
                <td>${fmtDate(p.date_fin)}</td>
                <td><span class="badge badge-info">${h(p.statut || '-')}</span></td>
                <td><button class="btn btn-sm btn-danger js-del-projet" data-id="${p.id}">Supprimer</button></td>
            </tr>
        `).join(''));

        setSectionTable('section-personnel', users.map(u => `
            <tr>
                <td>${h(u.nom)}</td>
                <td>${h(u.prenom)}</td>
                <td>${h(u.mail)}</td>
                <td><span class="badge badge-info">${h(u.role)}</span></td>
                <td><button class="btn btn-sm btn-danger js-del-user" data-id="${u.id}" data-role="${h(u.role)}">Supprimer</button></td>
            </tr>
        `).join(''));

        setSectionTable('section-equipements', equipments.map(eq => `
            <tr>
                <td>${h(eq.nom)}</td>
                <td><span class="badge badge-info">${h(eq.etat)}</span></td>
                <td>${fmtDate(eq.date_acquisition)}</td>
                <td>${fmtMoney(eq.cout)}</td>
                <td><button class="btn btn-sm btn-danger js-del-eq" data-id="${eq.id}">Supprimer</button></td>
            </tr>
        `).join(''));

        setSectionTable('section-salaires', salaires.map(s => `
            <tr>
                <td>${h(s.employe_nom || '-')}</td>
                <td>${fmtMoney(s.montant)}</td>
                <td>${h(monthNames[Number(s.mois)] || s.mois)}</td>
                <td>${h(s.annee)}</td>
                <td>${h(s.responsable_nom || '-')}</td>
            </tr>
        `).join(''));

        bindAdminActions();
    }

    function bindAdminActions() {
        document.querySelectorAll('.js-del-projet').forEach(btn => {
            btn.onclick = async () => {
                if (!confirm('Supprimer ce projet ?')) return;
                const res = await apiDelete(`projets.php?id=${btn.dataset.id}`);
                if (res.success) {
                    showToast('Projet supprimé', 'success');
                    loadAdmin();
                } else {
                    showToast(res.error || 'Suppression impossible', 'error');
                }
            };
        });

        document.querySelectorAll('.js-del-user').forEach(btn => {
            btn.onclick = async () => {
                if (!confirm('Supprimer cet utilisateur ?')) return;
                const res = await apiDelete(`utilisateurs.php?id=${btn.dataset.id}&role=${encodeURIComponent(btn.dataset.role)}`);
                if (res.success) {
                    showToast('Utilisateur supprimé', 'success');
                    loadAdmin();
                } else {
                    showToast(res.error || 'Suppression impossible', 'error');
                }
            };
        });

        document.querySelectorAll('.js-del-eq').forEach(btn => {
            btn.onclick = async () => {
                if (!confirm('Supprimer cet equipement ?')) return;
                const res = await apiDelete(`equipements.php?id=${btn.dataset.id}`);
                if (res.success) {
                    showToast('Equipement supprimé', 'success');
                    loadAdmin();
                } else {
                    showToast(res.error || 'Suppression impossible', 'error');
                }
            };
        });

        const pBtn = document.querySelector('#modal-projet .btn-primary');
        if (pBtn && !pBtn.dataset.bound) {
            pBtn.dataset.bound = '1';
            pBtn.removeAttribute('onclick');
            pBtn.onclick = async () => {
                const controls = document.querySelectorAll('#modal-projet .form-control');
                const payload = {
                    nom: controls[0]?.value?.trim(),
                    type: controls[1]?.value,
                    date_debut: controls[2]?.value,
                    date_fin: controls[3]?.value,
                };
                const res = await apiPost('projets.php', payload);
                if (res.success) {
                    closeIfExists('modal-projet');
                    showToast('Projet créé', 'success');
                    loadAdmin();
                } else {
                    showToast(res.error || 'Creation impossible', 'error');
                }
            };
        }

        const uBtn = document.querySelector('#modal-personnel .btn-primary');
        if (uBtn && !uBtn.dataset.bound) {
            uBtn.dataset.bound = '1';
            uBtn.removeAttribute('onclick');
            const roleSelect = document.getElementById('personnel-role');
            const extraFields = document.getElementById('modal-personnel-extra-fields');
            const specialiteInput = document.getElementById('personnel-specialite');
            const gradeInput = document.getElementById('personnel-grade');

            const togglePersonnelFields = () => {
                const isChercheur = (roleSelect?.value || '') === 'Chercheur';
                if (extraFields) {
                    extraFields.style.display = isChercheur ? 'block' : 'none';
                }
                if (specialiteInput) specialiteInput.required = isChercheur;
                if (gradeInput) gradeInput.required = isChercheur;
                if (!isChercheur) {
                    if (specialiteInput) specialiteInput.value = '';
                    if (gradeInput) gradeInput.value = '';
                }
            };

            if (roleSelect && !roleSelect.dataset.bound) {
                roleSelect.dataset.bound = '1';
                roleSelect.addEventListener('change', togglePersonnelFields);
                togglePersonnelFields();
            }

            uBtn.onclick = async () => {
                const controls = document.querySelectorAll('#modal-personnel .form-control');
                const roleLabel = roleSelect?.value || '';
                const roleMap = {
                    'Chercheur': 'chercheur',
                    'Technicien': 'technicien',
                    'Responsable Financier': 'responsablefin',
                    'Administrateur': 'administrateur',
                };
                const specialite = specialiteInput?.value?.trim() || '';
                const grade = gradeInput?.value?.trim() || '';
                const payload = {
                    nom: controls[0]?.value?.trim(),
                    prenom: controls[1]?.value?.trim(),
                    mail: controls[2]?.value?.trim(),
                    role: roleMap[roleLabel] || 'chercheur',
                    password: '123456',
                    specialite,
                    grade,
                };
                const res = await apiPost('utilisateurs.php', payload);
                if (res.success) {
                    closeIfExists('modal-personnel');
                    showToast('Utilisateur ajouté', 'success');
                    loadAdmin();
                } else {
                    showToast(res.error || 'Ajout impossible', 'error');
                }
            };
        }

        const eBtn = document.querySelector('#modal-equipement .btn-primary');
        if (eBtn && !eBtn.dataset.bound) {
            eBtn.dataset.bound = '1';
            eBtn.removeAttribute('onclick');
            eBtn.onclick = async () => {
                const controls = document.querySelectorAll('#modal-equipement .form-control');
                const payload = {
                    nom: controls[0]?.value?.trim(),
                    etat: controls[1]?.value,
                    date_acquisition: controls[2]?.value,
                    cout: Number(controls[3]?.value || 0),
                };
                const res = await apiPost('equipements.php', payload);
                if (res.success) {
                    closeIfExists('modal-equipement');
                    showToast('Equipement ajouté', 'success');
                    loadAdmin();
                } else {
                    showToast(res.error || 'Ajout impossible', 'error');
                }
            };
        }
    }

    async function loadChercheur() {
        const [projects, publications, reservations, budgets, salaires, equipements, users] = await Promise.all([
            apiGet(`projets.php?chercheur_id=${user.id}`).catch(() => []),
            apiGet(`publications.php?chercheur_id=${user.id}`).catch(() => []),
            apiGet(`reservations.php?chercheur_id=${user.id}`).catch(() => []),
            apiGet(`budgets.php?chercheur_id=${user.id}`).catch(() => []),
            apiGet(`salaires.php?employe_id=${user.id}`).catch(() => []),
            apiGet('equipements.php').catch(() => []),
            apiGet('utilisateurs.php').catch(() => []),
        ]);

        currentChercheurProjects = projects;

        // Fetch all projects to show available ones for enrollment
        const allProjects = await apiGet('projets.php').catch(() => []);
        const enrolledProjectIds = projects.map(p => p.id);
        const availableProjects = allProjects.filter(p => !enrolledProjectIds.includes(p.id));

        // Populate enrollment dropdown
        const enrollSelect = document.getElementById('enroll-projet-select');
        if (enrollSelect) {
            if (availableProjects.length === 0) {
                enrollSelect.innerHTML = '<option value="">Aucun projet disponible</option>';
                enrollSelect.disabled = true;
            } else {
                enrollSelect.innerHTML = availableProjects
                    .map(p => `<option value="${p.id}">${h(p.nom)} - ${h(p.type || '-')}</option>`)
                    .join('');
                enrollSelect.disabled = false;
            }
        }

        // Populate recent projects dashboard card
        const recentProjectsTable = document.querySelector('#projects-recent-table tbody');
        if (recentProjectsTable) {
            recentProjectsTable.innerHTML = projects.slice(0, 3).map(p => `
                <tr>
                    <td>${h(p.nom)}</td>
                    <td>${h(p.type || '-')}</td>
                    <td><span class="badge badge-info">${h(p.statut || '-')}</span></td>
                </tr>
            `).join('');
        }

        // Populate active reservations dashboard card
        const activeReservationsTable = document.querySelector('#reservations-active-table tbody');
        if (activeReservationsTable) {
            activeReservationsTable.innerHTML = reservations.slice(0, 3).map(r => `
                <tr>
                    <td>${h(r.equipement_nom)}</td>
                    <td>${fmtDate(r.date_fin)}</td>
                    <td><span class="badge badge-info">${h(r.statut || '-')}</span></td>
                </tr>
            `).join('');
        }

        setSectionTable('section-projets', projects.map(p => `
            <tr>
                <td>${h(p.nom)}</td>
                <td>${h(p.type || '-')}</td>
                <td>${fmtDate(p.date_debut)}</td>
                <td>${fmtDate(p.date_fin)}</td>
                <td><span class="badge badge-info">${h(p.statut || '-')}</span></td>
                <td><button class="btn btn-sm btn-danger js-del-projet" data-id="${p.id}">Supprimer</button></td>
            </tr>
        `).join(''));

        setSectionTable('section-publications', publications.map(pb => `
            <tr>
                <td>${h(pb.titre)}</td>
                <td>${h(pb.type || '-')}</td>
                <td>${fmtDate(pb.date_pub)}</td>
                <td>${h(pb.projet_nom || '-')}</td>
                <td><button class="btn btn-sm btn-danger js-del-pub" data-id="${pb.id}">Supprimer</button></td>
            </tr>
        `).join(''));

        setSectionTable('section-reservations', reservations.map(r => `
            <tr>
                <td>${h(r.equipement_nom)}</td>
                <td>${fmtDate(r.date_debut)}</td>
                <td>${fmtDate(r.date_fin)}</td>
                <td>${h(r.technicien_nom || '-')}</td>
                <td><span class="badge badge-info">${h(r.statut)}</span></td>
                <td>${r.statut === 'Terminée' ? '-' : `<button class="btn btn-sm btn-danger js-cancel-res" data-id="${r.id}">Annuler</button>`}</td>
            </tr>
        `).join(''));

        setSectionTable('section-budget', budgets.map(b => `
            <tr>
                <td>${fmtMoney(b.montant)}</td>
                <td>${fmtDate(b.datebudget)}</td>
                <td>${h(b.type_budget || '-')}</td>
                <td>${h(b.responsable_nom || '-')}</td>
            </tr>
        `).join(''));

        setSectionTable('section-salaire', salaires.map(s => `
            <tr>
                <td>${fmtMoney(s.montant)}</td>
                <td>${h(monthNames[Number(s.mois)] || s.mois)}</td>
                <td>${h(s.annee)}</td>
                <td>${h(s.responsable_nom || '-')}</td>
            </tr>
        `).join(''));

        populatePublicationProjects(projects);

        const equipSelect = document.querySelector('#modal-reservation select.form-control');
        if (equipSelect) {
            equipSelect.innerHTML = equipements.map(eq => `<option value="${eq.id}">${h(eq.nom)}</option>`).join('');
        }

        let techSelect = document.getElementById('reservation-tech-select');
        const techUsers = users.filter(u => u.role === 'technicien');
        if (!techSelect) {
            const container = document.createElement('div');
            container.className = 'form-group';
            container.innerHTML = '<label class="form-label">Technicien</label><select id="reservation-tech-select" class="form-control"></select>';
            const modal = document.querySelector('#modal-reservation .modal');
            if (modal) {
                const dateGroup = modal.querySelectorAll('.form-group')[2];
                if (dateGroup) dateGroup.insertAdjacentElement('afterend', container);
            }
            techSelect = document.getElementById('reservation-tech-select');
        }
        if (techSelect) {
            techSelect.innerHTML = techUsers.map(t => `<option value="${t.id}">${h(t.prenom)} ${h(t.nom)}</option>`).join('');
        }

        bindChercheurActions();
    }

    function bindChercheurActions() {
        document.querySelectorAll('.js-del-projet').forEach(btn => {
            btn.onclick = async () => {
                if (!confirm('Supprimer ce projet ?')) return;
                const res = await apiDelete(`projets.php?id=${btn.dataset.id}`);
                if (res.success) {
                    showToast('Projet supprimé', 'success');
                    loadChercheur();
                } else {
                    showToast(res.error || 'Suppression impossible', 'error');
                }
            };
        });

        // Hook publication modal to reset form and populate projects
        const pubModal = document.getElementById('modal-publication');
        if (pubModal && !pubModal.dataset.bound) {
            pubModal.dataset.bound = '1';
            
            const mutationObserver = new MutationObserver(() => {
                if (pubModal.classList.contains('active')) {
                    populatePublicationProjects(currentChercheurProjects);
                }
            });
            
            mutationObserver.observe(pubModal, { attributes: true, attributeFilter: ['class'] });
        }

        document.querySelectorAll('.js-del-pub').forEach(btn => {
            btn.onclick = async () => {
                const res = await apiDelete(`publications.php?id=${btn.dataset.id}`);
                if (res.success) {
                    showToast('Publication supprimée', 'success');
                    loadChercheur();
                } else {
                    showToast(res.error || 'Suppression impossible', 'error');
                }
            };
        });

        document.querySelectorAll('.js-cancel-res').forEach(btn => {
            btn.onclick = async () => {
                const res = await apiPut(`reservations.php?id=${btn.dataset.id}`, { statut: 'Annulée' });
                if (res.success) {
                    showToast('Reservation annulee', 'success');
                    loadChercheur();
                } else {
                    showToast(res.error || 'Action impossible', 'error');
                }
            };
        });

        const pBtn = document.querySelector('#modal-projet .btn-primary');
        if (pBtn && !pBtn.dataset.bound) {
            pBtn.dataset.bound = '1';
            pBtn.removeAttribute('onclick');
            pBtn.onclick = async () => {
                const controls = document.querySelectorAll('#modal-projet .form-control');
                const payload = {
                    nom: controls[0]?.value?.trim(),
                    type: controls[1]?.value,
                    date_debut: controls[2]?.value,
                    date_fin: controls[3]?.value,
                    chercheur_id: user.id,
                };
                const res = await apiPost('projets.php', payload);
                if (res.success) {
                    closeIfExists('modal-projet');
                    showToast('Projet cree', 'success');
                    loadChercheur();
                } else {
                    showToast(res.error || 'Creation impossible', 'error');
                }
            };
        }

        const pubBtn = document.getElementById('publication-submit');
        if (pubBtn && !pubBtn.dataset.bound) {
            pubBtn.dataset.bound = '1';
            pubBtn.removeAttribute('onclick');
            pubBtn.onclick = async () => {
                const titleInput = document.querySelector('#modal-publication input.form-control');
                const typeSelect = document.getElementById('publication-type');
                const dateInput = document.querySelector('#modal-publication input[type="date"]');
                const projectSelect = document.getElementById('publication-projet');
                const projetId = Number(projectSelect?.value || 0);
                const payload = {
                    titre: titleInput?.value?.trim(),
                    type: typeSelect?.value,
                    date_pub: dateInput?.value,
                    projet_id: projetId || Number(currentChercheurProjects[0]?.id || 0),
                    chercheur_id: user.id,
                };
                const res = await apiPost('publications.php', payload);
                if (res.success) {
                    closeIfExists('modal-publication');
                    showToast('Publication ajoutee', 'success');
                    loadChercheur();
                } else {
                    showToast(res.error || 'Ajout impossible', 'error');
                }
            };
        }

        const rBtn = document.querySelector('#modal-reservation .btn-primary');
        if (rBtn && !rBtn.dataset.bound) {
            rBtn.dataset.bound = '1';
            rBtn.removeAttribute('onclick');
            rBtn.onclick = async () => {
                const controls = document.querySelectorAll('#modal-reservation .form-control');
                const techSelect = document.getElementById('reservation-tech-select');
                const payload = {
                    equipement_id: Number(controls[0]?.value || 0),
                    date_debut: controls[1]?.value,
                    date_fin: controls[2]?.value,
                    chercheur_id: user.id,
                    technicien_id: Number(techSelect?.value || 0),
                    statut: 'Confirmée',
                };
                const res = await apiPost('reservations.php', payload);
                if (res.success) {
                    closeIfExists('modal-reservation');
                    showToast('Reservation creee', 'success');
                    loadChercheur();
                } else {
                    showToast(res.error || 'Creation impossible', 'error');
                }
            };
        }

        const enrollBtn = document.getElementById('enroll-submit');
        if (enrollBtn && !enrollBtn.dataset.bound) {
            enrollBtn.dataset.bound = '1';
            enrollBtn.onclick = async () => {
                const projSelect = document.getElementById('enroll-projet-select');
                const projectId = Number(projSelect?.value || 0);

                if (!projectId) {
                    showToast('Choisir un projet', 'error');
                    return;
                }

                const res = await apiPost('projets.php?action=enroll', {
                    projet_id: projectId,
                    chercheur_id: user.id,
                });

                if (res.success) {
                    closeIfExists('modal-enroll-projet');
                    showToast('Inscription réussie', 'success');
                    loadChercheur();
                } else {
                    showToast(res.error || 'Inscription impossible', 'error');
                }
            };
        }

        const enrollModal = document.getElementById('modal-enroll-projet');
        if (enrollModal && !enrollModal.dataset.bound) {
            enrollModal.dataset.bound = '1';
            const refreshEnrollProjects = async () => {
                const enrollSelect = document.getElementById('enroll-projet-select');
                if (!enrollSelect) return;

                enrollSelect.innerHTML = '<option value="">Chargement des projets...</option>';
                enrollSelect.disabled = true;

                const [allProjects, mine] = await Promise.all([
                    apiGet('projets.php').catch(() => []),
                    apiGet(`projets.php?chercheur_id=${user.id}`).catch(() => []),
                ]);
                const mineIds = mine.map(p => p.id);
                const available = allProjects.filter(p => !mineIds.includes(p.id));

                if (!available.length) {
                    enrollSelect.innerHTML = '<option value="">Aucun projet disponible</option>';
                    enrollSelect.disabled = true;
                    return;
                }

                enrollSelect.innerHTML = available
                    .map(p => `<option value="${p.id}">${h(p.nom)} - ${h(p.type || '-')}</option>`)
                    .join('');
                enrollSelect.disabled = false;
            };

            const observer = new MutationObserver(() => {
                if (enrollModal.classList.contains('active')) {
                    refreshEnrollProjects();
                }
            });
            observer.observe(enrollModal, { attributes: true, attributeFilter: ['class'] });
        }
    }

    async function loadTechnicien() {
        const [interventions, equipements, reservations, salaires] = await Promise.all([
            apiGet(`interventions.php?technicien_id=${user.id}`).catch(() => []),
            apiGet('equipements.php').catch(() => []),
            apiGet(`reservations.php?technicien_id=${user.id}`).catch(() => []),
            apiGet(`salaires.php?employe_id=${user.id}`).catch(() => []),
        ]);

        // Populate recent interventions dashboard card
        const techInterventionsTable = document.querySelector('#tech-interventions-table tbody');
        if (techInterventionsTable) {
            techInterventionsTable.innerHTML = interventions.slice(0, 3).map(i => `
                <tr>
                    <td>${h(i.equipement_nom)}</td>
                    <td>${fmtDate(i.date_int)}</td>
                    <td>${h(i.description || '-')}</td>
                </tr>
            `).join('');
        }

        // Populate equipment status dashboard card
        const techEquipmentTable = document.querySelector('#tech-equipment-table tbody');
        if (techEquipmentTable) {
            techEquipmentTable.innerHTML = equipements.slice(0, 3).map(eq => `
                <tr>
                    <td>${h(eq.nom)}</td>
                    <td><span class="badge badge-info">${h(eq.etat)}</span></td>
                </tr>
            `).join('');
        }

        setSectionTable('section-interventions', interventions.map(i => `
            <tr>
                <td>${h(i.equipement_nom)}</td>
                <td>${fmtDate(i.date_int)}</td>
                <td>${h(i.description || '-')}</td>
                <td><button class="btn btn-sm btn-danger js-del-int" data-id="${i.id}">Supprimer</button></td>
            </tr>
        `).join(''));

        setSectionTable('section-equipements', equipements.map(eq => `
            <tr>
                <td>${h(eq.nom)}</td>
                <td><span class="badge badge-info">${h(eq.etat)}</span></td>
                <td>${fmtDate(eq.date_acquisition)}</td>
                <td>${fmtMoney(eq.cout)}</td>
                <td><button class="btn btn-sm btn-primary js-intervenir" data-eqid="${eq.id}">Intervenir</button></td>
            </tr>
        `).join(''));

        setSectionTable('section-reservations', reservations.map(r => `
            <tr>
                <td>${h(r.chercheur_nom || '-')}</td>
                <td>${h(r.equipement_nom)}</td>
                <td>${fmtDate(r.date_debut)}</td>
                <td>${fmtDate(r.date_fin)}</td>
                <td><span class="badge badge-info">${h(r.statut)}</span></td>
            </tr>
        `).join(''));

        setSectionTable('section-salaire', salaires.map(s => `
            <tr>
                <td>${fmtMoney(s.montant)}</td>
                <td>${h(monthNames[Number(s.mois)] || s.mois)}</td>
                <td>${h(s.annee)}</td>
                <td>${h(s.responsable_nom || '-')}</td>
            </tr>
        `).join(''));

        const equipSelect = document.querySelector('#modal-intervention select.form-control');
        if (equipSelect) {
            equipSelect.innerHTML = equipements.map(eq => `<option value="${eq.id}">${h(eq.nom)}</option>`).join('');
        }

        bindTechnicienActions();
    }

    function startTechnicienAutoRefresh() {
        if (technicienRefreshTimer) return;
        technicienRefreshTimer = setInterval(() => {
            loadTechnicien().catch(() => {});
        }, 15000);
    }

    function bindTechnicienActions() {
        document.querySelectorAll('.js-intervenir').forEach(btn => {
            btn.onclick = () => {
                const select = document.querySelector('#modal-intervention select.form-control');
                if (select) select.value = btn.dataset.eqid;
                if (typeof openModal === 'function') openModal('modal-intervention');
            };
        });

        document.querySelectorAll('.js-del-int').forEach(btn => {
            btn.onclick = async () => {
                const res = await apiDelete(`interventions.php?id=${btn.dataset.id}`);
                if (res.success) {
                    showToast('Intervention supprimée', 'success');
                    loadTechnicien();
                } else {
                    showToast(res.error || 'Suppression impossible', 'error');
                }
            };
        });

        const iBtn = document.querySelector('#modal-intervention .btn-primary');
        if (iBtn && !iBtn.dataset.bound) {
            iBtn.dataset.bound = '1';
            iBtn.removeAttribute('onclick');
            iBtn.onclick = async () => {
                const controls = document.querySelectorAll('#modal-intervention .form-control');
                const payload = {
                    equipement_id: Number(controls[0]?.value || 0),
                    date_inter: controls[1]?.value,
                    description: controls[2]?.value?.trim(),
                    technicien_id: user.id,
                };
                const res = await apiPost('interventions.php', payload);
                if (res.success) {
                    closeIfExists('modal-intervention');
                    showToast('Intervention enregistrée', 'success');
                    loadTechnicien();
                } else {
                    showToast(res.error || 'Enregistrement impossible', 'error');
                }
            };
        }
    }

    async function loadResponsableFin() {
        const [budgets, salaires, projets, users] = await Promise.all([
            apiGet(`budgets.php?idresp=${user.id}`).catch(() => []),
            apiGet('salaires.php').catch(() => []),
            apiGet('projets.php').catch(() => []),
            apiGet('utilisateurs.php').catch(() => []),
        ]);

        // Populate recent budgets dashboard card
        const respBudgetsTable = document.querySelector('#resp-budgets-table tbody');
        if (respBudgetsTable) {
            respBudgetsTable.innerHTML = budgets.slice(0, 3).map(b => `
                <tr>
                    <td>${fmtMoney(b.montant)}</td>
                    <td>${h(b.type_budget || '-')}</td>
                    <td>${h(b.projet_nom || '-')}</td>
                </tr>
            `).join('');
        }

        // Populate recent salaries dashboard card
        const respSalariesTable = document.querySelector('#resp-salaries-table tbody');
        if (respSalariesTable) {
            respSalariesTable.innerHTML = salaires.slice(0, 3).map(s => `
                <tr>
                    <td>${h(s.employe_nom || '-')}</td>
                    <td>${fmtMoney(s.montant)}</td>
                    <td>${h(monthNames[Number(s.mois)] || s.mois)} ${h(s.annee)}</td>
                </tr>
            `).join('');
        }

        setSectionTable('section-budgets', budgets.map(b => `
            <tr>
                <td>${fmtMoney(b.montant)}</td>
                <td>${fmtDate(b.datebudget)}</td>
                <td>${h(b.type_budget || '-')}</td>
                <td>${h(b.projet_nom || '-')}</td>
                <td>-</td>
            </tr>
        `).join(''));

        setSectionTable('section-salaires', salaires.map(s => `
            <tr>
                <td>${h(s.employe_nom || '-')}</td>
                <td><span class="badge badge-info">${h(s.employe_role || '-')}</span></td>
                <td>${fmtMoney(s.montant)}</td>
                <td>${h(monthNames[Number(s.mois)] || s.mois)}</td>
                <td>${h(s.annee)}</td>
                <td>-</td>
            </tr>
        `).join(''));

        const budgetSelect = document.getElementById('budget-projet');
        if (budgetSelect) {
            budgetSelect.innerHTML = '<option value="">-- Sélectionner un projet --</option>' + projets.map(p => `<option value="${p.id}">${h(p.nom)}</option>`).join('');
        }

        const salarySelect = document.querySelector('#modal-salaire select.form-control');
        const salaryUsers = users.filter(u => u.role !== 'responsablefin');
        if (salarySelect) {
            salarySelect.innerHTML = salaryUsers.map(u => `<option value="${u.id}" data-role="${h(u.role)}">${h(u.prenom)} ${h(u.nom)} (${h(u.role)})</option>`).join('');
        }

        bindResponsableFinActions();
    }

    function monthNameToNumber(name) {
        const n = monthNames.findIndex(m => m.toLowerCase() === String(name || '').toLowerCase());
        return n > 0 ? n : 1;
    }

    function bindResponsableFinActions() {
        const bBtn = document.querySelector('#modal-budget .btn-primary');
        if (bBtn && !bBtn.dataset.bound) {
            bBtn.dataset.bound = '1';
            bBtn.removeAttribute('onclick');
            bBtn.onclick = async () => {
                const payload = {
                    montant: Number(document.getElementById('budget-montant')?.value || 0),
                    datebudget: document.getElementById('budget-date')?.value,
                    type_budget: document.getElementById('budget-type')?.value,
                    projet_id: Number(document.getElementById('budget-projet')?.value || 0),
                    idresp: user.id,
                };
                const res = await apiPost('budgets.php', payload);
                if (res.success) {
                    closeIfExists('modal-budget');
                    showToast('Budget créé', 'success');
                    loadResponsableFin();
                } else {
                    showToast(res.error || 'Creation impossible', 'error');
                }
            };
        }

        const sBtn = document.querySelector('#modal-salaire .btn-primary');
        if (sBtn && !sBtn.dataset.bound) {
            sBtn.dataset.bound = '1';
            sBtn.removeAttribute('onclick');
            sBtn.onclick = async () => {
                const controls = document.querySelectorAll('#modal-salaire .form-control');
                const opt = controls[0]?.selectedOptions?.[0];
                const payload = {
                    employe_id: Number(opt?.value || 0),
                    role: opt?.dataset?.role || '',
                    montant: Number(controls[1]?.value || 0),
                    mois: monthNameToNumber(controls[2]?.value),
                    annee: Number(controls[3]?.value || new Date().getFullYear()),
                    responsable_id: user.id,
                };
                const res = await apiPost('salaires.php', payload);
                if (res.success) {
                    closeIfExists('modal-salaire');
                    showToast('Salaire enregistré', 'success');
                    loadResponsableFin();
                } else {
                    showToast(res.error || 'Enregistrement impossible', 'error');
                }
            };
        }
    }

    async function init() {
        if (page.includes('administrateur')) {
            await loadAdmin();
            return;
        }
        if (page.includes('chercheur')) {
            await loadChercheur();
            return;
        }
        if (page.includes('technicien')) {
            await loadTechnicien();
            startTechnicienAutoRefresh();
            return;
        }
        if (page.includes('responsablefin')) {
            await loadResponsableFin();
            return;
        }

        // Fallback to session role in case URL path differs from expected file names.
        if (userRole === 'administrateur') {
            await loadAdmin();
        } else if (userRole === 'chercheur') {
            await loadChercheur();
        } else if (userRole === 'technicien') {
            await loadTechnicien();
            startTechnicienAutoRefresh();
        } else if (userRole === 'responsablefin') {
            await loadResponsableFin();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

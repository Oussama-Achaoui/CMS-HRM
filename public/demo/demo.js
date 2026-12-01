(() => {
    'use strict';

    const storageKey = 'codeup-team-demo-v1';
    const currentEmployeeId = 'nora';
    const annualAllowance = 20;
    const dayLength = 86400000;
    const formatter = new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' });
    const view = document.querySelector('#demo-view');
    const main = document.querySelector('#demo-main');
    const status = document.querySelector('#demo-status');
    const modal = document.querySelector('#demo-dialog');
    const modalContent = document.querySelector('#demo-dialog-content');
    const sidebar = document.querySelector('#workspace-navigation');
    const menuButton = document.querySelector('.workspace-menu-button');
    const statusNames = { pending: 'En attente', approved: 'Approuvée', rejected: 'Refusée', cancelled: 'Annulée', published: 'Publié', draft: 'Brouillon' };
    const pages = {
        equipe: ['Mon espace', overview],
        conges: ['Mes congés', myLeave],
        documents: ['Mes documents', () => documents(false)],
        rh: ['Répertoire', directory],
        demandes: ['Demandes d’équipe', teamLeave],
        dossiers: ['Dossiers du personnel', () => documents(true)],
        publication: ['Pages et articles', editorial],
        site: ['Site de démo', publicPreview],
    };
    const leaveTypes = ['Congé annuel', 'Congé exceptionnel', 'Autre'];
    let directorySearch = '';
    let leaveFilter = 'all';
    let submitModal = null;
    let activePage = 'equipe';
    let state = loadState();

    function isoDate(offset = 0) {
        const date = new Date();
        date.setDate(date.getDate() + offset);
        const parts = [date.getFullYear(), date.getMonth() + 1, date.getDate()];
        return parts.map((part, index) => index === 0 ? String(part) : String(part).padStart(2, '0')).join('-');
    }

    function createSeed() {
        return {
            employees: [
                { id: 'nora', name: 'Nora Amrani', role: 'Cheffe de projet', team: 'Opérations', email: 'nora@example.test' },
                { id: 'salma', name: 'Salma Bennani', role: 'Designer produit', team: 'Produit', email: 'salma@example.test' },
                { id: 'yassine', name: 'Yassine Chafik', role: 'Développeur', team: 'Technique', email: 'yassine@example.test' },
                { id: 'ines', name: 'Inès Daoudi', role: 'Responsable RH', team: 'Ressources humaines', email: 'ines@example.test' },
            ],
            leave: [
                { id: 'l1', employee: 'nora', type: 'Congé annuel', start: isoDate(24), end: isoDate(26), status: 'pending', note: '' },
                { id: 'l2', employee: 'nora', type: 'Congé annuel', start: isoDate(-12), end: isoDate(-8), status: 'approved', note: '' },
                { id: 'l3', employee: 'salma', type: 'Congé exceptionnel', start: isoDate(15), end: isoDate(16), status: 'pending', note: '' },
                { id: 'l4', employee: 'yassine', type: 'Congé annuel', start: isoDate(38), end: isoDate(40), status: 'approved', note: '' },
            ],
            documents: [
                { id: 'd1', employee: 'nora', title: 'Attestation de travail', type: 'Attestation', date: isoDate(-18) },
                { id: 'd2', employee: 'nora', title: 'Livret d’accueil', type: 'Guide RH', date: isoDate(-34) },
                { id: 'd3', employee: 'salma', title: 'Bienvenue dans l’équipe Produit', type: 'Guide RH', date: isoDate(-11) },
            ],
            entries: [
                { id: 'p1', title: 'Bienvenue chez CodeUp', kind: 'Page', body: 'Découvrez comment nous organisons les projets, partageons les informations et accompagnons les équipes au quotidien.', status: 'published' },
                { id: 'p2', title: 'Trois bonnes pratiques pour une équipe distribuée', kind: 'Article', body: 'Documentez les décisions, rendez les responsabilités visibles et prenez le temps de faire un point régulier.', status: 'published' },
                { id: 'p3', title: 'Préparer votre arrivée dans l’équipe', kind: 'Article', body: 'Ce brouillon présente les étapes à suivre pendant la première semaine.', status: 'draft' },
            ],
        };
    }

    function flagStorageUnavailable() {
        document.querySelector('#demo-storage').textContent = 'Données fictives. Les modifications restent disponibles pendant cette visite.';
    }

    function loadState() {
        try {
            const saved = JSON.parse(localStorage.getItem(storageKey));
            if (saved && ['employees', 'leave', 'documents', 'entries'].every((key) => Array.isArray(saved[key]))
                && saved.employees.some((employee) => employee.id === currentEmployeeId)) {
                return saved;
            }
        } catch {
            flagStorageUnavailable();
        }
        return createSeed();
    }

    function saveState() {
        try {
            localStorage.setItem(storageKey, JSON.stringify(state));
        } catch {
            flagStorageUnavailable();
        }
    }

    const escape = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[character]);
    const icon = (name) => `<i class="ph ph-${name}" aria-hidden="true"></i>`;
    const newId = () => globalThis.crypto?.randomUUID?.() ?? String(Date.now() + Math.random());
    const employeeName = (id) => state.employees.find((employee) => employee.id === id)?.name ?? 'Employé';
    const date = (value) => formatter.format(new Date(value + 'T12:00:00'));
    const duration = ({ start, end }) => Math.round((Date.parse(end) - Date.parse(start)) / dayLength) + 1;
    const range = ({ start, end }) => start === end ? date(start) : `${date(start)} — ${date(end)}`;
    const initials = (name) => name.split(/\s+/).slice(0, 2).map((part) => part[0]).join('').toUpperCase();
    const ownLeave = () => state.leave.filter((item) => item.employee === currentEmployeeId);
    const ownDocuments = () => state.documents.filter((item) => item.employee === currentEmployeeId);
    const badge = (value) => `<span class="workspace-status" data-status="${escape(value)}">${escape(statusNames[value] ?? value)}</span>`;
    const empty = (message) => `<p class="demo-empty">${escape(message)}</p>`;

    function action(name, text, id = '', primary = false, glyph = '') {
        return `<button class="${primary ? 'workspace-button' : 'workspace-secondary'}" type="button" data-action="${name}" data-id="${escape(id)}">${glyph ? icon(glyph) : ''}${escape(text)}</button>`;
    }

    function pageHeading(title, description, control = '') {
        return `<header class="demo-header"><div><h1>${title}</h1><p>${description}</p></div>${control}</header>`;
    }

    function panel(title, body, link = '') {
        return `<section class="workspace-panel"><header class="demo-panel-title"><h2>${title}</h2>${link}</header>${body}</section>`;
    }

    function highlights(items) {
        return `<div class="demo-summary">${items.map(([glyph, number, label]) =>
            `<div><span class="workspace-icon">${icon(glyph)}</span><span><strong>${number}</strong><small>${label}</small></span></div>`).join('')}</div>`;
    }

    function overview() {
        const items = ownLeave();
        const name = employeeName(currentEmployeeId).split(/\s+/)[0];
        const year = isoDate().slice(0, 4);
        const yearStart = year + '-01-01';
        const yearEnd = year + '-12-31';
        const used = items.filter((item) => item.status === 'approved' && item.type === leaveTypes[0])
            .reduce((days, item) => days + Math.max(0, duration({
                start: item.start > yearStart ? item.start : yearStart,
                end: item.end < yearEnd ? item.end : yearEnd,
            })), 0);
        const remaining = Math.max(annualAllowance - used, 0);
        const quick = [['documents', 'folder-open', 'Mes documents'], ['rh', 'users', 'Voir le répertoire'], ['publication', 'article', 'Gérer le contenu']];
        return `<header class="workspace-hero">
            <div class="workspace-hero-copy"><span class="workspace-kicker">${icon('user-circle')} Mon espace</span>
                <h1>Bonjour, ${escape(name)}</h1><p>Suivez vos demandes de congé et retrouvez les documents partagés par votre équipe.</p>
                ${action('new-leave', 'Demander un congé', '', true, 'plus')}
            </div>
            <div class="demo-quota"><small>Solde de congés annuel</small><strong>${remaining} jours</strong>
                <progress aria-label="Jours disponibles sur ${annualAllowance}" max="${annualAllowance}" value="${remaining}"></progress>
                <p>${used} jours pris sur ${annualAllowance} dans cet exemple.</p>
            </div>
        </header>
        ${highlights([['calendar-blank', items.filter((item) => item.status === 'pending').length, 'Demande(s) en attente'], ['folder-open', ownDocuments().length, 'Documents partagés'], ['users', state.employees.length, 'Membres de l’équipe']])}
        <div class="workspace-panels">
            ${panel('Mes dernières demandes', leaveRows(items.slice(0, 3), 'summary'), '<a class="workspace-text-link" href="#conges">Tout afficher</a>')}
            ${panel('Accès rapides', `<ul class="workspace-actions">${quick.map(([path, glyph, label]) => `<li><a href="#${path}"><span class="workspace-icon">${icon(glyph)}</span><span>${label}</span>${icon('arrow-right')}</a></li>`).join('')}</ul>`)}
        </div>`;
    }

    function leaveRows(items, mode) {
        if (!items.length) return empty('Aucune demande à afficher.');
        return `<ul class="demo-list">${items.map((item) => {
            let controls = '';
            if (item.status === 'pending' && mode === 'team') {
                controls = action('approve-leave', 'Approuver', item.id) + action('reject-leave', 'Refuser', item.id);
            } else if (item.status === 'pending' && mode === 'mine') {
                controls = action('cancel-leave', 'Annuler la demande', item.id);
            }
            return `<li><div><strong>${escape(mode === 'team' ? employeeName(item.employee) : item.type)}</strong>
              <small>${mode === 'team' ? escape(item.type) + ' · ' : ''}${range(item)} · ${duration(item)} j</small>
              ${item.note && mode !== 'summary' ? `<small>${escape(item.note)}</small>` : ''}
              </div>${badge(item.status)}
              ${controls ? `<div class="workspace-form-actions">${controls}</div>` : ''}
            </li>`;
        }).join('')}</ul>`;
    }

    function myLeave() {
        return pageHeading('Mes congés', 'Consultez vos demandes et leur statut.', action('new-leave', 'Demander un congé', '', true, 'plus'))
            + panel('Historique des demandes', leaveRows(ownLeave(), 'mine'));
    }

    function teamLeave() {
        const items = leaveFilter === 'all' ? state.leave : state.leave.filter((item) => item.status === leaveFilter);
        const filters = [['all', 'Toutes les demandes'], ...Object.entries(statusNames).slice(0, 4)];
        return pageHeading('Demandes d’équipe', 'Traitez les demandes reçues et retrouvez les décisions.')
            + panel('Demandes reçues', `<div class="demo-filter"><div class="workspace-field"><label for="leave-filter">Statut</label>
                <select class="workspace-input" id="leave-filter">${filters.map(([key, label]) =>
                    `<option value="${key}"${leaveFilter === key ? ' selected' : ''}>${label}</option>`).join('')}</select></div></div>${leaveRows(items, 'team')}`);
    }

    function directory() {
        const keywords = directorySearch.trim().toLocaleLowerCase('fr');
        const employees = state.employees.filter(({ name, role, team, email }) => [name, role, team, email].join(' ').toLocaleLowerCase('fr').includes(keywords));
        const rows = employees.map((employee) => `<tr>
            <th scope="row"><span class="workspace-initials" aria-hidden="true">${escape(initials(employee.name))}</span>${escape(employee.name)}</th>
            <td>${escape(employee.role)}</td><td>${escape(employee.team)}</td><td>${escape(employee.email)}</td>
            <td>${action('edit-employee', 'Modifier', employee.id)}</td></tr>`).join('');
        return pageHeading('Répertoire de l’équipe', 'Consultez et mettez à jour les fiches des collaborateurs.', action('new-employee', 'Ajouter un employé', '', true, 'plus'))
            + panel('Employés', `<form class="demo-filter" id="demo-search"><div class="workspace-field"><label for="employee-search">Rechercher un employé</label>
                <input class="workspace-input" id="employee-search" type="search" name="query" value="${escape(directorySearch)}" maxlength="100"></div>
                <button class="workspace-secondary" type="submit">${icon('magnifying-glass')} Rechercher</button></form>
                ${rows ? `<div class="demo-table-wrap" tabindex="0" aria-label="Liste des employés"><table class="demo-table"><thead><tr>
                    <th scope="col">Nom</th><th scope="col">Poste</th><th scope="col">Service</th><th scope="col">Adresse e-mail</th><th scope="col">Actions</th>
                </tr></thead><tbody>${rows}</tbody></table></div>` : empty('Aucun employé ne correspond à la recherche.')}`);
    }

    function documents(team) {
        const items = team ? state.documents : ownDocuments();
        return pageHeading(team ? 'Dossiers du personnel' : 'Mes documents',
            team ? 'Générez et partagez des documents d’exemple avec les collaborateurs.' : 'Téléchargez vos documents d’exemple au format PDF.',
            team ? action('new-document', 'Ajouter un document', '', true, 'plus') : '')
            + panel(team ? 'Documents de l’équipe' : 'Documents partagés', items.length ? `<ul class="demo-list">${items.map((item) => `<li>
                <div><strong>${escape(item.title)}</strong><small>${escape(item.type)} · ${team ? escape(employeeName(item.employee)) + ' · ' : ''}${date(item.date)}</small></div>
                ${action('download', 'Télécharger', item.id, false, 'download-simple')}
            </li>`).join('')}</ul>` : empty('Aucun document partagé.'));
    }

    function editorial() {
        return pageHeading('Pages et articles', 'Préparez un brouillon, prévisualisez-le, puis publiez-le sur le site de démo.', action('new-entry', 'Nouveau contenu', '', true, 'plus'))
            + panel('Contenus', state.entries.length ? `<ul class="demo-list">${state.entries.map((item) => `<li>
                <div><strong>${escape(item.title)}</strong><small>${escape(item.kind)}</small></div>${badge(item.status)}
                <div class="workspace-form-actions">${action('preview-entry', 'Prévisualiser', item.id)}${action('edit-entry', 'Modifier', item.id)}
                    ${action('toggle-entry', item.status === 'published' ? 'Repasser en brouillon' : 'Publier', item.id)}</div>
            </li>`).join('')}</ul>` : empty('Aucun contenu créé.'));
    }

    function publicPreview() {
        const entries = state.entries.filter((item) => item.status === 'published');
        return pageHeading('Site de démo', 'Aperçu des contenus publiés dans ce navigateur.', '<a class="workspace-secondary" href="#publication">Gérer les contenus</a>')
            + panel('Publications', entries.length ? `<div class="demo-site-preview">${entries.map((item) => `<article>
                <small>${escape(item.kind)}</small><h3>${escape(item.title)}</h3><p>${escape(item.body)}</p>
            </article>`).join('')}</div>` : empty('Aucun contenu publié.'));
    }

    function field(name, label, type, value = '', options = []) {
        const common = `class="workspace-input" id="field-${name}" name="${name}" required`;
        const input = type === 'select' ? `<select ${common}>${options.map(([key, text]) =>
            `<option value="${escape(key)}"${key === value ? ' selected' : ''}>${escape(text)}</option>`).join('')}</select>`
            : type === 'textarea' ? `<textarea ${common} maxlength="1200" rows="5">${escape(value)}</textarea>`
                : `<input ${common} type="${type}" value="${escape(value)}" maxlength="120">`;
        return `<div class="workspace-field"><label for="field-${name}">${label}</label>${input}</div>`;
    }

    function openForm(title, fields, buttonText, submit, description = '') {
        submitModal = submit;
        modalContent.innerHTML = `<h2 id="demo-dialog-title">${title}</h2>
            ${description ? `<p class="demo-dialog-description">${description}</p>` : ''}
            <form class="workspace-form"><p class="workspace-error" role="alert" hidden></p>${fields}
                <div class="workspace-form-actions"><button class="workspace-button" type="submit">${buttonText}</button>${action('close-dialog', 'Fermer')}</div>
            </form>`;
        modal.showModal();
    }

    function addLeave() {
        openForm('Nouvelle demande de congé',
            field('type', 'Type de congé', 'select', leaveTypes[0], leaveTypes.map((type) => [type, type]))
            + `<div class="workspace-form-grid">${field('start', 'Date de début', 'date', isoDate(1))}${field('end', 'Date de fin', 'date', isoDate(1))}</div>`,
            'Envoyer la demande', (data) => {
                if (data.end < data.start) return 'La date de fin doit être égale ou postérieure à la date de début.';
                state.leave.unshift({ ...data, id: newId(), employee: currentEmployeeId, status: 'pending', note: '' });
                complete('La demande a été envoyée.');
            });
    }

    function decideLeave(id, decision) {
        const item = state.leave.find((leave) => leave.id === id);
        if (!item || item.status !== 'pending') return;
        if (decision === 'rejected') {
            openForm('Refuser la demande', field('note', 'Motif du refus', 'textarea'), 'Enregistrer le refus', ({ note }) => {
                item.note = note;
                item.status = 'rejected';
                complete('Le refus a été enregistré.');
            });
        } else {
            item.status = decision;
            complete(decision === 'approved' ? 'La demande a été approuvée.' : 'La demande a été annulée.');
        }
    }

    function editEmployee(id) {
        const item = state.employees.find((employee) => employee.id === id);
        openForm(item ? 'Modifier la fiche' : 'Ajouter un employé',
            field('name', 'Nom complet', 'text', item?.name) + field('role', 'Poste', 'text', item?.role)
            + field('team', 'Service', 'text', item?.team) + field('email', 'Adresse e-mail', 'email', item?.email),
            'Enregistrer la fiche', (data) => {
                if (state.employees.some((employee) => employee.id !== id && employee.email.toLowerCase() === data.email.toLowerCase())) {
                    return 'Cette adresse e-mail est déjà utilisée.';
                }
                if (item) Object.assign(item, data);
                else state.employees.push({ id: newId(), ...data });
                complete('La fiche a été enregistrée.');
            });
    }

    function addDocument() {
        openForm('Ajouter un document d’exemple', field('title', 'Titre du document', 'text')
            + field('type', 'Type de document', 'select', 'Attestation', [['Attestation', 'Attestation'], ['Guide RH', 'Guide RH'], ['Note interne', 'Note interne']])
            + field('employee', 'Collaborateur', 'select', currentEmployeeId, state.employees.map((item) => [item.id, item.name])),
            'Partager le document', (data) => {
                state.documents.unshift({ id: newId(), date: isoDate(), ...data });
                complete('Le document d’exemple a été partagé.');
            });
    }

    function downloadDocument(id) {
        const item = state.documents.find((document) => document.id === id);
        if (!item) return;
        const ascii = (text) => text.normalize('NFKD').replace(/[^\x20-\x7e]/g, '').replace(/[\\()]/g, '\\$&');
        const lines = ['CODEUP - DOCUMENT DE DEMONSTRATION', item.title, 'Collaborateur fictif : ' + employeeName(item.employee),
            'Type : ' + item.type, 'Date : ' + item.date, 'Ce document contient uniquement des donnees fictives.'];
        const stream = 'BT /F1 13 Tf 52 770 Td 24 TL ' + lines.map((line, index) => (index ? 'T* ' : '') + '(' + ascii(line) + ') Tj').join('\n') + ' ET';
        const objects = ['<< /Type /Catalog /Pages 2 0 R >>', '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length ' + stream.length + ' >>\nstream\n' + stream + '\nendstream', '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>'];
        let pdf = '%PDF-1.4\n';
        const offsets = objects.map((object, index) => {
            const position = pdf.length;
            pdf += (index + 1) + ' 0 obj\n' + object + '\nendobj\n';
            return position;
        });
        const index = pdf.length;
        pdf += 'xref\n0 6\n0000000000 65535 f \n' + offsets.map((offset) => String(offset).padStart(10, '0') + ' 00000 n \n').join('')
            + 'trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n' + index + '\n%%EOF\n';
        const url = URL.createObjectURL(new Blob([pdf], { type: 'application/pdf' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = item.title.normalize('NFKD').replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-|-$/g, '') + '-codeup-demo.pdf';
        link.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    function editEntry(id) {
        const item = state.entries.find((entry) => entry.id === id);
        openForm(item ? 'Modifier le contenu' : 'Nouveau contenu',
            field('title', 'Titre', 'text', item?.title) + field('kind', 'Type de contenu', 'select', item?.kind ?? 'Article', [['Article', 'Article'], ['Page', 'Page']])
            + field('body', 'Contenu', 'textarea', item?.body),
            'Enregistrer', (data) => {
                if (item) Object.assign(item, data);
                else state.entries.unshift({ ...data, id: newId(), status: 'draft' });
                complete(item ? 'Le contenu a été mis à jour.' : 'Le brouillon a été enregistré.');
            });
    }

    function previewEntry(id) {
        const item = state.entries.find((entry) => entry.id === id);
        if (!item) return;
        modalContent.innerHTML = `<h2 id="demo-dialog-title">${escape(item.title)}</h2><p>${badge(item.status)}</p>
            <p class="demo-entry-body">${escape(item.body)}</p>${action('close-dialog', 'Fermer')}`;
        modal.showModal();
    }

    function toggleEntry(id) {
        const item = state.entries.find((entry) => entry.id === id);
        if (!item) return;
        item.status = item.status === 'published' ? 'draft' : 'published';
        complete(item.status === 'published' ? 'Le contenu a été publié sur le site de démo.' : 'Le contenu a été remis en brouillon.');
    }

    function complete(message) {
        saveState();
        if (modal.open) modal.close();
        render();
        status.textContent = message;
        status.hidden = false;
        status.tabIndex = -1;
        status.focus();
    }

    function render() {
        const [label, content] = pages[activePage];
        view.innerHTML = content();
        document.querySelector('#demo-location').textContent = label;
        sidebar.querySelectorAll('.workspace-nav a').forEach((link) => {
            if (link.hash === '#' + activePage) link.setAttribute('aria-current', 'page');
            else link.removeAttribute('aria-current');
        });
        document.title = label + ' · Démo CodeUp';
    }

    function navigate(focus = false) {
        const key = location.hash.slice(1);
        if (key === 'demo-main') return;
        activePage = Object.hasOwn(pages, key) ? key : 'equipe';
        if (menuButton.getAttribute('aria-expanded') === 'true') menuButton.click();
        if (modal.open) modal.close();
        status.hidden = true;
        render();
        if (focus) main.focus();
    }

    document.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) {
            const link = event.target.closest('#workspace-navigation a[href^="#"]');
            if (link && link.hash === location.hash && menuButton.getAttribute('aria-expanded') === 'true') menuButton.click();
            return;
        }
        const { action: name, id } = button.dataset;
        const actions = {
            'new-leave': addLeave,
            'approve-leave': () => decideLeave(id, 'approved'),
            'reject-leave': () => decideLeave(id, 'rejected'),
            'cancel-leave': () => decideLeave(id, 'cancelled'),
            'new-employee': () => editEmployee(),
            'edit-employee': () => editEmployee(id),
            'new-document': addDocument,
            download: () => downloadDocument(id),
            'new-entry': () => editEntry(),
            'edit-entry': () => editEntry(id),
            'preview-entry': () => previewEntry(id),
            'toggle-entry': () => toggleEntry(id),
            'close-dialog': () => modal.close(),
            reset: () => openForm('Réinitialiser la démo', '', 'Réinitialiser', () => {
                state = createSeed();
                directorySearch = '';
                leaveFilter = 'all';
                complete('Les données d’exemple ont été restaurées.');
            }, 'Les modifications enregistrées dans ce navigateur seront effacées.'),
        };
        actions[name]?.();
    });

    modal.addEventListener('submit', (event) => {
        event.preventDefault();
        const data = Object.fromEntries([...new FormData(event.target)].map(([key, value]) => [key, value.trim()]));
        const error = Object.values(data).some((value) => value === '') ? 'Complétez tous les champs.' : submitModal(data);
        if (error) {
            const alert = modal.querySelector('[role="alert"]');
            alert.textContent = error;
            alert.hidden = false;
        }
    });

    view.addEventListener('submit', (event) => {
        if (event.target.id !== 'demo-search') return;
        event.preventDefault();
        directorySearch = new FormData(event.target).get('query');
        render();
        document.querySelector('#employee-search').focus();
    });

    view.addEventListener('change', (event) => {
        if (event.target.id !== 'leave-filter') return;
        leaveFilter = event.target.value;
        render();
        document.querySelector('#leave-filter').focus();
    });

    window.addEventListener('hashchange', () => navigate(true));
    navigate();
})();

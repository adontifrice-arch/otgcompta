import { createHmac, randomBytes, timingSafeEqual } from 'node:crypto';
import bcrypt from 'bcryptjs';
import { lire } from './base.js';
import { recevoirChargement } from './chargement.js';
import { pageConnexion, pageInterieure, pageTexte, echap, dt, dateFr, table } from './pages.js';
import * as ecrans from './ecrans.js';

const MENU = [
    ['Pilotage', [
        ['/', 'Tableau de bord', null],
        ['/clients', 'Clients', 'clients'],
        ['/echanges', 'Échanges clients', 'echanges'],
        ['/echeances', 'Échéances', 'echeances'],
    ]],
    ['Cabinet', [
        ['/facturation', 'Facturation', 'facturation'],
        ['/frais', 'Notes de frais', 'frais'],
        ['/interne', 'Interne', 'interne'],
    ]],
    ['Dossiers clients', [
        ['/comptabilite', 'Comptabilité', 'compta'],
        ['/immobilisations', 'Immobilisations', 'immobilisations'],
        ['/paie', 'Paie', 'paie'],
        ['/liasse', 'Liasse fiscale', 'liasse'],
        ['/rne', 'RNE', 'rne'],
        ['/declarations', 'Déclarations', 'declarations'],
        ['/audit', 'Audit & CAC', 'audit'],
        ['/ged', 'GED', 'ged'],
    ]],
];

const ESSAIS = new Map();

function secret() {
    if (!process.env.SESSION_SECRET) process.env.SESSION_SECRET = randomBytes(32).toString('hex');
    return process.env.SESSION_SECRET;
}

function signer(session) {
    const corps = Buffer.from(JSON.stringify(session)).toString('base64url');
    const signature = createHmac('sha256', secret()).update(corps).digest('base64url');
    return `${corps}.${signature}`;
}

function anonyme() {
    return { csrf: randomBytes(18).toString('base64url') };
}

function sessionDe(req) {
    const entete = req.headers.cookie || '';
    const morceau = entete.split(';').map((p) => p.trim()).find((p) => p.startsWith('otgcompta='));
    if (!morceau) return anonyme();
    const jeton = decodeURIComponent(morceau.slice('otgcompta='.length));
    const point = jeton.lastIndexOf('.');
    if (point < 1) return anonyme();
    const corps = jeton.slice(0, point);
    const signature = jeton.slice(point + 1);
    const attendue = createHmac('sha256', secret()).update(corps).digest('base64url');
    const a = Buffer.from(signature);
    const b = Buffer.from(attendue);
    if (a.length !== b.length || !timingSafeEqual(a, b)) return anonyme();
    try {
        const session = JSON.parse(Buffer.from(corps, 'base64url').toString());
        if (!session.csrf || !session.exp || session.exp < Date.now()) return anonyme();
        return session;
    } catch {
        return anonyme();
    }
}

function cookie(session, dureeMs) {
    const max = Math.max(0, Math.floor(dureeMs / 1000));
    return `otgcompta=${encodeURIComponent(signer({ ...session, exp: Date.now() + dureeMs }))}; HttpOnly; Path=/; SameSite=Lax; Max-Age=${max}`;
}

function peut(session, module) {
    if (!module || session.role === 'chef' || session.modules === null) return true;
    return Array.isArray(session.modules) && session.modules.includes(module);
}

function menuPour(session, chemin) {
    return MENU.map(([section, items]) => [
        section,
        items.filter(([, , module]) => peut(session, module)).map(([href, label]) => ({
            href,
            label,
            actif: href === '/' ? chemin === '/' : chemin === href || chemin.startsWith(`${href}/`),
        })),
    ]).filter(([, items]) => items.length);
}

async function corps(req) {
    const morceaux = [];
    let taille = 0;
    for await (const morceau of req) {
        taille += morceau.length;
        if (taille > 20_000) throw new Error('Requête trop volumineuse.');
        morceaux.push(morceau);
    }
    return new URLSearchParams(Buffer.concat(morceaux).toString());
}

function envoyer(res, statut, html, entetes = {}) {
    const headers = { 'content-type': 'text/html; charset=utf-8', ...entetes };
    if (statut === 303) delete headers['content-type'];
    res.writeHead(statut, headers);
    res.end(html);
}

function tropDessais(ip) {
    const maintenant = Date.now();
    const recents = (ESSAIS.get(ip) || []).filter((t) => maintenant - t < 60_000);
    ESSAIS.set(ip, recents);
    return recents.length >= 5;
}

function noterEchec(ip) {
    const connus = ESSAIS.get(ip) || [];
    connus.push(Date.now());
    ESSAIS.set(ip, connus);
}

function motDePasseCorrect(saisi, hash) {
    if (!hash || !saisi) return false;
    const normalise = hash.startsWith('$2y$') ? `$2a$${hash.slice(4)}` : hash;
    return bcrypt.compareSync(saisi, normalise);
}

function initiales(nom) {
    return nom.split(/\s+/).filter(Boolean).slice(0, 2).map((p) => (p[0] || '').toUpperCase()).join('') || '·';
}

function normaliserModules(valeur) {
    if (valeur == null) return null;
    if (typeof valeur === 'string') {
        try { valeur = JSON.parse(valeur); } catch { return []; }
    }
    return Array.isArray(valeur) ? valeur : [];
}

function netPaie(totaux) {
    if (totaux == null || totaux === '') return null;
    const objet = typeof totaux === 'string' ? JSON.parse(totaux) : totaux;
    return objet?.net ?? null;
}

function roleLibelle(role) {
    if (role === 'chef') return 'Chef comptable';
    if (role === 'collaborateur') return 'Collaborateur';
    return role || '';
}

export async function traiter(req, res) {
    const url = new URL(req.url || '/', 'http://localhost');
    if (req.method === 'GET' && url.pathname === '/sante') {
        res.writeHead(200, { 'content-type': 'text/plain; charset=utf-8' });
        res.end('ok');
        return;
    }

    let session = sessionDe(req);
    const poser = (duree = 8 * 3600_000) => cookie(session, duree);

    if (req.method === 'GET' && (url.pathname === '/connexion' || url.pathname === '/inscription')) {
        const message = url.pathname === '/inscription'
            ? 'Cette copie ne crée pas de cabinet et n’écrit dans aucun dossier.'
            : null;
        envoyer(res, 200, pageConnexion(message, session.csrf), { 'set-cookie': poser() });
        return;
    }
    if (req.method === 'POST' && url.pathname === '/connexion') {
        await connecter(req, res, session);
        return;
    }
    if (req.method === 'POST' && url.pathname === '/chargement') {
        await recevoirChargement(req, res);
        return;
    }
    if (req.method === 'POST' && url.pathname === '/deconnexion') {
        const donnees = await corps(req);
        if (donnees.get('csrf') !== session.csrf) {
            session = anonyme();
            envoyer(res, 419, pageConnexion('La page a expiré.', session.csrf), { 'set-cookie': poser() });
            return;
        }
        envoyer(res, 303, '', { location: '/connexion', 'set-cookie': cookie(anonyme(), 0) });
        return;
    }
    if (req.method !== 'GET') {
        envoyer(res, 405, pageTexte('Lecture seule', '<p>Cette copie n’enregistre aucune saisie.</p>'));
        return;
    }
    if (!session.id) {
        envoyer(res, 303, '', { location: '/connexion' });
        return;
    }

    const rendu = (titre, contenu, chemin, statut = 200) => envoyer(res, statut, pageInterieure({
        titre, contenu, menu: menuPour(session, chemin), session, csrf: session.csrf,
    }));
    const cabinet = session.cabinetId;

    if (url.pathname === '/') {
        rendu('Tableau de bord', await tableau(session, cabinet), '/');
        return;
    }
    if (url.pathname === '/clients') {
        if (!peut(session, 'clients')) return rendu('Accès', '<p>Ce module ne fait pas partie de vos droits.</p>', '/clients', 403);
        rendu('Clients', await listeClients(cabinet, url), '/clients');
        return;
    }
    const fiche = url.pathname.match(/^\/clients\/(\d+)$/);
    if (fiche) {
        if (!peut(session, 'clients')) return rendu('Accès', '<p>Ce module ne fait pas partie de vos droits.</p>', '/clients', 403);
        const html = await ficheClient(cabinet, Number(fiche[1]));
        rendu(html ? 'Client' : 'Client', html || '<p>Dossier introuvable.</p>', '/clients', html ? 200 : 404);
        return;
    }
    if (url.pathname === '/comptabilite') {
        if (!peut(session, 'compta')) return rendu('Accès', '<p>Ce module ne fait pas partie de vos droits.</p>', '/comptabilite', 403);
        rendu('Comptabilité', await comptabilite(cabinet), '/comptabilite');
        return;
    }
    if (url.pathname === '/paie') {
        if (!peut(session, 'paie')) return rendu('Accès', '<p>Ce module ne fait pas partie de vos droits.</p>', '/paie', 403);
        rendu('Paie', await paie(cabinet), '/paie');
        return;
    }
    if (url.pathname === '/ged') {
        if (!peut(session, 'ged')) return rendu('Accès', '<p>Ce module ne fait pas partie de vos droits.</p>', '/ged', 403);
        rendu('GED', await ged(cabinet), '/ged');
        return;
    }
    const pages = {
        '/echeances': ['Échéances', 'echeances', () => ecrans.echeances(cabinet)],
        '/echanges': ['Échanges clients', 'echanges', () => ecrans.echanges(cabinet)],
        '/facturation': ['Facturation', 'facturation', () => ecrans.facturation(cabinet)],
        '/frais': ['Notes de frais', 'frais', () => ecrans.frais(cabinet)],
        '/interne': ['Interne', 'interne', () => ecrans.interne(cabinet)],
        '/immobilisations': ['Immobilisations', 'immobilisations', () => ecrans.immobilisations(cabinet)],
        '/liasse': ['Liasse fiscale', 'liasse', () => ecrans.liasse(cabinet)],
        '/rne': ['RNE', 'rne', () => ecrans.rne(cabinet)],
        '/declarations': ['Déclarations', 'declarations', () => ecrans.declarations(cabinet)],
        '/audit': ['Audit & CAC', 'audit', () => ecrans.audit(cabinet)],
    };
    if (pages[url.pathname]) {
        const [titre, module, contenu] = pages[url.pathname];
        if (!peut(session, module)) return rendu('Accès', '<p>Ce module ne fait pas partie de vos droits.</p>', url.pathname, 403);
        rendu(titre, `${ecrans.noteLecture()}${await contenu()}`, url.pathname);
        return;
    }

    const connu = MENU.flatMap(([, items]) => items).find(([href]) => href === url.pathname);
    if (connu && !peut(session, connu[2])) {
        rendu('Accès', '<p>Ce module ne fait pas partie de vos droits.</p>', url.pathname, 403);
        return;
    }
    rendu('Écran non recopié', `<p>L’écran <strong>${echap(url.pathname)}</strong> n’est pas encore servi par cette copie. Aucune donnée n’est écrite.</p>`, url.pathname);
}

async function connecter(req, res, session) {
    const ip = req.socket.remoteAddress || '';
    const donnees = await corps(req);
    if (donnees.get('csrf') !== session.csrf) {
        const neuve = anonyme();
        envoyer(res, 419, pageConnexion('La page a expiré.', neuve.csrf), { 'set-cookie': cookie(neuve, 8 * 3600_000) });
        return;
    }
    if (tropDessais(ip)) {
        envoyer(res, 429, pageConnexion('Trop de tentatives : réessayez dans une minute.', session.csrf), { 'set-cookie': cookie(session, 8 * 3600_000) });
        return;
    }
    const email = String(donnees.get('email') || '').trim().toLowerCase();
    const password = String(donnees.get('password') || '');
    const trouve = await lire(null, (client) => client.query(
        'SELECT id, name, password, role, status, cabinet_id FROM users WHERE lower(email) = $1',
        [email],
    )).then((r) => r.rows[0]);
    if (!trouve || !motDePasseCorrect(password, trouve.password) || !trouve.cabinet_id) {
        noterEchec(ip);
        envoyer(res, 422, pageConnexion('Identifiants incorrects.', session.csrf), { 'set-cookie': cookie(session, 8 * 3600_000) });
        return;
    }
    if (trouve.status !== 'active') {
        const message = trouve.status === 'disabled'
            ? `Votre compte est bloqué${trouve.motif_blocage ? ` : ${trouve.motif_blocage}` : ''}. Adressez-vous au chef comptable.`
            : 'Votre compte est en attente de validation par le chef comptable.';
        envoyer(res, 403, pageConnexion(message, session.csrf), { 'set-cookie': cookie(session, 8 * 3600_000) });
        return;
    }
    const duree = donnees.get('remember') ? 14 * 24 * 3600_000 : 8 * 3600_000;
    const suivante = {
        csrf: randomBytes(18).toString('base64url'),
        id: Number(trouve.id),
        cabinetId: Number(trouve.cabinet_id),
        name: trouve.name,
        role: trouve.role,
        modules: normaliserModules(trouve.modules),
        roleLibelle: roleLibelle(trouve.role),
        initiales: initiales(trouve.name),
        exp: Date.now() + duree,
    };
    envoyer(res, 303, '', { location: '/', 'set-cookie': cookie(suivante, duree) });
}

async function tableau(session, cabinet) {
    return lire(cabinet, async (client) => {
        const comptes = await client.query(`
            SELECT
                (SELECT count(*) FROM clients WHERE cabinet_id = $1) AS clients,
                (SELECT count(*) FROM echeances WHERE cabinet_id = $2 AND accomplie_le IS NULL) AS ouvertes,
                (SELECT count(*) FROM echeances WHERE cabinet_id = $3 AND accomplie_le IS NULL AND date_echeance < CURRENT_DATE) AS retard,
                (SELECT count(*) FROM ecritures WHERE cabinet_id = $4 AND deleted_at IS NULL) AS ecritures,
                (SELECT count(*) FROM documents WHERE cabinet_id = $5) AS documents,
                (SELECT count(*) FROM paies WHERE cabinet_id = $6) AS paies
        `, [cabinet, cabinet, cabinet, cabinet, cabinet, cabinet]);
        const echeances = peut(session, 'echeances')
            ? (await client.query(`
                SELECT e.intitule, e.date_echeance, c.nom
                FROM echeances e LEFT JOIN clients c ON c.id = e.client_id
                WHERE e.cabinet_id = $1 AND e.accomplie_le IS NULL
                ORDER BY e.date_echeance LIMIT 8
            `, [cabinet])).rows
            : [];
        const c = comptes.rows[0];
        const cartes = [['Clients', c.clients], ['Écritures', c.ecritures], ['Échéances ouvertes', c.ouvertes], ['Échéances en retard', c.retard], ['Documents', c.documents], ['Paies', c.paies]];
        return `<div class="cartes">${cartes.map(([l, n]) => `<article class="carte"><div class="etiquette">${echap(l)}</div><div class="nombre">${echap(n)}</div></article>`).join('')}</div>
            <h2>Prochaines échéances</h2>
            ${table(['Échéance', 'Dossier', 'Date'], echeances.map((e) => [e.intitule, e.nom, dateFr(e.date_echeance)]))}`;
    });
}

async function listeClients(cabinet, url) {
    const q = (url.searchParams.get('q') || '').trim();
    const page = Math.max(1, Number(url.searchParams.get('page') || 1) || 1);
    const comme = `%${q.replace(/[%_\\]/g, '')}%`;
    return lire(cabinet, async (client) => {
        const filtre = q
            ? 'AND (LOWER(nom) LIKE LOWER($2) OR LOWER(COALESCE(matricule_fiscal, \'\')) LIKE LOWER($3) OR LOWER(COALESCE(gerant_nom, \'\')) LIKE LOWER($4) OR LOWER(COALESCE(denomination_commerciale, \'\')) LIKE LOWER($5))'
            : '';
        const params = q ? [cabinet, comme, comme, comme, comme, 20, (page - 1) * 20] : [cabinet, 20, (page - 1) * 20];
        const limites = q ? 'LIMIT $6 OFFSET $7' : 'LIMIT $2 OFFSET $3';
        const lignes = await client.query(`SELECT id, nom, forme, matricule_fiscal, mission FROM clients WHERE cabinet_id = $1 ${filtre} ORDER BY nom ${limites}`, params);
        const recherche = `<form class="recherche" method="GET" action="/clients"><input name="q" value="${echap(q)}" placeholder="Rechercher un client, un matricule fiscal…"></form>`;
        return recherche + table(['Client', 'Forme', 'Matricule', 'Mission'], lignes.rows.map((c) => [
            `<a href="/clients/${Number(c.id)}">${echap(c.nom)}</a>`, c.forme, c.matricule_fiscal, c.mission,
        ]));
    });
}

async function ficheClient(cabinet, id) {
    return lire(cabinet, async (client) => {
        const ligne = await client.query('SELECT nom, forme, type_personne, matricule_fiscal, mission FROM clients WHERE cabinet_id = $1 AND id = $2', [cabinet, id]);
        if (!ligne.rows[0]) return null;
        const c = ligne.rows[0];
        const n = await client.query('SELECT count(*) AS n FROM ecritures WHERE cabinet_id = $1 AND client_id = $2 AND deleted_at IS NULL', [cabinet, id]);
        return `<h2>${echap(c.nom)}</h2><p>${echap(c.forme || '')} · ${echap(c.type_personne || '')}</p><p>Matricule ${echap(c.matricule_fiscal || '—')}</p><p>${echap(c.mission || '')}</p><p>${echap(n.rows[0].n)} écritures.</p>`;
    });
}

async function comptabilite(cabinet) {
    return lire(cabinet, async (client) => {
        const journaux = await client.query(`
            SELECT e.journal, count(DISTINCT e.id) AS pieces, coalesce(sum(l.debit), 0) AS debit, coalesce(sum(l.credit), 0) AS credit
            FROM ecritures e JOIN ecriture_lignes l ON l.ecriture_id = e.id
            WHERE e.cabinet_id = $1 AND l.cabinet_id = $2 AND e.deleted_at IS NULL
            GROUP BY e.journal ORDER BY e.journal
        `, [cabinet, cabinet]);
        const totaux = await client.query(`
            SELECT
                (SELECT count(*) FROM ecritures WHERE cabinet_id = $1) AS toutes,
                (SELECT coalesce(sum(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END), 0) FROM ecritures WHERE cabinet_id = $2) AS visibles,
                (SELECT coalesce(sum(debit), 0) FROM ecriture_lignes WHERE cabinet_id = $3) AS debit,
                (SELECT coalesce(sum(credit), 0) FROM ecriture_lignes WHERE cabinet_id = $4) AS credit
        `, [cabinet, cabinet, cabinet, cabinet]);
        const t = totaux.rows[0];
        return `<p>${echap(t.visibles)} pièces visibles, ${echap(t.toutes)} enregistrées. Débit ${echap(dt(t.debit))} · crédit ${echap(dt(t.credit))}.</p>`
            + table(['Journal', 'Pièces', 'Débit', 'Crédit'], journaux.rows.map((j) => [j.journal, j.pieces, dt(j.debit), dt(j.credit)]))
            + '<h2>Dernières pièces</h2>' + await ecrans.piecesRecentes(cabinet);
    });
}

async function paie(cabinet) {
    return lire(cabinet, async (client) => {
        const lignes = await client.query(`
            SELECT p.mois, p.statut, p.type, p.libelle, c.nom, p.totaux
            FROM paies p JOIN clients c ON c.id = p.client_id
            WHERE p.cabinet_id = $1
            ORDER BY p.mois, c.nom, p.id
        `, [cabinet]);
        const bulletin = table(['Mois', 'Dossier', 'Type', 'Libellé', 'Statut', 'Net'], lignes.rows.map((p) => [
            p.mois, p.nom, p.type, p.libelle, p.statut, netPaie(p.totaux) == null ? '—' : dt(netPaie(p.totaux)),
        ]));
        return `${bulletin}<h2>Salariés</h2>${await ecrans.salaires(cabinet)}`;
    });
}

async function ged(cabinet) {
    return lire(cabinet, async (client) => {
        const lignes = await client.query('SELECT nom, categorie, taille, date FROM documents WHERE cabinet_id = $1 ORDER BY date IS NULL, date DESC, id DESC', [cabinet]);
        return table(['Document', 'Catégorie', 'Taille', 'Date'], lignes.rows.map((d) => [
            d.nom, d.categorie, `${Number(d.taille).toLocaleString('fr-FR')} o`, dateFr(d.date),
        ]));
    });
}

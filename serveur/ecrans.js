import { lire } from './base.js';
import { echap, dt, dateFr, table } from './pages.js';

async function lireListe(cabinet, sql, params, entetes, mapper) {
    try {
        const lignes = await lire(cabinet, (client) => client.query(sql, params));
        return table(entetes, lignes.rows.map(mapper));
    } catch {
        return '<p>Cette liste n’a pas encore pu être lue.</p>';
    }
}

function client(ligne) {
    return ligne.client || '—';
}

export function echeances(cabinet) {
    return lireListe(cabinet, `
        SELECT e.intitule, e.date_echeance, e.accomplie_le, c.nom AS client
        FROM echeances e LEFT JOIN clients c ON c.id = e.client_id
        WHERE e.cabinet_id = $1
        ORDER BY e.accomplie_le IS NULL DESC, e.date_echeance
        LIMIT 80
    `, [cabinet], ['Échéance', 'Dossier', 'Date', 'Faite le'], (e) => [
        e.intitule, client(e), dateFr(e.date_echeance), e.accomplie_le ? dateFr(e.accomplie_le) : '—',
    ]);
}

export async function echanges(cabinet) {
    const detail = await lireListe(cabinet, `
        SELECT d.nom, d.origine, d.date, d.traite_at, c.nom AS client
        FROM documents d LEFT JOIN clients c ON c.id = d.client_id
        WHERE d.cabinet_id = $1 AND (d.origine = 'client' OR d.partage = 1)
        ORDER BY d.date IS NULL, d.date DESC, d.id DESC
        LIMIT 80
    `, [cabinet], ['Document', 'Dossier', 'Origine', 'Date', 'Traité le'], (d) => [
        d.nom, client(d), d.origine, dateFr(d.date), d.traite_at ? dateFr(d.traite_at) : '—',
    ]);
    if (!detail.includes('pas encore')) return detail;
    return lireListe(cabinet, `
        SELECT d.nom, d.categorie, d.date, c.nom AS client
        FROM documents d LEFT JOIN clients c ON c.id = d.client_id
        WHERE d.cabinet_id = $1
        ORDER BY d.id DESC
        LIMIT 80
    `, [cabinet], ['Document', 'Dossier', 'Catégorie', 'Date'], (d) => [
        d.nom, client(d), d.categorie, dateFr(d.date),
    ]);
}

export function facturation(cabinet) {
    return lireListe(cabinet, `
        SELECT f.numero, f.type, f.date, f.statut, c.nom AS client,
               COALESCE(SUM(l.quantite * l.prix_unitaire), 0) AS ht, f.tva_taux, f.timbre
        FROM factures f
        LEFT JOIN clients c ON c.id = f.client_id
        LEFT JOIN facture_lignes l ON l.facture_id = f.id
        WHERE f.cabinet_id = $1
        GROUP BY f.id, f.numero, f.type, f.date, f.statut, c.nom, f.tva_taux, f.timbre
        ORDER BY f.date DESC, f.id DESC
        LIMIT 80
    `, [cabinet], ['Numéro', 'Dossier', 'Type', 'Date', 'Statut', 'TTC'], (f) => {
        const ht = Number(f.ht || 0);
        const ttc = ht + ht * Number(f.tva_taux || 0) / 100 + Number(f.timbre || 0);
        return [f.numero, client(f), f.type, dateFr(f.date), f.statut, dt(ttc)];
    });
}

export function frais(cabinet) {
    return lireListe(cabinet, `
        SELECT n.date, n.description, n.montant, n.rembourse, c.nom AS client
        FROM notes_frais n LEFT JOIN clients c ON c.id = n.client_id
        WHERE n.cabinet_id = $1
        ORDER BY n.date DESC, n.id DESC
        LIMIT 80
    `, [cabinet], ['Date', 'Dossier', 'Description', 'Montant', 'Remboursé'], (n) => [
        dateFr(n.date), client(n), n.description, dt(n.montant), n.rembourse ? 'Oui' : 'Non',
    ]);
}

export function interne(cabinet) {
    return lireListe(cabinet, `
        SELECT r.date, r.heure, r.objet, r.statut, c.nom AS client
        FROM rendez_vous r LEFT JOIN clients c ON c.id = r.client_id
        WHERE r.cabinet_id = $1
        ORDER BY r.date DESC, r.id DESC
        LIMIT 80
    `, [cabinet], ['Date', 'Heure', 'Dossier', 'Objet', 'Statut'], (r) => [
        dateFr(r.date), r.heure || '—', client(r), r.objet, r.statut,
    ]);
}

export function immobilisations(cabinet) {
    return lireListe(cabinet, `
        SELECT i.designation, i.nature, i.date_mise_service, i.valeur_origine, c.nom AS client
        FROM immobilisations i LEFT JOIN clients c ON c.id = i.client_id
        WHERE i.cabinet_id = $1
        ORDER BY i.designation
        LIMIT 80
    `, [cabinet], ['Désignation', 'Dossier', 'Nature', 'Mise en service', 'Valeur'], (i) => [
        i.designation, client(i), i.nature, dateFr(i.date_mise_service), dt(i.valeur_origine),
    ]);
}

export function liasse(cabinet) {
    return lireListe(cabinet, `
        SELECT l.annee, c.nom AS client
        FROM liasses l LEFT JOIN clients c ON c.id = l.client_id
        WHERE l.cabinet_id = $1
        ORDER BY l.annee DESC, c.nom
    `, [cabinet], ['Exercice', 'Dossier'], (l) => [l.annee, client(l)]);
}

export async function rne(cabinet) {
    const depots = await lireListe(cabinet, `
        SELECT d.exercice, d.statut, c.nom AS client
        FROM depots_rne d LEFT JOIN clients c ON c.id = d.client_id
        WHERE d.cabinet_id = $1
        ORDER BY d.exercice DESC, c.nom
    `, [cabinet], ['Exercice', 'Dossier', 'Statut'], (d) => [
        d.exercice, client(d), d.statut,
    ]);
    if (!depots.includes('pas encore')) return depots;
    return lireListe(cabinet, `
        SELECT a.titre, a.type, a.date, c.nom AS client
        FROM actes a LEFT JOIN clients c ON c.id = a.client_id
        WHERE a.cabinet_id = $1
        ORDER BY a.date IS NULL, a.date DESC, a.id DESC
    `, [cabinet], ['Acte', 'Dossier', 'Type', 'Date'], (a) => [
        a.titre, client(a), a.type, dateFr(a.date),
    ]);
}

export function declarations(cabinet) {
    return lireListe(cabinet, `
        SELECT d.type, d.periode, d.statut, c.nom AS client
        FROM declarations d LEFT JOIN clients c ON c.id = d.client_id
        WHERE d.cabinet_id = $1
        ORDER BY d.periode DESC, d.type
        LIMIT 80
    `, [cabinet], ['Type', 'Dossier', 'Période', 'Statut'], (d) => [
        d.type, client(d), d.periode, d.statut,
    ]);
}

export function audit(cabinet) {
    return lireListe(cabinet, `
        SELECT m.annee, m.type, m.statut, c.nom AS client
        FROM missions_audit m LEFT JOIN clients c ON c.id = m.client_id
        WHERE m.cabinet_id = $1
        ORDER BY m.annee DESC, c.nom
    `, [cabinet], ['Année', 'Dossier', 'Type', 'Statut'], (m) => [
        m.annee, client(m), m.type, m.statut,
    ]);
}

export function salaires(cabinet) {
    return lireListe(cabinet, `
        SELECT s.nom, s.poste, s.salaire_base, c.nom AS client
        FROM salaries s LEFT JOIN clients c ON c.id = s.client_id
        WHERE s.cabinet_id = $1
        ORDER BY c.nom, s.nom
        LIMIT 80
    `, [cabinet], ['Salarié', 'Dossier', 'Poste', 'Salaire de base'], (s) => [
        s.nom, client(s), s.poste || '—', dt(s.salaire_base),
    ]);
}

export function piecesRecentes(cabinet) {
    return lireListe(cabinet, `
        SELECT e.date, e.journal, e.libelle, c.nom AS client
        FROM ecritures e LEFT JOIN clients c ON c.id = e.client_id
        WHERE e.cabinet_id = $1 AND e.deleted_at IS NULL
        ORDER BY e.date DESC, e.id DESC
        LIMIT 30
    `, [cabinet], ['Date', 'Journal', 'Dossier', 'Libellé'], (e) => [
        dateFr(e.date), e.journal, client(e), e.libelle,
    ]);
}

export function noteLecture() {
    return '<p class="vide">Lecture seule. Les saisies, les PDF et les fichiers restent sur le logiciel complet.</p>';
}

export { echap };

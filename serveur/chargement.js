import { timingSafeEqual } from 'node:crypto';
import { ecrireMysql } from './base.js';

const TABLES = {
    cabinets: ['id', 'nom', 'code_invitation'],
    users: ['id', 'cabinet_id', 'name', 'email', 'role', 'status', 'password'],
    clients: ['id', 'nom', 'forme', 'type_personne', 'matricule_fiscal', 'mission', 'gerant_nom', 'denomination_commerciale', 'cabinet_id'],
    echeances: ['id', 'intitule', 'date_echeance', 'accomplie_le', 'client_id', 'cabinet_id'],
    ecritures: ['id', 'journal', 'date', 'libelle', 'deleted_at', 'client_id', 'cabinet_id'],
    ecriture_lignes: ['id', 'ecriture_id', 'compte', 'debit', 'credit', 'cabinet_id'],
    documents: ['id', 'client_id', 'nom', 'categorie', 'chemin', 'taille', 'date', 'origine', 'partage', 'traite_at', 'cabinet_id'],
    paies: ['id', 'mois', 'statut', 'type', 'libelle', 'client_id', 'totaux', 'cabinet_id'],
    factures: ['id', 'type', 'numero', 'client_id', 'date', 'echeance', 'tva_taux', 'timbre', 'statut', 'cabinet_id'],
    facture_lignes: ['id', 'facture_id', 'designation', 'quantite', 'prix_unitaire', 'ordre', 'cabinet_id'],
    notes_frais: ['id', 'date', 'description', 'montant', 'rembourse', 'client_id', 'cabinet_id'],
    depenses: ['id', 'date', 'fournisseur', 'ht', 'tva', 'cabinet_id'],
    rendez_vous: ['id', 'client_id', 'objet', 'date', 'heure', 'statut', 'cabinet_id'],
    notes_internes: ['id', 'type', 'titre', 'date', 'fait', 'cabinet_id'],
    immobilisations: ['id', 'client_id', 'nature', 'designation', 'date_mise_service', 'valeur_origine', 'cabinet_id'],
    liasses: ['id', 'client_id', 'annee', 'cabinet_id'],
    declarations: ['id', 'client_id', 'type', 'periode', 'statut', 'cabinet_id'],
    missions_audit: ['id', 'client_id', 'annee', 'type', 'statut', 'cabinet_id'],
    constats_audit: ['id', 'client_id', 'annee', 'titre', 'gravite', 'statut', 'cabinet_id'],
    actes: ['id', 'client_id', 'type', 'titre', 'date', 'cabinet_id'],
    associes: ['id', 'client_id', 'nom', 'parts', 'apport', 'type_personne', 'cabinet_id'],
    salaries: ['id', 'client_id', 'nom', 'poste', 'salaire_base', 'cabinet_id'],
    depots_rne: ['id', 'client_id', 'exercice', 'statut', 'cabinet_id'],
    releves: ['id', 'client_id', 'nom_fichier', 'compte_banque', 'journal', 'cabinet_id'],
};

function jetonValide(recu) {
    const attendu = process.env.IMPORT_TOKEN || '';
    if (!attendu || !recu || recu.length !== attendu.length) return false;
    return timingSafeEqual(Buffer.from(recu), Buffer.from(attendu));
}

async function corpsJson(req) {
    const morceaux = [];
    let taille = 0;
    for await (const morceau of req) {
        taille += morceau.length;
        if (taille > 12_000_000) throw new Error('Copie trop volumineuse.');
        morceaux.push(morceau);
    }
    return JSON.parse(Buffer.concat(morceaux).toString());
}

function valeur(table, colonne, ligne) {
    const brut = ligne[colonne];
    if (brut == null) return null;
    if (brut === '' && ['date', 'date_echeance', 'deleted_at', 'accomplie_le'].includes(colonne)) return null;
    if (colonne === 'modules' || colonne === 'totaux') return typeof brut === 'string' ? brut : JSON.stringify(brut);
    if (typeof brut === 'string' && /^\d{4}-\d{2}-\d{2}T/.test(brut)) return brut.slice(0, 10);
    if (colonne === 'date' || colonne === 'date_echeance' || /date/.test(colonne)) return String(brut).slice(0, 10);
    if (colonne === 'deleted_at' || colonne === 'accomplie_le') return String(brut).slice(0, 19).replace('T', ' ');
    return brut;
}

export async function recevoirChargement(req, res) {
    try {
        await deposer(req, res);
    } catch (erreur) {
        res.writeHead(500, { 'content-type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ erreur: erreur.message }));
    }
}

async function deposer(req, res) {
    if (!jetonValide(req.headers['x-jeton'])) {
        res.writeHead(404, { 'content-type': 'text/plain; charset=utf-8' });
        res.end('Introuvable.');
        return;
    }
    const donnees = await corpsJson(req);
    const bilan = await ecrireMysql(async (client) => {
        await client.query('SET FOREIGN_KEY_CHECKS = 0');
        await creerTables(client);
        await client.query('DELETE FROM copie_chargee');
        for (const table of Object.keys(TABLES)) {
            try {
                await client.query(`DELETE FROM ${table}`);
            } catch (erreur) {
                if (!/doesn't exist|n'existe pas/i.test(erreur.message)) throw new Error(`${table}: ${erreur.message}`);
            }
        }
        for (const [table, colonnes] of Object.entries(TABLES)) {
            const lignes = Array.isArray(donnees[table]) ? donnees[table] : [];
            const description = await decrire(client, table);
            if (!description.length) continue;
            for (const ligne of lignes) {
                const choisis = colonnesPour(description, colonnes, ligne);
                const marques = choisis.map((_, index) => `$${index + 1}`).join(', ');
                try {
                    await client.query(
                        `INSERT INTO ${table} (${choisis.map((c) => c.nom).join(', ')}) VALUES (${marques})`,
                        choisis.map((c) => c.valeur),
                    );
                } catch (erreur) {
                    throw new Error(`${table}: ${erreur.message}`);
                }
            }
        }
        await client.query('INSERT INTO copie_chargee (id, fait_le) VALUES ($1, CURRENT_TIMESTAMP)', [1]);
        const comptes = await client.query('SELECT count(*) AS n FROM clients');
        const ecritures = await client.query('SELECT count(*) AS n FROM ecritures');
        return { deja: false, clients: Number(comptes.rows[0].n), ecritures: Number(ecritures.rows[0].n) };
    });
    res.writeHead(bilan.deja ? 409 : 200, { 'content-type': 'application/json; charset=utf-8' });
    res.end(JSON.stringify(bilan));
}

async function decrire(client, table) {
    const resultat = await client.query(
        `SELECT COLUMN_NAME AS nom, IS_NULLABLE AS nullable, COLUMN_DEFAULT AS defaut, DATA_TYPE AS type, EXTRA AS extra
         FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = $1`,
        [table],
    );
    return resultat.rows.map((ligne) => ({
        nom: ligne.nom || ligne.COLUMN_NAME,
        nullable: ligne.nullable || ligne.IS_NULLABLE,
        defaut: ligne.defaut ?? ligne.COLUMN_DEFAULT,
        type: String(ligne.type || ligne.DATA_TYPE || ''),
        extra: String(ligne.extra || ligne.EXTRA || ''),
    }));
}

function remplissage(type) {
    const texte = type.toLowerCase();
    if (/int|decimal|float|double|bit/.test(texte)) return 0;
    if (texte.includes('json')) return '{}';
    if (texte.includes('date') || texte.includes('time')) return '2026-01-01';
    return '';
}

function colonnesPour(description, voulues, ligne) {
    const parNom = new Map(description.map((colonne) => [colonne.nom, colonne]));
    const choisis = [];
    for (const nom of voulues) {
        if (!parNom.has(nom)) continue;
        choisis.push({ nom, valeur: valeur('', nom, ligne) });
    }
    for (const colonne of description) {
        if (choisis.some((c) => c.nom === colonne.nom)) continue;
        if (colonne.extra.includes('auto_increment')) continue;
        if (colonne.nullable === 'NO' && (colonne.defaut === null || colonne.defaut === undefined)) {
            choisis.push({ nom: colonne.nom, valeur: remplissage(colonne.type) });
        }
    }
    return choisis;
}

async function creerTables(client) {
    const definitions = [
        `CREATE TABLE IF NOT EXISTS users (
            id BIGINT PRIMARY KEY, name VARCHAR(255), email VARCHAR(255), password VARCHAR(255),
            role VARCHAR(50), status VARCHAR(50), cabinet_id BIGINT, modules JSON, motif_blocage TEXT)`,
        `CREATE TABLE IF NOT EXISTS clients (
            id BIGINT PRIMARY KEY, nom VARCHAR(255), forme VARCHAR(255), type_personne VARCHAR(50),
            matricule_fiscal VARCHAR(255), mission VARCHAR(255), gerant_nom VARCHAR(255),
            denomination_commerciale VARCHAR(255), cabinet_id BIGINT, INDEX (cabinet_id))`,
        `CREATE TABLE IF NOT EXISTS echeances (
            id BIGINT PRIMARY KEY, intitule VARCHAR(255), date_echeance DATE, accomplie_le DATETIME,
            client_id BIGINT, cabinet_id BIGINT, INDEX (cabinet_id))`,
        `CREATE TABLE IF NOT EXISTS ecritures (
            id BIGINT PRIMARY KEY, journal VARCHAR(20), deleted_at DATETIME, client_id BIGINT,
            cabinet_id BIGINT, INDEX (cabinet_id))`,
        `CREATE TABLE IF NOT EXISTS ecriture_lignes (
            id BIGINT PRIMARY KEY, ecriture_id BIGINT, debit DECIMAL(16,3), credit DECIMAL(16,3),
            cabinet_id BIGINT, INDEX (cabinet_id), INDEX (ecriture_id))`,
        `CREATE TABLE IF NOT EXISTS documents (
            id BIGINT PRIMARY KEY, nom VARCHAR(255), categorie VARCHAR(255), taille BIGINT,
            date DATE, cabinet_id BIGINT, INDEX (cabinet_id))`,
        `CREATE TABLE IF NOT EXISTS paies (
            id BIGINT PRIMARY KEY, mois VARCHAR(7), statut VARCHAR(50), type VARCHAR(20),
            libelle VARCHAR(120), client_id BIGINT, totaux JSON, cabinet_id BIGINT, INDEX (cabinet_id))`,
        `CREATE TABLE IF NOT EXISTS copie_chargee (id INT PRIMARY KEY, fait_le DATETIME)`,
    ];
    for (const sql of definitions) await client.query(sql);
}

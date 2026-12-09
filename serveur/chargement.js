import { timingSafeEqual } from 'node:crypto';
import { ecrireMysql } from './base.js';

const TABLES = {
    cabinets: ['id', 'nom', 'code_invitation'],
    users: ['id', 'cabinet_id', 'name', 'email', 'role', 'status', 'password'],
    clients: ['id', 'nom', 'forme', 'type_personne', 'matricule_fiscal', 'mission', 'gerant_nom', 'denomination_commerciale', 'cabinet_id'],
    echeances: ['id', 'intitule', 'date_echeance', 'accomplie_le', 'client_id', 'cabinet_id'],
    ecritures: ['id', 'journal', 'date', 'libelle', 'deleted_at', 'client_id', 'cabinet_id'],
    ecriture_lignes: ['id', 'ecriture_id', 'compte', 'debit', 'credit', 'cabinet_id'],
    documents: ['id', 'nom', 'categorie', 'chemin', 'taille', 'date', 'cabinet_id'],
    paies: ['id', 'mois', 'statut', 'type', 'libelle', 'client_id', 'totaux', 'cabinet_id'],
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
    if (colonne === 'date' || colonne === 'date_echeance') return String(brut).slice(0, 10);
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
        const deja = await client.query('SELECT id FROM copie_chargee WHERE id = $1', [1]);
        if (deja.rows.length) return { deja: true };
        for (const table of Object.keys(TABLES)) await client.query(`DELETE FROM ${table}`);
        for (const [table, colonnes] of Object.entries(TABLES)) {
            const lignes = Array.isArray(donnees[table]) ? donnees[table] : [];
            for (const ligne of lignes) {
                const marques = colonnes.map((_, index) => `$${index + 1}`).join(', ');
                try {
                    await client.query(
                        `INSERT INTO ${table} (${colonnes.join(', ')}) VALUES (${marques})`,
                        colonnes.map((colonne) => valeur(table, colonne, ligne)),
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

import pg from 'pg';
import mysql from 'mysql2/promise';
import { configurationBase, estMysql } from './env.js';

const config = configurationBase();
const pool = estMysql()
    ? mysql.createPool({ ...config, waitForConnections: true, connectionLimit: 6, dateStrings: true })
    : new pg.Pool({ ...config, max: 6, application_name: 'otgcompta-lecture' });

function versMysql(sql) {
    return sql.replace(/\$\d+/g, '?');
}

/**
 * Transaction en lecture seule. Le cabinet est fixé pour la politique de lignes.
 * Sans identifiant, les tables métier ne renvoient rien.
 */
export { estMysql };

export async function lire(cabinetId, fn) {
    if (estMysql()) return lireMysql(fn);
    const client = await pool.connect();
    try {
        await client.query('BEGIN READ ONLY');
        await client.query("SELECT set_config('app.cabinet_id', $1, true)", [
            cabinetId === null || cabinetId === undefined || cabinetId === '' ? '' : String(cabinetId),
        ]);
        return await fn(client);
    } finally {
        try { await client.query('ROLLBACK'); } catch { /* la transaction est déjà close */ }
        client.release();
    }
}

async function lireMysql(fn) {
    const connexion = await pool.getConnection();
    const client = {
        query: async (sql, params = []) => {
            const [rows] = await connexion.query(versMysql(sql), params);
            return { rows };
        },
    };
    try {
        await connexion.beginTransaction();
        return await fn(client);
    } finally {
        try { await connexion.rollback(); } catch { /* déjà annulée */ }
        connexion.release();
    }
}

/** Écrit dans la base MySQL de l’hébergeur, une fois, pour y déposer la copie en lecture. */
export async function ecrireMysql(fn) {
    if (!estMysql()) throw new Error('Cette copie locale ne reçoit pas de chargement.');
    const connexion = await pool.getConnection();
    const client = {
        query: async (sql, params = []) => {
            const [rows] = await connexion.query(versMysql(sql), params);
            return { rows };
        },
    };
    try {
        await connexion.beginTransaction();
        const resultat = await fn(client);
        await connexion.commit();
        return resultat;
    } catch (erreur) {
        try { await connexion.rollback(); } catch { /* déjà annulée */ }
        throw erreur;
    } finally {
        connexion.release();
    }
}

/** Tente une écriture puis l’annule. Vrai si la base l’a refusée. */
export async function ecritureRefusee(sql, params = []) {
    const client = await pool.connect();
    try {
        await client.query('BEGIN');
        await client.query('SET TRANSACTION READ WRITE');
        await client.query(sql, params);
        await client.query('ROLLBACK');
        return false;
    } catch (erreur) {
        try { await client.query('ROLLBACK'); } catch { /* déjà annulée */ }
        if (erreur.code === '42501' || erreur.code === '25006') return true;
        throw erreur;
    } finally {
        client.release();
    }
}

export async function fermer() {
    await pool.end();
}

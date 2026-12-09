import pg from 'pg';
import { configurationBase } from './env.js';

const pool = new pg.Pool({ ...configurationBase(), max: 6, application_name: 'otgcompta-lecture' });

/**
 * Transaction en lecture seule. Le cabinet est fixé pour la politique de lignes.
 * Sans identifiant, les tables métier ne renvoient rien.
 */
export async function lire(cabinetId, fn) {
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

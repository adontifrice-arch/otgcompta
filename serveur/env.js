import { readFileSync, existsSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const ici = dirname(fileURLToPath(import.meta.url));

/** Charge serveur/.env sans écraser les variables déjà fournies par l’hébergeur. */
export function chargerEnv() {
    const chemin = join(ici, '.env');
    if (!existsSync(chemin)) return;
    for (const ligne of readFileSync(chemin, 'utf8').split(/\r?\n/)) {
        const texte = ligne.trim();
        if (!texte || texte.startsWith('#')) continue;
        const egal = texte.indexOf('=');
        if (egal < 1) continue;
        const cle = texte.slice(0, egal).trim();
        let valeur = texte.slice(egal + 1).trim();
        if ((valeur.startsWith('"') && valeur.endsWith('"')) || (valeur.startsWith("'") && valeur.endsWith("'"))) {
            valeur = valeur.slice(1, -1);
        }
        if (process.env[cle] === undefined) process.env[cle] = valeur;
    }
}

/** L’hébergeur injecte une base MySQL (DB_NAME, DB_USER). La copie locale reste PostgreSQL. */
export function estMysql() {
    chargerEnv();
    return Boolean(process.env.DB_NAME) && !process.env.DB_DATABASE;
}

export function configurationBase() {
    chargerEnv();
    if (process.env.DATABASE_URL) return { connectionString: process.env.DATABASE_URL };
    if (estMysql()) {
        return {
            host: process.env.DB_HOST,
            port: Number(process.env.DB_PORT || 3306),
            database: process.env.DB_NAME,
            user: process.env.DB_USER,
            password: process.env.DB_PASSWORD,
        };
    }
    return {
        host: process.env.DB_HOST || '127.0.0.1',
        port: Number(process.env.DB_PORT || 5432),
        database: process.env.DB_DATABASE,
        user: process.env.DB_USERNAME,
        password: process.env.DB_PASSWORD,
    };
}

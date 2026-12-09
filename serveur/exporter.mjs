import { writeFileSync } from 'node:fs';
import { lire, fermer } from './base.js';

const cabinet = 1;
const copie = {};

copie.cabinets = (await lire(null, (client) => client.query(
    'SELECT id, nom, code_invitation FROM cabinets ORDER BY id',
))).rows;
copie.users = (await lire(null, (client) => client.query(
    'SELECT id, name, email, password, role, status, cabinet_id, modules, motif_blocage FROM users ORDER BY id',
))).rows;
copie.clients = (await lire(cabinet, (client) => client.query(
    'SELECT id, nom, forme, type_personne, matricule_fiscal, mission, gerant_nom, denomination_commerciale, cabinet_id FROM clients ORDER BY id',
))).rows;
copie.echeances = (await lire(cabinet, (client) => client.query(
    'SELECT id, intitule, date_echeance, accomplie_le, client_id, cabinet_id FROM echeances ORDER BY id',
))).rows;
copie.ecritures = (await lire(cabinet, (client) => client.query(
    'SELECT id, journal, date, libelle, deleted_at, client_id, cabinet_id FROM ecritures ORDER BY id',
))).rows;
copie.ecriture_lignes = (await lire(cabinet, (client) => client.query(
    'SELECT id, ecriture_id, compte, debit, credit, cabinet_id FROM ecriture_lignes ORDER BY id',
))).rows;
copie.documents = (await lire(cabinet, (client) => client.query(
    'SELECT id, nom, categorie, chemin, taille, date, cabinet_id FROM documents ORDER BY id',
))).rows;
copie.paies = (await lire(cabinet, (client) => client.query(
    'SELECT id, mois, statut, type, libelle, client_id, totaux, cabinet_id FROM paies ORDER BY id',
))).rows;

const chemin = new URL('../../travail/copie-lecture.json', import.meta.url);
writeFileSync(chemin, JSON.stringify(copie));
for (const [table, lignes] of Object.entries(copie)) console.log(`${table} ${lignes.length}`);
await fermer();

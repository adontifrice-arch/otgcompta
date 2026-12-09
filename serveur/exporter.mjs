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
    'SELECT id, client_id, nom, categorie, chemin, taille, date, origine, partage, traite_at, cabinet_id FROM documents ORDER BY id',
))).rows;
copie.paies = (await lire(cabinet, (client) => client.query(
    'SELECT id, mois, statut, type, libelle, client_id, totaux, cabinet_id FROM paies ORDER BY id',
))).rows;
const suites = {
    factures: 'id, type, numero, client_id, date, echeance, tva_taux, timbre, statut, cabinet_id',
    facture_lignes: 'id, facture_id, designation, quantite, prix_unitaire, ordre, cabinet_id',
    notes_frais: 'id, date, description, montant, rembourse, client_id, cabinet_id',
    depenses: 'id, date, fournisseur, ht, tva, cabinet_id',
    rendez_vous: 'id, client_id, objet, date, heure, statut, cabinet_id',
    notes_internes: 'id, type, titre, date, fait, cabinet_id',
    immobilisations: 'id, client_id, nature, designation, date_mise_service, valeur_origine, cabinet_id',
    liasses: 'id, client_id, annee, cabinet_id',
    declarations: 'id, client_id, type, periode, statut, cabinet_id',
    missions_audit: 'id, client_id, annee, type, statut, cabinet_id',
    constats_audit: 'id, client_id, annee, titre, gravite, statut, cabinet_id',
    actes: 'id, client_id, type, titre, date, cabinet_id',
    associes: 'id, client_id, nom, parts, apport, type_personne, cabinet_id',
    salaries: 'id, client_id, nom, poste, salaire_base, cabinet_id',
    depots_rne: 'id, client_id, exercice, statut, cabinet_id',
    releves: 'id, client_id, nom_fichier, compte_banque, journal, cabinet_id',
};
for (const [table, colonnes] of Object.entries(suites)) {
    copie[table] = (await lire(cabinet, (client) => client.query(`SELECT ${colonnes} FROM ${table} ORDER BY id`))).rows;
}

const chemin = new URL('../../travail/copie-lecture.json', import.meta.url);
writeFileSync(chemin, JSON.stringify(copie));
for (const [table, lignes] of Object.entries(copie)) console.log(`${table} ${lignes.length}`);
await fermer();

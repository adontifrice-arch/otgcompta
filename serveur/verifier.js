import { lire, fermer, ecritureRefusee } from './base.js';
import { TEMOIN, montant } from './temoin.js';

const cabinet = Number(process.env.CABINET_TEMOIN || 1);

const ligne = await lire(cabinet, (client) => client.query(`
    SELECT
        (SELECT count(*) FROM clients) AS clients,
        (SELECT count(*) FROM ecritures) AS ecritures,
        (SELECT count(*) FROM ecriture_lignes) AS lignes,
        (SELECT coalesce(sum(debit), 0) FROM ecriture_lignes) AS debit,
        (SELECT coalesce(sum(credit), 0) FROM ecriture_lignes) AS credit,
        (SELECT count(*) FROM paies) AS paies,
        (SELECT coalesce(sum((totaux->>'net')::numeric), 0) FROM paies) AS net,
        (SELECT count(*) FROM documents) AS documents
`)).then((r) => r.rows[0]);

const lu = {
    clients: Number(ligne.clients),
    ecritures: Number(ligne.ecritures),
    lignes: Number(ligne.lignes),
    debit: montant(ligne.debit),
    credit: montant(ligne.credit),
    paies: Number(ligne.paies),
    net: montant(ligne.net),
    documents: Number(ligne.documents),
};

const ecarts = Object.keys(TEMOIN).filter((cle) => String(lu[cle]) !== String(TEMOIN[cle]));
for (const cle of Object.keys(TEMOIN)) console.log(`${cle} ${lu[cle]}`);

const refuse = await ecritureRefusee(
    "INSERT INTO clients (nom, cabinet_id) VALUES ('ne-pas-ecrire', $1)",
    [cabinet],
);
if (!refuse) {
    console.error('ECRITURE_AUTORISEE');
    await fermer();
    process.exit(2);
}
console.log('ECRITURE_REFUSEE');

if (ecarts.length) {
    console.error(`ECART ${ecarts.join(',')}`);
    await fermer();
    process.exit(1);
}
console.log('TEMOIN_OK');
await fermer();

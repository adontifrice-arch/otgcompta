/** Totaux du fichier SQLite gelé, cabinet Amine Boudaya. Le serveur Node ne les réécrit pas. */
export const TEMOIN = {
    clients: 5,
    ecritures: 2034,
    lignes: 4782,
    debit: '2081775.297',
    credit: '2081775.297',
    paies: 3,
    net: '2231.437',
    documents: 11,
};

export function montant(valeur) {
    return Number(valeur || 0).toFixed(3);
}

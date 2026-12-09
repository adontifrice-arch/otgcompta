const CSS = `
:root { color-scheme: light; --encre:#1e293b; --fond:#f3f6f7; --brand:#0b6e7f; --brand-950:#0b1f26; --ligne:#e2e8f0; }
* { box-sizing: border-box; }
body { margin:0; font-family:"IBM Plex Sans", sans-serif; background:var(--fond); color:var(--encre); }
a { color: var(--brand); text-decoration: none; }
.invite { min-height:100vh; display:grid; grid-template-columns: 1fr; }
@media (min-width: 960px) { .invite { grid-template-columns: 1fr 1fr; } }
.panneau { display:none; background:var(--brand-950); color:#fff; padding:48px; }
@media (min-width: 960px) { .panneau { display:flex; flex-direction:column; justify-content:space-between; } }
.marque { font-weight:600; }
.sous { color:#a9dde6; font-size:12px; }
.formulaire { display:flex; align-items:center; justify-content:center; padding:24px; }
.boite { width:100%; max-width:24rem; }
h1 { font-size:1.5rem; margin:0; }
.aide { color:#64748b; font-size:14px; }
label { display:block; margin-top:16px; font-size:14px; }
input { width:100%; margin-top:6px; border:1px solid #cbd5e1; border-radius:12px; padding:10px 12px; font:inherit; }
button, .bouton { border:0; border-radius:12px; background:var(--brand); color:#fff; padding:10px 14px; font:inherit; cursor:pointer; }
.erreur { background:#fff1f2; color:#9f1239; border:1px solid #fecdd3; border-radius:12px; padding:12px; margin-bottom:16px; }
.cocher { display:flex; gap:8px; align-items:center; margin:16px 0; font-size:14px; color:#475569; }
.cocher input { width:auto; }
.app { display:grid; grid-template-columns: 16rem 1fr; min-height:100vh; }
aside { background:var(--brand-950); color:#fff; padding:20px 12px; }
.section { margin:18px 0 8px; padding:0 12px; font-size:11px; letter-spacing:.04em; text-transform:uppercase; color:#ffffff66; }
.lien { display:block; padding:8px 12px; border-radius:10px; color:#d4eef2; }
.lien.actif, .lien:hover { background:#ffffff14; color:#fff; }
main { padding:28px; }
.bandeau { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
.alerte { background:#ecfeff; border:1px solid #a5f3fc; color:#155e75; border-radius:12px; padding:12px 14px; margin-bottom:18px; }
.cartes { display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:12px; }
.carte { background:#fff; border:1px solid var(--ligne); border-radius:16px; padding:16px; }
.etiquette { color:#64748b; font-size:13px; }
.nombre { font-size:1.6rem; font-weight:600; margin-top:4px; }
table { width:100%; border-collapse:collapse; background:#fff; border-radius:16px; overflow:hidden; }
th, td { text-align:left; padding:10px 12px; border-bottom:1px solid var(--ligne); font-size:14px; }
th { color:#64748b; font-weight:600; }
.vide { color:#64748b; }
`;

export function echap(valeur) {
    return String(valeur ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

export function dt(valeur) {
    return Number(valeur || 0).toLocaleString('fr-FR', { minimumFractionDigits: 3, maximumFractionDigits: 3 });
}

export function dateFr(valeur) {
    if (!valeur) return '—';
    const texte = String(valeur).slice(0, 10);
    const [a, m, j] = texte.split('-');
    return a && m && j ? `${j}/${m}/${a}` : echap(texte);
}

export function table(entetes, lignes) {
    if (!lignes.length) return '<p class="vide">Aucune ligne.</p>';
    const tete = entetes.map((e) => `<th>${echap(e)}</th>`).join('');
    const corps = lignes.map((ligne) => `<tr>${ligne.map((cellule) => `<td>${cellule == null ? '' : (String(cellule).startsWith('<') ? cellule : echap(cellule))}</td>`).join('')}</tr>`).join('');
    return `<table><thead><tr>${tete}</tr></thead><tbody>${corps}</tbody></table>`;
}

function documentHtml(titre, corps) {
    return `<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>${echap(titre)}</title><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap"><style>${CSS}</style></head><body>${corps}</body></html>`;
}

export function pageConnexion(erreur, csrf = '') {
    return documentHtml('Connexion', `
        <div class="invite">
            <section class="panneau">
                <div><div class="marque">Cabinet</div><div class="sous">Expertise comptable · Audit · Conseil</div></div>
                <div><h2>Tous les dossiers du cabinet, au même endroit.</h2><p>Cette copie lit les dossiers déjà enregistrés. Elle ne les modifie pas.</p></div>
            </section>
            <section class="formulaire"><div class="boite">
                ${erreur ? `<div class="erreur">${echap(erreur)}</div>` : ''}
                <h1>Connexion</h1>
                <p class="aide">Accédez à l’espace de gestion du cabinet.</p>
                <form method="POST" action="/connexion">
                    <input type="hidden" name="csrf" value="${echap(csrf)}">
                    <label>Adresse e-mail<input name="email" type="email" required autocomplete="username"></label>
                    <label>Mot de passe<input name="password" type="password" required autocomplete="current-password"></label>
                    <label class="cocher"><input type="checkbox" name="remember"> Rester connecté</label>
                    <button type="submit">Se connecter</button>
                </form>
            </div></section>
        </div>`);
}

export function pageInterieure({ titre, contenu, menu, session, csrf }) {
    const navigation = menu.map(([section, items]) => `
        <div class="section">${echap(section)}</div>
        ${items.map((item) => `<a class="lien${item.actif ? ' actif' : ''}" href="${echap(item.href)}">${echap(item.label)}</a>`).join('')}
    `).join('');
    return documentHtml(titre, `
        <div class="app">
            <aside>
                <div class="marque">Cabinet</div>
                <div class="sous">Lecture seule</div>
                ${navigation}
            </aside>
            <main>
                <div class="bandeau">
                    <h1>${echap(titre)}</h1>
                    <form method="POST" action="/deconnexion">
                        <input type="hidden" name="csrf" value="${echap(csrf)}">
                        <span>${echap(session.name)} · ${echap(session.roleLibelle)}</span>
                        <button type="submit">Se déconnecter</button>
                    </form>
                </div>
                <div class="alerte">Lecture seule. Aucune saisie n’est enregistrée par cette copie.</div>
                ${contenu}
            </main>
        </div>`);
}

export function pageTexte(titre, contenu) {
    return documentHtml(titre, `<main style="padding:32px"><h1>${echap(titre)}</h1>${contenu}</main>`);
}

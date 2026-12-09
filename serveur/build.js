import { spawnSync } from 'node:child_process';
import { existsSync } from 'node:fs';

const vite = 'node_modules/vite/bin/vite.js';
if (!existsSync(vite)) {
    console.log('Les assets Vite ne sont pas installés. Le serveur Node démarre sans eux.');
    process.exit(0);
}
const resultat = spawnSync(process.execPath, [vite, 'build'], { stdio: 'inherit' });
process.exit(resultat.status ?? 1);

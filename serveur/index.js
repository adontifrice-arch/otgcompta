import { createServer } from 'node:http';
import { traiter } from './app.js';
import { chargerEnv } from './env.js';

chargerEnv();
const port = Number(process.env.PORT || 3000);
createServer((req, res) => {
    traiter(req, res).catch((erreur) => {
        console.error(erreur.message);
        if (!res.headersSent) {
            res.writeHead(500, { 'content-type': 'text/plain; charset=utf-8' });
            res.end('Le service est indisponible.');
        }
    });
}).listen(port, '0.0.0.0');

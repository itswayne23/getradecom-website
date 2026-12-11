import { execFileSync } from 'node:child_process';
import { mkdirSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = dirname(fileURLToPath(import.meta.url));
const root = resolve(__dirname, '..');
const inputCss = resolve(root, 'app/styles/input.css');
const outputCss = resolve(root, 'public/assets/css/app.css');
const cliBin = resolve(root, 'node_modules/@tailwindcss/cli/dist/index.mjs');

mkdirSync(dirname(outputCss), { recursive: true });

execFileSync(process.execPath, [cliBin, '-i', inputCss, '-o', outputCss, '--minify'], {
    cwd: root,
    stdio: 'inherit',
});

console.log(`Built ${outputCss}`);

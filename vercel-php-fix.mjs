import { readFile, writeFile } from 'node:fs/promises';
import { join } from 'node:path';

const runtimeFile = process.argv[2] ?? join(process.cwd(), '.vercel', 'builders', 'node_modules', 'vercel-php', 'dist', 'index.js');

if (process.env.VERCEL === '1' || process.argv[2]) {
    const source = await readFile(runtimeFile, 'utf8');
    const oldHandler = /handler\s*:\s*(['"])launcher\.launcher\1/g;
    const fixedHandler = /handler\s*:\s*(['"])launcher\.js\1/;

    if (oldHandler.test(source)) {
        const patched = source.replace(oldHandler, "handler: 'launcher.js'");
        await writeFile(runtimeFile, patched);
        console.log('PHP runtime launcher adjusted for Vercel.');
    } else if (fixedHandler.test(source)) {
        console.log('PHP runtime launcher is already compatible.');
    } else {
        throw new Error('Unable to locate the PHP runtime launcher; check the Vercel build log.');
    }
}

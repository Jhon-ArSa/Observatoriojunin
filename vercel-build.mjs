import { cp, lstat } from 'node:fs/promises';
import { extname } from 'node:path';

await cp('public', 'dist', {
    recursive: true,
    filter: async (source) => {
        const entry = await lstat(source);

        return ! entry.isSymbolicLink() && extname(source).toLowerCase() !== '.php';
    },
});

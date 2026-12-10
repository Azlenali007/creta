import { spawn } from 'child_process';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

console.log('Starting PHP Built-in Development Server on port 3000...');
const phpServer = spawn('/usr/bin/php8.2', ['-S', '0.0.0.0:3000', '-t', __dirname], {
  stdio: 'inherit'
});

phpServer.on('error', (err) => {
  console.error('Failed to start PHP server:', err);
});

phpServer.on('close', (code) => {
  console.log(`PHP server process exited with code ${code}`);
});

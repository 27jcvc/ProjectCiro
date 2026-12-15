// Node reinicia este archivo al cambiar una vista, un script o el tema.
// output.css queda fuera de las rutas vigiladas para evitar un bucle de compilación.
const { execFileSync } = require('node:child_process');
execFileSync(process.execPath, ['--run', 'build:css'], { cwd: __dirname, stdio: 'inherit' });

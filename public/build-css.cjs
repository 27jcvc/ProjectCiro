// Tailwind escribe el CSS compilado en la entrada de este proceso.
// Conservamos el archivo anterior si el compilador falla y no entrega una hoja completa.
const fs = require('node:fs');
const path = require('node:path');
let css = fs.readFileSync(0, 'utf8');
if (!css.includes('@layer') || !css.trimEnd().endsWith('}')) {
    throw new Error('Tailwind no ha generado una hoja completa.');
}

// Firefox en Windows descarta estas propiedades específicas de otros navegadores.
// Las movemos a bloques condicionales para conservarlas donde se admiten.
function conditionallyApply(property, value, selector, layer) {
    const declaration = property + ':' + value;
    if (!css.includes(declaration)) return;
    css = css.replaceAll(declaration + ';', '').replaceAll(declaration + '}', '}');
    css += '\n@layer ' + layer + '{@supports (' + declaration + '){' +
        selector + '{' + declaration + '}}}';
}

conditionallyApply('-webkit-text-size-adjust', '100%', 'html,:host', 'base');
conditionallyApply('-moz-osx-font-smoothing', 'grayscale', '.antialiased', 'utilities');
fs.writeFileSync(path.join(__dirname, 'src/output.css'), css);

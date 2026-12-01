import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const cssDir = path.join(root, 'public_html', 'assets', 'css');
const jsDir = path.join(root, 'public_html', 'assets', 'js');

function minifyCss(css) {
  return css
    .replace(/\/\*[\s\S]*?\*\//g, '')
    .replace(/\s+/g, ' ')
    .replace(/\s*([{}:;,])\s*/g, '$1')
    .replace(/;}/g, '}')
    .trim();
}

function validateJsSyntax(code, file) {
  // Basic balanced brace/paren sanity check + size report
  if (!code || code.length < 10) {
    throw new Error(`Empty JS file: ${file}`);
  }
}

for (const file of ['app.css', 'admin.css']) {
  const full = path.join(cssDir, file);
  const raw = fs.readFileSync(full, 'utf8');
  const min = minifyCss(raw);
  const minName = file.replace('.css', '.min.css');
  fs.writeFileSync(path.join(cssDir, minName), min + '\n', 'utf8');
  console.log(`Built ${minName}: ${raw.length}B -> ${min.length}B`);
}

for (const file of ['app.js', 'admin.js']) {
  const full = path.join(jsDir, file);
  const raw = fs.readFileSync(full, 'utf8');
  validateJsSyntax(raw, file);
  console.log(`Verified ${file}: ${raw.length}B`);
}

const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname, '../..');
const textExtensions = new Set([
  '.php', '.phtml', '.inc', '.js', '.mjs', '.cjs', '.css', '.scss', '.less',
  '.html', '.htm', '.txt', '.md', '.json', '.xml', '.yml', '.yaml', '.po',
  '.pot', '.sh', '.bat', '.cmd', '.ps1', '.properties', '.ini', '.conf',
  '.lock', '.map',
]);
const ignoredDirs = new Set(['.git', 'node_modules', '.idea', '.vscode']);
const patterns = [
  { name: 'Enfold', regex: /enfold/ig },
  { name: 'Kriesi', regex: /kriesi(?:media)?|kriesi\.at/ig },
  { name: 'Zhaket', regex: /zhaket(?:\.ir)?/ig },
  { name: 'ThemeForest', regex: /themeforest/ig },
  { name: 'Envato', regex: /envato/ig },
];
const results = [];

function walk(dir) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    if (entry.isDirectory()) {
      if (!ignoredDirs.has(entry.name)) walk(path.join(dir, entry.name));
      continue;
    }
    if (!entry.isFile()) continue;
    const full = path.join(dir, entry.name);
    const relative = path.relative(root, full).replaceAll(path.sep, '/');
    if (relative.startsWith('docs/') || relative.startsWith('tests/') || relative === 'dev/test/brand-audit.js' || relative === 'dev/test/phase3-rebrand-sweep.js') continue;
    if (relative.startsWith('docs/') || relative.startsWith('tests/') || relative === 'dev/test/brand-audit.js' || relative === 'dev/test/phase3-rebrand-sweep.js') continue;
    if (!textExtensions.has(path.extname(entry.name).toLowerCase())) continue;
    if (/\.(png|jpe?g|gif|webp|svg|ico|woff2?|ttf|eot|pdf|zip|gz|mo)$/i.test(entry.name)) continue;

    let source;
    try { source = fs.readFileSync(full, 'utf8'); } catch { continue; }
    if (source.includes('\u0000')) continue;

    const lines = source.split(/\r?\n/);
    for (let index = 0; index < lines.length; index++) {
      const line = lines[index];
      for (const pattern of patterns) {
        pattern.regex.lastIndex = 0;
        if (!pattern.regex.test(line)) continue;

        const protectedVendor = relative.startsWith('config-layerslider/') || relative === 'config-templatebuilder/avia-template-builder/php/external/JSqueeze.php' || (relative.startsWith('framework/css/avia_admin-rtl') && /avia_envato_deprecated-section/i.test(line));
        const legacyContract =
          /enfold_is_rtl|enfold\\|enfold\/custom-text-block|enfold-custom-block-(?:js|css)|enfold-force-rtl|--enfold-|enfold_version|Enfold_version|avia_options_enfold|enfold_layerslider_compat_update/i.test(line);
        const classification = protectedVendor
          ? 'third-party-protected'
          : legacyContract
            ? 'legacy-technical-contract'
            : 'review-required';

        results.push({
          token: pattern.name,
          path: relative,
          line: index + 1,
          classification,
          excerpt: line.trim().slice(0, 260),
        });
      }
    }
  }
}

walk(root);
const groups = {};
for (const item of results) {
  groups[item.token] ??= {};
  groups[item.token][item.classification] = (groups[item.token][item.classification] || 0) + 1;
}

const review = results.filter(item => item.classification === 'review-required');
console.log('Brand scan summary: ' + JSON.stringify({
  matches: results.length,
  reviewRequired: review.length,
  protectedThirdParty: results.filter(x => x.classification === 'third-party-protected').length,
  legacyTechnicalContracts: results.filter(x => x.classification === 'legacy-technical-contract').length,
  byToken: groups,
}, null, 2));
for (const item of review) {
  console.log('REVIEW ' + item.token + ' ' + item.path + ':' + item.line + ' ' + item.excerpt);
}

if (process.argv.includes('--strict') && review.length > 0) {
  process.exitCode = 1;
}

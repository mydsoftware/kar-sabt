#!/usr/bin/env node
'use strict';

const fs = require('node:fs');
const path = require('node:path');
const { execFileSync } = require('node:child_process');

const root = path.resolve(__dirname, '../..');
const apply = process.argv.includes('--apply');
const extensions = new Set([
  '.php', '.phtml', '.inc', '.js', '.mjs', '.cjs', '.css', '.scss', '.less',
  '.html', '.htm', '.txt', '.md', '.json', '.xml', '.yml', '.yaml', '.po',
  '.pot', '.sh', '.bat', '.cmd', '.ps1', '.properties', '.ini', '.conf', '.map',
]);
const skipped = [
  p => p.startsWith('docs/'),
  p => p.startsWith('tests/'),
  p => p.startsWith('config-layerslider/LayerSlider/'),
  p => p === 'config-templatebuilder/avia-template-builder/php/external/JSqueeze.php',
  p => p === 'dev/test/brand-audit.js',
  p => p === 'dev/test/phase3-rebrand-sweep.js',
  p => p === 'framework/php/auto-updates/class-avia-theme-data-updater.php',
  p => p === 'includes/admin/update_scripts/v4_0.php',
  p => p === 'wpml-config.xml',
  p => p.endsWith('.svg') || /\.(png|jpe?g|gif|webp|ico|woff2?|ttf|eot|pdf|zip|gz|mo)$/i.test(p),
];

const protectedTokens = [
  'Enfold_version',
  'enfold_version',
  'avia_options_enfold_child',
  'avia_options_enfold',
  'enfold_layerslider_compat_update',
  'enfold/custom-text-block',
  'enfold-custom-block-js',
  'enfold-custom-block-css',
  '--enfold-',
];

function transform(relative, input) {
  if (!/enfold|kriesi/i.test(input)) return input;
  const eol = input.includes('\r\n') ? '\r\n' : '\n';
  let source = input;
  const protectedValues = [];
  for (const token of protectedTokens) {
    const placeholder = '__KARSABT_PRESERVE_' + protectedValues.length + '__';
    protectedValues.push([placeholder, token]);
    source = source.split(token).join(placeholder);
  }

  source = source.replace(/enfold-force-rtl/ig, '__KARSABT_FORCE_RTL__');
  source = source.replace(/EnfoldSans/g, 'KarSabtSans');
  source = source.replace(/\\enfold\\styling/ig, '\\karsabt\\styling');
  source = source.replace(/enfold\\styling/ig, 'karsabt\\styling');
  source = source.replace(/functions-enfold\.php/ig, 'functions-karsabt.php');
  source = source.replace(/ENFOLD_MINIFY_TASK/g, 'KARSABT_MINIFY_TASK');
  source = source.replace(/minifyEnfold\.js/g, 'minifyKarSabt.js');

  const lines = source.split(/\r?\n/);
  const output = [];
  for (let line of lines) {
    if (/['"]url['"]\s*=>\s*['"]https?:\/\/(?:www\.)?kriesi\.at\/documentation\/enfold/i.test(line)) {
      continue;
    }

    if (/<a\s+href=['"]https?:\/\/(?:www\.)?kriesi\.at\/documentation\/enfold\/[^'"]+['"][^>]*>/i.test(line)) {
      line = line
        .replace(/<a\s+href=['"]https?:\/\/(?:www\.)?kriesi\.at\/documentation\/enfold\/[^'"]+['"][^>]*>/ig, '')
        .replace(/<\/a>/ig, '');
    }

    line = line
      .replace(/https?:\/\/(?:www\.)?kriesi\.at\/[^\s'"]*/ig, '')
      .replace(/https?:\/\/github\.com\/KriesiMedia\/[^\s'"]*/ig, '')
      .replace(/https?:\/\/wpml\.org\/(?:errata|forums)\/[^\s'"]*enfold[^\s'"]*/ig, '');

    line = line
      .replace(/\bEnfold\b/g, 'Kar-Sabt')
      .replace(/\bKriesi\b/ig, 'MYD Software');

    const commentAt = line.search(/\/\*|\/\/|^\s*\*/);
    if (commentAt >= 0) {
      line = line.slice(0, commentAt) + line.slice(commentAt).replace(/\benfold\b/ig, 'Kar-Sabt');
    }

    if (/^\s*(?:\/\*|\/\/|\*|#)\s*(?:\*\/)?\s*$/.test(line)) {
      continue;
    }
    output.push(line);
  }

  source = output.join(eol);
  for (const [placeholder, token] of protectedValues) {
    source = source.split(placeholder).join(token);
  }
  source = source.split('__KARSABT_FORCE_RTL__').join(
    relative.endsWith('.css') ? ':is(.karsabt-force-rtl, .enfold-force-rtl)' : 'karsabt-force-rtl'
  );
  return source;
}

const tracked = execFileSync('git', ['ls-files', '-z'], { cwd: root, encoding: 'utf8' })
  .split('\0')
  .filter(Boolean);

const changed = [];
for (const relative of tracked) {
  if (skipped.some(test => test(relative))) continue;
  if (!extensions.has(path.extname(relative).toLowerCase())) continue;

  const full = path.join(root, relative);
  let input;
  try { input = fs.readFileSync(full, 'utf8'); } catch { continue; }
  if (input.includes('\u0000')) continue;

  const output = transform(relative, input);
  if (output === input) continue;

  changed.push({ relative, full, before: input, after: output });
  if (apply) fs.writeFileSync(full, output, 'utf8');
}

console.log(JSON.stringify({
  mode: apply ? 'apply' : 'dry-run',
  changedFiles: changed.length,
  changedPaths: changed.map(item => item.relative),
}, null, 2));

if (!apply && changed.length) {
  for (const item of changed.slice(0, 20)) {
    const before = item.before.split(/\\r?\\n/);
    const after = item.after.split(/\\r?\\n/);
    let shown = 0;
    for (let index = 0; index < Math.max(before.length, after.length) && shown < 2; index++) {
      if (before[index] !== after[index]) {
        console.log('CHANGE ' + item.relative + ':' + (index + 1));
        console.log('- ' + (before[index] || ''));
        console.log('+ ' + (after[index] || ''));
        shown++;
      }
    }
  }
  console.log('Run with --apply only after reviewing the proposed file list.');
}

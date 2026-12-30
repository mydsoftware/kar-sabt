const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const css = require('../gulpfile_data_css.js');
const js = require('../gulpfile_data_js.js');
const gulpTasks = require('../gulpfile.js');
const packageJson = JSON.parse(fs.readFileSync(path.join(__dirname, '..', 'package.json'), 'utf8'));
const bundlePackage = JSON.parse(fs.readFileSync(path.join(__dirname, '..', 'package_bundle_gulp.json'), 'utf8'));

test('Kar-Sabt build metadata is rebranded and testable', () => {
  assert.equal(packageJson.name, 'kar-sabt-build-tools');
  assert.equal(packageJson.author, 'MYD Software');
  assert.equal(packageJson.scripts.test, 'node --test');
  assert.equal(packageJson.engines.node, '>=18');
});

test('bundled build manifest has independent Kar-Sabt metadata and executable scripts', () => {
  assert.equal(bundlePackage.name, 'kar-sabt-build-bundle');
  assert.equal(bundlePackage.author, 'MYD Software');
  assert.equal(bundlePackage.scripts.test, 'node --test');
  assert.equal(bundlePackage.scripts.gbuild, 'gulp minifyKarSabt');
  assert.equal(bundlePackage.devDependencies.gulp, '5.0.1');
});

test('CSS build configuration exports non-empty groups', () => {
  assert.ok(Object.keys(css.foldersCSS).length > 0);
  assert.ok(Object.keys(css.filegroupsCSS).length > 0);
  assert.ok(Object.keys(css.modulesCSS).length > 0);
  for (const [group, files] of Object.entries(css.filegroupsCSS)) {
    assert.ok(Array.isArray(files), `CSS group ${group} must be an array`);
    assert.ok(files.length > 0, `CSS group ${group} must not be empty`);
    assert.ok(css.foldersCSS[group], `CSS group ${group} must have a source folder`);
  }
});

test('JavaScript build configuration exports non-empty groups', () => {
  assert.ok(Object.keys(js.foldersJS).length > 0);
  assert.ok(Object.keys(js.filegroupsJS).length > 0);
  assert.ok(Object.keys(js.modulesJS).length > 0);
  for (const [group, files] of Object.entries(js.filegroupsJS)) {
    assert.ok(Array.isArray(files), `JS group ${group} must be an array`);
    assert.ok(files.length > 0, `JS group ${group} must not be empty`);
    assert.ok(js.foldersJS[group], `JS group ${group} must have a source folder`);
  }
});

test('Gulp build tasks load and expose the Kar-Sabt task entry points', () => {
  for (const task of [
    'minifyKarSabtCSS',
    'minifyKarSabtJS',
    'minifyKarSabt',
    'deleteKarSabtCSS',
    'deleteKarSabtJS',
    'deleteKarSabt',
  ]) {
    assert.equal(typeof gulpTasks[task], 'function', `Missing gulp task: ${task}`);
  }
});

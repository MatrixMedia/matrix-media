/**
 * Gulpfile — Matrix Media Theme Build
 *
 * Tasks:
 *   build  — Minify custom CSS/JS (excludes vendor/plugin files)
 *   watch  — Watch source files, rebuild on change
 *   clean  — Remove minified output
 *   dist   — Full production build → dist/matrix-media.zip
 */

const { src, dest, series, parallel, watch } = require( 'gulp' );
const cleanCSS     = require( 'gulp-clean-css' );
const terser       = require( 'gulp-terser' );
const rename       = require( 'gulp-rename' );
const del          = require( 'del' );
const zip          = require( 'gulp-zip' );

// Paths
const paths = {
    css: {
        src:  'assets/css/*.css',
        dest: 'assets/css/min/',
    },
    js: {
        src:  'assets/js/*.js',
        dest: 'assets/js/min/',
    },
    dist: {
        dest:  'dist/matrix-media',
        zip:   'dist/matrix-media.zip',
    },
};

// Files to exclude from the dist copy
const distExcludes = [
    '!node_modules/**',
    '!package.json',
    '!package-lock.json',
    '!gulpfile.js',
    '!.gitignore',
    '!dist/**',
    '!.agents/**',
    '!CLAUDE.md',
    '!AGENTS.md',
    '!.vscode/**',
    '!.idea/**',
    '!.zed/**',
    '!*.log',
    '!*.bak',
    '!*.backup',
    '!build/**',
    '!.phpunit.result.cache',
];

// ── Clean ────────────────────────────────────────────────────
function clean() {
    return del( [ paths.css.dest, paths.js.dest ] );
}

// ── CSS ──────────────────────────────────────────────────────
function css() {
    return src( paths.css.src )
        .pipe( cleanCSS( { level: 2 } ) )
        .pipe( rename( { suffix: '.min' } ) )
        .pipe( dest( paths.css.dest ) );
}

// ── JS ───────────────────────────────────────────────────────
function js() {
    return src( paths.js.src )
        .pipe( terser( { compress: { drop_console: true }, mangle: true } ) )
        .pipe( rename( { suffix: '.min' } ) )
        .pipe( dest( paths.js.dest ) );
}

// ── Watch ────────────────────────────────────────────────────
function watchFiles() {
    watch( paths.css.src, css );
    watch( paths.js.src, js );
}

// ── Dist: Clean ──────────────────────────────────────────────
function distClean() {
    return del( [ 'dist/' ] );
}

// ── Dist: Copy ───────────────────────────────────────────────
function distCopy() {
    return src( [ '**/*', ...distExcludes ], { dot: true } )
        .pipe( dest( paths.dist.dest ) );
}

// ── Dist: Zip ────────────────────────────────────────────────
function distZip() {
    return src( paths.dist.dest + '/**' )
        .pipe( zip( 'matrix-media.zip' ) )
        .pipe( dest( 'dist' ) );
}

// ── Export Tasks ─────────────────────────────────────────────
const build = series( clean, parallel( css, js ) );

exports.clean  = clean;
exports.css    = css;
exports.js     = js;
exports.build  = build;
exports.watch  = series( build, watchFiles );
exports.dist   = series( distClean, build, distCopy, distZip );
exports.default = build;

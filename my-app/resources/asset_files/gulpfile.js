const {src, dest, watch, parallel, series} = require('gulp');
const sass = require('gulp-dart-sass');
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');
const sourcemaps = require('gulp-sourcemaps');
const uglify = require('gulp-uglify');
const rename = require('gulp-rename');

const scssPath = 'scss/**/*.scss';
const jsPath = 'js/**/*.js';
const destinationPath = 'dist';

function css() {
  return src(scssPath)
    .pipe(sourcemaps.init({largeFile: true}))
    .pipe(sass({ 
      includePaths: ['./node_modules'], 
      outputStyle: 'compressed',
      // --- ADD THESE LINES BELOW ---
      quietDeps: true, // Silences warnings from FontAwesome/node_modules
      silenceDeprecations: ['legacy-js-api', 'import', 'global-builtin', 'slash-div', 'color-functions']
      // -----------------------------
    }).on('error', sass.logError))
    .pipe(postcss([autoprefixer()]))
    .pipe(rename({ suffix: '.min' }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest(destinationPath));
}

function js() {
  return src(jsPath)
    .pipe(sourcemaps.init({largeFile: true}))
    .pipe(uglify())
    .pipe(rename({ suffix: '.min' }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest(destinationPath));
}

function watcher() {
  watch(scssPath, css);
  watch(jsPath, js);
}

const build = parallel(css, js);

exports.css = css;
exports.js = js;
exports.build = build;
exports.watch = series(build, watcher);
exports.default = build;
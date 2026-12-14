const {src, dest, watch, parallel, series} = require('gulp');
const sass = require('sass');
const gulpSass = require('gulp-sass');
const Fiber = require('fibers');
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');
const sourcemaps = require('gulp-sourcemaps');
const uglify = require('gulp-uglify');
const rename = require('gulp-rename');

gulpSass.compiler = sass;

const scssPath = 'scss/**/*.scss';
const jsPath = 'js/**/*.js';
const destinationPath = 'dist';

function css() {
    return src(scssPath)
        .pipe(sourcemaps.init({largeFile: true}))
        .pipe(gulpSass({includePaths: ['./node_modules'], fiber: Fiber, outputStyle: 'compressed'}))
        .pipe(postcss([autoprefixer()]))
        .pipe(rename({ suffix: '.min' }))
        .pipe(sourcemaps.write("."))
        .pipe(dest(destinationPath))
}

function js() {
    return src(jsPath)
        .pipe(sourcemaps.init({largeFile: true}))
        .pipe(uglify())
        .pipe(rename({ suffix: '.min' }))
        .pipe(sourcemaps.write("."))
        .pipe(dest(destinationPath))
}

function watcher() {
    watch(scssPath, css);
    watch(jsPath, js);
}

const build = parallel([css, js]);

exports.css = css;
exports.js = js;
exports.build = build;

exports.watch = series([build, watcher]);

exports.default = build;

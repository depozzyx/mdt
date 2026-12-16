# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A WordPress 5.5.5 site for MDT Group (mdtgroup.com.ua), a Ukrainian flooring/interior-materials
company. The repo root **is** the WordPress installation itself (`index.php`, `wp-admin/`,
`wp-includes/`, `wp-config.php` all live at the top level) — there is no separate `public/` or
`web/` subfolder. All custom code lives in the theme at `wp-content/themes/mdt/`.

`wp-config.php` is tracked in git and contains real production DB credentials. Treat it as
sensitive; don't dump its contents into logs, commits, or shared output.

## Local development (Docker)

A Docker setup for running the site against a copy of the production database lives in `docker/`:

```bash
docker compose up -d --build     # start MariaDB + WordPress (PHP 7.4 + Apache)
```

Site is served at `http://localhost:8080`. Key pieces:

- `docker/wp-config-local.php` is bind-mounted **over** the real `wp-config.php` inside the
  container only — the tracked `wp-config.php` (production credentials) is never touched or
  overwritten. Local DB creds/host live there instead.
- The DB container auto-imports any `*.sql` dump placed at the repo root matching
  `docker-entrypoint-initdb.d` on first boot (see `docker-compose.yml`). `*.sql` is gitignored.
- `mod_expires` is deliberately **not** enabled in `docker/Dockerfile`, and
  `docker/no-cache.conf` forces `Cache-Control: no-store` for `.js`/`.css`. Production's
  `.htaccess` sets ~120-day caching on those files, which otherwise makes the browser silently
  keep serving stale assets after every local rebuild.
- `mod_headers` **must** stay enabled — the last block in the root `.htaccess`
  (`Header set Cache-Control "max-age=2592000"` for `.jpg`/`.jpeg`) isn't wrapped in
  `<IfModule mod_headers.c>` like the other blocks, so disabling that module causes a hard 500.
- Query the local DB (`mtgroup_new`, prefix `wp_`) without printing the password:
  `docker compose exec -T db sh -c 'mariadb --default-character-set=utf8mb4 -uroot -p"$MARIADB_ROOT_PASSWORD" mtgroup_new'`.
  `wp_posts` / `wp_postmeta` are MyISAM, so `ROLLBACK` undoes nothing — dry-run with `SELECT` first.

### Rebuilding theme assets for local use

Do **not** run a bare `npm run build` when iterating locally — use:

```bash
docker/rebuild-assets.sh
```

This builds the theme's webpack bundle *and* restores two things that a plain build wipes out
and can't regenerate from source (see `docker/vendor/`):

- `jquery.maskedinput.min.js` — manually vendored on production and loaded via a direct
  `<script>` tag in `footer.php`; it was never part of the webpack entry/source.
- `dist/style.css` — the committed SCSS source is **incomplete**. It's missing a chunk of rules
  that are live on production (confirmed by diffing against `mdtgroup.com.ua`'s actual inlined
  CSS — production's stylesheet is ~40% bigger than what this repo's SCSS builds, including the
  rule that hides the header's category mega-menu by default). Until the missing partials are
  found and committed, local dev uses production's real compiled CSS
  (`docker/vendor/style.css.prod-fallback`) instead of the from-source build.

`wp-content/uploads` is gitignored and not synced locally. Rather than copying the folder, every
request under `/wp-content/uploads/` for a file that doesn't exist on local disk (images added by
`content-pages.php` do) is 302-redirected straight to `mdtgroup.com.ua`'s real files
(`docker/000-default.conf`, which replaces the base image's default vhost — the rule lives directly
in the `<VirtualHost>` block, not a separate conf-available include, because a global rewrite rule
loaded that way was silently not applying to the vhost actually serving requests). This means local
pages render production's real images without syncing anything, but also that local dev always shows
whatever is currently live on production, not a point-in-time snapshot.

### Adding CSS or JS without touching the build

**Never deploy a locally built `dist/main.js` or `dist/style.css` to production.** Production still
runs the original 2021 `dist/main.js` (Autoptimize folds it into the page bundle), and the repo's
JS source is as incomplete as its SCSS. Edits to `src/js/main.js` therefore only matter for a
future full rebuild; anything that has to reach production goes in a standalone file instead:

- CSS → `assets/static/css/catalog.css`, loaded by its own `<link>` in `header.php` right after
  `dist/style.css`. Keep it small; it is a workaround, not a home for new styling.
- JS → `assets/static/js/*.js` (e.g. `steps-hover.js`), loaded by a `<script>` tag in `footer.php`
  after `jquery.maskedinput.min.js`. Wrap code in `jQuery(function ($) { … })`.

Both are safe from `npm run build` (`CleanWebpackPlugin` only cleans `dist/`). The long-term fix is
still to recover the missing source.

Behaviour baked into the production bundle has to be worked around from markup or a static file.
Example: the bundle delegates `click` on `.nav__cat-item-header a` from `document` and always calls
`preventDefault()` (accordion toggle), so header-menu branches without subcategories carry
`onclick="event.stopPropagation()"` in `header.php` to stay real links.

## Catalogue migration tool

`wp-content/themes/mdt/tools/catalog-migration.php` builds the six-branch category tree
(renames, reparents, new categories with their WPML twins, `menu_order`, `cat__subtitle`, ACF
location-rule patches, WPML string translations). It is a **local dev tool and is never run on
production** — the finished local database is exported and imported over the production one.

```bash
docker compose exec wordpress php wp-content/themes/mdt/tools/catalog-migration.php            # dry run
docker compose exec wordpress php wp-content/themes/mdt/tools/catalog-migration.php --apply
```

It is idempotent: a second run reports zero actions. That matters because the intended cutover is
to pull a **fresh** production dump, import it locally, re-run the script against it, verify, and
ship that — rather than shipping a stale snapshot and losing everything published since.

Before exporting for production, purge local artefacts that would otherwise travel with the DB:
`wp_options.wpml_language_switcher_template_objects` (autoloaded, holds `/var/www/html` paths and a
localhost URL), `wp_options.otgs-installer-log` (also holds localhost URLs), all `_transient_%` /
`_site_transient_%` rows, and the Rank Math sitemap cache. Then confirm nothing else leaked:
`SELECT COUNT(*) FROM wp_posts WHERE post_content LIKE '%localhost:8080%'` must be 0.
`siteurl`/`home` are safe — the Docker override uses `WP_HOME`/`WP_SITEURL` constants and never
writes to the DB. Note also that SeoShield keeps live production data in its own `ss_*` tables
(`ss_images_for_sitemap`, `ss_bigram_*`), which a wholesale replace would overwrite.

Shipping the local DB wholesale is only safe while the production DB hasn't changed since the last
import (otherwise re-run the tools against a fresh production dump first). Export with the
`wordpress` container stopped, after rewriting `wp_posts.guid` from `http://localhost:8080` to
`https://mdtgroup.com.ua`, and leave the SeoShield tables out:

```bash
docker compose exec -T db sh -c 'mariadb-dump --single-transaction --default-character-set=utf8mb4 \
  --ignore-table=mtgroup_new.ss_bigram_rus_pages --ignore-table=mtgroup_new.ss_bigram_ukr_pages \
  --ignore-table=mtgroup_new.ss_images_for_sitemap -uroot -p"$MARIADB_ROOT_PASSWORD" mtgroup_new' \
  | sed '1{/enable the sandbox mode/d;}' > backups/<name>.sql
```

(The `sed` drops MariaDB's `/*!999999\- enable the sandbox mode */` first line, which older
MySQL/phpMyAdmin imports reject.) Theme files and new `wp-content/uploads/mdt-content/` images go
up separately; after both, clear WP Fastest Cache. The ad-hoc `*.sql` patch files at the repo root
are one-off local edits already contained in any later full dump — don't import them on top of one.

## English (EN) language tools

English is the third WPML language (`/en/`), built locally and shipped in the same DB export as the
catalogue change. Two more local-only CLI tools, same `--apply` / dry-run convention, both
idempotent:

- `tools/en-setup.php` — activates `en`, then the site chrome: WPML theme strings, the ACF options
  page (`options_en_*`), EN nav menus, EN Contact Form 7 translations and Rank Math's title/description
  templates. It also repairs those templates' source language: they were Russian text stored as the
  Ukrainian original, so it writes Ukrainian into the option and keeps the Russian as a `ru` translation
  (`seo_source` in `chrome.json`). English text for all of it is in `tools/i18n-en/chrome.json`, keyed by the Ukrainian
  source text.
- `tools/en-translate.php` — creates the EN twin of every published uk post (8 content types, via
  `$sitepress->make_duplicate()`, categories parent-first), their EN attachment twins, then writes
  English text and slugs. Text comes from `tools/i18n-en/dict/NNN.json`: `{md5(uk source): {uk, en}}`,
  keyed by source string rather than post id so it survives a fresh production dump. Slug overrides go
  in `tools/i18n-en/slugs.json` (empty value → `sanitize_title(<English title>)`). `--stats` shows
  untranslated strings; `--export` adds new uk strings to the bundles without touching filled ones.
  Keys are `md5(trim(uk))`, so when uk text changes in the DB the entry must be **re-keyed**, not
  just edited, or it stops matching. Text values keep their CRLF line breaks; write the files as
  `json.dumps(…, ensure_ascii=False, indent=4) + '\n'` to avoid whole-file diffs.

Cutover order after `catalog-migration.php --apply`: `en-setup --apply` → `en-translate --apply`
→ `en-translate --apply` → `en-setup --apply` (menu items need the EN pages to exist), repeating until
both report 0 actions, then `content-pages.php --apply` (below). Its `meta-mismatch` notes compare
against the ru twin and are informational.

## Page content tool

`tools/content-pages.php` writes the content team's page specs into the uk, ru **and** en version of
each post, from `tools/content/*.json` (one file per spec, e.g. `steli.json` for «Стелі»). Targets
are addressed by slug path (`category:steli/kasetna-stelya`), values are either shared or
`{"uk", "ru", "en"}`, and `"@<id>"` / `"@<type>:<path>"` are post references stored as uk ids. It also
registers a WPML translation mode for every key it writes (text → translate, ids → copy) so a uk save
in wp-admin can't copy text over the other languages. Same dry-run / `--apply` convention, idempotent,
local only; runs last at cutover because it needs the EN posts. The file's header documents the
format.

Beyond filling fields, a spec can also:

- **Add images** — a `"media"` map of `key → {file, title, alt, source}`; files live in
  `tools/content/media/` (tracked in git, exempted from the global `*.jpg/*.png` ignore) and are copied
  into `wp-content/uploads/mdt-content/` with uk/ru/en attachment twins. Reference them as
  `"@media:<key>"` (also valid as `"thumbnail"`). **Copy `wp-content/uploads/mdt-content/` to
  production at cutover** — uploads aren't synced, and the local 302-to-production rule only covers
  files that don't exist on disk (`RewriteCond … !-f` in `docker/000-default.conf`). Theme crop sizes
  need GD, which is why `docker/Dockerfile` installs it.
- **Create posts** — a `"create"` block (`type`, `slug`, `title`, optional `parent`) makes the uk post
  and its trid-linked ru/en twins, or, if the target already exists, keeps titles/slugs in sync (pass
  `slug` as `{uk, ru, en}` to pin existing URLs). New products, suppliers (Bejot, LD Seating, Inclass,
  Framery, Silen, and the 34 factories from the client's «Фабрики MDT» table in `brands-a…d.json`) and
  Omni Space / Zest projects are created this way; `"defaults"` holds per-type ACF values
  (product payment/delivery blocks).
- **Page body** — `"content"` writes `post_content` (HTML) per language; `privacy-policy.json` uses it
  for the privacy policy (page 6516, the footer link, formerly the «Term of use» placeholder).
- **Hidden content** — content the client asked to take off the site (Götessons, and four brands'
  acoustic booths) was cut from the specs into `tools/content/hidden/`, which the tool doesn't read;
  its `README.md` says what's there and how to restore it. The tool never unpublishes, so cutting a
  post from a spec also means drafting it locally.
- **Pages without their own URL** — the 148 products and 38 suppliers added in 2026 carry
  `ext__on` / `ext__url` (ACF group `mdt_external_field_group()` in `functions.php`, set per entry
  in the specs). They stay in every listing, but `post_type_link` points their links at the
  manufacturer's site (new tab), their own URL 302s there with `X-Robots-Tag: noindex`, and they're
  out of the Rank Math sitemap. Untick the flag (or drop the two keys from the spec) to give a page
  back. The link swap only starts at `template_redirect`: WPML compares the request against
  `get_permalink()` while parsing the query and 301s to `/wp-admin/` if it sees an external URL.
- When a repeater (`bl__list`, `lp__tiles`, …) changes, its old row meta is deleted before writing,
  otherwise a row that changes layout keeps stale sub-fields and the tool never converges.

The JSON files are the source of truth (each `_readme` lists where its text and images came from).
English labels that also exist in `tools/i18n-en/dict/` must use the dictionary wording, or
`en-translate.php` and `content-pages.php` will keep overwriting each other.

Section landing blocks (H1 override, intro, product cards (`lp__products`), subsection tiles, usage
table, brands, projects, a per-category call to action) are an ACF field group registered **in code**
(`mdt_landing_field_group()` in `functions.php`, so it ships with the theme) and rendered by
`parts/category-landing.php` / `parts/category-cta.php`. Each block renders only when filled, so
other categories are unaffected. Filled tiles replace the automatic «Колекції» children list, and a
filled `lp__cta-title` moves the call to action below the FAQ.

Gotchas the tools already handle, in case you write similar code: `update_post_meta()` /
`add_post_meta()` unslash their input (always pass `wp_slash($value)`); WPML Media rewrites `<img>`
URLs in saved content to the local `WP_HOME`, so post text is written with `$wpdb->update`; and never
use `make_duplicate()` on attachments (it fans out junk copies with an empty `_wp_attached_file`).

## Theme asset build (webpack)

Source lives in `wp-content/themes/mdt/assets/` (package name `coppertin`); build output goes to
`wp-content/themes/mdt/assets/dist/`, which is **not committed to git** — you must build it
before the theme will render correctly (missing CSS/JS silently fall through to WordPress's
catch-all rewrite, so `dist/*.js`/`.css` requests return an HTML page with a 200 instead of a
real 404).

```bash
cd wp-content/themes/mdt/assets
npm install
NODE_OPTIONS=--openssl-legacy-provider npm run build   # webpack --mode production
npm run dev                                             # webpack-dev-server, port 9000
```

Node compatibility notes for this old (webpack 4 / Babel 7.8 / 2020-era) toolchain:

- `NODE_OPTIONS=--openssl-legacy-provider` is required on Node 17+ (webpack 4's hashing calls
  the now-removed legacy OpenSSL `md4` provider).
- The original `node-sass` dependency does not build on modern Node/Apple Silicon (needs Python 2,
  no arm64 binaries). It's been replaced with `sass` (Dart Sass) in `package.json`; `sass-loader`
  picks it up automatically since `webpack.config.js` doesn't hardcode an implementation.
- `main.js` calls jQuery plugin methods (`.scrollbar()`, `.matchHeight()`, `.slick()`,
  `.fancybox()`) whose imports (`jquery.scrollbar`, `jquery-match-height`, `slick-carousel`,
  `@fancyapps/fancybox`) must stay at the top of `src/js/main.js` — if a future edit drops one,
  the whole comma-chained ready-handler throws partway through and everything after it (menu
  toggles, sliders, etc.) silently stops working, which is easy to misdiagnose as unrelated bugs.

There is no test suite, linter, or CI config in this repo (no `composer.json`, `phpunit.xml`,
`.eslintrc`, etc.) — nothing to run beyond the webpack build above.

## WordPress architecture notes

- **No test/staging separation in code**: single `wp-config.php`, single environment.
- **Custom post types and menus are DB-driven, not code-driven.** There's no
  `register_post_type()` in the theme; content types (products, projects, suppliers, "use" pages,
  etc. — see the `single-*.php` templates in `wp-content/themes/mdt/`) are registered through the
  **Custom Post Type UI** plugin and stored as options in the database, not in git. Likewise the
  header nav in `header.php` doesn't use `wp_nav_menu()` — it fetches a hardcoded menu ID
  (`wp_get_nav_menu_items(32, ...)`), so menu structure changes only take effect by editing that
  specific DB record via wp-admin, not by editing theme code.
- **The catalogue is a `category` CPT tree, walked by `post_parent`** — never by taxonomy terms.
  There are six top-level branches (Підлога, Меблі, Акустичні рішення, Стеля, Скляні перегородки,
  Гнучкий камінь). Always go through the helpers in `functions.php` rather than calling
  `get_children()` directly:
  - `mdt_top_level_categories()` / `mdt_category_children($id)` — published children in
    `menu_order`, minus hidden ones. They pass `ignore_custom_sort` because the **post-types-order**
    plugin filters `posts_orderby` globally, and an explicit `orderby` because bare `get_children()`
    silently sorts by date.
  - `mdt_hidden_category_ids()` — categories that still resolve by URL but are kept out of every
    listing (currently just `13209` "Матеріали для підлоги"). Add exclusions here, never inline.
  - `mdt_catalog_root_id()` — replaces the `$ct_id = 522 / 11745` literals that used to be copied
    across four templates.
  - **WPML gotcha:** pass the *post type* name to `icl_object_id($id, 'category')`. The older
    `lang_category_original_id()` passes `'post_category'` and is a silent no-op — don't copy it.
    The list helpers need no translation at all: WPML scopes the query by language on its own.
- **Theme strings are translated through WPML String Translation, not .mo files.** There is no
  `languages/` dir and `load_theme_textdomain()` is never called, so any new `_e(..., 'mdt')`
  string renders untranslated on `/ru/` and `/en/` until it is registered. `tools/catalog-migration.php`
  and `tools/en-setup.php` seed them (context `mdt`, name `md5($string)`, source language `uk`).
- **ACF Pro + ACF Multilingual (acfml)** drive most custom field data on posts/pages. Relationship
  and post-object fields store **Ukrainian** post ids in every language, and ACFML does not convert
  them; `mdt_translate_related_posts()` in `functions.php` does, on `acf/format_value`. Links looked
  right without it only because WPML filters permalinks.
- **Multilingual via WPML** (`sitepress-multilingual-cms` + `wpml-*` plugins): `uk` (default, no
  prefix), `ru` (`/ru/`) and `en` (`/en/`); translations are DB-driven. Never hardcode a post id in a
  template — wrap it in `lang_page_original_id()` (pages) or `icl_object_id($id, '<post type>', true)`,
  otherwise `/ru/` and `/en/` render the Ukrainian post.
- **Caching/optimization plugins**: WP Fastest Cache + Autoptimize combine/minify/cache CSS and
  JS in `wp-content/cache/` (which **is** git-tracked — a stale copy there can mask real asset
  changes; when debugging asset issues, check whether `wp-content/cache/` is serving an outdated
  bundle before assuming the theme source itself is wrong). Rank Math handles SEO; EWWW Image
  Optimizer + WP Retina 2x handle image compression/retina variants.
- **Line endings are mixed across the theme.** `single-category.php`, `tpl__main.php` and
  `footer.php` are CRLF; `header.php`, `functions.php` and root `index.php` are LF. Scripted edits
  that rewrite a whole file will silently normalise them and turn a ten-line change into a
  full-file diff — preserve the file's existing endings when editing programmatically.
- **`.gitignore` excludes common binary extensions globally** (`*.png`, `*.gif`, `*.ico`, etc.),
  not just `wp-content/uploads`. This also strips images that ship as part of WordPress core
  itself (e.g. `wp-includes/images/`), since git doesn't track directories that end up empty —
  don't be surprised by 404s/missing-dir warnings for core WP asset paths on a fresh clone.

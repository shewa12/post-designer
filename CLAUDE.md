# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

WordPress plugin (text domain `post-designer`) that adds two dynamic Gutenberg blocks: `post-designer/list` and `post-designer/carousel`. PHP backend (PSR-4 autoloaded, `PostDesigner\` → `includes/`) plus a `@wordpress/scripts` (webpack) JS build from `src/` into `build/`. `build/` and `vendor/` are gitignored. `build/` must be generated before the blocks work; without `vendor/` the plugin falls back to its own PSR-4 autoloader.

## Commands

```bash
npm i                      # CI uses: npm install --legacy-peer-deps (Node 16)
composer install           # generates vendor/autoload.php (optional locally: a fallback autoloader exists)
npm start                  # wp-scripts watch build for development
npm run build              # production build of src/ -> build/
npm run lint:js            # wp-scripts lint-js
npm run lint:css           # wp-scripts lint-style
npm run format             # wp-scripts format
npm run make-pot           # regenerate languages/post-designer.pot (needs WP-CLI)
npm run prod-build-no-pot  # composer install --no-dev + build (what CI runs)
npm run zip-build          # full build + pot + `wp dist-archive` zip
```

There is no test suite.

## Architecture

**Bootstrap:** `post-designer.php` defines the `PostDesigner` singleton, which loads `vendor/autoload.php` and instantiates `Blocks`, `Routes`, `Utilities`, `Enqueue`, and `InitAddons`. Each class registers its WordPress hooks in its constructor. `PostDesigner::plugin_data()` is the shared source for paths/URLs (`plugin_path`, `templates`, `assets`, and plugin header data at index `[0]`).

**Blocks are dynamic and rendered twice, by two separate code paths:**
- **Editor (JS):** `src/list/edit.js` and `src/carousel/edit.js` both use the shared hook `src/hooks/usePostDesigner.js`, which holds the query state and fetches preview data from the plugin's own REST API (`post-designer/v1`, via the `apiFetch` wrapper in `src/API/Instance.js`; endpoint names in `src/API/EndPoints.js`). Posts are rendered with React components in `src/components/` (`PostCard`, `Pagination`, etc.). The carousel editor preview uses `react-slick`. `save()` returns `null`.
- **Frontend (PHP):** `Blocks::render_list` / `render_carousel` (`includes/Blocks/Blocks.php`) include `templates/post-list.php` / `templates/post-carousel.php` (with the excerpt filters added only for the duration of the render), which build a `WP_Query` from block attributes via `Utilities::prepare_args()` and render each item with `templates/card/card.php`. The frontend carousel uses the jQuery Slick library vendored in `assets/lib/` (registered in `includes/Enqueue/Enqueue.php` and enqueued only when a carousel renders; each `.pd-slick-slider` is initialized from its own `data-*` attributes by `assets/lib/slick-config.js`), not react-slick.

Consequence: a change to card markup, query arguments, styling or a block attribute usually has to be made in both places — `PostCard.js` ↔ `card/card.php`, `usePostDesigner.js` request params ↔ `Posts::get_posts()` ↔ `Utilities::query_args()` (shared by REST and frontend), `src/utilities/styleVars.js` ↔ `Utilities::style_vars()`, and attributes in each block's `block.json`.

**Styling:** design attributes become `--pd-{list|carousel}-*` CSS custom properties set inline on the block wrapper (`useBlockProps({ style })` in the editor, `get_block_wrapper_attributes()` on the frontend), consumed by `src/*/style.scss`; defaults live in `src/scss/_post-*-vars.scss`. Never set them on `:root` — that leaks between blocks.

Card styles for both blocks live in one mixin, `src/scss/_card.scss` (`@include pd-card( list|carousel )`). Do not put `!important` on design properties: block "Additional CSS" (WordPress 7 `customCSS` support, stored in `attributes.style.css`) must be able to override them. Core scopes that CSS as `:root :where(...)` (almost no specificity), so the plugin prints it again nested under `.wp-block-post-designer-{name}` plus a `pd-css-{hash}` class repeated 5 times: `Utilities::custom_css_class()` on the frontend (class added via `get_block_wrapper_attributes()`), `src/utilities/customCss.js` + a `<style>` element in the editor. Don't set design values as inline `style` on card elements in `PostCard.js` — inline styles beat custom CSS.

**REST API:** routes are declared as a data table in `Routes::endpoints()` (`includes/API/Routes.php`), with callbacks in `Posts`. Endpoints require `edit_posts` (editor-only) and only accept viewable post types (`Utilities::is_allowed_post_type()`). `get-posts` returns `{ posts, found_posts, max_num_pages }`; "no pagination" is capped at `Utilities::MAX_POSTS_PER_PAGE`.

**Extension points:** `pd_post_after_footer` filter (used both in the REST response's `after_footer` and in `card.php`) lets addons inject HTML into a card; `includes/Addons/WooCommerce.php` uses it to show product price/add-to-cart when WooCommerce is active. New addons are instantiated in `Addons/InitAddons.php`. Rendered block output passes through `post_designer_list_template` / `post_designer_carousel_template`.

Block registration: `Blocks::register_blocks()` registers block types from `build/<name>` (the compiled `block.json`), so a new block needs a `src/<name>/` directory and an entry in that list. Attribute `type`s in `block.json` must match what the controls store (e.g. `NumberControl` returns strings) — mismatched values are silently reset to defaults when the post is parsed. Block category `post-designer` is added via `block_categories_all`.

## Release

Pushing a git tag triggers `.github/workflows/build-and-deploy-to-svn.yml`: builds with `prod-build-no-pot` and deploys to WordPress.org SVN (10up action, `.distignore` controls shipped files), then creates a GitHub release. Bump the version in `post-designer.php` header and `Stable tag` in `readme.txt` (WordPress.org readme) before tagging; `readme.md` is the GitHub readme.

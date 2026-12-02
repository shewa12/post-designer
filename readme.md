# Post Designer – Blog Post Grid, List & Carousel Blocks

Design blog posts, custom post types, WooCommerce products and LMS courses as post grids, lists and carousels with two Gutenberg blocks.

**Post Designer** is a free WordPress plugin that adds two blocks to the block editor: **Post List** (a responsive post grid) and **Post Carousel** (a post slider). Both blocks query any public post type, so the same blocks design **WordPress posts, custom post types, WooCommerce products and online courses** such as Tutor LMS and LearnDash courses. No code and no page builder required.

- Requires WordPress: 5.9 or later
- Tested up to WordPress: 7.1
- Requires PHP: 7.0 or later
- Stable version: 1.0.5
- License: GPLv3

## Blocks

| Block | Use it for |
| --- | --- |
| **Post List** | Post grid with 1–10 columns and pagination: blog pages, news sections, product grids, course listings |
| **Post Carousel** | Post slider, content slider, product carousel or course carousel with autoplay, loop, dots, arrows, center mode and RTL |

## What you can design

- **Blog posts**: recent posts grid, featured posts slider, full blog listing.
- **Custom post types**: portfolios, case studies, events, testimonials, team members, recipes, listings.
- **WooCommerce products**: product grid or product carousel with price and add to cart button.
- **Online courses**: Tutor LMS, LearnDash and other LMS course post types as a course grid or carousel.
- **Magazine and news layouts**: news grid, category sections, headline slider.

## Features

**Query and filters**
- Any public post type, including custom post types, products and courses
- Filter by authors, and by categories, tags or any custom taxonomy
- Order by date, title, ID, comment count or random; ascending or descending
- Posts per page, or all posts on one page

**Card design**
- Show or hide featured image, title, date, categories, excerpt, author avatar and author name
- Excerpt length and custom "Read More" text
- Colors and font sizes for every text element
- Card background, border and radius; title padding; avatar size, border and radius

**Carousel**
- Slides to show and to scroll, first slide, speed
- Autoplay, infinite loop, center mode, dots, arrows, focus on select, RTL
- Responsive breakpoints for tablets and phones

**Performance**
- Server-rendered dynamic blocks that always show the latest content
- Carousel assets load only on pages with a carousel block
- Several blocks per page, each with its own styles
- Translation ready

## Usage

1. Install and activate the plugin.
2. In the block editor, open the inserter and search for **Post Lists** or **Post Carousel** (category **Post Designer**).
3. Pick a post type and filters in the **Query** panel, then style the cards from the other panels.

## Development

```bash
git clone https://github.com/shewa12/post-designer.git
cd post-designer
npm install
composer install
npm start          # watch build
npm run build      # production build
npm run lint:js    # lint JavaScript
```

Pushing a tag deploys the plugin to WordPress.org through GitHub Actions.

## FAQ

**Can I display custom post types?**
Yes. Every public custom post type appears in the Post Type setting, and author and taxonomy filters work with them.

**Does it work with WooCommerce?**
Yes. Choose the Products post type. With WooCommerce active, cards show the product price and add to cart button.

**Can I show Tutor LMS or LearnDash courses?**
Yes. Choose the course post type registered by your LMS plugin to build a course grid or course carousel.

**Does it work with the Classic Editor?**
No. The blocks require the block editor.

**Is it free?**
Yes, for unlimited websites.

## Screenshots

#### Post list editor view
![Post list editor view](https://github.com/shewa12/post-designer/blob/e566d2e2aa9273f06b0c65f83d718063e864edef/screenshot-1.png)

#### Post list frontend view
![Post list frontend view](https://github.com/shewa12/post-designer/blob/e566d2e2aa9273f06b0c65f83d718063e864edef/screenshot-2.png)

#### Post carousel editor view
![Post carousel editor view](https://github.com/shewa12/post-designer/blob/markdown-files/screenshot-3.png)

#### Post carousel frontend view
![Post carousel frontend view](https://github.com/shewa12/post-designer/blob/markdown-files/screenshot-4.png)

## Changelog

See [readme.txt](readme.txt) for the full changelog.

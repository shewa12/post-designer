=== Post Designer – Blog Post Grid, List & Carousel Blocks ===
Contributors: shewa12
Donate link: https://www.buymeacoffee.com/shewa
Tags: post grid, post carousel, blog, custom post type, gutenberg blocks
Requires at least: 5.9
Tested up to: 7.1
Requires PHP: 7.0
Stable tag: 1.0.4
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Design blog posts, custom post types, WooCommerce products and LMS courses as post grids, lists and carousels with two Gutenberg blocks.

== Description ==

**Post Designer** adds two Gutenberg blocks to the WordPress block editor: **Post List** (a responsive post grid) and **Post Carousel** (a post slider). Use them to show your latest blog posts, a magazine-style news section, a WooCommerce product showcase or a course catalog for Tutor LMS, LearnDash and other LMS plugins, without writing code or installing a page builder.

Each block queries any public post type, so the same two blocks design **WordPress posts, custom post types, WooCommerce products and online courses**. Filter by author, category, tag or any custom taxonomy, choose the order, then style every part of the card from the block sidebar. The editor shows a live preview that matches the frontend.

= Two blocks for post design =

* **Post List block**: a post grid with 1 to 10 columns per row and pagination, for blog pages, archives, news sections, product grids and course listings.
* **Post Carousel block**: a responsive post slider, content slider or product carousel, with autoplay, infinite loop, dots, arrows, center mode, RTL and adjustable speed.

= What you can design =

* **Blog posts**: a recent posts grid, a related posts section, a featured posts slider or a full blog listing page.
* **Custom post types**: portfolios, case studies, events, testimonials, team members, recipes, real estate listings and any other public custom post type.
* **WooCommerce products**: a product grid or product carousel that shows the product price and the add to cart button.
* **Online courses**: Tutor LMS courses, LearnDash courses and courses from other LMS plugins that register a public course post type, shown as a course grid or course carousel.
* **Magazine and news layouts**: a news grid, category sections or a headline slider for personal blogs and magazine websites.

= Query and filter options =

* Choose any public post type: posts, products, courses or your own custom post type.
* Filter by one or more authors.
* Filter by taxonomy and terms: categories, tags, product categories, course categories or any custom taxonomy.
* Order by date, title, ID, comment count or random, ascending or descending.
* Set posts per page, or show all posts on one page without pagination.

= Card design options =

* Show or hide the featured image, title, post date, categories, excerpt, author avatar and author name.
* Set the excerpt length and your own "Read More" text.
* Colors and font sizes for the title, meta, categories, excerpt, read more link and author name.
* Card background color, border and border radius.
* Title padding, avatar size, avatar border and avatar border radius.
* A placeholder image is shown for posts without a featured image.

= Carousel settings =

* Slides to show and slides to scroll.
* First slide, rotation speed, autoplay and infinite loop.
* Center mode, navigation dots, arrows and focus on select.
* RTL support for right-to-left languages.
* Responsive: shows fewer slides on tablets and phones automatically.

= Fast and lightweight =

* Dynamic blocks rendered on the server, so lists always show your latest content and work with caching plugins.
* The carousel script loads only on pages that contain a carousel block.
* Each block keeps its own styles, so several post grids and carousels can be used on the same page.
* The post grid needs no JavaScript on the frontend and no page builder.
* Translation ready.

= Who is Post Designer for? =

Bloggers, publishers, WooCommerce store owners, course creators, agencies and developers who want a simple way to show posts, products or courses in the block editor and on block themes.

== Installation ==

1. In your WordPress dashboard go to **Plugins → Add New Plugin**.
2. Search for **Post Designer**, then click **Install Now** and **Activate**.
3. Edit a page or post with the block editor, click the **+** inserter and search for **Post Lists** or **Post Carousel**. Both blocks are in the **Post Designer** category.
4. Choose a post type and filters in the block sidebar, then style the cards.

Manual installation: upload the `post-designer` folder to `/wp-content/plugins/` and activate the plugin from the **Plugins** screen.

== Frequently Asked Questions ==

= What is Post Designer? =

Post Designer is a free WordPress plugin that adds a Post List (post grid) block and a Post Carousel (post slider) block to the Gutenberg block editor. Use them to display blog posts, custom post types, WooCommerce products and LMS courses.

= Can I display custom post types? =

Yes. The Post Type setting lists every public custom post type on your site, such as portfolios, events, products or courses. Filters for authors and custom taxonomies work with custom post types too.

= Does it work with WooCommerce? =

Yes. Select the **Products** post type to build a WooCommerce product grid or product carousel. When WooCommerce is active, each product card shows the product price and the add to cart button. Filter products by product category or product tag.

= Can I show Tutor LMS or LearnDash courses? =

Yes. LMS plugins such as Tutor LMS and LearnDash register courses as a public post type. Select the course post type in the block settings to show a course grid or course carousel, and filter courses by course category, tag or instructor.

= Can I show posts from a specific category, tag or author? =

Yes. Open the **Query** panel in the block sidebar, choose a taxonomy such as Categories or Tags, pick one or more terms and optionally select authors.

= Does it work with my theme? =

Post Designer works with block themes and classic themes that use the block editor. Your theme's fonts are used by default, and you can change colors, font sizes and borders from the block settings.

= Can I use several blocks on the same page? =

Yes. Each block keeps its own query, carousel settings and styles, so you can place several post grids and post carousels on one page.

= Does it work with the Classic Editor? =

No. Post Designer provides Gutenberg blocks, so the pages that use them must be edited with the block editor.

= Will it slow down my website? =

No. The blocks are rendered on the server with a standard WordPress query, the carousel script loads only on pages that contain a carousel, and the post grid needs no extra JavaScript.

= Is Post Designer free? =

Yes. Post Designer is free and can be used on unlimited websites.

= Is Post Designer translation ready? =

Yes. All text uses the `post-designer` text domain, so it can be translated on translate.wordpress.org or with a plugin such as Loco Translate.

= Where can I get support? =

Ask questions and report bugs in the plugin's support forum on WordPress.org.

== Screenshots ==

1. Post List block (post grid) settings and live preview in the block editor.
2. Post List block on the frontend, showing a blog post grid.
3. Post Carousel block settings and live preview in the block editor.
4. Post Carousel block on the frontend, showing a post slider.

== Changelog ==

= 1.0.4 - 30 Nov, 2026 =
* Security: The plugin REST API is now only available to users who can edit posts, and no longer exposes author email addresses.
* Security: Escaped titles, author names, links and the read more text in block output.
* Fix: Author filter did not work on the frontend.
* Fix: Order by setting was ignored in the editor preview.
* Fix: Frontend pagination used the wrong arguments and broke the theme's own pagination. Pagination on a static front page now works.
* Fix: Editor pagination jumped to the wrong page and could go below page 1.
* Fix: Taxonomy filter was always empty in the carousel block, and the first taxonomy could not be selected.
* Fix: Carousel speed was not saved or applied, the RTL attribute broke the markup, and every carousel on a page used the first carousel's settings.
* Fix: Post date showed the time instead of the date.
* Fix: Several blocks on the same page now keep their own styles.
* Fix: Excerpt length and read more text no longer affect excerpts outside the block.
* Fix: Avatar border color was lost, and the editor could crash when switching between linked and split borders.
* Fix: Changing the post type now resets the taxonomy, term and author filters, and changing a filter returns to page 1.
* Fix: Read more text input no longer drops typed characters.
* Fix: Custom post types showed an empty category label.
* Fix: WooCommerce price and add to cart button now use the correct product.
* Improve: Carousel scripts and styles load only on pages with a carousel block.
* Improve: Editor requests use the WordPress REST API client, which works with WordPress in a sub-directory.
* Update: WordPress 7.1 compatibility.

= 1.0.3 - 08 Jul, 2025 =
* Improve: Performance optimized to load the posts faster.
* Update: WordPress 6.8 compatibility.

= 1.0.2 - 15 Sep, 2024 =
* Update: Compatibility with WordPress 6.6.

= 1.0.1 - 4 Oct, 2023 =
* Improve: Performance improved.
* Fix: Sidebar settings section re-rendering.

= 1.0.0 =
* Plugin released.

== Upgrade Notice ==

= 1.0.4 =
Security and bug fix release: fixes author filter, ordering, pagination and carousel settings, and restricts the plugin REST API to editors. Recommended for all users.

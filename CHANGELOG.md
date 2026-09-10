# Changelog

All notable changes to the Pinbin WordPress theme.

## 2.0.2

### Fixed

**Galleries rendered as a single stacked column of thumbnails.** Reported
against the demo at colorlibhub.com/pinbin/.

`add_theme_support( 'html5', array( 'gallery', ... ) )` tells WordPress to stop
printing its own default gallery CSS and hands the classic `[gallery]`
shortcode to the theme. 2.0 declared the support and never shipped the styles,
so a 20-image gallery came out as twenty 150px thumbnails stacked one per row.

- Classic galleries now use the same multi-column masonry as the post grid.
  Grid was tried first and rejected: one long caption stretches its whole row
  and leaves the other cells hanging above a gap.
- `shortcode_atts_gallery` raises the default image size from the 150px
  `thumbnail` to `medium_large` (or `medium` for five or more columns). A
  shortcode that names its own size is untouched.
- Block galleries get matching corners, hover and caption styling. Both markup
  generations are covered: the current `figure.wp-block-image` and the legacy
  `ul.blocks-gallery-grid` that older posts still carry.
- Gallery links wrapping an image with an empty alt now get an `aria-label`
  from the attachment title. Two paths were needed: `wp_get_attachment_link`
  for classic galleries, and a `render_block` filter for the gallery block,
  whose anchors live in post content and never pass through that filter.
- Overlaid gallery captions no longer scroll. Core sets `overflow: auto` and
  `max-height: 100%` on them, which creates a scrollable region no keyboard
  user can reach. The override mirrors core's own `(0,3,1)` specificity --
  a shorter selector loses regardless of load order.

Verified with Jetpack both active and deactivated: a Jetpack tiled gallery
shortcode (`type="rectangular"`) degrades to a normal gallery without the
plugin, and that path now renders correctly.

## 2.0.1

### Fixed

**The site header collapsed at tablet and small-laptop widths.** Found while
deploying 2.0.0 to the demo site at colorlibhub.com/pinbin/.

The mobile menu handed over to its horizontal layout at 768px, but a typical
menu does not fit until around 992px. In that gap the navigation and the
branding fought for the same row: the site title wrapped onto four lines, the
tagline onto five, and the sticky header grew to **131px** and stayed there.

Measured on the demo, header height across widths, before and after:

| Width | Before | After |
|------:|-------:|------:|
| 375px | 67px | 58px |
| 768px | **131px** | 58px |
| 900px | **131px** | 58px |
| 1024px | **131px** | 110px |
| 1440px | 65px | 65px |

- The menu keeps its toggle up to 992px (`61.99em`) instead of 768px, in both
  the stylesheet and `navigation.js`.
- `.site-title` and `.site-description` stay on one line and truncate with an
  ellipsis rather than wrapping into a narrow column.
- The tagline is hidden below 1200px, so the site name keeps the available room
  instead of the two competing.
- The menu wraps to a second row when it has too many items, rather than
  squeezing the branding.

Above 1024px with a very long menu the header can still take two rows, which is
inherent to fitting eight items and a long site name on one line. It is now
tidy rather than broken.

## 2.0.0

A ground-up rebuild. The masonry grid, the category ribbon and the arrow
affordance are kept; everything underneath them is new.

### Removed

- jQuery, Masonry and imagesLoaded. The grid is now pure CSS.
- The `<select>`-based mobile menu.
- The bespoke Thickbox logo uploader and the `Appearance -> Pinbin Options` page.
- A direct `SELECT ... FROM wp_posts` query that assumed the `wp_` table prefix.
- `wp_title()` and the manual title filter.
- `attachment.php`, replaced by a purpose-built `image.php`.

### Fixed

- Focus outlines were suppressed globally (`a:focus { outline-style: none }`),
  making keyboard navigation invisible.
- `maximum-scale=1` in the viewport meta blocked pinch-zoom.
- Comment avatars and reply links were hidden with `display: none`, which broke
  threading entirely.
- Masonry was being passed v2 options (`isAnimated`, `animationOptions`) that
  current versions ignore.
- The stylesheet referenced `images/hr.jpg`, which was never shipped.
- The logo markup nested a duplicate `#logo` ID.
- The logo URL was echoed unescaped.

### Added

- `theme.json` with a full design token set, plus matching editor styles.
- Automatic dark mode, overridable from the Customizer.
- Block patterns and three registered block styles.
- Custom logo, HTML5 markup, wide/full alignment, responsive embeds.
- A social menu location and a proper 404 template.
- Fluid type and spacing scales.
- RTL support via CSS logical properties (no separate `rtl.css`).
- Reduced-motion and print styles.

### Fixed during testing

Found by sweeping the WordPress Theme Unit Test data across every template:

- Untitled posts produced links and headings with no accessible name.
- Posts whose author had been deleted rendered an empty author link.
- The category ribbon on a post with no featured image escaped its container and
  floated over the page, because it was absolutely positioned with no positioned
  ancestor.
- Hidden submenus extended the document's scroll width, putting a horizontal
  scrollbar on every page (most visible in RTL).
- `theme.json` colour presets are static hex, so any block using a palette
  colour kept its light value in dark mode and failed contrast.
- Footer block widgets render their own `<h2>` rather than using
  `before_title`, so `.widget-title` never matched and headings came out at full
  size.
- The sticky-post ring was cut off wherever the featured image met the card edge.
- Horizontally scrolling `<pre>` blocks were not keyboard reachable.
- The menu toggle icon inherited `color: #fff` from the generic `button:hover`
  rule, rendering white on a light bar.
- `--pinbin-muted` failed WCAG AA (3.78:1) against the canvas.

### Verification

- Theme Check: 0 required, 0 warnings.
- axe-core (WCAG 2.1 AA): 0 violations across 24 templates in light and dark
  (48 page renders).
- No horizontal overflow across 4 templates at 14 viewport widths, LTR and RTL.
- Zero PHP notices, warnings or deprecations with `WP_DEBUG` on.
- Migration from 1.x verified across 8 scenarios, including scheme mismatch and
  idempotency.
- Keyboard: skip link reaches first, every focus stop has a visible indicator,
  the decorative card media link is not a tab stop.
- PHP lint clean, `node --check` clean, `theme.json` valid, `pinbin.pot`
  validates under `msgfmt`.

### Directory compliance

Checked against the WordPress.org theme tag list and review requirements:

- Every tag now backs a real feature. `full-width-template` was a false claim,
  so the theme gained a Full Width page template rather than losing the tag --
  the same class of mistake `rtl-language-support` was before RTL was built.
- Added `footer-widgets`, `sticky-post` and `theme-options`, all of which the
  theme already supported but did not claim. Subject tags stay at the maximum
  of three.
- `Requires at least` corrected from 6.5 to 6.6. theme.json version 3 and
  `typography.defaultFontSizes` both need 6.6; on 6.5 the tokens would not load.
- `License URI` switched to https, in style.css and readme.txt.
- The one `$_GET` read is now unslashed and passed through `sanitize_key()`.
- Added the full GPL-2.0 text as `LICENSE`.
- Verified: every function, define and global is prefixed; no plugin-territory
  code (no post types, taxonomies, shortcodes, analytics or mail); no PHP 8-only
  syntax against the declared `Requires PHP: 7.4`; version strings agree across
  style.css, readme.txt, `PINBIN_VERSION`, the POT and this changelog.

### Screenshot and demo

`screenshot.png` is 1200x900 and 324 KB, under Theme Check's 500 KB ceiling.

It shows the theme rendering sixteen CC0 public-domain photographs from PxHere.
Each source is listed individually in `readme.txt`. None of them ship inside the
theme -- the theme carries no photography at all, only `images/wood.png`, kept
from 1.x for backwards compatibility.

The demo dataset that produced it (posts, categories, menu, footer widgets, and
a teardown script that reverses all of it) lives outside the theme, in
`../pinbin-demo/`. It is kept outside deliberately: Theme Check scans every PHP
file inside a theme, and those scripts use `$wpdb` directly.

## 1.4.7 and earlier

See `readme.txt` for the 1.x history.

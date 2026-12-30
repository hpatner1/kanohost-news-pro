# Kanohost News Pro — Progress Tracking & Update Log

Wannan takarda tana bin diddigin aiwatar da [UPGRADE-PLAN.md](./UPGRADE-PLAN.md) mataki-mataki. An duba ta tare da `report.md` da lambar theme domin daidaita claims da implementation.

---

## Matsayin Yanzu (Current Status)

| Siffa | Bayani |
| :--- | :--- |
| **Sigar Yanzu (Theme Version)** | `2.8.1` |
| **Matakin da aka kammala** | `2.8.1` — Independent desktop/mobile menu toggles and confirmed bookmark visibility control. |
| **Mataki na gaba** | Review the menu and bookmark toggles in WordPress settings. |
| **Ranar Sabuntawa ta Karshe** | 2026-12-28 |
| **Gwajin Syntax** | Ba a gudanar da syntax checks a wannan mataki ba. |

---

## Jadawalin Ci Gaba (Roadmap Checklist)

### Release `2.8.1` — Navigation & Bookmark Visibility Controls — 🟡 AN AIWATAR, QA NA JIRA
- [x] Add independent enable/disable controls for desktop navigation and the mobile menu/drawer.
- [x] Hide the mobile drawer trigger and bottom-bar menu shortcut together when mobile menu is disabled.
- [x] Clarify the Save / Bookmark Articles setting; it gates card bookmark buttons, saved-articles drawer, header button, and mobile Saved shortcut.
- [ ] Verify all combinations in WordPress on desktop and mobile.

### Release `2.8.0` — Ten Distinct Starter Layouts — 🟡 AN AIWATAR, QA NA JIRA
- [x] Expand Starter Layouts to ten total, keeping the six existing presets.
- [x] Add Civic Journal, Midnight Wire, Visual Desk, and The Ledger with distinct palettes, typography, headers, feed/sidebar choices, and footer styles.
- [x] Add color swatches to the preset cards for easier visual comparison.
- [ ] Preview each preset on desktop and mobile in WordPress.

### Release `2.7.1` — Mobile Dark Logo, Drawer Spacing & Homepage Newsletter — 🟡 AN AIWATAR, QA NA JIRA
- [x] Add a separate mobile dark-mode logo picker with fallback to the regular mobile logo.
- [x] Add clear spacing and individual surfaces around Mobile Drawer Widgets.
- [x] Add a Homepage Newsletter Box toggle to Theme Settings and Customizer.
- [ ] Verify light/dark mobile logo switching and homepage visibility in a live WordPress site.

### Release `2.7.0` — Mobile Drawer Widgets & Frontend Copy Controls — 🟡 AN AIWATAR, QA NA JIRA
- [x] Make the registered **Mobile Drawer Widgets** area configurable: show/hide, optional section heading, placement before or after Daily Briefing, and explanatory guidance in Appearance → Widgets.
- [x] Move mobile drawer content into Theme Settings and Customizer: search placeholder/button, category/menu headings, Daily Briefing section heading, newsletter title/description/button.
- [x] Make all mobile bottom bar labels and the Breaking News badge text editable.
- [x] Sanitize all new text and choice options through the centralized settings sanitizer.
- [ ] Verify settings persist and widget ordering/layout in a live WordPress site.

### Release `2.6.1` — Mobile Dark Mode & Site Surface Colors — 🟡 AN AIWATAR, QA NA JIRA
- [x] Add a Light/Dark control to the mobile drawer and keep the desktop and mobile controls synchronized, including labels and `aria-pressed` state.
- [x] Give the dark palette higher CSS specificity than dynamic light-mode `bg_color`, so Theme Settings no longer forces a light background over dark mode.
- [x] Tune dark-mode background, surface, border, text and shadow tokens across the site; style email fields and drawer controls for the dark surface.
- [ ] Review mobile drawer behavior and every major dark-mode surface in a live WordPress site.

### Release `2.6.0` — Logo Size Guidance & Magazine Library Refresh — 🟡 AN AIWATAR, QA NA JIRA
- [x] **Logo size indicator:** Theme Settings shows recommended source dimensions and actual selected image dimensions. Light/dark and mobile recommendations reflect their display sizes; Customizer controls show the same guidance.
- [x] **Magazine Library:** Add title search, newest/oldest sorting, matching issue count, clear-filter state and filter-preserving pagination to the page template and CPT archive.
- [x] **Magazine cards:** Improve consistent cover ratios, card heights, action alignment, responsive filter controls and keyboard focus visibility.
- [x] **Install package:** Build a clean `kanohost-news-pro-v2.6.0.zip` with the theme files and no Git or planning artifacts.
- [ ] **Visual QA:** Install the ZIP in WordPress and review the header/footer, logo indicators, Magazine Library and PDF reader on desktop and mobile.

### Release `2.5.0` — Responsive Header & Footer Templates — 🟡 AN AIWATAR, QA NA JIRA
- [x] **Desktop headers:** Keep four selectable layouts and expose the primary or secondary header menu location.
- [x] **Mobile headers:** Add four independent templates (standard, centered, stacked, compact), an optional compact mobile logo and a configurable drawer menu location.
- [x] **Light/dark logos:** Add Media Library pickers for separate light and dark artwork, with WordPress custom-logo fallback.
- [x] **Desktop footers:** Keep the four existing footer layouts and add an independently assignable footer menu location.
- [x] **Mobile footers:** Add four responsive presentations (stacked, centered, compact, banded).
- [x] **Ads:** Add a dedicated mobile header ad slot alongside the existing below-header slot.
- [ ] **Visual QA:** Check each desktop/mobile header and footer combination in a live WordPress site; inspect logo contrast, menu assignments, ad placement and narrow-screen overflow.

### Release `2.3.0` — Upgrade & Hardening Plan (Phase 1–4) — ✅ AN KAMMALA
- [x] **Security (Phase 1):** CSP `upgrade-insecure-requests` header; REST `validate_callback` (`kh_news_validate_category/count/format`) + `Cache-Control: public, max-age=120` on `GET /wp-json/kanohost/v1/posts`; `Tags:` i18n a `single.php:155`; avatar `loading => lazy` a `content-card.php`/`single.php`/`rest-and-blocks-plus.php`.
- [x] **UI/UX (Phase 2):** Inline `style="..."` removed from `404.php`/`archive.php`/`index.php`/`search.php` → CSS classes in `theme.css`; skeleton loader (`kh-skeleton`/`kh-skeleton-shimmer`) + fade transition (`kh-fade-enter`) CSS.
- [x] **Settings (Phase 3):** `mobile_drawer_style` duplicate removed (Header tab); `body_font_size`/`body_line_height`/`heading_font_size` added to Customizer with `postMessage`; Clear Transients Cache button (nonce + `manage_options`) in Tools tab; `report.md` → `v2.3.0`; `screenshot.png` compressed 1816 KB → 249 KB.
- [x] **Performance/SEO (Phase 4):** `fetchpriority="high"` on hero/featured; `decoding="async"` on cards/thumbnails; transient caching for Breaking Ticker (15m) + Category Rail (30m) with `delete_transient()` on `save_post`/`edited_category`; `inc/seo-schema.php` with JSON-LD `WebSite` (SearchAction), `BreadcrumbList`, `NewsArticle` on `wp_head`.

### Release `2.2.0` — Ticker, Category Tabs, Mega-Dropdown, Author Strip & Bundle Polish — ✅ AN KAMMALA
- [x] **Cycling Breaking News Ticker** (`breaking_ticker_mode`: `static` / `latest_posts` cycling 5 headlines with pause-on-hover and prev/next buttons) across `inc/options.php`, `inc/admin-settings.php`, `inc/customizer.php`, `header.php`, and `assets/js/main.js`.
- [x] **Read-Only REST Endpoint** (`GET /wp-json/kanohost/v1/posts`) powering live tab switching and mega-menu previews (`inc/rest-and-blocks-plus.php`).
- [x] **Interactive Category Tabs Block** (`kanohost/category-tabs` + `[kh_category_tabs]`) and **Author / Columnists Strip Block** (`kanohost/author-strip` + `[kh_author_strip]`) + Block Patterns + Gutenberg Editor UI (`assets/js/news-block-editor.js`).
- [x] **Header Mega-Dropdown** on desktop Category Rail pills (lazy REST fetch with client-side cache).
- [x] **Ad Slot Output Polish** (`kh_news_render_ad_slot()` outputs admin-sanitized HTML/AdSense banners cleanly without stripping allowed scripts saved by users with `unfiltered_html`).
- [x] **Consolidated CSS Bundle** (`assets/css/theme.css` = single HTTP request combining `main.css` + `ux-refresh.css`; `functions.php` falls back gracefully if missing).
- [x] `screenshot.png` theme preview generated and converted to `1200×900` PNG (`E:\kanohost-news-pro\screenshot.png`).

### Release `2.1.0` — Custom Widgets, Mobile Settings & Expanded Customizer — ✅ AN KAMMALA
- [x] **4 Custom News Widgets** (`inc/widgets.php`): `Kanohost: News Posts` (ranked or thumbnail list, sort & category filter), `Kanohost: Topic Pills` (optional post counts), `Kanohost: Social Links` (SVG brand icons), and `Kanohost: Newsletter Box`.
- [x] **Mobile Settings Tab** (`inc/admin-settings.php`, `inc/options.php`, `footer.php`, `assets/js/main.js`, `assets/css/ux-refresh.css`): Mobile Bottom Quick Bar (`Home`, `Search`, `Saved`, `Menu`, `Top`), drawer width (`full-width`/`compact`), drawer slide side (`right`/`left`), mobile topbar toggle, mobile category rail toggle, compact mobile cards (hide excerpts), and mobile image ratio (`16:10`/`4:3`/`1:1`).
- [x] **Expanded WordPress Customizer** (`inc/customizer.php`): 6 full sections (*Header & Breaking News*, *Mobile Settings*, *Layout & Homepage*, *Reading & Articles*, *Styling & Typography*, *Footer*) backed by `kh_news_settings`.
- [x] **Static Front Page Sidebar Fix** (`sidebar.php`): changed `is_home()` to `is_front_page() || is_home()` so Homepage Sidebar applies to static Home pages too.

### Release `2.0.0` — Modern Editorial Design System, Grid Templates & Blocks (`UI-UX-UPGRADE-PLAN.md`) — ✅ AN KAMMALA
- [x] Full semantic tokens (`style.css`): OLED layered Dark Mode (`#090d16` / `#111827` / `#1a2335`), fluid `clamp()` typography, spacing, radii, shadows, motion easing, and `prefers-reduced-motion`.
- [x] Editorial Grid Templates (`inc/news-blocks.php` + `assets/css/ux-refresh.css`): `bento`, `magazine-3col`, `featured`, `grid`, `grid-3col`, `grid-4col`, `overlay`, `list`, `masonry`, `carousel`, `compact`, `timeline`, `opinion` + `tone` (`default`/`subtle`/`dark`).
- [x] Gutenberg Blocks & Patterns (`inc/news-blocks.php` + `assets/js/news-block-editor.js`): upgraded `kanohost/news-section`, new `kanohost/newsletter-cta` (`[kh_newsletter_cta]`), and 9 block patterns including *Full Page: Modern Flagship Newsroom*.
- [x] Modern Header & Discovery (`header.php` + `assets/js/main.js`): frosted-glass sticky header (`.is-scrolled`), horizontal category rail, `Ctrl+K` Command Search Spotlight modal, slide-over mobile drawer with backdrop, and real inline SVG social icons (`inc/options.php`).
- [x] Flagship Reading UX (`single.php` + `footer.php` + `assets/js/main.js`): `72ch` measure, reading toolbar (`A-`/`A`/`A+` font sizer, Save/Bookmark, Print), auto-generated Table of Contents (3+ `<h2>`s), optional drop cap, vanilla JS image lightbox, copy-link toast notification, and client-side Saved Articles drawer (`localStorage`).
- [x] Rich 404 recovery page (`404.php`) with search, category chips, and 3 trending cards; upgraded `front-page.php` with Bento Hero, 4-Col Quick Briefings, Latest News, and Newsletter CTA.
- [x] Clean Dashboard toggles (`inc/options.php` + `inc/admin-settings.php`): `show_category_rail`, `enable_toc`, `enable_font_sizer`, `enable_bookmarks`, `enable_drop_cap`, `enable_image_lightbox`.

### Mataki na 1 — Gyaran tushe da ingancin yanzu (`Release 1.2.1`) — ✅ AN KAMMALA
- [x] Hana labaran hero, tiles da trending su sake bayyana a cikin babban jerin homepage (`kh_news_get_homepage_featured_posts()` + `kh_news_modify_homepage_query()` a `functions.php`).
- [x] Daidaita sigar theme a `style.css` da `functions.php` zuwa `1.2.1`.
- [x] Gyara search heading a `search.php` don kada a saka HTML (`<span>`) cikin `esc_html__()`.
- [x] Sanya fallback sidebar iri ɗaya (`sidebar.php` + `get_sidebar()`) a `index.php`, `archive.php`, `search.php`, `single.php`, da `page.php`.
- [x] Bincika rubutun Hausa da alamomin UI — an maye gurbin emojis na buttons (`🌙`, `☀️`, `🔍`, `☰`, `🔗`) da inline SVGs masu tsabta tare da labels masu fassara (`data-label-*`).
- [x] Rage featured homepage queries: an haɗa zaɓen hero/tiles/trending zuwa `get_posts()` guda ɗaya, sannan template yana amfani da post objects ɗin kai tsaye ba tare da sake yin `WP_Query` ba. Featured IDs ana cire su daga main feed har da pagination domin kada labari ya maimaitu ko a tsallake shi.
- [x] Inganta accessibility: `aria-expanded`, `aria-controls`, `aria-pressed`, `aria-label` suna sabunta daidai; Escape key yana rufe drawer/search kuma yana mayar da focus zuwa trigger button; mobile drawer yana rufewa idan aka danna link.

### Mataki na 2 — Dashboard na customization (`Release 1.3`) — ✅ AN KAMMALA
- [x] General: Faɗin shafi (`1040–1520px`), `boxed` / `full-width`, default sidebar (`right` / `left` / `none`), sticky sidebar, breadcrumb & back-to-top toggles.
- [x] Header: Header layouts 3 (`default`, `centered`, `compact`), toggles na breaking news, search, date, sticky header da social links. Customizer live preview (`postMessage`) yana aiki ga breaking text, colors da copyright; sauran controls suna amfani da refresh.
- [x] Homepage: Homepage layout (`grid` / `list`), yawan labarai, featured category, toggles na Hero Mosaic da Trending Strip.
- [x] Posts: Toggles na author box, share buttons, related posts, breadcrumbs, reading time, default post layout (`sidebar` / `full-width`).
- [x] Styling da Typography: Launukan primary, accent, navy (topbar/footer), background, dark mode default (`system` / `light` / `dark`), body/heading fonts, font sizes & line height.
- [x] Footer: Yawan columns (`1`–`3`), category column toggle, social links toggle, custom copyright text tare da `{year}` da `{site}`.
- [x] Upgrade-safe storage: Single option array (`kh_news_settings`) da backward compatibility da tsofaffin `theme_mods` (`kh_primary_color`, `kh_breaking_text`).

### Mataki na 3 — Homepage builder mai amfani (`Release 1.4`) — ✅ AN KAMMALA
- [x] Dynamic Gutenberg Block `kanohost/news-section` (`inc/news-blocks.php` + zero-build `assets/js/news-block-editor.js` tare da `ServerSideRender` live preview).
- [x] Shortcode `[kh_news_section]` mai amfani da renderer iri ɗaya ga Classic Editor / widgets.
- [x] Gutenberg Block Patterns 4 a rukunin `Kanohost News Sections`: *Featured Split*, *3-Column Overlay Grid*, *List + Sidebar*, da *Compact Trending List*.
- [x] Zaɓuɓɓuka: taken sashe, `contained`/`full-width`, sidebar (`none`/`right`/`left`), category/tag slug, count, sorting (`date`, `comment_count`, `modified`, `rand`), manual exclude IDs, auto-dedupe (`kh_news_get_displayed_ids()`), da pagination.

### Mataki na 4 — Layout bisa shafi, category da post (`Release 1.5`) — ✅ AN KAMMALA
- [x] Tsarin inheritance: `Global Theme Setting → Category Setting → Post Setting` (`kh_news_resolve_setting()` a `inc/meta-boxes.php`).
- [x] Category settings: layout (`grid`/`list`), sidebar (`right`/`left`/`none`), posts count override, accent color (`category_edit_form_fields`).
- [x] Post meta box: layout (`sidebar`/`full-width`), sidebar override, featured image style (`standard`/`wide`/`hidden`), toggles na author box, share buttons, da related posts.
- [x] Page meta box: `full-width`, ɓoye title, ɓoye header, ɓoye footer.
- [x] Archives & Search tab a Dashboard (`archive_layout`, `archive_excerpt_length`, `archive_show_pagination`).

### Mataki na 5 — Header, navigation da mobile UX — ✅ AN KAMMALA (`Release 1.6.0`)
- [x] Keyboard controls: focus mai bayyana, Escape don rufewa + dawo da focus, rufe mobile menu bayan zaɓar link.
- [x] Sabunta `aria-expanded`, `aria-controls`, `aria-pressed`, da `aria-label`.
- [x] Header layouts: `default`, `centered`, `compact` + Customizer preview.
- [x] Mobile drawer style option: `full-width` ko `compact` (`kh-drawer-compact`).
- [x] Active state styling ga menu & search toggle buttons (`.kh-icon-btn[aria-expanded="true"]`).
- [x] Breaking ticker da social links masu kunnawa/kashewa.

### Mataki na 6 — Ayyuka, SEO da tallace-tallace — ✅ AN KAMMALA (`Release 1.6.0`)
- [x] Rage queries na sassan featured homepage: hero/tiles/trending suna amfani da featured-selection query guda ɗaya maimakon queries uku; main feed query yana nan daban. Featured-selection query yana gudana a pagination domin a kiyaye post exclusion. Tiles da cards suna lazy-load; hero kaɗai eager.
- [x] Ad slots masu tsafta (`ad_header_below`, `ad_post_top`, `ad_post_bottom`) a tab ɗin **Ads**.
- [x] Kammala structured data na `NewsArticle` (`author` Person, `publisher` Organization, `image`, `datePublished`, `dateModified`) ba tare da yin gogayya da Yoast/RankMath kan meta/canonical ba.
- [x] Toggles na share buttons da labels masu fassara (English default).

### Mataki na 7 — Starter layouts, Reset & Export/Import (`Release 1.6`) — ✅ AN KAMMALA
- [x] Starter layouts 3: **News**, **Magazine**, **Minimal** (`inc/tools.php`).
- [x] English UI strings a duk templates, dashboard settings, customizer, blocks, da JS (bisa buƙatar mai site).
- [x] Reset-to-default tare da nonce & `manage_options` capability check.
- [x] Export/Import na theme settings (JSON backup & restore).

---

## Tarihin Sabuntawa (Detailed Update Log)

### [1.6.0] — 2026-12-21 (Mataki na 5, 6 & 7 — Final Polish, Ads, Presets, Tools & English UI)
- **`inc/tools.php`:** Sabon module mai **Starter Layouts** 3 (*News*, *Magazine*, *Minimal*), **Export Settings (JSON download)**, **Import Settings (JSON restore)**, da **Reset to Defaults** tare da nonces, capability checks, da sanitization.
- **`inc/admin-settings.php` & `inc/options.php`:** An ƙara tabs **Ads** (`ad_header_below`, `ad_post_top`, `ad_post_bottom`) da **Tools**, da zaɓin `mobile_drawer_style` (`full-width` / `compact`).
- **SEO Schema (`single.php`):** An kammala `NewsArticle` structured data (`Person` author, `Organization` publisher, `datePublished`, `dateModified`, `image`).
- **English UI Conversion:** An mayar da dukkan UI strings, labels, placeholders, dashboard tabs, customizer controls, Gutenberg block labels, da JS fallbacks zuwa **clean English** bisa buƙatar mai amfani.
- **CSS (`assets/css/main.css`):** An ƙara active state styling (`.kh-icon-btn[aria-expanded="true"]`), compact mobile drawer (`body.kh-drawer-compact`), da ad slot styling.
- **Gwaji:** PHP `20/20` OK (`php -l`) · JS `3/3` OK (`node --check`).

### [1.5.0] — 2026-12-21 (Mataki na 4 — Per-Category, Post & Page Layouts + Inheritance)
- **`inc/meta-boxes.php`:** Sabon tsarin `kh_news_resolve_setting()` mai inheritance (`Global → Category → Post`), category term meta fields (`kh_cat_layout`, `kh_cat_sidebar`, `kh_cat_posts_count`, `kh_cat_color`), post meta box (layout, sidebar, featured style, author/share/related overrides), da page meta box (full-width, hide title/header/footer) tare da nonces, capability checks, da sanitization.
- **`inc/options.php` & `inc/admin-settings.php`:** An kara tab ɗin **Archives** tare da `archive_layout`, `archive_excerpt_length`, da `archive_show_pagination`.
- **Templates & CSS:** An sabunta `functions.php`, `style.css`, `header.php`, `footer.php`, `single.php`, `page.php`, `archive.php`, `search.php`, `template-parts/content-card.php`, da `assets/css/main.css` zuwa `1.5.0`.
- **Gwaji:** PHP `19/19` OK (`php -l`) · JS `3/3` OK (`node --check`).

### [1.4.0] — 2026-12-21 (Mataki na 3 — Homepage Builder / News Blocks & Patterns)
- **`inc/news-blocks.php`:** Sabon server-side news section renderer (`kh_news_render_section()`), request-level deduplication tracker (`kh_news_add_displayed_ids()` / `kh_news_get_displayed_ids()`), `[kh_news_section]` shortcode, dynamic Gutenberg block `kanohost/news-section`, da block patterns 4 (`kanohost-news`).
- **`assets/js/news-block-editor.js`:** Zero-build vanilla JS Gutenberg editor script mai InspectorControls da `ServerSideRender` live preview.
- **`functions.php`, `style.css`, `index.php`, `assets/css/main.css`:** An daidaita version zuwa `1.4.0`, an haɗa `inc/news-blocks.php`, an yi tracking na hero/featured IDs a `index.php`, kuma an ƙara CSS na dukkan layouts 5 (`featured`, `grid`, `list`, `overlay`, `compact`).
- **Gwaji:** PHP `18/18` OK (`php -l`) · JS `3/3` OK (`node --check`).

### [1.3.0] — 2026-12-21 (Mataki na 2 — Dashboard na Customization)
- **`inc/options.php`:** Sabon tsarin defaults, `kh_news_get_options()`, `kh_news_get_option()`, cikakken sanitization (`kh_news_sanitize_options()`), font stacks, social links helpers, dynamic CSS generator (`kh_news_build_dynamic_css()`), body modifier classes, da copyright placeholder formatter (`{year}`, `{site}`). Yana kiyaye tsofaffin `theme_mods` (`kh_primary_color`, `kh_breaking_text`).
- **`inc/admin-settings.php`:** Sabon tabbed WordPress Settings API page a **Appearance → Kanohost Settings** mai tabs 6: *General*, *Header*, *Homepage*, *Posts*, *Styling & Typography*, da *Footer*.
- **`inc/customizer.php` & `assets/js/customizer-preview.js`:** Customizer panel (`Kanohost News Settings`) wanda ke amfani da `type => 'option'` (`kh_news_settings[...]`) tare da `postMessage` live preview ga launuka, breaking news text, da copyright.
- **`functions.php`, `style.css`, `assets/css/main.css`:** An daidaita version zuwa `1.3.0`, an haɗa dynamic CSS variables, boxed/full-width, header layouts (`default`, `centered`, `compact`), sidebar (`right`, `left`, `none`), homepage `grid`/`list`, footer `1`/`2`/`3` columns, da `dark_mode_default`.
- **`header.php`, `index.php`, `single.php`, `footer.php`, `template-parts/content-card.php`:** Duk suna bin sabbin toggles da saitunan Dashboard/Customizer.
- **Gwaji:** PHP `17/17` OK (`php -l`) · JS `2/2` OK (`node --check`).

### [1.2.1] — 2026-12-21 (Mataki na 1 — Foundation Fixes)
- **`style.css` & `functions.php`:** An daidaita version zuwa `1.2.1`.
- **`functions.php`:** Featured helper yana dawo da cached post objects; `kh_news_modify_homepage_query()` yana cire IDs ɗin daga main feed.
- **`index.php`:** Template yana amfani da waɗannan post objects kai tsaye, ba tare da query na biyu ba. Featured-selection query yana aiki a homepage pagination domin a kiyaye exclusion.
- **`sidebar.php`:** Sabon fayil na bai-daya da ke kiran `sidebar-1` ko `template-parts/sidebar-default.php`; an sabunta `index.php`, `archive.php`, `search.php`, `single.php`, da `page.php` su yi amfani da `get_sidebar()`.
- **`search.php`:** An gyara `<h1>` search heading ta yadda babu HTML cikin `esc_html__()`, an kara class `.kh-search-term` a `assets/css/main.css`.
- **`header.php`, `single.php`, `assets/js/main.js`, `assets/css/main.css`:** An maye gurbin emojis da inline SVG icons, an saka translatable `data-*` attributes, an gyara `aria-*` updates, auto-close mobile drawer on link click, da focus restoration on Escape.
- **Gwaji:** Duk fayilolin PHP 14 sun wuce `php -l`, kuma `assets/js/main.js` ya wuce `node --check`.

### Code review follow-up — 2026-12-21
- An cire query na biyu da ke ɗauko post objects bayan featured IDs; helper ɗaya yanzu yana dawo da post objects da template da main-query exclusion suke rabawa.
- An cire `wp_count_posts()` daga homepage query modification.
- An gyara bayanin pagination: featured-selection query yana gudana a homepage requests domin main feed ya ci gaba da ware featured posts ba tare da overlap ba.
- An fayyace cewa Customizer live preview (`postMessage`) yana aiki ga breaking text, colors da copyright; sauran controls suna amfani da refresh.
- An sauya file links a `PROGRESS.md` da `report.md` zuwa relative paths.
- Syntax verification: PHP files `20/20` sun wuce `php -l`; JS files `3/3` sun wuce `node --check`. Ba a yi live WordPress/browser verification ba.

### Production quality follow-up — 2026-12-21
- **SEO/schema (`single.php`):** An ƙara `url` da `mainEntityOfPage`; publisher Organization yanzu yana da site URL da logo URL idan an sa custom logo ko site icon.
- **Accessibility (`single.php`, `assets/css/main.css`):** Publisher schema details suna amfani da visually-hidden class maimakon inline `display:none`; copy status yana da `role="status"` da `aria-live="polite"`; an ƙara `prefers-reduced-motion` support ga transitions, animations da smooth scrolling.
- **Resilience (`assets/js/main.js`):** Copy link yanzu yana da fallback idan Clipboard API babu ko ya ƙi aiki.
- **Verification:** An sake gudanar da syntax checks: PHP files `20/20` sun wuce `php -l`; JS files `3/3` sun wuce `node --check`. Ba a gudanar da live WordPress/browser checks ba.

### Release 1.7.0 — Widgets and Footer Areas
- **WordPress widgets:** An kunna block-based Widgets editor support. An adana `sidebar-1` don compatibility, sannan an ƙara Home, Single Article, Archive/Search da Page sidebars. `sidebar.php` yana amfani da na context idan an cika shi, in ba haka ba ya koma `sidebar-1` sannan default fallback.
- **Footer widgets:** An ƙara `footer-1`, `footer-2`, `footer-3`; an haɗa su da zaɓin `footer_columns`. Widget area mai widgets yana maye gurbin tsohon built-in content na wannan column; idan babu widget, tsohon content yana nan.
- **Theme version:** An ɗaga `style.css` da `KH_THEME_VERSION` zuwa `1.7.0`.
- **Verification:** PHP syntax checks `20/20` da JavaScript `3/3` sun wuce; ba a yi live WordPress/browser review ba.

### Release 1.8.1 — Front Page News and Active UX Layer
- **Static Home page:** An ƙara `front-page.php` domin static front page ya nuna editor content (idan akwai), Featured Stories, Trending Now da Latest News.
- **Homepage settings:** Latest News yana amfani da `home_layout`, `home_posts_count` da `sidebar_position`; Featured Stories yana mutunta `featured_category`; block renderer yana dedupe posts tsakanin sassa.
- **UX stylesheet:** An enqueue `assets/css/ux-refresh.css` bayan `main.css` ta `filemtime()` cache-busting.
- **Theme version:** An daidaita `style.css` da `KH_THEME_VERSION` zuwa `1.8.1`.
- **Verification:** PHP syntax checks `21/21` da JavaScript `3/3` sun wuce. Live WordPress/browser review bai faru ba tukuna.

### Release 2.4.0 — Advanced Widgets, Header/Footer Layouts, Mobile
- **Widgets:** An kunna 8 nau'ikan widgets: News Posts, Topic Pills, Social Links, Newsletter Box, Topic Chips, Advertisement HTML, Author Card, da Breaking Headlines.
- **Widget areas:** An ƙara "Mobile Drawer Widgets" da `footer-4`; yawa 10 ne su daga sidebars 5 + footer 4. Za a zaɓi footer columns 1-4.
- **Header & Footer layouts:** An ƙara header "split" (logo | menu centered | actions) da footer layouts: columns (widget areas), classic (About/Categories/Quick Links), minimal (About/Categories), da brand (centered).
- **Mobile:** An ƙara drawer: search box, category chips, newsletter box, da widgets; kuma configurable bottom bar (Categories, Saved, Menu, Top).
- **Accessibility:** Escape ya ce drawer/search, focus zai koma; 44px targets da focus-visible.
- **Version:** An ɗaga version zuwa 2.4.0 (style.css da `KH_THEME_VERSION`).
- **Verification:** PHP `php -l` daga fayilu da aka maye gurbin ɗaya duk sun wuce; JS `node --check` ya wuce. Ba a gudanar da live WordPress/browser ba.
- **Render harness (stubbed WordPress):** footer columns 1-4 + layouts columns/classic/minimal/brand sun bayyana daidai (widget fallback, categories, quick links, newsletter); header drawer yana bayyana da search/categories/newsletter/menu/widgets ko kuma idan header yaɓe.

### Settings propagation fix — 2026-12-22
- An cire hard-coded UX line-height da font-size overrides da suke rinjayar `body_line_height` da `heading_font_size`; CSS yanzu yana amfani da dynamic tokens daga Theme Settings.
- Admin value yana ajiyewa bisa bayanin mai amfani; frontend effects har yanzu suna buƙatar duba a browser, musamman idan cache plugin/CDN yana aiki.

### UX and publishing follow-up — 2026-12-30
- **Drawer/search accessibility:** Drawer yanzu yana da dialog semantics, ya zama inert idan a rufe yake, yana mayar da focus ga inda aka buɗe shi, kuma Tab yana kullewa cikin drawer/search yayin buɗe su.
- **Empty content states:** Category tabs da author strip suna nuna saƙon bayani idan babu posts ko writers; REST category filter yana da nasa empty result.
- **Magazine permissions:** An ƙara `Magazine Publishing Access`: ta tsohuwa tana bin post roles kamar da; ana iya iyakance ƙirƙira, gyara da wallafawa ga administrators ba tare da canza WordPress roles ba.
- **Footer branding:** An ƙara logo na footer na light da dark mode a Kanohost Settings da Customizer. Idan ba a sa su ba, theme na amfani da logo na yau da kullum da ya dace da mode ɗin.
- **Newsletter:** An bar gyaransa zuwa wani lokaci kamar yadda aka nema.
- Ba a canza theme version ba. Ba a yi live browser/WordPress verification ba.

### Responsive feature controls — 2026-12-30
- **Sidebar:** An ƙara toggle na desktop wanda ke ɓoye sidebar, ya faɗaɗa babban content grid, kuma ya bar tsarin mobile bisa layout ɗin da aka zaɓa.
- **Bookmarks:** An raba Save / Bookmark Articles zuwa desktop da mobile; article control da header/mobile shortcut suna bin toggle ɗin da ya dace.
- **Search:** An raba header/quick-bar search button na desktop da mobile. Search box na cikin mobile drawer yana da toggle nasa kamar da.
- Tsoffin settings na bookmark/search suna ciyar da sababbin toggles idan shafin ya fara amfani da su, domin tsohon off/on state ya ci gaba.
- Ba a canza theme version ba. Ba a yi live browser/WordPress verification ba.

### Site-name branding — 2026-12-30
- Search modal, theme settings page/panel, category meta labels, widget labels, block pattern categories, and author fallback now use the WordPress site title or generic wording instead of a hard-coded theme brand.
- The default breaking-news text uses the site title; previously saved default/custom ticker text replaces the old theme name at display time.
- Theme metadata still keeps a stable `Theme Name` so WordPress can identify and install the package.

### Desktop Menu Drawer control — 2026-12-30
- An ƙara `Desktop Menu Drawer` a Header settings da Customizer. Ana iya nuna ko ɓoye hamburger drawer a desktop ba tare da canza inline desktop menu ko mobile drawer ba.
- Drawer ɗaya da keyboard/focus handling ɗinsa ake amfani da shi; mobile da desktop suna da visibility toggles dabam.

### [1.2.0] — 2026-12-21 (Jannah-Style UI/UX)
- An kara Hero Mosaic Grid, Trending Strip, Editorial Cards, Ranked Sidebar Fallback, Reading Progress Bar, Social Share Bar, Author Bio Box, Related Posts, da 3-column Footer.

### [1.1.0] — 2026-12-21 (Architecture, Responsive & Security)
- An fitar da CSS/JS zuwa `assets/`, an kara Mobile Menu Drawer, Search Bar, Dark Mode anti-FOUC script, `content-card.php`, `searchform.php`, `comments.php`, strict escaping, da HTTP/WordPress security hardening.

### Magazine PDF Section — 2026-12-25
- **Custom Post Type:** `kh_magazine` (slug `/magazines/`) tare da featured image cover, PDF upload meta box (tare da MIME type check `application/pdf`), issue/volume, publication date, page count.
- **Templates:** `archive-kh_magazine.php`, `single-kh_magazine.php`, `page-magazines.php` (Magazine Showcase template tare da pagination & dedupe na latest issue).
- **UI/UX & Review Fixes:** Modern 3D Digital Newsstand upgrade (`.kh-mag-spine`, ambient dark hero + live stats pills, overlapping featured issue card, hover "Read Issue →" pill, breadcrumbs, dark PDF reader shell with fullscreen link, `More Issues` 3-col grid, SVG button icons), `.kh-mag-badge-inline` fix (`position: static`), `.kh-share-tg`/`.kh-share-li`/`.kh-share-em` colors, da SEO plugin guard ga OG/Twitter meta tags a `header.php`.
- **DearFlip support:** Single page yana amfani da `apply_filters( 'the_content', $content )` don gudanar da shortcodes na DearFlip ba tare da karya quotes ba.
- **Rewrite:** Auto-flush rewrite rules per theme version.
- **Verification:** PHP `php -l` duk fayiloli `28/28` sun wuce; JS `3/3` sun wuce `node --check`.

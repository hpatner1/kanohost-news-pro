# Rahoton Gyara da Inganta Theme — Kanohost News Pro

> [!NOTE]
> Wannan rahoto ne mai ci gaba (**Living Report**). Duk lokacin da aka yi sabon gyara ko kari a cikin theme din **Kanohost News Pro**, za a rika sabunta wannan takarda don kiyaye tarihin sauye-sauye.

Hanyoyin fayilolin da ke cikin rahoton suna amfani da relative links domin su yi aiki bayan an kwafi ko an tura project ɗin.

---

## Bayanin Takaitacce (Overview)

| Siffa | Bayani |
| :--- | :--- |
| **Sunan Theme** | Kanohost News Pro |
| **Sigar Yanzu (Version)** | `2.8.1` (daga `1.8.1`) |
| **Manufar Gyara** | Zane na zamani (Modern & Clean), Responsive Design, Tsaftar Code, da Karfafaffen Tsaro (Security Hardening) |
| **Ranar Sabuntawa ta Karshe** | 2026-12-28 |
| **Matsayin Gwaji** | Ba a gudanar da syntax checks ko live WordPress visual QA a wannan mataki ba. |

---

## Tarihin Sabuntawa (Update Log)

### [2.8.1] — 2026-12-28: Navigation & Bookmark Visibility Controls
- **Desktop menu:** An ƙara toggle a Theme Settings → Header da Customizer domin nuna/ɓoye desktop navigation.
- **Mobile menu:** An ƙara toggle a Theme Settings → Mobile da Customizer. Yana sarrafa hamburger, drawer da Menu shortcut na bottom bar tare.
- **Save / Bookmark Articles:** An tabbatar setting ɗin yana sarrafa bookmark buttons na cards, header button, saved-articles drawer da mobile Saved shortcut; an bayyana tasirinsa a settings.
- **QA:** Ba a yi live WordPress preview ba tukuna.

### [2.5.0] — 2026-12-28: Responsive Header & Footer Templates
- **Desktop header presets:** An bar zaɓuɓɓukan header guda huɗu, sannan aka ƙara zaɓin amfani da Primary ko Secondary Header Menu.
- **Mobile header presets:** An ƙara standard, centered, stacked da compact; kowanne yana da tsarin logo da controls nasa a ƙananan allo.
- **Logo customization:** An ƙara Media Library pickers na Light Mode Logo, Dark Mode Logo da Mobile Logo. Idan ba a saita su ba, theme yana amfani da WordPress Custom Logo ko sunan site.
- **Menu locations:** An ƙara Secondary Header Menu da Secondary Footer Menu tare da zaɓin location a Theme Settings da Customizer.
- **Footer presets:** An kiyaye desktop layouts guda huɗu, sannan aka ƙara mobile stacked, centered, compact da banded styles masu zaman kansu.
- **Ads:** An ƙara Mobile Header Ad Slot daban da Below Header Ad Slot.
- **Files:** `functions.php`, `style.css`, `header.php`, `footer.php`, `inc/options.php`, `inc/admin-settings.php`, `inc/customizer.php`, `assets/css/theme.css`, `assets/js/admin-media.js`.
- **QA:** Syntax checks da live WordPress preview suna jiran gudanarwa. `UI-UX-UPGRADE-PLAN.md` ba a gyara shi ba.

### [2.6.0] — 2026-12-28: Logo Size Guidance & Magazine Library Refresh
- **Logo size indicators:** A Media Library picker na Theme Settings, Light/Dark logos suna nuna shawarar `440 × 96 px` da girman display na desktop/mobile; Mobile Logo yana nuna shawarar `300 × 64 px`. Ana nuna ainihin girman hoton da aka zaɓa kuma yana sabuntawa nan take.
- **Customizer guidance:** An saka girman da ya dace a bayanin Light, Dark da Mobile logo media controls.
- **Magazine Library:** `page-magazines.php` da `archive-kh_magazine.php` sun sami search da sort na sabon ko tsohon issue, sakamakon da ya dace, clear filters, da pagination mai riƙe da filters.
- **Magazine presentation:** An ƙara responsive toolbar, daidaitattun cover ratios, card actions da keyboard focus states a `assets/css/theme.css`.
- **Install ZIP:** An shirya `kanohost-news-pro-v2.6.0.zip` mai theme files kawai; an cire `.git`, screenshots da planning artifacts.
- **QA:** Ba a gudanar da syntax checks ko WordPress visual QA ba. `UI-UX-UPGRADE-PLAN.md` bai canza ba.

### [2.6.1] — 2026-12-28: Mobile Dark Mode & Site Surface Colors
- **Mobile appearance toggle:** An saka Dark/Light button a cikin mobile drawer, tare da wata toggle guda daya da ke sabunta label, icon, `aria-label` da `aria-pressed` na desktop da mobile.
- **Dark background fix:** An ƙara specificity ga `html[data-theme="dark"]` domin Theme Settings `bg_color` na light mode kada ya mamaye dark background.
- **Dark palette:** An sabunta background, surface, elevated surface, borders, muted text da shadows zuwa palette mai matakai, tare da `color-scheme: dark` domin native form controls.
- **Component styling:** An daidaita dark-mode mobile appearance control da newsletter email field da sabbin surface tokens.
- **QA:** Ba a gudanar da live visual QA ba tukuna. `UI-UX-UPGRADE-PLAN.md` bai canza ba.

### [2.8.0] — 2026-12-28: Ten Distinct Starter Layouts
- **Adadin layouts:** Starter Layouts yanzu suna da guda 10; an bar presets shida da suke akwai, an ƙara huɗu don kaiwa goma.
- **Sabbin designs:** *Civic Journal* (warm broadsheet), *Midnight Wire* (dark newsroom), *Visual Desk* (image-first feature layout), da *The Ledger* (business briefing).
- **Bambancin preset:** Kowanne sabon layout yana da nasa palette, font pairing, desktop/mobile header, feed/sidebar da footer settings.
- **Preview cards:** An ƙara swatches na launuka a katin kowane layout domin sauƙaƙa kwatantawa kafin amfani.
- **QA:** Ba a yi live WordPress preview ba tukuna.

### [2.7.1] — 2026-12-28: Mobile Dark Logo, Drawer Spacing & Homepage Newsletter
- **Mobile dark logo:** An ƙara logo na dark mode na musamman ga mobile header, tare da amfani da Mobile Logo idan ba a zaɓi dark variant ba.
- **Widget spacing:** An ware kowane widget a Mobile Drawer da padding, border, background da tazara domin kada abubuwan su cakudu.
- **Homepage Newsletter Box:** An ƙara checkbox a Theme Settings → Homepage da Customizer domin nuna ko ɓoye signup banner ɗin.
- **QA:** Ba a gudanar da live WordPress QA ba tukuna.

### [2.7.0] — 2026-12-28: Mobile Drawer Widgets & Frontend Copy Controls
- **Mobile Drawer Widgets:** An tsara `sidebar-mobile` a matsayin widget area mai zaɓin show/hide, optional heading, da matsayi kafin ko bayan Daily Briefing. An fayyace yadda ake sarrafa shi a Appearance → Widgets da Kanohost Settings → Mobile.
- **Drawer text:** Search placeholder/button, Categories heading, Menu heading, Daily Briefing section title, da newsletter title/description/button yanzu suna cikin Theme Settings da Customizer.
- **Mobile bottom bar:** Home, Search, Topics, Saved, Menu da Top labels sun zama editable.
- **Header copy:** An ƙara saitin rubutun Breaking News badge.
- **Sanitization:** Sabbin strings suna bi ta `sanitize_text_field`; matsayi da toggles suna da allow-list/boolean sanitation.
- **QA:** Live WordPress save, widget rendering da responsive preview suna jiran duba. `UI-UX-UPGRADE-PLAN.md` bai canza ba.

### [2.3.0] — 2026-12-24: Upgrade & Hardening Plan (Phase 1–4)
- **Security:** Kara `Content-Security-Policy: upgrade-insecure-requests` a [functions.php](./functions.php); saka `validate_callback` da `Cache-Control: public, max-age=120` a REST endpoint `GET /wp-json/kanohost/v1/posts` a [inc/rest-and-blocks-plus.php](./inc/rest-and-blocks-plus.php).
- **i18n & Escaping:** Gyara hard-coded `Tags:` zuwa `esc_html__( 'Tags:', 'kanohost-news-pro' )` a [single.php](./single.php:155).
- **Avatar Lazy Loading:** Kara `loading => lazy` a dukkan `get_avatar()` kiran a [template-parts/content-card.php](./template-parts/content-card.php:61), [single.php](./single.php:161), da [inc/rest-and-blocks-plus.php](./inc/rest-and-blocks-plus.php:255).
- **Inline Styles Removed:** Cire dukkan inline `style="..."` zuwa classes a `assets/css/theme.css` a [404.php](./404.php), [archive.php](./archive.php), [index.php](./index.php), [search.php](./search.php).
- **Mobile Touch Targets:** Saka CSS skeleton loader (`kh-skeleton`) da fade transition (`kh-fade-enter`) a [assets/css/theme.css](./assets/css/theme.css).
- **Settings:** Sauke `mobile_drawer_style` duplicate a tab Header a [inc/admin-settings.php](./inc/admin-settings.php); saka `body_font_size`, `body_line_height`, `heading_font_size` da `postMessage` live preview a [inc/customizer.php](./inc/customizer.php); saka Clear Transients Cache button a tab Tools a [inc/tools.php](./inc/tools.php).
- **Performance:** Kara `fetchpriority="high"` ga hero/featured hotuna (`index.php:48`, `single.php:79`); kara `decoding="async"` ga card/thumbnail hotuna; saka transient caching (ticker 15 minti, category rail 30 minti) a [header.php](./header.php) da invalidation a [functions.php](./functions.php) `save_post` + `edited_category`.
- **SEO JSON-LD:** Ci gaba [inc/seo-schema.php](./inc/seo-schema.php) mai `WebSite` (tare da `SearchAction`), `BreadcrumbList`, da `NewsArticle` a `wp_head`.
- **Assets:** Compress `screenshot.png` daga `1816 KB` zuwa `~250 KB`; sabunta `report.md` zuwa `v2.3.0`.
- **Gwaji:** PHP `24/24` OK (`php -l`) · JS `3/3` OK (`node --check`).

---

### [1.6.0] — 2026-12-21: Matakai na 5, 6 & 7 na UPGRADE-PLAN.md (Tools, Ads, SEO Schema & English UI)
- **Tools & Starter Presets:** An ƙirƙiri [inc/tools.php](./inc/tools.php) tare da **Starter Layouts** (*News*, *Magazine*, *Minimal*), **Export/Import JSON**, da **Reset to Defaults** masu nonces & capability checks.
- **Ads & Mobile Drawer Options:** An ƙara tabs **Ads** (`ad_header_below`, `ad_post_top`, `ad_post_bottom`) da **Tools** a [inc/admin-settings.php](./inc/admin-settings.php), da `mobile_drawer_style` (`full-width`/`compact`).
- **SEO Schema:** An kammala `NewsArticle` structured data (`Person`, `Organization`, `datePublished`, `dateModified`, `image`) a [single.php](./single.php).
- **English Theme UI:** An mayar da dukkan UI strings, dashboard labels, customizer controls, Gutenberg block labels, da JS fallbacks zuwa **clean English**.
- **Gwaji:** PHP `20/20` OK (`php -l`) · JS `3/3` OK (`node --check`).

---

### [1.5.0] — 2026-12-21: Mataki na 4 na UPGRADE-PLAN.md (Category, Post & Page Overrides + Inheritance)
- **Inheritance Resolver & Meta Boxes:** An ƙirƙiri [inc/meta-boxes.php](./inc/meta-boxes.php) tare da `kh_news_resolve_setting()` (`Global → Category → Post`), category term meta (layout, sidebar, posts count, accent color), post meta box (layout, sidebar, featured image style, author/share/related toggles), da page meta box (full-width, hide title/header/footer) masu nonce & capability checks.
- **Archives & Search Settings:** An ƙara tab ɗin **Archives** a [inc/admin-settings.php](./inc/admin-settings.php) da options a [inc/options.php](./inc/options.php).
- **Templates & CSS Integration:** An sabunta `functions.php`, `style.css`, `header.php`, `footer.php`, `single.php`, `page.php`, `archive.php`, `search.php`, `template-parts/content-card.php`, da `assets/css/main.css` zuwa `1.5.0`.
- **Gwaji:** PHP `19/19` OK (`php -l`) · JS `3/3` OK (`node --check`).

---

### [1.4.0] — 2026-12-21: Mataki na 3 na UPGRADE-PLAN.md (Homepage Builder / News Blocks & Patterns)
- **Dynamic News Section Block & Shortcode:** An ƙirƙiri [inc/news-blocks.php](./inc/news-blocks.php) mai server-side renderer (`kh_news_render_section()`), request-level deduplication tracker, shortcode `[kh_news_section]`, block `kanohost/news-section`, da Block Patterns 4 (*Featured Split*, *3-Column Overlay Grid*, *List + Sidebar*, *Compact List*).
- **Zero-Build Block Editor UI:** An ƙirƙiri [assets/js/news-block-editor.js](./assets/js/news-block-editor.js) mai InspectorControls (title, layout, width, sidebar, category/tag, count, sort, exclude IDs, dedupe, pagination) da `ServerSideRender` live preview.
- **Styles & Integration:** An sabunta `functions.php`, `style.css`, `index.php`, da `assets/css/main.css` zuwa `1.4.0`.
- **Gwaji:** PHP `18/18` OK (`php -l`) · JS `3/3` OK (`node --check`).

---

### [1.3.0] — 2026-12-21: Mataki na 2 na UPGRADE-PLAN.md (Dashboard na Customization)
- **Central Options & Sanitization:** An ƙirƙiri [inc/options.php](./inc/options.php) mai single upgrade-safe option (`kh_news_settings`), strict sanitization, backward compatibility da tsofaffin `theme_mods`, font stacks, social links helpers, body modifier classes, da dynamic CSS variables.
- **Tabbed Dashboard Settings:** An ƙirƙiri [inc/admin-settings.php](./inc/admin-settings.php) a **Appearance → Kanohost Settings** tare da tabs 6: *General*, *Header*, *Homepage*, *Posts*, *Styling & Typography*, da *Footer*.
- **Customizer Preview:** An sabunta [inc/customizer.php](./inc/customizer.php) da [assets/js/customizer-preview.js](./assets/js/customizer-preview.js) masu amfani da `kh_news_settings[...]`. Live preview (`postMessage`) yana aiki ga breaking text, launuka da copyright; sauran controls suna amfani da refresh.
- **Templates & CSS Wiring:** An sabunta `functions.php`, `style.css`, `assets/css/main.css`, `header.php`, `index.php`, `single.php`, `footer.php`, da `template-parts/content-card.php` domin su bi dukkan toggles (boxed/full-width, header layouts, sidebar left/right/none, home grid/list, dark mode default, typography, share/author/related/reading time/breadcrumbs, footer columns & copyright placeholders).
- **Gwaji:** PHP `17/17` OK (`php -l`) · JS `2/2` OK (`node --check`).

---

### [1.2.1] — 2026-12-21: Mataki na 1 na UPGRADE-PLAN.md (Gyaran Tushe)
- **Hana Duplicate Posts a Homepage & Rage Queries:** Featured helper a [functions.php](./functions.php) yana dawo da post objects, `pre_get_posts` kuma yana cire IDs-ɗin daga main feed. [index.php](./index.php) yana amfani da objects ɗin kai tsaye maimakon yin query na biyu bayan an samo IDs. Featured-selection query yana gudana a homepage requests, ciki har da pagination, domin kiyaye exclusion ba tare da overlap ba.
- **Daidaita Version:** An daidaita `Version` a [style.css](./style.css) da `KH_THEME_VERSION` a [functions.php](./functions.php) zuwa `1.2.1`.
- **Gyara Search Heading:** An cire HTML (`<span>`) daga cikin `esc_html__()` a [search.php](./search.php) tare da class `.kh-search-term`.
- **Unified Sidebar Fallback:** An kirkiro [sidebar.php](./sidebar.php) kuma an yi amfani da `get_sidebar()` a `index.php`, `archive.php`, `search.php`, `single.php`, da `page.php`.
- **Icons, Translatable Labels & Accessibility:** An maye gurbin emojis a [header.php](./header.php) da [single.php](./single.php) da crisp inline SVGs, an kara `data-label-*` / `data-aria-*` attributes, sannan an inganta [assets/js/main.js](./assets/js/main.js) (Escape focus restore, auto-close mobile drawer on link click, dynamic `aria-label` & `aria-pressed`).
- **Progress Tracking:** An kirkiro [PROGRESS.md](./PROGRESS.md) a cikin folder din theme don bin diddigin dukkan matakan [UPGRADE-PLAN.md](./UPGRADE-PLAN.md).
- **Gwaji:** PHP `14/14` sun wuce `php -l`; JS ya wuce `node --check`.

---

### [1.2.0] — 2026-12-21: Kawata UI/UX (Jannah-Style Magazine Design)

#### 1. Shafin Farko (Homepage Magazine Layout)
- **Hero Mosaic Grid:** An maye gurbin tsohon Hero layout da **Jannah-style Mosaic Grid** a [index.php](./index.php) (babban labari 1 a hagu + tiles 2 masu hoto da gradient overlay a dama).
- **Trending Numbered Strip:** An kara jerin labarai 4 masu lamba (`01` zuwa `04`) a karkashin Hero Mosaic.
- **Editorial Cards:** An inganta [template-parts/content-card.php](./template-parts/content-card.php) da category badge a saman hoto, hoton marubuci (`get_avatar`), da lokacin karatu.
- **Ranked Sidebar Fallback:** An kirkiro [template-parts/sidebar-default.php](./template-parts/sidebar-default.php) mai nuna jerin labarai 5 masu tashe (`01`–`05`) da category chips idan ba a zuba widgets a sidebar ba.

#### 2. Shafin Karanta Labari (Single Post Reading Experience)
- **Reading Progress Bar:** An kara sandar nuna ci gaban karatu a saman shafi a [single.php](./single.php) da [assets/js/main.js](./assets/js/main.js).
- **Social Share Bar:** An kara madannan raba labari zuwa **WhatsApp**, **X (Twitter)**, **Facebook**, da **Kwafi Link** (tare da alamar tabbaci).
- **Author Bio Box & Related Posts:** An kara akwatin bayanin marubuci da sashin **Labarai Masu Alaka** (3-column grid ta hanyar `kh_news_get_related_posts()` a [functions.php](./functions.php)).

#### 3. Multi-Column Footer
- An inganta [footer.php](./footer.php) zuwa tsarin rukunoni 3 (**Brand Info**, **Rukunoni / Categories**, da **Hanyoyin Sauri**).

#### 4. Gwajin Inganci (Verification)
- An gudanar da `php -l` a kan dukkan fayilolin PHP 13 (ciki har da sabon `template-parts/sidebar-default.php`) — **Babu kuskuren syntax ko daya**.

---

### [1.1.0] — 2026-12-21: Babban Gyaran Tsari, Zane, Responsiveness & Tsaro

#### 1. Tsarin Fayiloli da Tsaftar Code (Architecture & Clean Code)
- **Fitar da CSS da JS:** An cire inline `<style>` da `<script>` daga cikin templates (`header.php`, `footer.php`, `index.php`, `single.php`) zuwa fayiloli na daban:
  - [style.css](./style.css) — CSS tokens/variables na Light & Dark Mode da base styles.
  - [assets/css/main.css](./assets/css/main.css) — Cikakken tsarin layout na dukkan shafuka (Home, Archive, Search, Single, Page, 404).
  - [assets/js/main.js](./assets/js/main.js) — Sarrafa Dark Mode toggle, Mobile Drawer, Header Search, Escape key close, da Back-to-Top.
- **Gyara Shafukan Archive, Search & Page:** A baya shafukan `archive.php`, `search.php`, da `page.php` ba su da CSS din `.kh-content-layout`, `.kh-card-grid`, da `.kh-single-layout` saboda suna cikin `index.php` da `single.php` ne kawai. Yanzu duk shafukan suna amfani da [assets/css/main.css](./assets/css/main.css).
- **Reusable Components:** An cire maimaita HTML din katin labari zuwa [template-parts/content-card.php](./template-parts/content-card.php), sannan aka kirkiro [searchform.php](./searchform.php) da [comments.php](./comments.php).

#### 2. Zane na Zamani & Responsive Design
- **Mobile Navigation Drawer & Header Search:** An maye gurbin tsohon tsarin da ke boye menu a kan waya da **Mobile Hamburger Menu Drawer** mai aiki tare da `aria-expanded`, da kuma **Expandable Search Bar** a [header.php](./header.php).
- **Dark Mode ba tare da FOUC ba:** An saka karamin script a `wp_head` (priority `1`) a [functions.php](./functions.php) domin saita `data-theme="dark"` tun kafin shafi ya bayyana, tare da goyon bayan `prefers-color-scheme`.
- **Inganta UI/UX na Labarai:**
  - Pulse indicator mai motsi a kan *Mai Dumi-Dumi* (Breaking News).
  - Hover zoom da ingantaccen gradient overlay a Hero section.
  - Sticky sidebar a kan manyan alluna (`@media` > 960px).
  - Breadcrumb, lokacin karatu (`kh_news_reading_time()`), da Next/Previous post navigation a [single.php](./single.php).
  - Accessibility: Skip-to-content link (`.skip-link`) da `:focus-visible` outlines.

#### 3. Karfafa Tsaro (Security Hardening)
- **Strict Output Escaping:** An tabbatar da `esc_html()`, `esc_url()`, da `esc_attr()` a dukkan fitar da bayanai a templates (kamar `get_the_author()`, `get_the_title()`, `get_permalink()`, `get_bloginfo()`, da `get_search_query()`).
- **Customizer CSS Injection Protection:** An maye gurbin raw `<style>` echo da `sanitize_hex_color()` tare da `wp_add_inline_style()` a [functions.php](./functions.php).
- **WordPress & HTTP Hardening:**
  - Boye sigar WordPress daga `<head>`, RSS feeds (`the_generator`), da asset query strings (`style_loader_src` / `script_loader_src`).
  - Cire `rsd_link`, `wlwmanifest_link`, da `wp_shortlink_wp_head`.
  - Rufe `xmlrpc_enabled` domin kariya daga hare-haren amplification/brute-force.
  - Sanya HTTP security headers a `send_headers`: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, da `Permissions-Policy`.

#### 4. Gwajin Inganci (Verification)
- An gudanar da `php -l` a kan dukkan fayilolin PHP 12:
  - `404.php`, `archive.php`, `comments.php`, `footer.php`, `functions.php`, `header.php`, `index.php`, `page.php`, `search.php`, `searchform.php`, `single.php`, `template-parts/content-card.php` — **Babu kuskuren syntax ko daya**.

---

## Jerin Fayilolin Theme din (Current Inventory)

| Fayil | Matsayi | Aikin sa |
| :--- | :--- | :--- |
| [functions.php](./functions.php) | An sabunta | Setup, enqueue, security hardening, customizer, helpers |
| [style.css](./style.css) | An sabunta | Theme metadata, CSS variables, base typography & accessibility |
| [assets/css/main.css](./assets/css/main.css) | Sabo | Cikakken responsive layout da UI components |
| [assets/js/main.js](./assets/js/main.js) | Sabo | Dark mode, mobile drawer, search bar, back-to-top |
| [header.php](./header.php) | An sabunta | Topbar, header, desktop/mobile nav, search bar |
| [footer.php](./footer.php) | An sabunta | Footer layout, menu, copyright, back-to-top |
| [index.php](./index.php) | An sabunta | Hero section, trending list, card grid, pagination |
| [single.php](./single.php) | An sabunta | Breadcrumb, labari, tags, post nav, comments |
| [page.php](./page.php) | An sabunta | Tsarin shafuka na dindindin |
| [archive.php](./archive.php) | An sabunta | Rukunin labarai (categories, tags, authors, dates) |
| [search.php](./search.php) | An sabunta | Sakamakon bincike |
| [404.php](./404.php) | An sabunta | Shafin kuskuren 404 |
| [inc/tools.php](./inc/tools.php) | Sabo (v1.6.0) | Starter layouts, Reset-to-default & JSON Export/Import |
| [inc/meta-boxes.php](./inc/meta-boxes.php) | Sabo (v1.5.0) | Category/Post/Page overrides & inheritance resolver |
| [inc/news-blocks.php](./inc/news-blocks.php) | Sabo (v1.4.0) | Dynamic Gutenberg News Section block, shortcode & patterns |
| [assets/js/news-block-editor.js](./assets/js/news-block-editor.js) | Sabo (v1.4.0) | Zero-build Gutenberg editor UI with live ServerSideRender |
| [inc/options.php](./inc/options.php) | Sabo (v1.3.0) | Shared defaults, sanitization, dynamic CSS & helpers |
| [inc/admin-settings.php](./inc/admin-settings.php) | Sabo (v1.3.0) | Tabbed Settings API dashboard (Appearance → Kanohost Settings) |
| [inc/customizer.php](./inc/customizer.php) | Sabo (v1.3.0) | Customizer panel wired to `kh_news_settings` |
| [assets/js/customizer-preview.js](./assets/js/customizer-preview.js) | Sabo (v1.3.0) | Live preview script for Customizer |
| [sidebar.php](./sidebar.php) | Sabo (v1.2.1) | Unified sidebar template with default fallback |
| [PROGRESS.md](./PROGRESS.md) | Sabo (v1.2.1) | Progress tracking & update log against UPGRADE-PLAN.md |
| [template-parts/content-card.php](./template-parts/content-card.php) | Sabo (v1.2.0) | Reusable Jannah-style post card component |
| [template-parts/sidebar-default.php](./template-parts/sidebar-default.php) | Sabo (v1.2.0) | Ranked posts & category chips sidebar fallback |
| [searchform.php](./searchform.php) | Sabo | Custom accessible search form |
| [comments.php](./comments.php) | Sabo | Comments list da comment form |

---

## Bita na baya-bayan nan — 2026-12-21

- An cire query na biyu da ke ɗauko featured post objects bayan an samo IDs; homepage da main-query exclusion yanzu suna amfani da cached objects daga helper ɗaya.
- An cire `wp_count_posts()` daga gyaran homepage main query.
- An daidaita bayanin pagination: featured-selection query yana gudana a pagination domin kada featured posts su maimaitu ko su jawo overlap.
- An fayyace iyakar Customizer `postMessage` preview: breaking text, colors da copyright ne ke canzawa kai tsaye; sauran controls suna buƙatar refresh.
- Starter layouts presets ne na theme settings, ba cikakken shigo da demo content ba.
- An mayar da file links zuwa relative paths.
- Lambobin syntax checks da ke cikin release log rahotanni ne na lokacin da aka gudanar da su; ba a sake gudanar da su a wannan bita ba.

### Production quality follow-up

- **Article schema:** `single.php` ya ƙara article URL da `mainEntityOfPage`. Publisher Organization yana bayyana site URL da logo URL idan akwai custom logo ko site icon.
- **Accessibility:** An maye gurbin publisher schema `display:none` da visually-hidden CSS; sakon “Copied!” yana sanar da assistive technology ta hanyar live status region; reduced-motion preference yanzu yana kashe smooth scrolling da transitions/animations masu tsawo.
- **Copy link resilience:** Clipboard API idan bai samu ko ya gaza ba, ana gwada hanyar fallback; UI yana nuna “Copied!” ne kawai idan an kwafa link ɗin.
- **Verification:** An sake gudanar da syntax checks: PHP files `20/20` sun wuce `php -l`; JS files `3/3` sun wuce `node --check`. Ba a gudanar da live WordPress/browser checks ba.

### Release 1.7.0 — Widget Customization

- An kunna WordPress block-based Widgets editor.
- An adana `Main Sidebar (Fallback)` mai ID `sidebar-1` don compatibility, tare da ƙarin widget areas na homepage, single article, archive/search da pages.
- Sidebar template yana zaɓar widget area bisa nau'in shafi, sannan ya koma `sidebar-1` ko built-in fallback idan babu widgets a context area.
- An ƙara widget areas uku na footer (`footer-1` zuwa `footer-3`) waɗanda ke bin zaɓin footer columns. Widgets a column suna maye gurbin built-in content na wannan column.
- An ɗaga version metadata zuwa `1.7.0`.
- **Verification:** An sake gudanar da `php -l` a PHP files `20/20` da `node --check` a JS files `3/3`; duk sun wuce. Ba a yi live WordPress/browser checks ba.

### Release 1.8.1 — Static Front Page and Active UX Layer

- An ƙara [front-page.php](./front-page.php) domin WordPress static Home page ya nuna editor content (idan akwai), Featured Stories, Trending Now da Latest News maimakon page title da sidebar kaɗai.
- Latest News yana amfani da `home_layout`, `home_posts_count` da `sidebar_position`; featured category ana amfani da ita a Featured Stories, kuma block renderer yana rage maimaituwar posts.
- An haɗa [assets/css/ux-refresh.css](./assets/css/ux-refresh.css) a frontend bayan `main.css` tare da `filemtime()` cache-busting. Wannan yana tabbatar da sabon UI layer yana lodawa.
- An ɗaga `style.css` da `KH_THEME_VERSION` zuwa `1.8.1`.
- **Verification:** PHP syntax checks `21/21` da JavaScript `3/3` sun wuce; live WordPress/browser review bai faru ba tukuna.

### Theme Settings propagation follow-up — 2026-12-22

- An gano cewa `assets/css/ux-refresh.css` yana da fixed `line-height` da article-title `font-size` waɗanda ke override dinamik tokens na dashboard.
- An canza su su karanta `--kh-line-height` da `--kh-h1-size`, don `Body Line Height` da `Article Title Size (H1)` su shafi frontend.
- Ba a gudanar da live browser check ba; cache purge na site/CDN na iya zama dole don ganin sabon CSS.

### UX and publishing follow-up — 2026-12-30

- **Drawer/search focus:** Mobile drawer yana da dialog label, ana cire shi daga keyboard navigation idan a rufe yake, focus yana shiga drawer idan an buɗe shi, Tab yana zagayawa cikin overlay, sannan focus yana komawa ga abin da ya buɗe drawer/search.
- **Empty sections:** Category-tabs da author-strip suna nuna bayani maimakon barin sarari babu komai idan babu labarai ko marubuta. Category REST endpoint ma yana mayar da sakon babu labarai.
- **Magazine publishing permission:** Sabon setting yana barin default ɗin da ake da shi, wato bin ikon posts. Admin zai iya zaɓar administrators-only; ba a canza capabilities na WordPress roles ba.
- **Footer logos:** An ƙara media controls daban na footer light logo da dark logo a Kanohost Settings da Customizer. Idan babu dedicated logo, footer yana amfani da regular light/dark logos.
- **Newsletter:** An jinkirta gyaransa zuwa wani lokaci na gaba bisa umarnin mai amfani.
- **Version/review:** Ba a canza theme version ba. `git diff --check` ya wuce (Git ya nuna sanarwar LF/CRLF kawai). Ba a yi live WordPress ko browser review ba.

### Responsive feature controls — 2026-12-30

- **Desktop sidebar toggle:** An ƙara `Show Sidebar on Desktop` a Theme Settings da Customizer. Idan an kashe, babban grid yana faɗaɗa zuwa full width a desktop; mobile yana bin layout ɗinsa.
- **Bookmarks:** An raba controls zuwa desktop da mobile. Article bookmark button, desktop header control, da mobile Saved shortcut suna ɓoyewa bisa breakpoint da toggle ɗinsu.
- **Search:** Header/quick-bar search button yana da desktop da mobile toggles daban. Search box a mobile drawer yana ci gaba da samun toggle daban nasa.
- **Compatibility:** Idan sababbin options babu a saitunan da aka riga aka ajiye, ana kwafa tsohon shared on/off state na bookmarks da search zuwa toggles biyu.
- **Version/review:** Ba a canza version ba. `git diff --check` ya wuce; ba a yi live browser/WordPress review ba.

### Site-name branding — 2026-12-30

- Search modal title, settings screens, category meta labels, widget labels, block pattern categories, and author fallback now use the WordPress site title or neutral wording instead of hard-coded theme branding.
- The default breaking ticker welcomes the site by its configured title. Existing ticker text also replaces the old theme name when rendered.
- `style.css` retains a stable WordPress Theme Name field because WordPress uses it to identify and install the theme.

### Desktop Menu Drawer control — 2026-12-30

- Added a separate `Desktop Menu Drawer` checkbox to the Header settings and Customizer. It controls the desktop hamburger/slide-over drawer independently of the normal desktop navigation and the mobile drawer toggle.
- The desktop and mobile breakpoints each show the same accessible drawer only when their respective option is enabled.

# Kanohost News Pro — Comprehensive UI/UX, Grid Templates & Blocks Upgrade Plan

> **Baseline:** Kanohost News Pro `v1.8.1` (Widgets, `assets/css/ux-refresh.css`, static `front-page.php`, English UI Edition)  
> **Target:** `v2.0.0` Modern Editorial Design System, Grid Template Library & Gutenberg Blocks Suite  
> **Goal:** Transform Kanohost News Pro into a flagship, publication-grade digital news and magazine theme — combining the visual polish of modern newsrooms (The Verge, Reuters, Axios, Newspack, and Jannah Pro) with rich **Grid Templates**, flexible **Gutenberg Blocks & Patterns**, and ultra-smooth **Modern UX/UI**, while staying fast, lightweight, accessible, and zero-bloat (zero jQuery, zero build step required).

---

## 1. Current UI/UX Audit (`v1.8.1`)

### Existing Progress Noted (`v1.8.1`)
- `front-page.php` renders Featured Stories, Trending Now, and Latest News on static WordPress Home pages while preserving authored page content above the feed.
- `assets/css/ux-refresh.css` (7.3 KB) is enqueued after `assets/css/main.css` (32.2 KB) to deliver the first editorial refresh layer.
- Dynamic variables (`--kh-line-height`, `--kh-h1-size`) remain connected to dashboard settings.
- Existing `kanohost/news-section` block & `[kh_news_section]` shortcode (`inc/news-blocks.php`) already support 5 baseline layouts: `featured`, `grid`, `list`, `overlay`, and `compact`, plus 4 patterns.
- PHP `21/21` and JS `3/3` pass syntax checks; browser-level visual QA matrix is still pending.

### Key Modernization Gaps
1. **Fragmented CSS Layering:** `main.css` has 12 incrementally appended sections plus `ux-refresh.css` overriding parts of it. Consolidating into one token-driven design system reduces duplication and ensures every template and block shares identical rhythm.
2. **Incomplete Design Tokens:** Missing standardized `clamp()` fluid typography scale, spacing scale (`--kh-space-1`..`12`), layered OLED dark surfaces, elevation hierarchy, and motion easing curves.
3. **Limited Grid Variety:** Current templates cover only basic 2-column grid, horizontal list, hero mosaic, and overlay 3-col. Modern news sites rely on **Bento grids, asymmetric 3-column magazines, 4-column newsroom briefings, split hero + compact lists, live-update timelines, opinion/avatar rows, and dark spotlight bands**.
4. **Single Block Scope:** Only one block (`kanohost/news-section`) exists. Editors need dedicated, zero-build editorial blocks & full-page starter patterns (Hero Bento, Category Tabs, Breaking/Live Timeline, Newsletter CTA, Columnists/Authors Strip, Multimedia/Video Grid, and Ad/Promo Card).
5. **Static Header & Navigation:** Needs scroll-aware frosted glass sticky header, animated mega-dropdown with category post previews, cycling breaking-news ticker, horizontal scrollable category rail, `Ctrl+K` command search modal, and slide-over mobile drawer with backdrop.
6. **Reading Experience Depth:** `single.php` needs optimal reading measure (`68–72ch`), editorial drop-cap option, sticky floating share/bookmark rail on desktop, font sizer (`A-`/`A`/`A+`), auto-generated Table of Contents (TOC), image lightbox, copy-code button, and circular scroll-progress back-to-top button.
7. **Micro-Interactions & Engagement:** Needs toast notifications ("Link copied!", "Article saved!"), client-side Saved Articles / Bookmarks drawer (`localStorage`), rich 404/Search dead-end recovery, and subtle `prefers-reduced-motion`-safe motion.
8. **Dark Mode Depth:** Needs true OLED layered surfaces (`#090d16` → `#111827` → `#1a2335`), translucent hairline borders, and gentle photo dimming (`brightness(0.92)`).

---

## 2. Design System Architecture (`v2.0` Foundation)

### 2.1 Multi-Layer Color & Surface Tokens

| Token | Light Mode | Dark Mode (OLED) | Purpose |
| :--- | :--- | :--- | :--- |
| `--kh-bg` | `#f6f8fb` | `#090d16` | Page canvas |
| `--kh-surface` | `#ffffff` | `#111827` | Cards, article container, panels |
| `--kh-surface-elevated` | `#ffffff` | `#1a2335` | Dropdowns, modals, slide-over drawers |
| `--kh-surface-alt` | `#f1f5f9` | `#162032` | Quote boxes, toolbars, code blocks |
| `--kh-glass` | `rgba(255,255,255,0.88)` | `rgba(17,24,39,0.88)` | Frosted sticky header & floating pills |
| `--kh-text` | `#0f172a` | `#f1f5f9` | Primary headings & body copy |
| `--kh-text-secondary` | `#334155` | `#cbd5e1` | Excerpts & lead decks |
| `--kh-text-muted` | `#64748b` | `#94a3b8` | Meta, dates, captions |
| `--kh-border` | `#e2e8f0` | `rgba(148,163,184,0.18)` | Hairline dividers |
| `--kh-border-strong` | `#cbd5e1` | `rgba(148,163,184,0.34)` | Focus & hover states |
| `--kh-primary` | `#2563eb` (customizable) | `#3b82f6` | Brand accent, links, active tabs |
| `--kh-accent` | `#dc2626` (customizable) | `#ef4444` | Breaking / Live status |

### 2.2 Fluid Typography Scale (`clamp()`)
- `--kh-text-xs`: `0.75rem` (12px) — badges, timestamps, kickers
- `--kh-text-sm`: `0.875rem` (14px) — excerpts, compact titles, nav links
- `--kh-text-base`: `clamp(0.95rem, 0.9rem + 0.2vw, 1.05rem)` — body copy
- `--kh-text-lg`: `clamp(1.1rem, 1rem + 0.4vw, 1.25rem)` — card titles & lead text
- `--kh-text-xl`: `clamp(1.25rem, 1.1rem + 0.7vw, 1.65rem)` — section headers & tile titles
- `--kh-text-2xl`: `clamp(1.55rem, 1.25rem + 1.3vw, 2.2rem)` — hero headline
- `--kh-text-3xl`: `clamp(1.75rem, 1.35rem + 1.9vw, 2.75rem)` — article H1
- Reading measure: `max-width: 70ch` for article paragraphs.
- Optional privacy-friendly webfont pairing toggle (System Sans default for instant speed; optional `Inter` + `Source Serif 4` or `Plus Jakarta Sans`).

### 2.3 Spacing, Radii, Elevation & Motion
- **Spacing:** `--kh-space-1` (`4px`) to `--kh-space-12` (`64px`).
- **Radii:** `--kh-radius-sm` (`8px`), `--kh-radius` (`14px`), `--kh-radius-lg` (`20px`), `--kh-radius-pill` (`999px`).
- **Shadows:** `--kh-shadow-xs`, `--kh-shadow-sm`, `--kh-shadow-md`, `--kh-shadow-lg` (tinted slate in light mode, deep ambient in dark mode).
- **Motion:** `--kh-ease: cubic-bezier(0.22, 1, 0.36, 1)`; `160ms` micro, `260ms` state, `420ms` media hover; global `@media (prefers-reduced-motion: reduce)` disable.

---

## 3. Editorial Grid Templates Library (`v2.0`)

All grid templates will be CSS Grid-based, zero-CLS (`aspect-ratio` locked), mobile-first, responsive across `360px–1440px`, and reusable across **Homepage, Archives, Search, Shortcodes, and Gutenberg Blocks**:

| # | Grid Template Slug | Visual Layout | Best Use Case | Responsive Behavior |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `bento-hero` | **Bento Mosaic:** 1 large hero (2×2) + 1 wide top tile + 2 smaller bottom tiles | Homepage lead showcase | 2×2 desktop → 1 hero + 2-col tablet → 1-col stack mobile |
| 2 | `magazine-3col` | **Asymmetric Magazine:** Large center feature flanked by stacked left list & ranked right rail | Top News / National desk | 3-col desktop → 2-col tablet → vertical stack mobile |
| 3 | `featured-split` | **Featured + Side Stack:** 1 big lead card (60%) + 4 compact horizontal thumbnail cards (40%) | Category showcase sections | 2-col desktop → stacked mobile |
| 4 | `grid-2col` | **Classic Editorial 2-Col:** Equal-height cards with badge, clamped title, excerpt, author & meta | Main feed & archives | 2-col desktop/tablet → 1-col mobile |
| 5 | `grid-3col` | **Balanced 3-Col:** Crisp magazine cards with tighter vertical rhythm | Full-width category / related | 3-col desktop → 2-col tablet → 1-col mobile |
| 6 | `grid-4col` | **Briefing 4-Col:** Compact vertical cards with image + kicker + bold headline (no excerpt) | Quick News, Tech, Sports | 4-col desktop → 2-col tablet → snap-scroll / 1-col mobile |
| 7 | `overlay-grid` | **Overlay Poster Cards:** Full-bleed photography with WCAG-tuned gradient scrim & bottom title | Editor's Picks, Travel, Lifestyle | 3-col desktop → 2-col tablet → snap-scroll mobile |
| 8 | `list-editorial` | **Horizontal List:** Large `16:10` left thumbnail + right kicker, headline, excerpt & footer meta | Latest News feed & search results | Horizontal desktop/tablet → stacked card mobile |
| 9 | `masonry-digest` | **Staggered Editorial Digest:** Alternating tall/short visual rhythm (CSS columns / auto-flow grid) | Feature essays & culture | 3-col desktop → 2-col tablet → 1-col mobile |
| 10 | `carousel-rail` | **Snap-Scroll Rail:** Horizontal scrollable card strip with subtle prev/next arrow buttons | Trending, Must-Read, mobile decks | Scroll-snap horizontal on all sizes |
| 11 | `spotlight-dark` | **Dark Contrast Band:** Full-width OLED-dark section (`tone="dark"`) with crisp light typography | Special Reports, Investigations, Video | Full-bleed band + inner responsive grid |
| 12 | `compact-ranked` | **Numbered Digest List:** Minimal typographic list (`01`–`06`) with category tag & timestamp | Most Read / Sidebar / Footer deck | Single column / 2-column wide |
| 13 | `timeline-live` | **Live Updates Timeline:** Vertical rail with timestamp dot, "LIVE" pulse badge & concise update card | Breaking coverage & live blogs | Clean single column |
| 14 | `opinion-authors` | **Columnist / Opinion Row:** Cards highlighting circular author avatar, name, role & italicized headline | Opinion, Editorial & Columns | 4-col desktop → 2-col tablet → snap-scroll mobile |

### Unified Card Component Variants (`template-parts/card-*.php`)
Instead of repeating CSS overrides across templates, introduce a clean modifier system:
- `.kh-card--grid` (standard vertical editorial card)
- `.kh-card--list` (horizontal thumbnail + content)
- `.kh-card--overlay` (full-bleed photo + scrim + white headline)
- `.kh-card--compact` (small side-thumb + kicker + title)
- `.kh-card--briefing` (headline-forward, optional text-only micro card)
- `.kh-card--opinion` (author avatar spotlight card)
- Shared card extras: glass category badge, optional bookmark icon button, subtle hover zoom, video/audio format badge, and `line-clamp` for pixel-aligned rows.

---

## 4. Modern Gutenberg Blocks & Patterns Suite (`v2.0`)

All blocks remain **zero-build vanilla JS** (`wp.*` globals) with live `ServerSideRender` previews — zero webpack/npm required for theme users:

### 4.1 Upgrade Existing Block: `kanohost/news-section`
Add new attributes & visual options to `inc/news-blocks.php` + `assets/js/news-block-editor.js`:
- **New `layout` choices:** `bento`, `magazine-3col`, `grid-3col`, `grid-4col`, `carousel`, `timeline`, `opinion`, `masonry` (alongside existing `featured`, `grid`, `list`, `overlay`, `compact`).
- **New `tone` option:** `default` (surface), `subtle` (tinted alt background), `dark` (high-contrast Spotlight band).
- **New `header_style` option:** `underline`, `accent-bar`, `pill-tabs`, `centered`.
- **New display toggles:** `show_excerpt`, `show_author`, `show_date`, `show_reading_time`, `show_bookmark`, `show_badge`, `excerpt_length`.
- **New `offset` control:** Skip `N` posts cleanly for multi-block pages.
- **Keep automatic deduplication (`dedupe`)** and per-block `exclude` IDs so stories never repeat across a page.

### 4.2 New Dedicated Editorial Blocks
| Block Name | Purpose | Key Controls |
| :--- | :--- | :--- |
| `kanohost/hero-bento` | Dedicated front-page Bento Mosaic hero showcase | Variant (`bento` / `mosaic-3` / `full-bleed`), category filter, show author/reading time, eager LCP image |
| `kanohost/category-tabs` | Interactive tabbed news block (switch categories without page reload via lightweight REST/fetch + graceful link fallback) | Up to 5 category tabs, layout (`grid-3col` / `featured-split` / `list`), count, tone |
| `kanohost/live-timeline` | Breaking news / live event coverage feed | Title, LIVE pulse badge, category/tag filter, count, timestamps |
| `kanohost/newsletter-cta` | Modern email signup / subscription banner | Headline, description, button label, form action URL or shortcode slot, style (`card` / `gradient` / `dark`) |
| `kanohost/author-strip` | Featured journalists & opinion columnists strip | Role/user selection or recent authors, columns (`2–4`), show bio/article count |
| `kanohost/promo-banner` | Clean sponsored / ad / house promo card inside page layouts | Label ("Sponsored"), image URL, headline, CTA text & link, alignment |

### 4.3 Full-Page & Section Block Patterns (`Kanohost News Library`)
Ready-to-insert one-click patterns for the WordPress Block Editor:
- **Section Patterns:** Bento Hero Deck, 3-Column Magazine Block, Dark Spotlight Special Reports, Live Coverage Timeline, 4-Column Quick Briefings, Opinion & Columnists Row, Category Tabs Showcase, Newsletter Split CTA, Carousel Must-Read Rail.
- **Full-Page Starter Patterns:**
  1. *Modern Flagship Newsroom* (Bento Hero + Trending Rail + Category Tabs + List Feed w/ Sidebar + Dark Spotlight + Newsletter)
  2. *Editorial Magazine Edition* (Centered Hero + 3-Col Magazine + Masonry Digest + Opinion Row + Overlay Picks)
  3. *Minimal Briefing Portal* (Compact Ticker + Headline Briefings + Clean 1-Col List + Newsletter Card)

---

## 5. Additional Modern UX/UI Features

### Header, Navigation & Discovery
- **Frosted Glass Sticky Header:** Smooth `backdrop-filter: blur(12px)` + shadow elevation (`header.is-scrolled`).
- **Animated Mega-Dropdown (Desktop):** Hovering/focusing a primary category menu item can display a clean panel with 3–4 latest posts (thumbnail + title + date) and a "View All →" link.
- **Cycling Breaking News Ticker:** Smooth auto-rotate (pause on hover/focus) with prev/next arrows and optional `latest_posts` or `custom_text` mode.
- **Horizontal Category Rail:** Scrollable sub-nav pill bar below header for effortless thumb browsing on mobile.
- **`Ctrl+K` / `Cmd+K` Command Search Modal:** Sleek centered spotlight overlay with instant popular category chips, recent search hints, and Escape focus restore.
- **Slide-Over Mobile Drawer:** Smooth transform animation, dimmed backdrop scrim, body scroll lock, close (`X`) button, and clean nested accordion submenus.
- **Optional Mobile Bottom Quick Bar:** Compact thumb-friendly bar on small phones (`Home`, `Search`, `Saved`, `Menu`, `Top`).

### Flagship Reading Experience (`single.php`)
- **Centered / Split Editorial Header:** Category pill, fluid H1, optional excerpt deck, author chip (avatar + name + bio link), published/updated date, and reading time pill.
- **Sticky Floating Share & Save Rail (Desktop `>= 1200px`):** Vertical rail beside the reading column while preserving the inline share bar on mobile/tablet.
- **Compact Reading Toolbar:** Font size switcher (`A-` / `A` / `A+`), **Save/Bookmark Article** (`localStorage`), Print-friendly button, and Copy Link with sleek **Toast Notification**.
- **Auto-Generated Table of Contents (TOC):** Collapsible "In This Article" card for posts with 3+ `<h2>` headings, with smooth scroll & active section highlight.
- **Rich Prose Polish:** Optional editorial drop-cap, styled pull-quotes, responsive scrollable tables, figure/caption frames, **copy button on `<pre><code>` blocks**, and lightweight **vanilla JS Image Lightbox** for article photos.
- **Enhanced Post Navigation:** Thumbnail previews on Previous/Next Article cards + aligned Related Articles grid.

### Engagement, States & Footer
- **Client-Side Bookmarks / Saved Articles Drawer:** Readers can bookmark any card or article (`localStorage`, zero database load) and view/manage saved items from a sleek slide-over panel.
- **Enhanced Search & 404 Pages:** Result count badge, highlighted search term, popular category chips, and 3 trending articles so dead ends keep readers engaged.
- **Modern Footer:** Brand summary, **real inline SVG brand icons** (Facebook, X, WhatsApp, Instagram, YouTube), 2-col categories, quick links, optional inline newsletter box, and circular **Scroll-Progress Back-to-Top** button.
- **Polished Comment Threads:** Modern nested comment cards, post-author badge, reply pills, and crisp accessible focus states.

---

## 6. Phased Execution Roadmap

| Phase | Target Version | Focus | Priority |
| :--- | :--- | :--- | :--- |
| **Phase 1** | `v2.0.0-alpha` | **Design Tokens, CSS Consolidation & OLED Dark Mode** — Merge `main.css` + `ux-refresh.css` into a single token-driven stylesheet, add `clamp()` type scale, spacing/motion tokens, `prefers-reduced-motion`, diagonal editorial placeholders, and strict `aspect-ratio` containers (`CLS ≈ 0`). | Critical |
| **Phase 2** | `v2.0.0-beta` | **Card Component System & Grid Templates Library** — Implement `template-parts/card-*.php` variants + all 14 responsive CSS Grid templates (`bento-hero`, `magazine-3col`, `grid-3col`, `grid-4col`, `overlay-grid`, `masonry-digest`, `carousel-rail`, `spotlight-dark`, `timeline-live`, `opinion-authors`, etc.). | Critical |
| **Phase 3** | `v2.0.0-rc1` | **Gutenberg Blocks & Patterns Suite** — Upgrade `kanohost/news-section` (new layouts, `tone`, `header_style`, `offset`, display toggles) + add `hero-bento`, `category-tabs`, `live-timeline`, `newsletter-cta`, `author-strip`, `promo-banner` blocks and 3 full-page starter patterns. | High |
| **Phase 4** | `v2.0.0-rc2` | **Modern Header, Navigation & Discovery UX** — Frosted glass sticky header, cycling breaking ticker, category rail, `Ctrl+K` command search modal, slide-over mobile drawer with backdrop, mega-dropdown preview, and optional mobile bottom quick bar. | High |
| **Phase 5** | `v2.0.0-rc3` | **Flagship Article Reading Experience** — Optimal `70ch` measure, sticky share/bookmark rail, reading toolbar (`A-`/`A`/`A+`, print, copy toast), auto TOC, drop-cap option, image lightbox, copy-code button, and thumbnail prev/next cards. | High |
| **Phase 6** | `v2.0.0-rc4` | **Bookmarks Drawer, Rich Search/404, SVG Social Footer & Comments** — `localStorage` Saved Articles panel, upgraded Search/404 recovery states, inline SVG brand icons, circular scroll-progress back-to-top, and modern nested comments UI. | Medium-High |
| **Phase 7** | `v2.0.0` | **QA Matrix, Accessibility & Performance Audit** — Test `360px`–`1440px` viewports, WCAG 2.1 AA contrast in Light & Dark modes, keyboard flows (`Tab`, `Escape`, `Ctrl+K`), CSS/JS size budget, and `php -l` / `node --check`. | Medium |

---

## 7. Dashboard Controls to Add With `v2.0` (Keep It Clean & Focused)

Only add high-value toggles inside existing **Appearance → Kanohost Settings** tabs:
- **Header:** `show_category_rail`, `breaking_ticker_mode` (`static` / `latest_posts`), `enable_mobile_bottom_bar`
- **Homepage:** `hero_template` (`bento-hero` / `featured-split` / `magazine-3col`)
- **Posts:** `enable_toc`, `enable_font_sizer`, `enable_bookmarks`, `enable_drop_cap`, `enable_image_lightbox`
- **Styling:** `enable_google_fonts` (optional, off by default for speed/privacy)

---

## 8. Performance, Accessibility & Quality Budgets (`v2.0.0`)

| Metric | Target |
| :--- | :--- |
| **Total Theme CSS** | `< 42 KB` uncompressed (`< 9 KB` gzipped) after consolidating `main.css` + `ux-refresh.css` |
| **Total Frontend JS** | `< 16 KB` uncompressed (`< 5 KB` gzipped), zero jQuery, zero external libraries |
| **Core Web Vitals** | Hero eager + locked `aspect-ratio` (`CLS ≈ 0`), all below-fold images `loading="lazy"` |
| **Accessibility** | WCAG 2.1 AA contrast (`≥ 4.5:1` body, `≥ 3:1` large text), `≥ 44×44px` tap targets, `prefers-reduced-motion`, full keyboard support (`Tab`, `Escape`, `Ctrl+K`) |
| **Security & Standards** | Strict WP escaping (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`), REST nonce/read-only sanitization, `php -l` & `node --check` 100% clean |
| **Viewport QA Matrix** | `360px`, `390px`, `768px`, `1024px`, `1280px`, `1440px` (Light & Dark modes) |

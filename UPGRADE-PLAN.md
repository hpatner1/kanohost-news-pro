# Kanohost News Pro — Tsarin Upgrade

## Manufa

Wannan takarda tana tsara yadda za a inganta Kanohost News Pro bisa nazarin tsarin customization na Jannah Theme da kuma abubuwan da aka gano a cikin theme ɗinmu. Manufar ita ce a ba mai site ikon tsara shafin daga WordPress dashboard cikin sauƙi, tare da kiyaye saurin theme, ingancin lamba, da sauƙin amfani.

Jannah tana ba da zaɓuɓɓukan header, styling, typography, sidebar, homepage blocks, da saitunan post/category. Za mu yi koyi da irin wannan sassauci da tsari, amma mu fara da abubuwan da suka dace da Kanohost News Pro maimakon ƙara fasaloli marasa muhimmanci.

## Ka'idojin gini

1. **Gyara tushe kafin ƙara fasali.** A fara da matsalolin da ke shafar abin da mai ziyara yake gani ko aikin theme.
2. **Saituna su kasance masu sauƙin ganowa.** A rarraba su zuwa General, Header, Homepage, Posts, Archives, Styling, Typography da Footer.
3. **A yi amfani da damar WordPress.** A fifita Gutenberg blocks/patterns, Settings API, Customizer preview da widgets inda suka dace.
4. **A rage dogaro da builder na musamman.** Kada a gina page builder mai nauyi daga sifili idan Gutenberg zai iya biyan bukatar.
5. **A kiyaye sauri da SEO.** Kowane sabon zaɓi ya kamata ya guji ƙara queries ko assets marasa amfani.
6. **A tanadi tsoffin saituna masu kyau.** Idan admin bai canza wani zaɓi ba, theme ya ci gaba da nuna layout mai kyau.

## Mataki na 1 — Gyaran tushe da ingancin yanzu

**Fifiko: Mafi girma**  
**Sigar da ake nufi: Release 1.2.1**

### Ayyuka

- Hana labaran hero, tiles da trending su sake bayyana a cikin babban jerin homepage.
- Daidaita sigar theme a `style.css` da `functions.php`.
- Gyara search heading da ya haɗa HTML cikin rubutun da aka tsarkake da `esc_html`.
- Sanya fallback sidebar iri ɗaya a homepage, archive, search, single da page.
- Bincika rubutun Hausa da alamomin da suka gurɓata a UI strings da button labels.
- Sake duba custom queries na homepage domin a guji queries marasa amfani, musamman a shafukan pagination.
- Tabbatar da cewa alamomin accessibility na menu, search, da dark mode suna nuna halin da controls ɗin suke ciki.

### Sakamakon da ake so

Theme ya samu tushe mai tsafta. Labarai ba sa maimaituwa a homepage, sigar theme ɗaya ce, kuma layout ɗin shafuka ya zama daidaitacce.

## Mataki na 2 — Dashboard na customization

**Fifiko: Mafi girma**  
**Sigar da ake nufi: Release 1.3**

A faɗaɗa `Kanohost News Settings` daga zaɓin launin primary da breaking text zuwa saituna masu rukuni.

### General

- Faɗin shafi da zaɓin full-width ko boxed.
- Default sidebar da sticky sidebar/header.
- Zaɓin breadcrumb da back-to-top.

### Header

- Zaɓi daga header layouts biyu ko uku.
- Kunna ko kashe breaking news, search, social links da mobile menu.
- Zaɓin sticky header.
- Preview na header yayin da ake canza saituna, inda Customizer ya dace.

### Homepage

- Zaɓin homepage layout da yawan labarai.
- Zaɓin featured category.
- Kunna/ kashe trending section.
- Tsara jerin sections da block layouts.

### Posts

- Kunna/ kashe author box, share buttons, related posts, breadcrumbs da reading time.
- Zaɓin post layout na asali.

### Styling da Typography

- Launukan header, links, buttons, footer da background.
- Launin dark mode da default ɗinsa.
- Body font da heading font.
- Girman taken labari, body text da line height.

### Footer

- Yawan columns.
- Footer menu da social links.
- Copyright text tare da shekarar yanzu da sunan site.

### Tsarin fasaha

- Yi amfani da WordPress Settings API don saitunan dashboard.
- Yi amfani da Customizer preview a wuraren da ake buƙatar ganin canjin kai tsaye.
- Adana settings a tsari mai jituwa da sabbin sigogi domin kada upgrade ya goge zaɓin admin.
- Tsaftace duk abin da aka shigar daga admin bisa nau'in fitarwa (misali `esc_html`, `esc_attr`, ko `esc_url`).

## Mataki na 3 — Homepage builder mai amfani

**Fifiko: Babba**  
**Sigar da ake nufi: Release 1.4**

A ba admin damar tsara homepage ba tare da gyara PHP ba.

### Abubuwan da builder zai iya yi

- Ƙara, cire da sake jera sections.
- Sanya suna ga section.
- Zaɓin faɗin section: contained ko full-width.
- Zaɓin layout: sidebar dama, sidebar hagu ko babu sidebar.
- Zaɓin news category ko tag.
- Sanya yawan posts, sorting, da posts da za a cire.
- Zaɓin layout na block: babban featured story, grid, list, overlay cards ko compact list.
- Zaɓin pagination inda ya dace.

### Hanyar aiwatarwa

- A fara da WordPress Gutenberg blocks/patterns da reusable templates.
- A ƙirƙiri blocks/patterns na labarai da za a iya sake amfani da su.
- A guji gina proprietary builder mai nauyi sai idan Gutenberg bai iya biyan bukatar da aka tabbatar ba.
- A tabbatar da cewa kowane block yana amfani da queries masu inganci, kuma yana iya cire posts da suka riga suka bayyana a sassan baya.

### Sakamakon da ake so

Admin zai iya sake tsara shafin farko bisa bukatar labarai ba tare da neman developer a kowane canji ba.

## Mataki na 4 — Layout bisa shafi, category da post

**Fifiko: Babba**  
**Sigar da ake nufi: Release 1.5**

### Category

- Zaɓin category layout da yawan posts.
- Launi ko hoton category idan an buƙata.
- Zaɓin sidebar da matsayin sa.

### Post

- Zaɓin full-width ko sidebar.
- Zaɓin salon featured image.
- Kunna/ kashe author box, share buttons da related posts bisa post.

### Page

- Zaɓin full-width.
- Ikon ɓoye header, footer ko title ga takamaiman page.

### Archives da search

- Zaɓin card/list layout.
- Excerpt length.
- Zaɓin pagination.

### Tsarin inheritance

A sa saitunan takamaiman post ko category su gaji default na duniya idan ba a canza su ba:

`Global Theme Setting → Category Setting → Post Setting`

Saitin matakin post zai fi na category fifiko; category kuma zai fi na global theme setting. Wannan yana rage maimaita saituna a kowane post.

## Mataki na 5 — Header, navigation da mobile UX

**Fifiko: Matsakaici zuwa babba**

- Ƙara header layouts: default, centered logo da compact.
- Preview na header a dashboard.
- Zaɓin sticky header.
- Mobile drawer mai zaɓin full-width ko compact.
- Inganta keyboard controls: focus mai bayyana, Escape don rufewa, da rufe menu bayan zaɓar link.
- Ƙara active state ga menu da search.
- Breaking ticker da social links su kasance masu kunnawa/kashewa.
- Tabbatar da `aria-expanded`, `aria-controls` da labels suna sabunta daidai.

## Mataki na 6 — Ayyuka, SEO da tallace-tallace

**Fifiko: Matsakaici**

- Rage yawan queries na homepage kuma a guji maimaita posts tsakanin blocks.
- Lazy-load hotunan da ba su bayyana da wuri ba; hoton hero kaɗai ya samu eager loading idan ya dace.
- Ƙara zaɓin ad slots a wuraren da ba sa katse karatu.
- Kammala structured data na article da ingantattun bayanan author, image da dates.
- Tabbatar da cewa theme ba ya yin gogayya da SEO plugin kan metadata da canonical URLs.
- Ƙara share buttons da za a iya kunnawa/kashewa, tare da labels masu fassara.
- Duba girman CSS/JS da abin da ake enqueue a kowane nau'in shafi.

## Mataki na 7 — Demo, fassara da taimakon mai amfani

**Fifiko: Daga baya**  
**Sigar da ake nufi: Release 1.6**

- Ƙirƙiri starter layouts uku: News, Magazine da Minimal.
- Shirya Hausa translation strings a `languages` directory.
- Ƙara taƙaitaccen bayani ga kowane dashboard setting.
- Samar da reset-to-default.
- Samar da export/import na theme settings domin sauƙaƙa ƙaura tsakanin site.
- Guji haɗa plugins masu nauyi cikin theme sai idan akwai buƙata ta gaske.

## Jadawalin releases

| Release | Babban aiki |
|---|---|
| **1.2.1** | Gyaran duplicate posts, version mismatch, search heading, sidebars da rubutun da ya gurɓata |
| **1.3** | Dashboard settings: colors, typography, header/footer da global layouts |
| **1.4** | Homepage sections da news blocks |
| **1.5** | Category, post da page-level settings |
| **1.6** | Starter layouts, import/export da ƙarin performance polish |

## Ma'aunin nasara

- Labaran da ke hero/tiles/trending ba sa sake fitowa a babban feed sai an zaɓi hakan da gangan.
- Admin zai iya canza launuka, typography, header/footer da global layout daga dashboard.
- Admin zai iya tsara homepage sections ba tare da gyara theme files ba.
- Saitunan post da category suna gaji defaults yadda aka tsara.
- Theme bai ƙara queries ko assets marasa amfani ba saboda customization.
- Navigation da controls suna aiki da keyboard kuma suna da labels masu dacewa.
- Sabon version ba ya goge saitunan da aka adana daga tsohon version.

## Shawarar aiwatarwa

A fara da **Release 1.2.1**, sannan a gina dashboard customization kafin homepage builder. Idan aka fara da builder alhali layouts da settings na asali ba su da tsari, za a tara zaɓuɓɓuka masu rikitarwa. Wannan matakan zai ba Kanohost News Pro sassauci mai kama da tsarin Jannah a hankali, tare da kiyaye sauri da sauƙin amfani.

## Tushen nazarin Jannah

- [Jannah ThemeForest listing](https://themeforest.net/item/jannah-wordpress-news-magazine-theme/19659555) — bayanin demos da fasalolin theme.
- [Header Builder Preview and Header Layouts](https://jannah.helpscoutdocs.com/article/65-header-builder-preview-and-header-layouts) — header layouts da preview.
- [Page Builder](https://jannah.helpscoutdocs.com/article/62-page-builder) — sections, blocks, sorting, categories, exclusions da pagination.
- [News Blocks](https://jannah.helpscoutdocs.com/article/122-news-blocks) — tsarin news blocks da zaɓuɓɓukansu.
- [Styling Settings](https://jannah.helpscoutdocs.com/article/77-styling-settings) — launuka da styling na sassa.
- [Typography Settings](https://jannah.helpscoutdocs.com/article/78-typography-settings) — font families, sizes da weights.
- [Sidebars Settings](https://jannah.helpscoutdocs.com/article/73-sidebars-settings) — default da custom sidebars.
- [Category Layout Settings](https://jannah.helpscoutdocs.com/article/102-category-layout-settings) — category layouts da pagination.
- [Post Page Settings](https://jannah.helpscoutdocs.com/article/98-post-page-settings) — post layouts da inheritance.
- [Page Settings](https://jannah.helpscoutdocs.com/article/147-page-settings) — page-level layout da header/footer options.
- [Footer Settings](https://jannah.helpscoutdocs.com/article/33-footer-settings) — widget columns, footer menu da copyright area.

> Lura: wasu takardun taimakon Jannah an rubuta su a shekarun baya. An yi amfani da su ne don nazarin tsarin da fasalolin customization, ba a matsayin tabbacin cewa kowane zaɓi yana aiki iri ɗaya a duk sabbin sigoginta ba.

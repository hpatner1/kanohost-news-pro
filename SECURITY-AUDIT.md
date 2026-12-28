# Kanohost News Pro — Static Security Audit

**Date:** 2026-12-28
**Scope:** Theme source in this repository (`.php` and front-end/admin JavaScript).
**Method:** Read-only static review of request handlers, capability and nonce checks, REST routes, option/meta sanitization, output escaping, widgets/blocks, media references, and security headers.

## Executive summary

No critical or high-severity vulnerability was identified in the reviewed theme source. The main write paths are protected by WordPress capabilities and nonces, settings use a centralized sanitizer, magazine/search query inputs are constrained, and public REST output is limited to published posts with bounded query counts.

This was a source review, not a live-site penetration test. It does not assess the installed WordPress core, plugins, server configuration, hosting controls, database, or real user roles. No files were changed as part of the audit.

## Findings

### Low — Theme JSON import has no explicit request-size limit

`inc/tools.php` decodes the submitted JSON and sanitizes the resulting settings, and the handler is restricted to administrators with a valid nonce. However, the submitted string has no theme-level length cap before `json_decode()`. A very large authenticated import could consume unnecessary PHP memory or CPU.

**Recommendation:** Reject JSON imports above a small documented size (for example, 1 MiB) before decoding, and report a clear admin error. This is an authenticated availability hardening item, not an unauthenticated remote issue.

### Low / policy-dependent — Magazine permissions inherit post permissions

`inc/magazines.php` registers `kh_magazine` with `capability_type => 'post'` and `map_meta_cap => true`. WordPress roles that can publish Posts may consequently publish Magazine entries too. That is appropriate if the same editorial team manages both content types; otherwise, it may grant a broader publishing role than intended.

**Recommendation:** If Magazine publication must be restricted, define dedicated capabilities for the CPT and assign them to the intended roles. Review role behavior on the actual site before changing this, because it affects editorial workflow.

### Defense-in-depth — Current CSP header only upgrades insecure requests

`functions.php` sends `Content-Security-Policy: upgrade-insecure-requests`, plus `nosniff`, `SAMEORIGIN`, referrer, and permissions headers. The CSP directive upgrades HTTP subresources; it does not restrict script sources or independently block XSS.

**Recommendation:** If a restrictive CSP is required, design and test it at the site/server layer against the theme, plugins, ad integrations, and WordPress admin/editor. A policy must account for the theme’s inline style/script output and trusted ad use.

## Controls reviewed

- **Settings and tools:** The settings page and tools require `manage_options`. Mutating tool actions use action-specific WordPress nonces. Imported values pass through `kh_news_sanitize_options()`; preset IDs are allow-listed.
- **Post, page, category, and magazine metadata:** Save handlers check edit capabilities and nonces. Values are sanitized or constrained to enumerated choices; category colors use `sanitize_hex_color()`.
- **REST:** `GET /kanohost/v1/posts` is intentionally public and returns published posts only. `count` is restricted to 1–8, output is escaped in server-rendered cards, and no state-changing REST route was found.
- **Query inputs:** Magazine search text is sanitized and sort order is restricted to `newest`/`oldest`. News block layout, order, counts, and tag/category inputs are bounded or allow-listed before queries.
- **HTML and URL output:** Theme settings and widget values generally use context-appropriate escaping. Ad slots allow raw HTML only for users with WordPress’s `unfiltered_html` capability; otherwise the settings sanitizer applies `wp_kses_post()`. The dedicated advertisement widget uses `wp_kses_post()`.
- **Database and file handling:** No direct SQL, custom upload/move handler, shell execution, `eval()`, or PHP deserialization was found in the reviewed theme code. Magazine PDFs are selected through the WordPress Media Library and the saved attachment is checked for PDF MIME type.
- **Front-end JavaScript:** The `innerHTML` updates inspected use HTML returned by the theme’s own REST renderer, whose card fields are escaped. Bookmark titles are inserted with `textContent`.
- **Cross-site request protection:** No unauthenticated state-changing handler was found. Public search/filter GET parameters are read-only.

## Suggested follow-up

1. Add a maximum JSON import size and explicit JSON decode error handling.
2. Confirm whether Authors should be allowed to publish Magazine entries.
3. Review response headers and any ad/vendor scripts on the live site before considering a restrictive CSP.
4. Run a live staging review with the site’s actual plugins and roles; this audit did not exercise a running WordPress installation.

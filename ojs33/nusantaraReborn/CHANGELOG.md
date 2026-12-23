# Changelog — NusantaraReborn (OJS 3.3 track)

## 1.0.9.0 — 2026-12-23

Compact right-sidebar Downloads usage chart below License with theme accent styling and integer Y-axis scale.

- **Article Landing Page (`nusantara.js`, `nusantara.css`):**
  - Relocated OJS 3.3's `UsageStatsPlugin` **Downloads** chart (`.downloads_chart`) into the right sidebar (`.nr_article_side`) directly below the **License** box so the main column stays clean for *Abstract* → *PDF* → *References* while the chart renders at a compact, proportional sidebar width matching OJS 3.4 and OJS 3.5.
  - Tuned Chart.js options via `usageStatsChartOptions.pkp` to enforce non-negative integer Y-axis ticks (`min: 0`, `precision: 0`, `suggestedMax: 4`) and styled the chart stroke/bars with the active theme's accent palette.

## 1.0.8.0 — 2026-12-23

De-duplicated article PDF action buttons for a cleaner reading layout.

- **Article Landing Page (`article_details.tpl`):**
  - Removed redundant PDF action buttons so each action appears strictly once on the page when the inline `pdfJsViewer` is active: the top-right `.nr_side_actions` box displays a single primary **Download PDF** button (with file size) followed directly by **Copy link** / citation download and **Share** (keeping **View Online** only for non-PDF primary galleys such as HTML/XML), while the inline **PDF** frame header displays only a clean **Full Screen** button.

## 1.0.7.0 — 2026-12-23

Issue right-sidebar Custom Blocks placement, justified article abstract typography, and bundled user documentation suite.

- **Issue Page Right Sidebar (`issue.tpl`, `issue_toc.tpl`, `footer.tpl`, `nusantara.css`):**
  - Placed OJS sidebar and Custom Blocks (`Templates::Common::Sidebar`) directly inside the right sidebar column (`<aside class="nr_issue_side">`) below the *Author Countries* box, styled as matching `.nr_box` cards (`.nr_issue_custom_blocks`) while executing the sidebar hook strictly once per request (skipping the duplicate bottom `.nr_sidebar_band` on published Issue pages, while Homepage, Article, Archive, and Custom Pages continue rendering `.nr_sidebar_band` normally).
- **Article Landing Page (`nusantara.css`):**
  - Set article abstract paragraphs (`.nr_article .abstract .value`) to left-and-right justified alignment (`text-align: justify`).
- **Documentation (`docs/`):**
  - Bundled the unified user guide group (`docs/README.md`, `PANDUAN-PENGATURAN.md`, `PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md`, `PANDUAN-WARNA-KUSTOM.md`, and `nusantara-warna-kustom.css`).

## 1.0.6.0 — 2026-12-23

Feature parity with the OJS 3.4 (3.0.4.0) and OJS 3.5 (2.0.5.0) releases: 3-column homepage showcase, configurable Latest Articles count, 2-column Issue Table of Contents with batched statistics and offline author-country choropleth map, multi-format galleys, inline article PDF viewer, and scholarly SEO / indexer metadata enhancements.

- **Homepage (`indexJournal.tpl`):**
  - Combined *Current Issue*, *Editor-in-Chief*, and *Announcements* into a balanced 3-column showcase row with proportional 2-column and 1-column side-by-side cover fallback (`.nr_current_issue_card`).
  - Added `latestArticlesCount` theme setting (**3, 4, or 5** cards on desktop, default: `3`).
  - Kept homepage *Latest Articles* cards clean without per-author country flags while marking the corresponding author (`*`) with a legend, and arranged full-width sidebar custom blocks in a dynamic 1-to-4 column grid above the footer.
- **Issue Table of Contents (`issue.tpl`, `issue_toc.tpl`, `article_summary.tpl`):**
  - Redesigned as a 2-column layout: article cards on the left with numbered author affiliations, country flags, corresponding-author markers (`*`), all primary/remote galley formats (`PDF`, `HTML`, `EPUB`, `XML/JATS`, `DOCX`, `Audio/Video`, `Remote URL`), clickable DOI, and batched *Views* and *Downloads* pills (single aggregated query against OJS 3.3's `metrics` table, zero N+1 overhead).
  - Right sidebar displays a proportional issue cover card, *Issue Statistics* 2×2 summary box (Articles, Authors, Views, Downloads), and an offline Robinson-projection *Author Countries* SVG choropleth map with country-flag tallies.
  - Added `showIssueAuthorAffiliations`, `showIssueArticleStats`, and `showIssueSidebarStatsMap` theme settings (all default to *Show*).
- **Article Landing Page (`article_details.tpl`):**
  - Embedded OJS's native `pdfJsViewer` inline directly below *Abstract* and *Keywords* (`loading="lazy"`), followed by *References* and `Templates::Article::Main` (including OJS 3.3 Usage Statistics chart when active).
  - Redesigned `.nr_side_actions` with **Download PDF** (with file size), **View Online**, additional galleys, fallback notice when no galley is uploaded yet, citation download / **Copy link**, and **Share** (with WhatsApp), followed immediately by *How to Cite*.
  - Respected OJS author role `showTitle` setting on author lists.
- **SEO, Scholarly Indexers & Load Performance:**
  - Enriched `ScholarlyArticle` JSON-LD (`isAccessibleForFree`, `articleSection`, `pageStart`/`pageEnd`, open-access PDF `MediaObject` `encoding`, image fallback, `<link rel="license">`), added `PublicationIssue`, `CollectionPage`, and `BreadcrumbList` JSON-LD, semantic `<time datetime="YYYY-MM-DD">` dates (using OJS 3.3 strftime `%Y-%m-%d`), safe `HTMLPurifier` cache path check, and automatic `filemtime` asset cache-busting (`?v=`).

## 1.0.5.0 — 2026-11-20

Clean-up release; no visible change on public pages.

- Removed an unused template variable (`nrThemeUrl`) and an unused style rule (`.nr_editor_role`).

## 1.0.4.0 — 2026-11-20

Consolidated release: reviewed and kept every change made after the last release, plus the archive fix of 1.0.3.0.

- Editorial Team (from 2026-11-12/13 changes): external profile links on names are kept and shown on cards and table rows (CV, Scopus, etc. open in a new tab with `rel="noopener noreferrer"`); bracket and dash leftovers are trimmed from member lines.
- Layout: the OJS default theme column lines no longer appear on any page.
- How to Cite: full-width citation formats dropdown and Copy Citation button; heading styled like other section titles.
- Footer: the copyright mark moved from the journal name to the theme credit (`© year NusantaraReborn theme`), so the theme no longer states a copyright on behalf of the journal.
- Fixed in review: the double accent bar of the How to Cite heading used a selector that never matched (`.nr_ornaments_subtle .nr_theme …`, both classes are on `<body>`), so it did not show on OJS 3.4/3.5 with subtle ornaments.
- Includes 1.0.3.0: archive statistics from one query.

## 1.0.3.0 — 2026-11-20

Performance fix for large journals.

- Archive page: article counts and page ranges per issue now come from one lightweight, parameterised query on publication_settings (`issueId`, `pages`) instead of loading every published submission with its publications, authors, galleys and keywords. Before, the cost grew by about 23 SQL queries per article, so journals with hundreds or thousands of articles per issue timed out (for example HTTP 524 behind Cloudflare). The query count of this step no longer depends on the number of articles.
- Counts and page ranges are unchanged (verified against the previous release on the synthetic test stack).

## 1.0.2.0 — 2026-11-11

Security hardening from docs/SECURITY-AUDIT-OJS33.md.

- T-1: Editorial Team text, Custom Pages and license terms are sanitised with the HTMLPurifier bundled in OJS. Allowlist = server `allowed_html` + headings, tables, blockquote. Scripts, iframes, `style` and event attributes are removed. (Plain `strip_unsafe_html` was rejected: the default OJS 3.3 allowlist drops headings and breaks these pages.)
- T-2: New option "Editorial dates on article pages" (show/hide, default show).
- T-3: Editor-in-Chief photo accepts https:// only and is loaded with `referrerpolicy="no-referrer"`. `safeUrl()` takes an optional scheme list.

## 1.0.1.0 — 2026-11-11

- Site-level pages (journal list without a journal context) show the OJS site title; the footer stays at the bottom of short pages.
- Theme settings start with a guide block: a warning to build menus with OJS Navigation, a live count of Primary Navigation Menu items, and a link to docs/PANDUAN-PENGATURAN.md (included in the package).

## 1.0.0.0 — 2026-11-11

First release of NusantaraReborn for OJS 3.3 (tested on 3.3.0-24). New plugin; no automatic migration from Unand Journal Theme.

- New identity: plugin `nusantaraReborn`, class `NusantaraRebornThemePlugin`, storage name `nusantararebornthemeplugin`, locale prefix `plugins.themes.nusantaraReborn`, CSS/JS prefix `nr`.
- Five Indonesian-inspired presets with WCAG AA-checked tokens: Zamrud Khatulistiwa (default), Bahari Nusantara, Batik Sogan, Merah Putih, Tenun Senja.
- New options: Nusantara ornaments (subtle/off) and font source (system/Google Fonts). System mode loads no external font, including fonts the parent theme would inject.
- Removed every institutional fallback: logo, crest, favicon, publisher name and URL, taglines, captions, peer-review and open-access defaults. Empty values are hidden.
- Header shows the journal logo from OJS or the journal name as text.
- Sidebar blocks now also appear on full-width pages (homepage, article, archive, editorial team, custom pages) as a band below the content.
- "Indexed in" option is rendered in the footer (it was stored but never shown before).
- Ported the OJS 3.3.0-24 escaping of the article copyright statement.
- Editorial dates appear only on published versions and read only decision type and date. JSON-LD and related articles use published content only.
- Corresponding author email is hidden by default (option to show).
- Fallback issue covers are text-free and follow the active preset.

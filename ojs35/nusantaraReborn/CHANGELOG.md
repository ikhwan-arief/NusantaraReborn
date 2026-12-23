# Changelog — NusantaraReborn (OJS 3.5 track)

## 2.0.8.0 — 2026-12-23

Compact right-sidebar Downloads usage chart below License with theme accent styling and integer Y-axis scale.

- **Article Landing Page (`article_details.tpl`, `nusantara.js`, `nusantara.css`):**
  - Moved the **Downloads** usage statistics chart (`.nr_stats_chart`) from the main reading column into the right sidebar (`.nr_article_side`) directly below the **License** box so the main column stays clean for *Abstract* → *PDF* → *References* while the chart renders at a compact, proportional sidebar width.
  - Tuned Chart.js options via `usageStatsChartOptions.pkp` to enforce non-negative integer Y-axis ticks (`min: 0`, `precision: 0`, `suggestedMax: 4` — eliminating `-1.0..1.0` decimal axes when downloads are zero) and styled the chart stroke/bars with the active theme's accent palette.

## 2.0.7.0 — 2026-12-23

De-duplicated article PDF action buttons for a cleaner reading layout.

- **Article Landing Page (`article_details.tpl`):**
  - Removed redundant PDF action buttons so each action appears strictly once on the page when the inline `pdfJsViewer` is active: the top-right `.nr_side_actions` box displays a single primary **Download PDF** button (with file size) followed directly by **Copy link** and **Share** (keeping **View Online** only for non-PDF primary galleys such as HTML/XML), while the inline **PDF** frame header displays only a clean **Full Screen** button.

## 2.0.6.0 — 2026-12-23

Issue right-sidebar Custom Blocks placement, justified article abstract typography, and bundled user documentation suite.

- **Issue Page Right Sidebar (`issue.tpl`, `issue_toc.tpl`, `footer.tpl`, `nusantara.css`):**
  - Placed OJS sidebar and Custom Blocks (`Templates::Common::Sidebar`) directly inside the right sidebar column (`<aside class="nr_issue_side">`) below the *Author Countries* box, styled as matching `.nr_box` cards (`.nr_issue_custom_blocks`) while executing the sidebar hook strictly once per request (skipping the duplicate bottom `.nr_sidebar_band` on published Issue pages, while Homepage, Article, Archive, and Custom Pages continue rendering `.nr_sidebar_band` normally).
- **Article Landing Page (`nusantara.css`):**
  - Set article abstract paragraphs (`.nr_article .abstract .value`) to left-and-right justified alignment (`text-align: justify`).
- **Documentation (`docs/`):**
  - Bundled the unified user guide group (`docs/README.md`, `PANDUAN-PENGATURAN.md`, `PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md`, `PANDUAN-WARNA-KUSTOM.md`, and `nusantara-warna-kustom.css`).

## 2.0.5.0 — 2026-12-23

Inline article PDF viewer, streamlined article action box, proportional 2-column homepage showcase fallback, and scholarly SEO / indexer metadata enhancements.

- **Article Landing Page (`article_details.tpl`):**
  - Embedded OJS's native `pdfJsViewer` inline directly below *Abstract* and *Keywords* (lazy-loaded `<iframe loading="lazy">` with fixed aspect container to prevent layout shift, plus *Full Screen* and *Download PDF* toolbar buttons), followed in reading order by *References* and the *Downloads* usage statistics chart (`displayStats`).
  - Redesigned the top-right sidebar action box (`.nr_side_actions`) with full-width **Download PDF** (including file size), **View Online**, additional galley links, a clean fallback notice when full-text PDF has not been uploaded yet, **Copy link**, and **Share** (including WhatsApp, LinkedIn, X, Facebook, and Email).
  - Positioned the *How to Cite* block (`Templates::Article::Details`) directly below the primary action box for immediate citation access.
- **Homepage Showcase Grid (`indexJournal.tpl`, `nusantara.css`):**
  - Refined 2-column and 1-column fallback proportions when *Announcements* or *Editor-in-Chief* is disabled: *Current Issue* automatically switches to a horizontal side-by-side cover + metadata card (`.nr_current_issue_card`) with a balanced `0.95fr : 1.05fr` split so no empty horizontal whitespace remains.
- **SEO, Scholarly Indexers & Load Performance:**
  - Preserved all OJS core `GoogleScholarPlugin` (`citation_*`) and `DublinCoreMetaPlugin` (`DC.*`) tags untouched while enriching Schema.org JSON-LD:
    - `ScholarlyArticle`: added `isAccessibleForFree`, `articleSection`, structured `pageStart` and `pageEnd`, machine-discoverable open-access PDF `encoding` (`MediaObject` with `application/pdf` `contentUrl`), image fallback chain (article cover → issue cover → journal logo), and `<link rel="license">` plus `article:published_time` / `article:section` Open Graph properties.
    - Added `PublicationIssue` JSON-LD and `<meta name="description">` fallback on issue pages (`issue/view` and `issue/current`), `CollectionPage` JSON-LD and pagination-aware canonical URLs on `issue/archive`, and `BreadcrumbList` JSON-LD across article, issue, and archive pages.
  - Added machine-readable `<time datetime="YYYY-MM-DD">` elements on publication and editorial dates, kept `world-iso2.json` memoized and loaded strictly on issue pages when enabled, and maintained zero external requests in default `system` font mode.

## 2.0.4.0 — 2026-12-23

Homepage layout refinement, 2-column Issue Table of Contents with statistics and offline author-country choropleth map, multi-format galley support, and masthead enhancements.

- **Homepage:**
  - Combined *Current Issue*, *Editor-in-Chief*, and *Announcements* into a balanced 3-column showcase row (adapting automatically to 1, 2, or 3 columns depending on enabled sections).
  - Added a theme option to display **3, 4, or 5** cards in the *Latest Articles* row on desktop (`latestArticlesCount`, default: `3`).
  - Kept homepage *Latest Articles* cards clean without per-author country flags while marking the corresponding author (`*`) with a legend.
  - Dynamic 1-to-4 column grid for full-width sidebar custom blocks above the footer (`.nr_sidebar_band`).
- **Issue Table of Contents (`issue.tpl`, `issue_toc.tpl`, `article_summary.tpl`):**
  - Redesigned as a 2-column layout: article cards on the left and a proportional issue cover card, *Issue Statistics* summary box (Articles, Authors, Views, Downloads), and an offline Robinson-projection *Author Countries* SVG choropleth map with country-flag tallies (authors and articles per country) on the right.
  - Added per-article numbered author affiliations with country flags and batched per-article *Views* and *Downloads* badges (fetched in a single aggregated query via `StatsPublicationService`, avoiding N+1 queries).
  - Added three theme settings (`showIssueAuthorAffiliations`, `showIssueArticleStats`, `showIssueSidebarStatsMap`, all defaulting to *Show*) so journals can toggle each element independently.
- **Article Cards & Galleys:**
  - Supported all primary and remote galley formats on article cards and issue TOCs (PDF, HTML, EPUB, XML/JATS, DOCX, Audio/Video, Remote URL) with format-appropriate icons, rather than PDF only.
  - Resolved clickable DOI links consistently from `doiObject` with fallback to `https://doi.org/<doi>`.
- **Editorial Masthead & OJS 3.5 Compatibility:**
  - Styled OJS 3.5 native masthead user entries with external profile badges (e.g. Scopus, Scholar, Profile) alongside verified ORCID icons and country flags from user profiles, plus an option to show or hide the *Editorial History* link and page (`showEditorialHistory`, default: *Show*).
  - Fixed `HTMLPurifier` cache path resolution on OJS 3.5 (`Core::getBaseDir() . '/cache'`), fixed `{$num}` plural-safe placeholder in the settings guide navigation status message, and added automatic `filemtime` asset versioning on theme CSS/JS URLs so browsers load updated theme assets immediately without manual cache clearing.

## 2.0.3.0 — 2026-11-20

Clean-up release; no visible change on public pages.

- Removed an unused template variable (`nrThemeUrl`) and an unused style rule (`.nr_editor_role`).
- Removed the *Subject area* setting: OJS 3.5 builds the Editorial Team from its native masthead, so the field had no effect. Saved values stay in the database and are simply ignored.
- Locale: dropped strings this track never shows (copy citation, editorial office box, subject area).

## 2.0.2.0 — 2026-11-20

Consolidated release: reviewed and kept every change made after the last release, plus the archive fix of 2.0.1.0.

- Editorial Team (from 2026-11-12/13 changes): external profile links on names are kept and shown on cards and table rows (CV, Scopus, etc. open in a new tab with `rel="noopener noreferrer"`); bracket and dash leftovers are trimmed from member lines.
- Layout: the OJS default theme column lines no longer appear on any page.
- How to Cite: full-width citation formats dropdown and Copy Citation button; heading styled like other section titles.
- Footer: the copyright mark moved from the journal name to the theme credit (`© year NusantaraReborn theme`), so the theme no longer states a copyright on behalf of the journal.
- Fixed in review: the double accent bar of the How to Cite heading used a selector that never matched (`.nr_ornaments_subtle .nr_theme …`, both classes are on `<body>`), so it did not show on OJS 3.4/3.5 with subtle ornaments.
- Includes 2.0.1.0: archive statistics from one query, and Carbon date formats.

## 2.0.1.0 — 2026-11-20

Performance fix for large journals and a date-format fix.

- Archive page: article counts and page ranges per issue now come from one lightweight, parameterised query on `publications.issue_id` and publication_settings (`pages`) instead of loading every published submission with its publications, authors, galleys and keywords. Before, the cost grew by about 23 SQL queries per article, so journals with hundreds or thousands of articles per issue timed out (for example HTTP 524 behind Cloudflare). The query count of this step no longer depends on the number of articles.
- Counts and page ranges are unchanged (verified against the previous release on the synthetic test stack).
- Fixed dates written in the old strftime style, which OJS 3.4+ (Carbon `translatedFormat`) printed literally: archive issue cards showed "%750 %2026" instead of the month and year, and homepage announcement `datetime` attributes were invalid. They now use `F Y` (localised month) and `Y-m-d`.

## 2.0.0.0 — 2026-11-11

First release for OJS 3.5 (tested on 3.5.0-6, PHP 8.2). Same plugin identity and option names as the 1.x OJS 3.3 track (`nusantaraReborn`, storage name `nusantararebornthemeplugin`), so settings carry over an OJS upgrade.

- Namespaced class `APP\plugins\themes\nusantaraReborn\NusantaraRebornThemePlugin`, `PKP\plugins\Hook`, locale folders `id` and `en`.
- Data access ported to OJS 3.5 repositories: decisions (`Repo::decision()`, class constants), submissions, issues, sections, keywords from publication data, statistics from the publication statistics service, file sizes through Flysystem 3.
- Article page rebuilt from the OJS 3.5 template: multiple author affiliations with ROR, verified/unverified ORCID, data availability statement, usage statistics chart (`displayStats` option of the Default Theme kept), CSL citation block left to its plugin hook (no duplicate), new preview URL.
- Homepage: OJS 3.5 Highlights component below the hero; announcements read from the 3.5 announcement model.
- Editorial Team: the native OJS 3.5 masthead and editorial history are inherited and styled; the 3.3 HTML-parsing override is not carried over.
- Upgrade from 1.x: multilingual theme options saved under OJS 3.3 locale keys (`en_US`, `id_ID`) are read as `en`, `id` and shown in the settings form; the next save stores them with the new keys. No database migration. Verified with an OJS 3.3.0-24 → 3.5.0-6 upgrade fixture.
- All 1.0.2.0 features and security controls: five presets, ornaments, font source, settings guide with Navigation warning, `richHtml()` sanitising (custom pages, license terms), https-only Editor-in-Chief photo, optional editorial dates.

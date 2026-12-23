# Changelog — NusantaraReborn (OJS 3.4 track)

## 3.0.7.0 — 2026-12-23

Compact right-sidebar Downloads usage chart below License with theme accent styling and integer Y-axis scale.

- **Article Landing Page (`article_details.tpl`, `nusantara.js`, `nusantara.css`):**
  - Moved the **Downloads** usage statistics chart (`.nr_stats_chart`) from the main reading column into the right sidebar (`.nr_article_side`) directly below the **License** box so the main column stays clean for *Abstract* → *PDF* → *References* while the chart renders at a compact, proportional sidebar width.
  - Tuned Chart.js options via `usageStatsChartOptions.pkp` to enforce non-negative integer Y-axis ticks (`min: 0`, `precision: 0`, `suggestedMax: 4` — eliminating `-1.0..1.0` decimal axes when downloads are zero) and styled the chart stroke/bars with the active theme's accent palette.

## 3.0.6.0 — 2026-12-23

De-duplicated article PDF action buttons for a cleaner reading layout.

- **Article Landing Page (`article_details.tpl`):**
  - Removed redundant PDF action buttons so each action appears strictly once on the page when the inline `pdfJsViewer` is active: the top-right `.nr_side_actions` box displays a single primary **Download PDF** button (with file size) followed directly by **Copy link** and **Share** (keeping **View Online** only for non-PDF primary galleys such as HTML/XML), while the inline **PDF** frame header displays only a clean **Full Screen** button.

## 3.0.5.0 — 2026-12-23

Issue right-sidebar Custom Blocks placement, justified article abstract typography, and bundled user documentation suite.

- **Issue Page Right Sidebar (`issue.tpl`, `issue_toc.tpl`, `footer.tpl`, `nusantara.css`):**
  - Placed OJS sidebar and Custom Blocks (`Templates::Common::Sidebar`) directly inside the right sidebar column (`<aside class="nr_issue_side">`) below the *Author Countries* box, styled as matching `.nr_box` cards (`.nr_issue_custom_blocks`) while executing the sidebar hook strictly once per request (skipping the duplicate bottom `.nr_sidebar_band` on published Issue pages, while Homepage, Article, Archive, and Custom Pages continue rendering `.nr_sidebar_band` normally).
- **Article Landing Page (`nusantara.css`):**
  - Set article abstract paragraphs (`.nr_article .abstract .value`) to left-and-right justified alignment (`text-align: justify`).
- **Documentation (`docs/`):**
  - Bundled the unified user guide group (`docs/README.md`, `PANDUAN-PENGATURAN.md`, `PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md`, `PANDUAN-WARNA-KUSTOM.md`, and `nusantara-warna-kustom.css`).

## 3.0.4.0 — 2026-12-23

Feature parity with the OJS 3.5 2.0.5.0 release: 3-column homepage showcase, configurable Latest Articles count, 2-column Issue Table of Contents with batched statistics and offline author-country choropleth map, multi-format galleys, inline article PDF viewer, and scholarly SEO / indexer metadata enhancements.

- **Homepage (`indexJournal.tpl`):**
  - Combined *Current Issue*, *Editor-in-Chief*, and *Announcements* into a balanced 3-column showcase row with proportional 2-column and 1-column side-by-side cover fallback (`.nr_current_issue_card`).
  - Added `latestArticlesCount` theme setting (**3, 4, or 5** cards on desktop, default: `3`).
  - Kept homepage *Latest Articles* cards clean without per-author country flags while marking the corresponding author (`*`) with a legend, and arranged full-width sidebar custom blocks in a dynamic 1-to-4 column grid above the footer.
- **Issue Table of Contents (`issue.tpl`, `issue_toc.tpl`, `article_summary.tpl`):**
  - Redesigned as a 2-column layout: article cards on the left with numbered author affiliations, country flags, corresponding-author markers (`*`), all primary/remote galley formats (`PDF`, `HTML`, `EPUB`, `XML/JATS`, `DOCX`, `Audio/Video`, `Remote URL`), clickable DOI, and batched *Views* and *Downloads* pills (`Services::get('publicationStats')` single aggregated query, zero N+1 overhead).
  - Right sidebar displays a proportional issue cover card, *Issue Statistics* 2×2 summary box (Articles, Authors, Views, Downloads), and an offline Robinson-projection *Author Countries* SVG choropleth map with country-flag tallies.
  - Added `showIssueAuthorAffiliations`, `showIssueArticleStats`, and `showIssueSidebarStatsMap` theme settings (all default to *Show*).
- **Article Landing Page (`article_details.tpl`):**
  - Embedded OJS's native `pdfJsViewer` inline directly below *Abstract* and *Keywords* (`loading="lazy"`), followed by *References* and the *Downloads* usage statistics chart (`displayStats`).
  - Redesigned `.nr_side_actions` with **Download PDF** (with file size), **View Online**, additional galleys, fallback notice when no galley is uploaded yet, **Copy link**, and **Share** (with WhatsApp), and moved *How to Cite* (`Templates::Article::Details`) directly below `.nr_side_actions`.
  - Respected OJS author role `showTitle` setting on author lists.
- **SEO, Scholarly Indexers & Load Performance:**
  - Enriched `ScholarlyArticle` JSON-LD (`isAccessibleForFree`, `articleSection`, `pageStart`/`pageEnd`, open-access PDF `MediaObject` `encoding`, image fallback, `<link rel="license">`), added `PublicationIssue`, `CollectionPage`, and `BreadcrumbList` JSON-LD, semantic `<time datetime="YYYY-MM-DD">` dates, safe `HTMLPurifier` cache path check, `{$num}` plural-safe settings status placeholder, and automatic `filemtime` asset cache-busting (`?v=`).

## 3.0.3.0 — 2026-11-20

Clean-up release; no visible change on public pages.

- Removed an unused template variable (`nrThemeUrl`) and an unused style rule (`.nr_editor_role`).
- Locale: dropped the unused copy-citation string (OJS 3.4 leaves that button to the CSL plugin).

## 3.0.2.0 — 2026-11-20

Consolidated release: reviewed and kept every change made after the last release, plus the archive fix of 3.0.1.0.

- Editorial Team (from 2026-11-12/13 changes): external profile links on names are kept and shown on cards and table rows (CV, Scopus, etc. open in a new tab with `rel="noopener noreferrer"`); bracket and dash leftovers are trimmed from member lines.
- Layout: the OJS default theme column lines no longer appear on any page.
- How to Cite: full-width citation formats dropdown and Copy Citation button; heading styled like other section titles.
- Footer: the copyright mark moved from the journal name to the theme credit (`© year NusantaraReborn theme`), so the theme no longer states a copyright on behalf of the journal.
- Fixed in review: the double accent bar of the How to Cite heading used a selector that never matched (`.nr_ornaments_subtle .nr_theme …`, both classes are on `<body>`), so it did not show on OJS 3.4/3.5 with subtle ornaments.
- Includes 3.0.1.0: archive statistics from one query, and Carbon date formats.

## 3.0.1.0 — 2026-11-20

Performance fix for large journals and a date-format fix.

- Archive page: article counts and page ranges per issue now come from one lightweight, parameterised query on publication_settings (`issueId`, `pages`) instead of loading every published submission with its publications, authors, galleys and keywords. Before, the cost grew by about 23 SQL queries per article, so journals with hundreds or thousands of articles per issue timed out (for example HTTP 524 behind Cloudflare). The query count of this step no longer depends on the number of articles.
- Counts and page ranges are unchanged (verified against the previous release on the synthetic test stack).
- Fixed dates written in the old strftime style, which OJS 3.4+ (Carbon `translatedFormat`) printed literally: archive issue cards showed "%750 %2026" instead of the month and year, and homepage announcement `datetime` attributes were invalid. They now use `F Y` (localised month) and `Y-m-d`.

## 3.0.0.0 — 2026-11-11

First release for OJS 3.4 (tested on 3.4.0-12, PHP 8.2). Same plugin identity and option names as the 1.x (OJS 3.3) and 2.x (OJS 3.5) tracks (`nusantaraReborn`, storage name `nusantararebornthemeplugin`).

- Derived from the 2.0.0.0 OJS 3.5 code: namespaced class, PKP Hook API, OJS 3.4 repositories (decisions with class constants, submissions, issues, sections), publication statistics service, Flysystem 3, locale folders `id` and `en`.
- Article page built from the OJS 3.4 template: one affiliation string per author (numbered when they differ), ORCID from the orcidProfile plugin with an iD badge, data availability statement, usage statistics chart (`displayStats` kept), CSL citation block left to its plugin hook.
- Editorial Team: the HTML masthead (Settings > Journal) is sanitised and enhanced into profile cards and tables, as in the 1.x track.
- Homepage announcements read from the OJS 3.4 announcement objects; no Highlights component (not available in OJS 3.4).
- Upgrade from 1.x: multilingual options saved with OJS 3.3 keys (`en_US`, `id_ID`) are read as `en`, `id` and shown in the settings form.
- All 1.0.2.0 / 2.0.0.0 features and security controls: five presets, ornaments, font source, settings guide with Navigation warning, `richHtml()` sanitising, https-only Editor-in-Chief photo, optional editorial dates.

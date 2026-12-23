# Laporan Uji NusantaraReborn 3.0.0.0 — OJS 3.4

Developed by Ikhwan Arief (ikhwan[at]unand.ac.id). Copyright (c) 2026 Ikhwan Arief. Dokumentasi: CC BY-NC 4.0.

**Tanggal:** 11 November 2026 · **Paket:** `dist/ojs34/nusantaraReborn-3.0.0.0.tar.gz` (SHA-256 di `dist/SHA256SUMS`)
**Dasar:** jalur OJS 3.5 (2.0.0.0) disesuaikan dengan API OJS 3.4; keputusan versi 3.0.0.0 dari pemilik produk. **Data:** sintetis (`tests/runtime34/seed/`).

## Lingkungan

| Komponen | Versi |
|---|---|
| OJS | 3.4.0-12 (arsip lokal `ojs-3.4.0-12.tar.gz`, SHA-256 `830ce886…ba02a0`) |
| PHP / Database | 8.2 (php:8.2-apache) / MariaDB 10.11 |
| Browser | Google Chrome 157 (Playwright, headless) |
| Plugin aktif | citationStyleLanguage, googleScholar, dublinCoreMeta, customBlockManager, staticPages, pdfJsViewer, htmlArticleGalley, DOI (core) |
| Stack | `tests/runtime34` (port 8102, `setup.sh --reset`), fixture upgrade `tests/upgrade34` (port 8103) |

## Perbedaan OJS 3.4 yang ditangani

| Area | OJS 3.4 | Penanganan theme |
|---|---|---|
| Afiliasi penulis | Satu string per penulis | Daftar afiliasi bernomor dari string; JSON-LD `Organization` |
| ORCID | Plugin `orcidProfile` (verifikasi via token) | Lencana "iD" milik theme (terverifikasi/tidak) |
| Keyword | Array string | Didukung bersama format 3.5 |
| Dewan Redaksi | HTML dari Pengaturan > Jurnal | Override `editorialTeam.tpl` + kartu/tabel JS; HTML disaring `richHtml()` |
| Pengumuman | DataObject | `getLocalizedTitle()`, `getDatePosted()`, `getAnnouncementTypeName()` |
| Statistik/berkas | `Services::get()` | `publicationStats`, `file` |
| Highlights | Template tidak tersedia | Tidak ditampilkan |
| Referensi kosong | `$parsedCitations` bernilai `null` | Kondisi mengikuti template core 3.4 |
| `ThemePlugin::getOptionValues()` | Parameter tanpa tipe | Signature kompatibel |

## Hasil

| Skenario | Status | Bukti / catatan |
|---|---|---|
| PHP lint 8.2, kontras WCAG AA | Lulus | `scripts/build.sh 34` |
| Stack dari nol dengan satu skrip | Lulus | `tests/runtime34/setup.sh --reset` |
| Unggah via Plugin Manager (tarball final), enable, pilih theme | Lulus | `NR_TRACK=34 tests/e2e/install_theme.py`; isi terpasang identik dengan tarball |
| Simpan opsi multibahasa via UI | Lulus | Tersimpan sekali-*encode*, tampil ter-*escape* |
| 14 halaman jurnal + halaman situs | Lulus (HTTP 200) | `tests/runtime34/verify.sh` |
| Hook Index/Article/Footer/header | Lulus | Tepat sekali |
| Afiliasi bernomor, ORCID, data availability, grafik statistik, tanggal editorial, CSL (1 blok), DOI, JSON-LD, artikel terkait, blok kustom | Lulus | Halaman artikel |
| Dewan Redaksi: kartu, tabel, bendera | Lulus | 1 kartu, 3 baris, 4 bendera |
| Halaman kebijakan: bagian bernomor + daftar isi | Lulus | 4 bagian |
| Naskah belum terbit | Lulus | Tidak tampil di beranda, arsip, artikel |
| Lokal `id`, jurnal berbahasa utama Indonesia, isolasi antarjurnal | Lulus | `lang="id"`, Batik Sogan vs Zamrud, tanpa kebocoran |
| Escape opsi, URL `javascript:`, foto `http://`, sanitasi Custom Page | Lulus | Tanpa skrip dieksekusi, tanpa dialog `alert` |
| Lima preset × 375/1440; 6 halaman × 375/768/1440 | Lulus | Tanpa overflow, konsol bersih |
| Font sistem; mode Google + ornamen nonaktif | Lulus | Font eksternal hanya pada mode Google |
| Upgrade OJS 3.3.0-24 + NR 1.x → OJS 3.4.0-12 + NR 3.0.0.0 | Lulus | `tests/upgrade34/upgrade-test.sh`: opsi bertahan; kunci `en_US`/`id_ID` terbaca, tampil di form, tersimpan ulang sebagai `en`/`id`; tanggal editorial benar |
| Log PHP | Lulus | Tidak ada error dari theme |

## Catatan dan keterbatasan

- Plugin `orcidProfile` tidak diaktifkan di fixture karena memerlukan kredensial ORCID; tanpa pengaturan, plugin core itu melempar *exception*. Tampilan ORCID diuji dari data penulis.
- Plugin Gallery core mencoba mengunduh katalog dari pkp.sfu.ca (timeout di lingkungan uji); bukan bagian theme.
- Upgrade 3.3 → 3.4 memerlukan penggabungan `config.inc.php` dengan template 3.4 dan `base_url` lama selama proses; sudah otomatis di fixture.
- Firefox, Safari, dan pembaca layar belum diuji.

## Pembaruan 3.0.1.0 — 20 November 2026

Perbaikan performa halaman Archive untuk jurnal besar dan perbaikan format tanggal. Data tetap sintetis.

| Uji | Hasil | Catatan |
|---|---|---|
| Kartu Archive sama dengan 3.0.0.0 | Lulus | Jumlah artikel dan rentang halaman identik pada data uji |
| Jumlah query tidak bergantung pada jumlah artikel | Lulus | Query sama dengan jalur OJS 3.3 (publication_settings); uji beban dilakukan pada jalur 3.3 dan 3.5. |
| Format tanggal OJS 3.4+ | Lulus | Tanggal kartu Archive kini "June 2026" / "Juni 2026" (sebelumnya "%750 %2026"); atribut `datetime` pengumuman beranda valid (`2026-10-10`). |
| `verify.sh` | Lulus | Isolasi multi-jurnal, Archive jurnal kedua HTTP 200, tanpa error PHP dari theme |



## Pembaruan 3.0.2.0 — 20 November 2026 (rilis gabungan)

Telaah dan konsolidasi perubahan 12–13 November (Dewan Redaksi, garis kolom, How to Cite, footer) di atas 3.0.1.0.

| Uji | Hasil | Catatan |
|---|---|---|
| Kartu Archive identik dengan baseline | Lulus | Jumlah artikel dan rentang halaman sama; tanggal benar |
| Dewan Redaksi: tautan profil | Lulus | Tautan pada nama dan tautan tambahan (CV, Scopus) tampil pada kartu dan baris tabel, `target="_blank"` dengan `rel="noopener noreferrer"`; bendera tetap tampil |
| Judul How to Cite dengan ornamen halus | Lulus | Garis aksen ganda kini tampil (sebelumnya selektor tidak cocok pada OJS 3.4/3.5) |
| Footer | Lulus | `© 2026 NusantaraReborn theme`; tidak ada klaim hak cipta atas nama jurnal |
| Regresi halaman utama | Lulus | HTTP 200; tanpa error PHP dari theme; `verify.sh` lulus |

## Pembaruan 3.0.3.0 — 20 November 2026 (pembersihan kode)

Penghapusan variabel, aturan CSS, dan string yang tidak terpakai; tidak ada perubahan tampilan yang disengaja.

| Uji | Hasil | Catatan |
|---|---|---|
| Halaman publik sebelum/sesudah (3.0.2.0 → 3.0.3.0) | Lulus | 10 halaman × desktop/ponsel: HTTP 200, tanpa error konsol; HTML identik (kecuali token CSRF dan ID acak slider); screenshot identik kecuali selisih anti-aliasing |

## Pembaruan 3.0.4.0 — 23 Desember 2026 (kesetaraan fitur beranda, Issue 2 kolom, PDF inline, dan SEO pengindeks)

Kesetaraan fitur penuh pada OJS 3.4 (`3.4.0-12` / `3.4.0-13`): beranda 3 kolom dengan fallback proporsional 2 kolom, opsi 3–5 kartu *Latest Articles*, halaman *Issue* 2 kolom dengan statistik batch via `Services::get('publicationStats')` dan peta dunia SVG offline sebaran negara penulis, multi-galley, pembaca PDF inline (`pdfJsViewer`) di bawah abstrak, tombol aksi samping + *How to Cite*, serta pengayaan JSON-LD pengindeks ilmiah.

| Uji | Hasil | Catatan |
|---|---|---|
| Build, kontras WCAG AA, sintaks PHP 8.2, dan audit locale | Lulus | `scripts/build.sh 34` sukses (`nusantaraReborn-3.0.4.0.tar.gz`); `php -l` bersih; 157 string `id` & `en` sinkron (`{$num}` plural-safe) |
| Uji runtime Docker OJS `3.4.0.13` (semua rute publik) | Lulus | Beranda, Issue Terkini, Arsip, Detail Artikel (dengan PDF galley), Tentang, Dewan Redaksi, Pengumuman, Pencarian semuanya HTTP 200 dan 0 error/warning PHP |
| Pembaca PDF inline, Peta Negara Penulis SVG, & JSON-LD SEO | Lulus | `iframe` PDF.js termuat *lazy* di bawah abstrak; peta dunia SVG & statistik terbitan tampil; JSON-LD `ScholarlyArticle` (termasuk `encoding` PDF OA), `PublicationIssue`, `CollectionPage`, dan `BreadcrumbList` valid berdampingan dengan `citation_*` dan `DC.*` |

## Pembaruan 3.0.5.0 — 23 Desember 2026 (Custom Block di kanan halaman Issue & abstrak rata kiri-kanan)

| Uji | Hasil | Catatan |
|---|---|---|
| Build, kontras WCAG AA, dan sintaks PHP | Lulus | `scripts/build.sh 34` sukses (`nusantaraReborn-3.0.5.0.tar.gz`) |
| Penempatan Custom Block di bawah *Author Countries* & abstrak *justified* | Lulus | `Templates::Common::Sidebar` tampil di dalam `<aside class="nr_issue_side">` tepat di bawah *Author Countries* tanpa duplikasi `.nr_sidebar_band` (tetap 1 eksekusi hook); teks abstrak artikel `text-align: justify` |

## Pembaruan 3.0.6.0 — 23 Desember 2026 (penghapusan duplikasi tombol PDF di halaman artikel)

| Uji | Hasil | Catatan |
|---|---|---|
| Build & penghapusan tombol redundan | Lulus | `nusantaraReborn-3.0.6.0.tar.gz`; tombol *Download PDF* tampil tepat 1× di kanan atas dan *Full Screen* tampil tepat 1× pada header pembaca PDF inline |

## Pembaruan 3.0.7.0 — 23 Desember 2026 (grafik Downloads proporsional di bawah License pada kolom kanan)

| Uji | Hasil | Catatan |
|---|---|---|
| Build & relokasi grafik Downloads ke bawah License | Lulus | `nusantaraReborn-3.0.7.0.tar.gz`; `.nr_stats_chart` berada di dalam `<aside class="entry_details nr_article_side">` tepat di bawah *License* dengan sumbu-Y bilangan bulat ≥ 0 |

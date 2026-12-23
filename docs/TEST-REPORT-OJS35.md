# Laporan Uji NusantaraReborn 2.0.0.0 — OJS 3.5

Developed by Ikhwan Arief (ikhwan[at]unand.ac.id). Copyright (c) 2026 Ikhwan Arief. Dokumentasi: CC BY-NC 4.0.

**Tanggal:** 11 November 2026 · **Paket:** `dist/ojs35/nusantaraReborn-2.0.0.0.tar.gz` (SHA-256 di `dist/SHA256SUMS`)
**Data:** seluruhnya sintetis (`tests/runtime35/seed/`), kecuali satu ID ROR yang diambil dari registri ROR bawaan OJS untuk menguji afiliasi ROR.

## Lingkungan

| Komponen | Versi |
|---|---|
| OJS | 3.5.0-6 (arsip lokal, SHA-256 terverifikasi) |
| PHP | 8.2 (php:8.2-apache, ekstensi termasuk `ftp` yang diwajibkan platform check Composer OJS 3.5) |
| Database | MariaDB 10.11 |
| Browser | Google Chrome 157 (Playwright, headless) |
| Plugin aktif | citationStyleLanguage, googleScholar, dublinCoreMeta, customBlockManager, staticPages, pdfJsViewer, htmlArticleGalley, credit, pflPlugin, DOI (core) |
| Fixture hook | `tests/fixtures/ojs35/nrHookFixture` (uji saja, tidak dikemas) |
| Stack | `tests/runtime35` (port 8100, dibangun ulang dari nol dengan `setup.sh --reset`); fixture upgrade `tests/upgrade35` (port 8101) |

## Hasil

| Skenario | Status | Bukti / catatan |
|---|---|---|
| PHP lint 8.2, kontras WCAG AA lima preset | Lulus | `scripts/build.sh 35` (kontras), `php -l` |
| Stack dari nol dengan satu skrip | Lulus | `tests/runtime35/setup.sh --reset` |
| Unggah via Plugin Manager (tarball final), enable, pilih theme | Lulus | `NR_TRACK=35 tests/e2e/install_theme.py`; isi folder terpasang identik dengan tarball |
| Instalasi manual `installPluginVersion.php` | Lulus | Versi 2.0.0.0 tercatat sebagai versi aktif |
| Nama penyimpanan opsi | Lulus | `nusantararebornthemeplugin`, sama dengan 1.x |
| Opsi multibahasa disimpan dan dirender | Lulus | Isian UI tersimpan dan tampil ter-*escape* |
| 15 halaman jurnal + halaman situs | Lulus (HTTP 200) | `tests/runtime35/verify.sh` |
| Hook Index/Article Main/Details/Footer, Common Footer, header | Lulus | Setiap penanda tampil tepat sekali |
| Afiliasi ganda + ROR (nama dari registri ROR), ORCID | Lulus | Nomor afiliasi `1,2 / 3 / 4`; tautan ROR; ikon ORCID |
| Data availability statement | Lulus | Bagian tersendiri di halaman artikel |
| Grafik statistik `displayStats` | Lulus | Kanvas tergambar; data dari metrik sintetis |
| Tanggal editorial dari repository keputusan 3.5 | Lulus | Dikirim/Direvisi/Diterima/Terbit benar |
| Blok sitasi CSL | Lulus | Tepat satu blok; 13 format; dropdown berfungsi |
| Highlights, pengumuman, kartu artikel beranda | Lulus | 2 slide, 4 tautan pengumuman, 3 kartu |
| Masthead dan riwayat editorial core | Lulus | 2 editor sintetis, gaya NR |
| Menu Navigation, blok sidebar | Lulus | Item *Policies* dan blok kustom tampil |
| Naskah belum terbit | Lulus | Tidak tampil di beranda, arsip, artikel terkait, JSON-LD |
| Lokal `id`, jurnal berbahasa utama Indonesia | Lulus | `lang="id"`, label theme berbahasa Indonesia |
| Isolasi opsi antarjurnal | Lulus | Jurnal 2 Batik Sogan, jurnal 1 Zamrud; tanpa kebocoran data |
| Escape opsi berbahaya, URL `javascript:`, foto `http://` | Lulus | Skrip ter-*escape*, URL tak aman dibuang |
| Sanitasi Custom Page (skrip, iframe, `onerror`) | Lulus | Dibuang; heading dan tabel tetap; tidak ada dialog `alert` |
| Lima preset × 375/1440 (beranda, artikel, masthead); 6 halaman × 375/768/1440 | Lulus | Tanpa overflow, konsol bersih, tanpa permintaan gagal |
| Font sistem tanpa font eksternal; mode Google + ornamen nonaktif | Lulus | Google Fonts hanya dimuat pada mode Google |
| Upgrade OJS 3.3.0-24 + NR 1.x → OJS 3.5.0-6 + NR 2.0.0.0 | Lulus | `tests/upgrade35/upgrade-test.sh`: opsi bertahan; kunci `en_US`/`id_ID` terbaca sebagai `en`/`id`, tampil di form, tersimpan ulang dengan kunci baru; tanggal editorial benar setelah renumbering keputusan |
| Log PHP | Lulus | Tidak ada error dari theme |

## Catatan dan keterbatasan

- **Plugin PFL (Publication Facts Label) core** melempar `TypeError` di `getReviewerAverage()` pada artikel tanpa data penelaah. Error yang sama muncul dengan Default Theme, jadi bukan dari theme. Blok PFL tidak tampil pada data sintetis ini.
- Upgrade OJS 3.3 → 3.5 mengharuskan penggabungan `config.inc.php` dengan template 3.5 (`app_key`, `[email] default`) dan `base_url` yang sama dengan log statistik lama selama proses upgrade. Ini persyaratan OJS, sudah dibuat otomatis di fixture.
- Firefox dan Safari belum diuji; pengujian keyboard dan pembaca layar baru sebatas pemeriksaan markup.
- Plugin crossref/datacite tidak diaktifkan (tidak ada deposit eksternal); CRediT aktif tetapi data peran kontributor tidak diisi.
- Log PHP berisi *deprecation* dan *notice* dari core OJS 3.5.

## Pembaruan 2.0.1.0 — 20 November 2026

Perbaikan performa halaman Archive untuk jurnal besar dan perbaikan format tanggal. Data tetap sintetis.

| Uji | Hasil | Catatan |
|---|---|---|
| Kartu Archive sama dengan 2.0.0.0 | Lulus | Jumlah artikel dan rentang halaman identik pada data uji |
| Jumlah query tidak bergantung pada jumlah artikel | Lulus | Uji beban sementara (3.000 artikel sintetis ditambahkan ke satu edisi, lalu dihapus): 2.0.0.0 5,2 detik dan 27.104 query; 2.0.1.0 0,06 detik dan 34 query. |
| Format tanggal OJS 3.4+ | Lulus | Tanggal kartu Archive kini "June 2026" / "Juni 2026" (sebelumnya "%750 %2026"); atribut `datetime` pengumuman beranda valid (`2026-10-10`). |
| `verify.sh` | Lulus | Isolasi multi-jurnal, Archive jurnal kedua HTTP 200, tanpa error PHP dari theme |



## Pembaruan 2.0.2.0 — 20 November 2026 (rilis gabungan)

Telaah dan konsolidasi perubahan 12–13 November (Dewan Redaksi, garis kolom, How to Cite, footer) di atas 2.0.1.0.

| Uji | Hasil | Catatan |
|---|---|---|
| Kartu Archive identik dengan baseline | Lulus | Jumlah artikel dan rentang halaman sama; tanggal benar |
| Dewan Redaksi: tautan profil | Lulus | Tautan pada nama dan tautan tambahan (CV, Scopus) tampil pada kartu dan baris tabel, `target="_blank"` dengan `rel="noopener noreferrer"`; bendera tetap tampil |
| Judul How to Cite dengan ornamen halus | Lulus | Garis aksen ganda kini tampil (sebelumnya selektor tidak cocok pada OJS 3.4/3.5) |
| Footer | Lulus | `© 2026 NusantaraReborn theme`; tidak ada klaim hak cipta atas nama jurnal |
| Regresi halaman utama | Lulus | HTTP 200; tanpa error PHP dari theme; `verify.sh` lulus |

## Pembaruan 2.0.3.0 — 20 November 2026 (pembersihan kode)

Penghapusan variabel, aturan CSS, dan string yang tidak terpakai; tidak ada perubahan tampilan yang disengaja.

| Uji | Hasil | Catatan |
|---|---|---|
| Halaman publik sebelum/sesudah (2.0.2.0 → 2.0.3.0) | Lulus | 10 halaman × desktop/ponsel: HTTP 200, tanpa error konsol; HTML identik (kecuali token CSRF dan ID acak slider); screenshot identik kecuali selisih anti-aliasing |
| Form pengaturan theme | Lulus | Isian *Subject area* tidak lagi tampil; form tersimpan normal tanpa error |

## Pembaruan 2.0.4.0 — 23 Desember 2026 (beranda, halaman Issue 2 kolom, peta negara penulis, multi-galley, masthead)

Pembaruan fitur dan tata letak OJS 3.5: baris 3 kolom di beranda, opsi 3–5 kartu *Latest Articles* tanpa bendera per penulis, dukungan semua format galley utama & penanda penulis korespondensi (`*`), halaman *Issue* 2 kolom dengan statistik terbitan + peta dunia SVG offline sebaran negara penulis + statistik per artikel dalam satu query batch, serta lencana profil eksternal/bendera di Masthead.

| Uji | Hasil | Catatan |
|---|---|---|
| Build & kontras WCAG AA (`scripts/build.sh 35`) | Lulus | 5 preset × 19 pasangan kontras lulus semua; paket `nusantaraReborn-2.0.4.0.tar.gz` terbangun bersih tanpa berkas tersembunyi |
| Sintaks PHP 8.2/8.3 & audit kelas CSS / locale | Lulus | `php -l` bersih; 0 aturan CSS `nr_*` yatim; kunci locale `id` dan `en` 100% sinkron |
| Beranda (3 kolom showcase + 4/5 kartu Latest Articles) | Lulus | *Current Issue*, *Editor-in-Chief*, dan *Announcements* sejajar proporsional; kartu *Latest Articles* menampilkan penanda penulis korespondensi (`*`) tanpa bendera negara |
| Halaman Issue 2 kolom, statistik batch, dan peta negara | Lulus | Daftar artikel di kiri (afiliasi bernomor + bendera + multi-galley + *Views/Downloads*); sampul proporsional, *Issue Statistics*, dan peta dunia SVG offline + rincian bendera di kanan; seluruh opsi Show/Hide di backend berfungsi |
| Masthead, halaman kebijakan (`HTMLPurifier`), Arsip, Artikel, Pencarian | Lulus | Semua rute HTTP 200; 0 error/warning PHP dari theme |

## Pembaruan 2.0.5.0 — 23 Desember 2026 (pembaca PDF inline, panel aksi artikel, proporsi 2 kolom beranda, dan SEO pengindeks)

Penyempurnaan halaman artikel (pembaca PDF.js inline di bawah abstrak, urutan Abstrak → PDF → Referensi → Grafik Unduhan, kotak aksi samping dengan *Download PDF*, *View Online*, *Copy link*, *Share* + *How to Cite* tepat di bawahnya), proporsi 2 kolom beranda saat salah satu blok nonaktif, serta pengayaan metadata JSON-LD pengindeks ilmiah.

| Uji | Hasil | Catatan |
|---|---|---|
| Build, kontras WCAG AA, sintaks PHP 8.3, dan audit locale | Lulus | `scripts/build.sh 35` sukses (`nusantaraReborn-2.0.5.0.tar.gz`); `php -l` bersih; 153 string `id` & `en` sinkron |
| Uji runtime Docker OJS `3.5.0-7` (artikel dengan & tanpa PDF galley) | Lulus | Artikel dengan PDF menampilkan pembaca PDF.js inline (`loading="lazy"`) & tombol *Download PDF* + *View Online*; artikel tanpa PDF menampilkan pemberitahuan bersih tanpa iframe rusak; seluruh rute HTTP 200 dan 0 error PHP |
| Kompatibilitas Pengindeks (`citation_*`, `DC.*`) & JSON-LD Schema.org | Lulus | Seluruh tag Google Scholar & Dublin Core utuh; JSON-LD `ScholarlyArticle` menyertakan `encoding` PDF akses terbuka, `isAccessibleForFree`, `pageStart`/`pageEnd`, ditambah `PublicationIssue`, `CollectionPage`, dan `BreadcrumbList` |

## Pembaruan 2.0.6.0 — 23 Desember 2026 (Custom Block di kanan halaman Issue & abstrak rata kiri-kanan)

| Uji | Hasil | Catatan |
|---|---|---|
| Build, kontras WCAG AA, dan sintaks PHP | Lulus | `scripts/build.sh 35` sukses (`nusantaraReborn-2.0.6.0.tar.gz`) |
| Penempatan Custom Block di bawah *Author Countries* & abstrak *justified* | Lulus | `Templates::Common::Sidebar` tampil di dalam `<aside class="nr_issue_side">` tepat di bawah *Author Countries* tanpa duplikasi `.nr_sidebar_band` (tetap 1 eksekusi hook); teks abstrak artikel `text-align: justify` |

## Pembaruan 2.0.7.0 — 23 Desember 2026 (penghapusan duplikasi tombol PDF di halaman artikel)

| Uji | Hasil | Catatan |
|---|---|---|
| Build & penghapusan tombol redundan | Lulus | `nusantaraReborn-2.0.7.0.tar.gz`; tombol *Download PDF* tampil tepat 1× di kanan atas dan *Full Screen* tampil tepat 1× pada header pembaca PDF inline |

## Pembaruan 2.0.8.0 — 23 Desember 2026 (grafik Downloads proporsional di bawah License pada kolom kanan)

| Uji | Hasil | Catatan |
|---|---|---|
| Build & relokasi grafik Downloads ke bawah License | Lulus | `nusantaraReborn-2.0.8.0.tar.gz`; `.nr_stats_chart` berada di dalam `<aside class="entry_details nr_article_side">` tepat di bawah *License* dengan sumbu-Y bilangan bulat ≥ 0 |

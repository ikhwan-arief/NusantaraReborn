# NusantaraReborn

Theme jurnal ilmiah umum bernuansa Indonesia untuk **Open Journal Systems (OJS) 3.3, 3.4, dan 3.5**. Theme ini menata beranda, halaman artikel, arsip, Dewan Redaksi, dan halaman kebijakan supaya rapi di desktop maupun ponsel. Identitas dan isi jurnal tetap diambil dari pengaturan OJS.

*English summary at the end of this page.*

## Unduh

Pilih paket sesuai versi OJS. Paket untuk satu versi **tidak** dapat dipakai di versi OJS lain.

| Versi OJS | Seri theme | Versi terbaru | Paket | Rilis |
|---|---|---|---|---|
| OJS 3.3 (diuji 3.3.0-23 / 3.3.0-24) | 1.x | **1.0.9.0** | [`dist/ojs33/nusantaraReborn-1.0.9.0.tar.gz`](dist/ojs33/nusantaraReborn-1.0.9.0.tar.gz) | [v1.0.9.0](../../releases/tag/v1.0.9.0) |
| OJS 3.4 (diuji 3.4.0-12 / 3.4.0-13) | 3.x | **3.0.7.0** | [`dist/ojs34/nusantaraReborn-3.0.7.0.tar.gz`](dist/ojs34/nusantaraReborn-3.0.7.0.tar.gz) | [v3.0.7.0](../../releases/tag/v3.0.7.0) |
| OJS 3.5 (diuji 3.5.0-6 / 3.5.0-7) | 2.x | **2.0.8.0** | [`dist/ojs35/nusantaraReborn-2.0.8.0.tar.gz`](dist/ojs35/nusantaraReborn-2.0.8.0.tar.gz) | [v2.0.8.0](../../releases/tag/v2.0.8.0) |

Semua rilis tersedia di halaman [Releases](../../releases). Checksum SHA-256 setiap paket ada di [`dist/SHA256SUMS`](dist/SHA256SUMS). Versi lama tetap disimpan di `dist/` sebagai arsip; gunakan versi terbaru.

## Fitur

- **Lima preset warna** bernuansa Nusantara: Zamrud Khatulistiwa (hijau-emas), Bahari Nusantara (biru-turkuois), Batik Sogan (cokelat-tembaga), Merah Putih (merah-arang), dan Tenun Senja (nila-terakota). Semua preset lolos uji kontras WCAG 2.1 AA.
- **Ornamen Nusantara** halus di header, hero, dan footer, yang dapat dimatikan. Area baca selalu polos.
- **Font sistem** (tanpa permintaan ke server luar) atau pasangan **Google Fonts** sesuai preset.
- **Beranda lengkap & proporsional**: hero dengan teks dan tombol aksi, *About the Journal* beserta sorotan profil, kotak *Journal Information*, baris terpadu 1–3 kolom (*Current Issue*, *Editor-in-Chief*, *Announcements*), pilihan 3, 4, atau 5 kartu *Latest Articles* dengan penanda penulis korespondensi (`*`) dan dukungan multi-galley (PDF, HTML, EPUB, XML/JATS, DOCX, dll.), serta pita blok kustom dinamis 1–4 kolom di atas footer.
- **Halaman terbitan (Issue TOC) 2 kolom**: daftar artikel di kiri dengan afiliasi bernomor, bendera negara penulis, multi-galley, DOI, dan statistik *Views & Downloads* per artikel dalam satu query batch; kolom kanan menampilkan sampul proporsional, kotak *Issue Statistics*, peta dunia *Author Countries* (*offline SVG*) lengkap dengan rincian bendera negara (masing-masing dapat diaktifkan/disembunyikan), serta area *Custom Blocks* / *Sidebar* tepat di bawah *Author Countries*.
- **Halaman artikel**: teks abstrak rata kiri-kanan (*justified*), pembaca PDF inline bawaan OJS (`pdfJsViewer`, *lazy-loaded*) langsung di bawah abstrak & kata kunci dengan tombol *Full Screen*, diikuti daftar referensi di kolom utama; panel kanan atas bebas duplikasi dengan satu tombol utama *Download PDF* (beserta ukuran berkas), salin tautan, dan *Share* (termasuk WhatsApp), diikuti berurutan oleh *How to Cite*, informasi artikel (DOI, statistik), tanggal editorial (opsional), penulis korespondensi, lisensi, dan grafik *Downloads* proporsional di bawah lisensi.
- **Dewan Redaksi** (OJS 3.3 dan 3.4): daftar HTML berformat Heading 2 dan daftar berpoin otomatis menjadi kartu profil dan tabel berbendera. Di OJS 3.5, *masthead* bawaan OJS ditata dengan lencana profil eksternal (Scopus/Scholar), ORCID terverifikasi, bendera negara, serta opsi menampilkan/menyembunyikan *Editorial History*.
- **Halaman kebijakan (Custom Page)**: daftar isi *On this page*, bagian bernomor dengan ikon, kotak catatan, dan daftar dua kolom, dibentuk otomatis dari Heading 2.
- **Menu responsif** dari Navigasi OJS, *breadcrumb*, dan penanda halaman aktif.
- **Multibahasa**: antarmuka theme dalam bahasa Indonesia dan Inggris, dan setiap isian teks dapat diisi per bahasa.
- **Ramah SEO & Pengindeks Ilmiah**: mempertahankan 100% metadata `citation_*` (Google Scholar / Highwire Press) dan `DC.*` (Dublin Core) bawaan OJS, diperkaya dengan JSON-LD Schema.org (`ScholarlyArticle` lengkap dengan `encoding` PDF akses terbuka, `isAccessibleForFree`, `pageStart`/`pageEnd`; `PublicationIssue`; `CollectionPage`; `BreadcrumbList`; `Periodical`), `<link rel="license">`, elemen `<time datetime>`, dan pemuatan cepat tanpa query N+1.
- **Keamanan & tanpa klaim palsu**: isian kosong disembunyikan (tidak pernah diganti teks contoh); konten HTML disaring dengan HTMLPurifier bawaan OJS.
- **Fitur native OJS 3.4 & 3.5**: pernyataan ketersediaan data dan grafik statistik penggunaan bawaan Default Theme; khusus OJS 3.5 juga mendukung multi-afiliasi ROR, ORCID terverifikasi, dan slider *Highlights*.

## Instalasi singkat

1. Masuk sebagai Journal Manager atau administrator, lalu buka **Settings > Website > Plugins > Upload A New Plugin**.
2. Unggah berkas `.tar.gz` sesuai versi OJS **tanpa mengganti nama berkas**.
3. Aktifkan **NusantaraReborn**, lalu pilih di **Settings > Website > Appearance > Theme** dan klik **Save**.

Pemasangan manual: ekstrak paket ke `plugins/themes/nusantaraReborn/`, lalu jalankan dari root OJS:

```bash
php lib/pkp/tools/installPluginVersion.php plugins/themes/nusantaraReborn/version.xml
```

**Upgrade OJS** (3.3 → 3.4/3.5): ikuti upgrade resmi OJS, lalu ganti seluruh folder theme dengan paket untuk versi OJS baru. Pengaturan theme ikut terbawa. Simpan form pengaturan theme sekali setelah upgrade.

## Panduan & Dokumentasi

Seluruh panduan penggunaan untuk Pengelola Jurnal (*Journal Manager*) dikelompokkan terpadu di **[Pusat Panduan Pengguna (`docs/README.md`)](docs/README.md)** dan ikut disertakan di dalam folder `docs/` pada setiap paket `.tar.gz` untuk OJS 3.3, 3.4, dan 3.5:

### Kelompok Panduan Pengelola Jurnal (Semua Versi: OJS 3.3 · 3.4 · 3.5)

| Urutan | Panduan | Isi |
|---|---|---|
| **Indeks** | **[Pusat Panduan Pengguna](docs/README.md)** | Halaman indeks utama yang menggabungkan seluruh panduan NusantaraReborn secara berurutan. |
| **1** | **[Panduan Pengaturan Theme](docs/PANDUAN-PENGATURAN.md)** | Penyusunan menu dari Navigasi OJS, arti setiap isian pengaturan theme, perbedaan OJS 3.3 / 3.4 / 3.5, dan daftar periksa pra-publikasi. *(Tersedia juga [Panduan Pemakaian OJS 3.3 versi PDF](docs/Panduan-NusantaraReborn-OJS33.pdf)).* |
| **2** | **[Panduan Halaman Kebijakan & Dewan Redaksi](docs/PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md)** | Panduan lengkap & templat HTML siap salin-tempel untuk menyusun halaman kebijakan (*Custom Page* dengan navigasi *On this page*, bagian bernomor & berikon, kotak catatan, dan prosedur penyelesaian masalah sesuai standar COPE/DOAJ v5) serta halaman Dewan Redaksi berbendera & berlencana Scopus/ORCID untuk **OJS 3.3, 3.4, dan 3.5**. |
| **3** | **[Panduan Custom Stylesheet & Warna Kustom](docs/PANDUAN-WARNA-KUSTOM.md)** | Cara mengganti warna theme sesuai warna logo/sampul jurnal lewat *Journal style sheet* (aman saat upgrade), kamus lengkap variabel `--nr-*`, pengaturan latar menu aktif & dropdown non-putih, serta 4 templat CSS siap pakai (+ berkas contoh [nusantara-warna-kustom.css](docs/nusantara-warna-kustom.css) dan [versi PDF](docs/Panduan-Warna-Kustom-NusantaraReborn.pdf)). |

### Referensi Rilis, Laporan Uji, & Audit Keamanan

| Dokumen | Tautan per Jalur OJS |
|---|---|
| README & CHANGELOG paket | [OJS 3.3](ojs33/nusantaraReborn/README.md) ([CHANGELOG](ojs33/nusantaraReborn/CHANGELOG.md)) · [OJS 3.4](ojs34/nusantaraReborn/README.md) ([CHANGELOG](ojs34/nusantaraReborn/CHANGELOG.md)) · [OJS 3.5](ojs35/nusantaraReborn/README.md) ([CHANGELOG](ojs35/nusantaraReborn/CHANGELOG.md)) |
| Laporan pengujian runtime | [OJS 3.3](docs/TEST-REPORT-OJS33.md) · [OJS 3.4](docs/TEST-REPORT-OJS34.md) · [OJS 3.5](docs/TEST-REPORT-OJS35.md) |
| Audit keamanan | [OJS 3.3](docs/SECURITY-AUDIT-OJS33.md) · [OJS 3.4](docs/SECURITY-AUDIT-OJS34.md) · [OJS 3.5](docs/SECURITY-AUDIT-OJS35.md) |

## Struktur repositori

| Folder/berkas | Isi |
|---|---|
| `dist/` | Paket siap pasang per versi OJS dan `SHA256SUMS`. |
| `ojs33/`, `ojs34/`, `ojs35/` | Kode plugin per versi OJS: kelas PHP, template Smarty, berkas locale, `version.xml`, README, dan CHANGELOG. |
| `shared/` | Bagian yang sama untuk semua versi: `styles/` (CSS dan token preset), `js/`, `assets/` (latar hero, ornamen, sampul bawaan; semuanya orisinal tanpa logo atau lambang), dan `package/` (LICENSE dan NOTICE). |
| `scripts/` | Alat build: `presets.json` (sumber token warna), `build.sh`, uji kontras WCAG, dan pembangkit locale, CSS preset, serta aset visual. |
| `tests/` | Stack Docker lokal dengan **data sintetis** untuk uji runtime (`runtime33`, `runtime34`, `runtime35`) dan uji upgrade (`upgrade34`, `upgrade35`), fixture, dan uji browser Playwright (`e2e/`). |
| `docs/` | Panduan, contoh stylesheet, laporan uji, dan audit keamanan. |

## Build dan uji (untuk pengembang)

Diperlukan Bash, Python 3, Docker, dan arsip resmi OJS untuk stack uji (tidak disertakan di repositori).

```bash
scripts/build.sh 33|34|35                      # uji kontras, locale, presets.css, tarball + SHA256SUMS
tests/runtime35/setup.sh --reset               # stack uji bersih dengan data sintetis
NR_TRACK=35 python tests/e2e/install_theme.py  # unggah dan aktifkan theme lewat UI (Playwright)
tests/runtime35/verify.sh                      # pemeriksaan penerimaan sisi server
tests/upgrade35/upgrade-test.sh                # fixture upgrade OJS 3.3 -> 3.5
```

Port stack lokal: OJS 3.3 `8099`, OJS 3.4 `8102`, OJS 3.5 `8100`, upgrade 3.4 `8103`, upgrade 3.5 `8101`. Kredensial stack uji dibuat saat setup dan tidak disimpan di repositori.

## Lisensi

- **Kode** (PHP, template, CSS, JavaScript, locale): **GPL-3.0-or-later**, agar kompatibel dengan OJS. Lihat [`shared/package/LICENSE`](shared/package/LICENSE) dan [`LICENSE-GPL-3.0.txt`](shared/package/LICENSE-GPL-3.0.txt).
- **Dokumentasi dan aset visual orisinal**: **CC BY-NC 4.0**, kecuali dinyatakan lain.
- Template bertanda *Derived from* mengadaptasi template OJS (© Simon Fraser University dan John Willinsky, GPL v3). Lihat [`NOTICE.md`](shared/package/NOTICE.md).
- Nama, logo, kebijakan, dan isi jurnal yang ditampilkan theme adalah milik masing-masing jurnal atau penerbit.

Developed by Ikhwan Arief (ikhwan[at]unand.ac.id). Copyright (c) 2026 Ikhwan Arief. Copyright held by the application developer.

---

## English summary

**NusantaraReborn** is a general scholarly journal theme with an Indonesian character for **OJS 3.3 (series 1.x), OJS 3.4 (3.x) and OJS 3.5 (2.x)**. Download the package that matches your OJS version from [`dist/`](dist/) or [Releases](../../releases), upload it unchanged under *Settings > Website > Plugins*, enable it and select it under *Appearance > Theme*.

Features across all three OJS tracks: five WCAG AA-checked colour presets, optional Nusantara ornaments, system or Google fonts, a full homepage (hero, journal information, balanced 1–3 column Current Issue / Editor-in-Chief / Announcements showcase, configurable 3–5 Latest Articles cards with multi-format galleys and corresponding-author markers), a 2-column Issue Table of Contents (numbered author affiliations with country flags, batched Views & Downloads statistics, Issue Statistics box, and offline SVG world choropleth map of author countries), an enriched article page with inline PDF.js viewer below the abstract and streamlined sidebar actions + How to Cite, Editorial Team cards/tables (3.3/3.4) or native Masthead badges & flags (3.5), structured policy pages, full Google Scholar / Dublin Core preservation + rich Schema.org JSON-LD (`ScholarlyArticle` with open-access PDF `MediaObject`, `PublicationIssue`, `CollectionPage`, `BreadcrumbList`), and HTMLPurifier sanitising.

Guides group ([docs/README.md](docs/README.md), Indonesian with English summaries, bundled in every package): [1. Settings Guide](docs/PANDUAN-PENGATURAN.md) ([OJS 3.3 PDF](docs/Panduan-NusantaraReborn-OJS33.pdf)), [2. Policy Pages & Editorial Board Guide](docs/PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md), and [3. Custom Stylesheet & Brand Colours Guide](docs/PANDUAN-WARNA-KUSTOM.md) ([sample CSS](docs/nusantara-warna-kustom.css), [PDF](docs/Panduan-Warna-Kustom-NusantaraReborn.pdf)). Code: GPL-3.0-or-later; original documentation and visual assets: CC BY-NC 4.0.

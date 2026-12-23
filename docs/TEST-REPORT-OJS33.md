# Laporan Uji NusantaraReborn 1.0.2.0 — OJS 3.3

Developed by Ikhwan Arief (ikhwan[at]unand.ac.id). Copyright (c) 2026 Ikhwan Arief. Dokumentasi: CC BY-NC 4.0.

**Tanggal:** 11 November 2026 · **Paket:** `dist/ojs33/nusantaraReborn-1.0.2.0.tar.gz`
**SHA-256:** lihat `dist/SHA256SUMS` · **Data:** seluruhnya sintetis (`tests/runtime33/seed/`)

## Lingkungan

| Komponen | Versi |
|---|---|
| OJS | 3.3.0-24 (arsip lokal, SHA-256 terverifikasi) |
| PHP | 8.2.35 (php:8.2-apache) |
| Database | MariaDB 10.11.19 |
| Browser | Google Chrome 157 (Playwright, headless) |
| Plugin bundled aktif | citationStyleLanguage 0.1.0.0, googleScholar 1.1.0.0, dublinCoreMeta 1.0.0.0, customBlockManager 1.2.0.0, staticPages 1.2.0.0, pdfJsViewer 1.0.1.0, usageStats 1.0.0.0, DOI pubId |
| Fixture hook | `tests/fixtures/ojs33/nrHookFixture` (hanya uji, tidak dikemas) |

## Hasil

| Skenario | Status | Bukti / catatan |
|---|---|---|
| PHP lint (PHP 8.2) | Lulus | `php -l` pada semua `.php` paket |
| Kontras WCAG AA lima preset | Lulus | `scripts/check-contrast.py` (teks ≥4.5:1, non-teks ≥3:1) |
| Unggah lewat Plugin Manager, enable, pilih theme via UI | Lulus | `tests/e2e/install_theme.py`, screenshot `install-*` |
| Nama penyimpanan plugin | Lulus | `plugin_settings.plugin_name = nusantararebornthemeplugin` |
| Opsi tersimpan per jurnal, tidak bocor antarjurnal | Lulus | Jurnal 1 Zamrud, jurnal 2 Tenun Senja; data jurnal 1 tidak muncul di jurnal 2 |
| Halaman: beranda, terbitan, arsip, artikel, about, dewan redaksi, kebijakan, pengumuman, pencarian, login, halaman statis | Lulus (HTTP 200) | `issue/current` 302 ke terbitan (perilaku core) |
| Hook: Index::journal, Article::Main/Details/Footer, Common::Footer::PageFooter, header | Lulus | Tiap penanda tampil tepat satu kali |
| Blok sidebar (Custom Block, Information, Language) | Lulus | Tampil sebagai pita di halaman lebar penuh |
| Sitasi CSL, Google Scholar, Dublin Core | Lulus | Panel sitasi tampil sekali; meta `citation_*`/`DC.*` tetap ada |
| Naskah belum terbit tidak tampil | Lulus | Tidak muncul di kartu, artikel terkait, JSON-LD |
| Lokal id_ID | Lulus | `lang="id-ID"`, label theme dan opsi multibahasa berbahasa Indonesia |
| Halaman situs tanpa konteks jurnal (daftar jurnal di root) | Lulus setelah perbaikan | Nama situs sebelumnya kosong di header/footer; kini memakai judul situs OJS. Footer menempel di bawah layar pada halaman pendek |
| Blok panduan + peringatan Navigation di pengaturan theme | Lulus | Tampil di atas opsi; status jumlah item menu benar (10/9); pesan menu kosong muncul saat menu dikosongkan; form tetap tersimpan; tidak ada nilai tersimpan untuk blok ini |
| Perbaikan audit keamanan T-1/T-2/T-3 (1.0.2.0) | Lulus | Lihat `docs/SECURITY-AUDIT-OJS33.md` bagian 6; tanpa overflow/error konsol pada beranda, artikel, arsip, dewan redaksi, kebijakan (375/1440 px) |
| Jurnal kosong (tanpa terbitan/logo/deskripsi) | Lulus | Tanpa error; bagian kosong disembunyikan |
| Escaping opsi (HTML, kutip, Unicode, `javascript:` URL) | Lulus | Skrip ter-escape; URL tak aman dibuang |
| Lima preset × 375/1440 px (beranda, artikel, arsip) | Lulus | Tanpa overflow horizontal, tanpa error konsol |
| Zamrud × 375/768/1440 px (6 halaman) | Lulus | Tanpa overflow |
| Font sistem tidak memuat font eksternal | Lulus | Permintaan eksternal hanya badge CC dari core OJS |
| Mode Google Fonts + ornamen nonaktif | Lulus | Memuat fonts.googleapis.com hanya pada mode ini |
| Paket: satu root, tanpa file tersembunyi/symlink/identitas lama | Lulus | Penjaga di `scripts/build.sh`; isi tarball = salinan terpasang |

## Belum dijalankan / keterbatasan

- Firefox dan Safari belum diuji (hanya Chrome).
- Instalasi manual via `installPluginVersion.php` belum diuji (hanya unggah UI).
- Galley HTML, orcidProfile, dan usageStats pada data riil belum diuji secara visual; metrik memakai data sintetis.
- Navigasi keyboard dan pembaca layar baru diperiksa lewat markup (skip link, `aria-*`), belum uji manual.
- Uji upgrade 3.3 → 3.5 menunggu jalur 3.5.
- Menghapus cache kompilasi Smarty saat ada request berjalan dapat memicu error 500 sesaat ("Invalid compiled template"); ini race cache OJS di stack uji, hilang pada request berikutnya.
- Log PHP berisi *deprecation* dari core OJS 3.3 pada PHP 8.2 (bukan dari theme).

## Pembaruan 1.0.3.0 — 20 November 2026

Perbaikan performa halaman Archive untuk jurnal besar. Data tetap sintetis.

| Uji | Hasil | Catatan |
|---|---|---|
| Kartu Archive sama dengan 1.0.2.0 | Lulus | Jumlah artikel dan rentang halaman identik pada data uji |
| Jumlah query tidak bergantung pada jumlah artikel | Lulus | Uji beban sementara (3.000 artikel sintetis ditambahkan ke satu edisi, lalu dihapus): 1.0.2.0 8,4 detik dan 60.196 query; 1.0.3.0 0,05 detik dan 51 query. |
| Halaman utama | Lulus | Beranda, Archive, Dewan Redaksi, Custom Page, artikel, pencarian: HTTP 200; tanpa error PHP dari theme |



## Pembaruan 1.0.4.0 — 20 November 2026 (rilis gabungan)

Telaah dan konsolidasi perubahan 12–13 November (Dewan Redaksi, garis kolom, How to Cite, footer) di atas 1.0.3.0.

| Uji | Hasil | Catatan |
|---|---|---|
| Kartu Archive identik dengan baseline | Lulus | Jumlah artikel dan rentang halaman sama; tanggal benar |
| Dewan Redaksi: tautan profil | Lulus | Tautan pada nama dan tautan tambahan (CV, Scopus) tampil pada kartu dan baris tabel, `target="_blank"` dengan `rel="noopener noreferrer"`; bendera tetap tampil |
| Judul How to Cite dengan ornamen halus | Lulus | Garis aksen ganda kini tampil (sebelumnya selektor tidak cocok pada OJS 3.4/3.5) |
| Footer | Lulus | `© 2026 NusantaraReborn theme`; tidak ada klaim hak cipta atas nama jurnal |
| Regresi halaman utama | Lulus | HTTP 200; tanpa error PHP dari theme |

## Pembaruan 1.0.5.0 — 20 November 2026 (pembersihan kode)

Penghapusan variabel, aturan CSS, dan string yang tidak terpakai; tidak ada perubahan tampilan yang disengaja.

| Uji | Hasil | Catatan |
|---|---|---|
| Halaman publik sebelum/sesudah (1.0.4.0 → 1.0.5.0) | Lulus | 10 halaman × desktop/ponsel: HTTP 200, tanpa error konsol; HTML identik (kecuali token CSRF dan ID acak slider); screenshot identik kecuali selisih anti-aliasing |

## Pembaruan 1.0.6.0 — 23 Desember 2026 (kesetaraan fitur beranda, Issue 2 kolom, PDF inline, dan SEO pengindeks)

Kesetaraan fitur penuh pada OJS 3.3 (`3.3.0-23` / `3.3.0-24`): beranda 3 kolom dengan fallback proporsional 2 kolom, opsi 3–5 kartu *Latest Articles*, halaman *Issue* 2 kolom dengan statistik batch dari tabel `metrics` dan peta dunia SVG offline sebaran negara penulis, multi-galley, pembaca PDF inline (`pdfJsViewer`) di bawah abstrak, tombol aksi samping + *How to Cite*, serta pengayaan JSON-LD pengindeks ilmiah.

| Uji | Hasil | Catatan |
|---|---|---|
| Build, kontras WCAG AA, sintaks PHP 8.2, dan audit locale | Lulus | `scripts/build.sh 33` sukses (`nusantaraReborn-1.0.6.0.tar.gz`); `php -l` bersih; 158 string `id_ID` & `en_US` sinkron tanpa kunci hilang/yatim |
| Uji runtime Docker OJS `3.3.0-23` (semua rute publik) | Lulus | Beranda, Issue Terkini, Arsip, Detail Artikel (dengan PDF galley), Tentang, Dewan Redaksi, Pengumuman, Pencarian semuanya HTTP 200 dan 0 error/warning PHP |
| Pembaca PDF inline, Peta Negara Penulis SVG, & JSON-LD SEO | Lulus | `iframe` PDF.js termuat *lazy* di bawah abstrak; peta dunia SVG & statistik terbitan tampil; JSON-LD `ScholarlyArticle` (termasuk `encoding` PDF OA), `PublicationIssue`, `CollectionPage`, dan `BreadcrumbList` valid dengan atribut `<time datetime>` strftime `%Y-%m-%d` |

## Pembaruan 1.0.7.0 — 23 Desember 2026 (Custom Block di kanan halaman Issue & abstrak rata kiri-kanan)

| Uji | Hasil | Catatan |
|---|---|---|
| Build, kontras WCAG AA, dan sintaks PHP | Lulus | `scripts/build.sh 33` sukses (`nusantaraReborn-1.0.7.0.tar.gz`) |
| Penempatan Custom Block di bawah *Author Countries* & abstrak *justified* | Lulus | `Templates::Common::Sidebar` tampil di dalam `<aside class="nr_issue_side">` tepat di bawah *Author Countries* tanpa duplikasi `.nr_sidebar_band` (tetap 1 eksekusi hook); teks abstrak artikel `text-align: justify` |

## Pembaruan 1.0.8.0 — 23 Desember 2026 (penghapusan duplikasi tombol PDF di halaman artikel)

| Uji | Hasil | Catatan |
|---|---|---|
| Build & penghapusan tombol redundan | Lulus | `nusantaraReborn-1.0.8.0.tar.gz`; tombol *Download PDF* tampil tepat 1× di kanan atas dan *Full Screen* tampil tepat 1× pada header pembaca PDF inline |

## Pembaruan 1.0.9.0 — 23 Desember 2026 (grafik Downloads proporsional di bawah License pada kolom kanan)

| Uji | Hasil | Catatan |
|---|---|---|
| Build & relokasi grafik Downloads ke bawah License | Lulus | `nusantaraReborn-1.0.9.0.tar.gz`; `.downloads_chart` diposisikan di kolom kanan di bawah *License* dengan sumbu-Y bilangan bulat ≥ 0 dan warna aksen tema |

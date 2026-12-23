# Pusat Panduan & Dokumentasi NusantaraReborn

Selamat datang di kelompok dokumentasi resmi **NusantaraReborn** untuk **OJS 3.3 (seri `1.x`)**, **OJS 3.4 (seri `3.x`)**, dan **OJS 3.5 (seri `2.x`)**.

Seluruh panduan penggunaan untuk Pengelola Jurnal (*Journal Manager*) dan Editor dikelompokkan secara berurutan di bawah ini agar Anda dapat menyiapkan tampilan, isi kebijakan, dewan redaksi, dan warna identitas jurnal dari awal hingga siap terbit dan siap dinilai pengindeks.

---

## Kelompok 1 — Panduan Pengelola Jurnal (Semua Versi: OJS 3.3 · 3.4 · 3.5)

| Urutan | Dokumen Panduan | Ringkasan Isi |
|---|---|---|
| **1** | **[Panduan Pengaturan Theme (`PANDUAN-PENGATURAN.md`)](PANDUAN-PENGATURAN.md)** | Panduan dasar instalasi, cara menyusun menu melalui **Navigation OJS**, penjelasan lengkap setiap isian di *Settings > Website > Appearance > Theme* (tagline, hero, *Journal Information*, *Editor-in-Chief*, jumlah *Latest Articles*, opsi halaman *Issue* & *Masthead*), perbedaan OJS 3.3 / 3.4 / 3.5, serta daftar periksa pra-publikasi. |
| **2** | **[Panduan Halaman Kebijakan & Dewan Redaksi (`PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md`)](PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md)** | Cara menulis halaman konten kebijakan (*Custom Page*) agar otomatis membentuk navigasi *sticky* **`On this page` (`Di halaman ini`)**, bagian bernomor & berikon tematik, kotak sorotan biaya/kontak (`<blockquote>`), daftar 2 kolom, serta prosedur penyelesaian masalah sesuai standar **COPE / DOAJ / OASPA / WAME v5** — dilengkapi **panduan & templat HTML siap pakai Dewan Redaksi** untuk OJS 3.3/3.4 (kartu & tabel berbendera) maupun OJS 3.5 (Masthead native berlencana Scopus/Scholar + ORCID + bendera negara). |
| **3** | **[Panduan Custom Stylesheet & Warna Kustom (`PANDUAN-WARNA-KUSTOM.md`)](PANDUAN-WARNA-KUSTOM.md)** | Cara mengganti warna theme sesuai warna logo atau sampul jurnal Anda hanya dengan mengunggah *Journal style sheet* (tanpa mengubah kode theme sehingga aman saat upgrade). Dilengkapi kamus variabel `--nr-*`, cara mengatur latar menu aktif & submenu dropdown agar tidak putih polos, panduan kontras WCAG AA, serta **4 templat CSS siap salin-tempel** (Oranye Hangat, Ungu Akademik, Biru Medis/Sains, Hijau Daun & Terakota). |
| *Lampiran* | **[Contoh CSS Warna Kustom (`nusantara-warna-kustom.css`)](nusantara-warna-kustom.css)** | Berkas `.css` siap unggah ke *Journal style sheet* OJS (contoh palet *Ungu Akademik & Emas*). |
| *PDF* | **[Panduan Pemakaian OJS 3.3 (PDF)](Panduan-NusantaraReborn-OJS33.pdf)** · **[Panduan Warna Kustom (PDF)](Panduan-Warna-Kustom-NusantaraReborn.pdf)** | Versi dokumen cetak/PDF bergambar untuk pendampingan pengelola jurnal. |

> **Catatan Paket Distribusi:** Ketiga panduan Markdown utama (`README.md`, `PANDUAN-PENGATURAN.md`, `PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md`, dan `PANDUAN-WARNA-KUSTOM.md`) beserta `nusantara-warna-kustom.css` juga **disertakan langsung di dalam folder `docs/` pada setiap paket `.tar.gz`** NusantaraReborn untuk OJS 3.3, 3.4, dan 3.5.

---

## Kelompok 2 — Laporan Pengujian & Audit Keamanan (Teknis / Pengembang)

| Jalur OJS | README & Riwayat Perubahan | Laporan Uji Runtime | Audit Keamanan |
|---|---|---|---|
| **OJS 3.3** (seri `1.x`) | [README OJS 3.3](../ojs33/nusantaraReborn/README.md) · [CHANGELOG](../ojs33/nusantaraReborn/CHANGELOG.md) | [TEST-REPORT-OJS33.md](TEST-REPORT-OJS33.md) | [SECURITY-AUDIT-OJS33.md](SECURITY-AUDIT-OJS33.md) |
| **OJS 3.4** (seri `3.x`) | [README OJS 3.4](../ojs34/nusantaraReborn/README.md) · [CHANGELOG](../ojs34/nusantaraReborn/CHANGELOG.md) | [TEST-REPORT-OJS34.md](TEST-REPORT-OJS34.md) | [SECURITY-AUDIT-OJS34.md](SECURITY-AUDIT-OJS34.md) |
| **OJS 3.5** (seri `2.x`) | [README OJS 3.5](../ojs35/nusantaraReborn/README.md) · [CHANGELOG](../ojs35/nusantaraReborn/CHANGELOG.md) | [TEST-REPORT-OJS35.md](TEST-REPORT-OJS35.md) | [SECURITY-AUDIT-OJS35.md](SECURITY-AUDIT-OJS35.md) |

---

## English Summary — User Guides Group

All user guides in `docs/` apply across **OJS 3.3 (`1.x`), OJS 3.4 (`3.x`), and OJS 3.5 (`2.x`)** and are bundled inside every release archive:
1. **[Settings Guide (`PANDUAN-PENGATURAN.md`)](PANDUAN-PENGATURAN.md)** — Installation, OJS Navigation menu setup, all theme appearance fields, OJS 3.3 / 3.4 / 3.5 differences, and pre-launch checklist.
2. **[Policy Pages & Editorial Board Authoring Guide (`PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md`)](PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md)** — How to author structured *Custom Pages* (automatic sticky *On this page* TOC, numbered sections, thematic `<h2>` icons, callout boxes, COPE/DOAJ v5 dispute-resolution templates) and *Editorial Board / Masthead* pages with country flags and Scopus/ORCID links.
3. **[Custom Stylesheet & Brand Colours Guide (`PANDUAN-WARNA-KUSTOM.md`)](PANDUAN-WARNA-KUSTOM.md)** (+ sample [`nusantara-warna-kustom.css`](nusantara-warna-kustom.css)) — Complete `--nr-*` CSS token reference, non-white active/dropdown menu styling, WCAG AA contrast tips, and four ready-to-upload *Journal style sheet* palettes.

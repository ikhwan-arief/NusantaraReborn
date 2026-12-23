# Panduan Pembuatan Custom Stylesheet & Warna Kustom — NusantaraReborn

> **Kelompok Panduan Pengguna NusantaraReborn (OJS 3.3 · 3.4 · 3.5):**
> **[Indeks Panduan](README.md)** · **[1. Panduan Pengaturan Theme](PANDUAN-PENGATURAN.md)** · **[2. Panduan Halaman Kebijakan & Dewan Redaksi](PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md)** · **[3. Panduan Warna Kustom (Custom Stylesheet)](PANDUAN-WARNA-KUSTOM.md)** · **[Contoh CSS Siap Unggah](nusantara-warna-kustom.css)**

Berlaku sama persis untuk **semua versi NusantaraReborn**:
- **OJS 3.3** (seri `1.x`)
- **OJS 3.4** (seri `3.x`)
- **OJS 3.5** (seri `2.x`)

Developed by Ikhwan Arief (ikhwan[at]unand.ac.id). Copyright (c) 2026 Ikhwan Arief. Dokumentasi & contoh: CC BY-NC 4.0.

---

## Mengapa Mengganti Warna Lewat *Journal Style Sheet* (Bukan Mengubah Kode Theme)?

NusantaraReborn sudah menyertakan **5 preset warna bawaan** (*Zamrud Khatulistiwa*, *Bahari Nusantara*, *Batik Sogan*, *Merah Putih*, dan *Tenun Senja*). Namun, banyak jurnal memiliki warna identitas organisasi, asosiasi profesi, fakultas, atau sampul buku jurnal tertentu (misalnya **Oranye Terang**, **Ungu Akademik**, **Biru Toska**, atau **Emas-Marun**).

Seluruh warna NusantaraReborn dikendalikan oleh **CSS Custom Properties (variabel `--nr-*`)**. Karena itu, Anda **tidak perlu membongkar atau mengedit file theme**:
- Cukup unggah **satu berkas `.css` kecil (25–45 baris)** melalui fitur resmi OJS: **Journal style sheet**.
- Saat theme NusantaraReborn diperbarui ke versi baru di masa depan, **warna kustom jurnal Anda tidak akan hilang atau tertimpa** karena disimpan oleh OJS di direktori `public/journals/<id>/styleSheet.css`.
- Seluruh komponen halaman—mulai dari header, bar menu, bayangan hero, tombol, garis aksen ganda judul, lencana DOI/Scopus, kotak *Callout* halaman kebijakan, kartu artikel, hingga peta dunia SVG sebaran negara penulis di halaman *Issue*—otomatis mengikuti palet warna baru Anda.

---

## 1. Cara Memasang *Custom Stylesheet* di OJS (3.3, 3.4, dan 3.5)

1. Buat sebuah berkas teks baru di komputer Anda dengan ekstensi `.css`, misalnya `warna-jurnal.css` (gunakan templat siap pakai pada **Bagian 4** di bawah).
2. Masuk ke dashboard OJS sebagai **Journal Manager** atau **Administrator**.
3. Buka menu:
   - Bahasa Inggris: **Settings > Website > Appearance > Advanced > Journal style sheet**
   - Bahasa Indonesia: **Pengaturan > Situs Web > Tampilan > Tingkat Lanjut > Stylesheet jurnal**
4. Unggah berkas `warna-jurnal.css` Anda, lalu klik **Save** (*Simpan*).
5. Buka halaman depan jurnal dan tekan **Hard Refresh** (`Ctrl + Shift + R` pada Windows/Linux atau `Cmd + Shift + R` pada Mac) untuk melihat hasilnya.

> **Tips Multi-Jurnal:** Di instalasi OJS yang memiliki banyak jurnal, setiap jurnal dapat mengunggah *Journal style sheet* masing-masing dengan warna yang berbeda-beda meskipun semuanya memakai plugin NusantaraReborn yang sama.

---

## 2. Rahasia Selektor Utama: `body.nr_theme.nr_theme[class]`

Preset bawaan NusantaraReborn ditulis pada selektor seperti `body.nr_theme.nr_scheme_zamrudKhatulistiwa`. Agar warna kustom Anda **selalu menang** apa pun preset radio yang sedang terpilih di dashboard OJS (tanpa perlu menulis `!important`), bungkus seluruh variabel warna Anda di dalam selektor:

```css
body.nr_theme.nr_theme[class] {
    /* tulis variabel --nr-* Anda di sini */
}
```

Selektor `body.nr_theme.nr_theme[class]` memiliki spesifisitas `(0, 4, 1)`, lebih tinggi daripada selektor preset `(0, 2, 1)`, sehingga variabel Anda otomatis menggantikan preset mana pun yang aktif.

---

## 3. Kamus Lengkap Variabel Warna (`--nr-*`)

Tabel berikut menjelaskan setiap variabel, elemen apa saja di halaman jurnal yang dipengaruhinya, serta aturan kontras agar teks tetap tajam dan nyaman dibaca:

### A. Kelompok Warna Utama (*Primary Brand*)

| Variabel CSS | Elemen yang Dipengaruhi | Panduan Pemilihan Warna |
|---|---|---|
| `--nr-primary` | Warna tautan teks (`<a>`), hover tombol gelap, lencana profil umum di Masthead, warna nomor superskrip afiliasi, ikon placeholder kartu. | Pilih warna identitas jurnal yang cukup gelap di atas latar putih/terang (rasio kontras terhadap putih minimal `4.5:1`). |
| `--nr-primary-dark` | **Latar bar navigasi utama**, **latar footer**, tombol gelap (*View Current Issue*, *View Online*), warna negara aktif pada **Peta Dunia SVG**, serta warna tinta judul default (`--nr-ink`). | Warna dominan paling tegas untuk bilah menu & footer. Teks putih (`#FFFFFF`) di atas warna ini harus terbaca jelas. |
| `--nr-primary-dark-rgb` | **Gradien bayangan kiri di atas gambar Hero beranda & Banner halaman dalam** (`rgba(var(--nr-primary-dark-rgb), 0.94)`). | **Wajib berupa 3 angka RGB** (dipisahkan koma, **tanpa** `rgb(...)` dan **tanpa** `#`) dari warna `--nr-primary-dark` Anda. Contoh: `#33205C` → `51, 32, 92`. |
| `--nr-primary-soft` | Latar hover pada item menu dropdown, latar kotak kutipan info (`blockquote`), latar placeholder foto editor/artikel. | Turunan sangat muda/lembut (tint 90–95% putih) dari warna utama Anda. |
| `--nr-ink` *(opsional)* | Warna seluruh judul halaman/bagian (`.nr_title`), judul kartu artikel, nama penulis, dan angka statistik. | Secara bawaan bernilai `var(--nr-primary-dark)`. **Isi manual variabel ini** dengan warna lebih tua/gelap apabila `--nr-primary-dark` Anda berwarna cerah (seperti **Oranye Terang**), agar teks judul di atas latar putih tetap tajam dan kontras! |

### B. Kelompok Warna Aksen (*Accent & Call-to-Action*)

| Variabel CSS | Elemen yang Dipengaruhi | Panduan Pemilihan Warna |
|---|---|---|
| `--nr-accent` | **Tombol aksi utama** (*Submit Manuscript*, *Download PDF*, tombol galley PDF), lencana kategori bagian (*Articles*), lencana **`Scopus`**, tanda `*` penulis korespondensi, warna hover negara di peta dunia SVG. | Warna penarik perhatian untuk tombol utama dengan teks putih (`#FFFFFF`) di atasnya. Bisa senada maupun kontras/komplementer dengan `--nr-primary`. |
| `--nr-accent-dark` | Warna tombol aksi utama saat disorot kursor (*hover*). | Sekitar 15–20% lebih gelap dari `--nr-accent`. |
| `--nr-accent-bright` | **Garis vertikal ganda di kiri setiap judul bagian (`.nr_title`)**, garis kiri kartu TOC Issue & Masthead, seluruh **ikon** di kotak *Journal Information* & *Article Information*, lencana bulat `doi`, cincin fokus keyboard, serta campuran warna kotak lembut (`.nr_box`). | Versi sedikit lebih cerah/hidup dari `--nr-accent` (minimal kontras non-teks `3:1` terhadap latar halaman). |

### C. Kelompok Menu Navigasi & Submenu Dropdown

| Variabel CSS | Elemen yang Dipengaruhi | Panduan Pemilihan Warna |
|---|---|---|
| `--nr-nav-active-bg` | Latar belakang tab menu yang sedang aktif (misalnya tab **Home** saat berada di beranda). | **Tips Penting:** Hindari memakai `#FFFFFF` (putih polos) jika Anda tidak ingin tab aktif terlihat menyatu/bolong dengan latar header putih di atasnya. Gunakan warna aksen gelap, emas hangat, atau krem/tint warna tema! |
| `--nr-nav-active-text` | Warna teks pada tab menu yang sedang aktif. | Gunakan `#FFFFFF` jika `--nr-nav-active-bg` gelap, atau teks gelap (`#1E1606`) jika `--nr-nav-active-bg` terang/emas. |
| `--nr-on-primary` *(opsional)* | Warna teks menu navigasi tidak aktif di atas bar `--nr-primary-dark`. | Bawaan `#FFFFFF` (putih). Biarkan bawaan kecuali bar menu Anda berwarna sangat terang. |

> **Mengganti Latar Belakang Submenu (*Dropdown Menu*) agar Tidak Putih Polos:**
> Secara bawaan, kotak submenu tarik-turun (`.dropdown-menu`) berlatar putih (`#FFFFFF`). Bila Anda menginginkan nuansa submenu yang hangat/selaras dengan warna bar navigasi (bukan putih), tambahkan 3 aturan singkat ini di bawah blok variabel Anda:
> ```css
> body.nr_theme .nr_nav .dropdown-menu {
>     background: var(--nr-primary-soft); /* atau warna tint hangat pilihan Anda */
>     border-color: var(--nr-border);
> }
> body.nr_theme .nr_nav .dropdown-menu a {
>     color: var(--nr-text);
> }
> body.nr_theme .nr_nav .dropdown-menu a:hover,
> body.nr_theme .nr_nav .dropdown-menu a:focus {
>     background: var(--nr-border);
>     color: var(--nr-ink);
> }
> ```

### D. Kelompok Latar Halaman, Permukaan, Teks, dan Ornamen

| Variabel CSS | Elemen yang Dipengaruhi | Panduan Pemilihan Warna |
|---|---|---|
| `--nr-page-bg` | Warna latar belakang utama seluruh halaman situs. | Putih bersih (`#FFFFFF`) atau putih hangat/gading (`#FAF8F5`, `#FFFAF5`) yang tidak melelahkan mata saat membaca artikel panjang. |
| `--nr-surface` | Latar pita blok kustom di atas footer (`.nr_sidebar_band`), lencana nomor halaman TOC, dan permukaan sekunder. | Sedikit lebih teduh satu tingkat dibanding `--nr-page-bg`. |
| `--nr-card` *(opsional)* | Latar dalam kartu artikel, kartu TOC Issue, dan kartu Masthead. | Bawaan `#FFFFFF`. |
| `--nr-text` | Warna teks paragraf utama dan abstrak artikel. | Abu-abu arang gelap bernuansa warna utama (mis. `#231D2F` atau `#2B211B`), kontras minimal `7:1` terhadap `--nr-page-bg`. |
| `--nr-muted` | Warna teks sekunder (afiliasi, tanggal terbit, metadata ringkas). | Abu-abu medium-gelap (mis. `#5A5468`), kontras minimal `4.5:1` terhadap `--nr-page-bg` dan `--nr-surface`. |
| `--nr-border` | Garis tepi kartu, garis pemisah antar-bagian, dan warna negara pasif di peta dunia SVG. | Garis halus bernuansa senada dengan `--nr-surface` (mis. `#E2DDEA`). |
| `--nr-ornament` & `--nr-ornament-strip` | Motif batik/tenun dekoratif bawaan preset. | Karena berkas SVG ornamen preset memiliki warna bawaan, isi keduanya dengan `none` pada *custom stylesheet* agar tidak bertabrakan dengan warna kustom Anda (atau matikan *Nusantara Ornaments* di pengaturan theme). |

> **Variabel Turunan Otomatis (Tidak Perlu Diisi Manual):**
> NusantaraReborn otomatis menghitung `--nr-box` (latar lembut kotak *Journal Information*, *Abstract*, *Issue Cover/Stats/Map*, dan *How to Cite*) dari campuran `7%` `--nr-accent-bright` di atas `--nr-page-bg`, serta `--nr-box-line` dari campuran `22%`. Anda hanya perlu mengisi `--nr-box` secara manual jika ingin memaksa warna kotak tertentu.

---

## 4. Empat Templat *Custom Stylesheet* Siap Salin-Tempel

Salin salah satu templat di bawah ini ke berkas `.css` Anda, sesuaikan kode warna HEX bila perlu, lalu unggah ke **Journal style sheet**.

### Cara Cepat Mengambil Warna dari Logo atau Sampul Jurnal Anda
1. Ambil **1 warna utama** dari logo/sampul jurnal Anda (misalnya dengan Color Picker di browser/Canva/Figma).
2. Konversi kode HEX `--nr-primary-dark` menjadi 3 angka desimal RGB untuk `--nr-primary-dark-rgb`:
   - Rumus mudah: `#RRGGBB` → konversi tiap pasang heksadesimal ke angka `0–255` (misalnya `#C84F0A` → `C8` = `200`, `4F` = `79`, `0A` = `10` → tulis `200, 79, 10`).
3. Jika jurnal Anda **belum** mengunggah *Homepage Image* sendiri (masih memakai gambar abstrak bawaan preset), sertakan blok *Pewarnaan Ulang Hero Bawaan* di bagian paling bawah templat agar gambar latar preset otomatis mengikuti warna baru Anda. Jika sudah mengunggah *Homepage Image* sendiri, blok tersebut tidak berpengaruh dan boleh dihapus.

---

### Templat 1 — Dominan Oranye Hangat (Cocok untuk Logo Oranye / Kesehatan / Asosiasi Profesi)

Dirancang khusus agar nuansa **oranye cerah tetap dominan** (tidak jatuh menjadi cokelat tua), teks judul tetap tajam dengan `--nr-ink` tua, serta tab aktif dan submenu dropdown bernuansa krem-oranye hangat (bukan putih polos):

```css
/*
 * NusantaraReborn — Custom Stylesheet: Oranye Hangat Dominan
 * Unggah di: Settings > Website > Appearance > Advanced > Journal style sheet
 */
body.nr_theme.nr_theme[class] {
    /* Warna utama & bar navigasi/footer oranye tegas */
    --nr-primary: #D4580E;
    --nr-primary-dark: #C84F0A;
    --nr-primary-dark-rgb: 200, 79, 10;
    --nr-primary-soft: #FFF1E6;

    /* Tinta judul lebih tua agar kontras tajam di atas latar terang */
    --nr-ink: #9E3D06;

    /* Warna aksen tombol & ikon oranye cerah */
    --nr-accent: #E06814;
    --nr-accent-dark: #B54907;
    --nr-accent-bright: #F07A1F;

    /* Tab menu aktif (oranye terakota tua, bukan putih) */
    --nr-nav-active-bg: #9A3A05;
    --nr-nav-active-text: #FFFFFF;

    /* Latar halaman hangat & teks */
    --nr-page-bg: #FFFAF5;
    --nr-surface: #FFF0E3;
    --nr-text: #2B211B;
    --nr-muted: #66584E;
    --nr-border: #F5D5B8;

    /* Matikan ornamen warna preset bawaan */
    --nr-ornament: none;
    --nr-ornament-strip: none;
}

/* Submenu dropdown bernuansa krem-oranye lembut (bukan putih) */
body.nr_theme .nr_nav .dropdown-menu {
    background: #FCEEE2;
    border-color: #E8C2A0;
}
body.nr_theme .nr_nav .dropdown-menu a {
    color: #2D1B10;
}
body.nr_theme .nr_nav .dropdown-menu a:hover,
body.nr_theme .nr_nav .dropdown-menu a:focus {
    background: #F7D5B8;
    color: #9A3A05;
}

/* Warnai ulang gambar hero bawaan preset bila Homepage Image belum diunggah */
body.nr_theme .nr_hero.is-preset,
body.nr_theme .nr_page_banner.is-preset { background: var(--nr-primary-dark); }
body.nr_theme .nr_hero.is-preset .nr_hero_media img,
body.nr_theme .nr_page_banner.is-preset .nr_page_banner__media img {
    mix-blend-mode: luminosity;
    opacity: .50;
}
```

---

### Templat 2 — Ungu Akademik & Aksen Emas (*Academic Royal Purple & Gold*)

Sama dengan berkas contoh [`docs/nusantara-warna-kustom.css`](nusantara-warna-kustom.css) yang disertakan di repositori; elegan untuk jurnal multidisiplin, humaniora, hukum, pendidikan, atau farmasi:

```css
/*
 * NusantaraReborn — Custom Stylesheet: Ungu Akademik & Emas
 * Unggah di: Settings > Website > Appearance > Advanced > Journal style sheet
 */
body.nr_theme.nr_theme[class] {
    --nr-primary: #4B2E83;
    --nr-primary-dark: #33205C;
    --nr-primary-dark-rgb: 51, 32, 92;
    --nr-primary-soft: #EFEAF7;

    --nr-accent: #86520F;
    --nr-accent-dark: #6A400B;
    --nr-accent-bright: #A26A1C;

    --nr-nav-active-bg: #D4A93A;
    --nr-nav-active-text: #1E1606;

    --nr-page-bg: #FBFAF7;
    --nr-surface: #F2EFF6;
    --nr-text: #231D2F;
    --nr-muted: #5A5468;
    --nr-border: #E2DDEA;

    --nr-ornament: none;
    --nr-ornament-strip: none;
}

body.nr_theme .nr_hero.is-preset,
body.nr_theme .nr_page_banner.is-preset { background: var(--nr-primary-dark); }
body.nr_theme .nr_hero.is-preset .nr_hero_media img,
body.nr_theme .nr_page_banner.is-preset .nr_page_banner__media img {
    mix-blend-mode: luminosity;
    opacity: .55;
}
```

---

### Templat 3 — Biru Medis / Sains Modern (*Modern Clinical & Engineering Blue*)

Bersih, berlatar putih segar dengan aksen sian-biru tegas; sangat cocok untuk jurnal kedokteran, keperawatan, kebidanan, teknik, dan ilmu komputer:

```css
/*
 * NusantaraReborn — Custom Stylesheet: Biru Medis & Sains Modern
 * Unggah di: Settings > Website > Appearance > Advanced > Journal style sheet
 */
body.nr_theme.nr_theme[class] {
    --nr-primary: #0B5CAB;
    --nr-primary-dark: #083E75;
    --nr-primary-dark-rgb: 8, 62, 117;
    --nr-primary-soft: #E8F2FC;

    --nr-accent: #0E7490;
    --nr-accent-dark: #0A586E;
    --nr-accent-bright: #0891B2;

    --nr-nav-active-bg: #0E7490;
    --nr-nav-active-text: #FFFFFF;

    --nr-page-bg: #FFFFFF;
    --nr-surface: #F1F6FB;
    --nr-text: #162434;
    --nr-muted: #4D6073;
    --nr-border: #D5E3F0;

    --nr-ornament: none;
    --nr-ornament-strip: none;
}

body.nr_theme .nr_nav .dropdown-menu {
    background: #F4F9FE;
    border-color: #C8DCF0;
}

body.nr_theme .nr_hero.is-preset,
body.nr_theme .nr_page_banner.is-preset { background: var(--nr-primary-dark); }
body.nr_theme .nr_hero.is-preset .nr_hero_media img,
body.nr_theme .nr_page_banner.is-preset .nr_page_banner__media img {
    mix-blend-mode: luminosity;
    opacity: .55;
}
```

---

### Templat 4 — Hijau Daun & Terakota (*Botanical Olive & Terracotta*)

Hangat dan alami untuk jurnal pertanian, kehutanan, lingkungan, biologi tropis, dan pembangunan berkelanjutan:

```css
/*
 * NusantaraReborn — Custom Stylesheet: Hijau Daun & Terakota
 * Unggah di: Settings > Website > Appearance > Advanced > Journal style sheet
 */
body.nr_theme.nr_theme[class] {
    --nr-primary: #2D5A27;
    --nr-primary-dark: #1E3F1A;
    --nr-primary-dark-rgb: 30, 63, 26;
    --nr-primary-soft: #EAF2E8;

    --nr-accent: #9C4221;
    --nr-accent-dark: #7B341A;
    --nr-accent-bright: #B8522B;

    --nr-nav-active-bg: #B8522B;
    --nr-nav-active-text: #FFFFFF;

    --nr-page-bg: #FAF9F5;
    --nr-surface: #EFF2EA;
    --nr-text: #1F281D;
    --nr-muted: #525E4F;
    --nr-border: #D8E0D4;

    --nr-ornament: none;
    --nr-ornament-strip: none;
}

body.nr_theme .nr_hero.is-preset,
body.nr_theme .nr_page_banner.is-preset { background: var(--nr-primary-dark); }
body.nr_theme .nr_hero.is-preset .nr_hero_media img,
body.nr_theme .nr_page_banner.is-preset .nr_page_banner__media img {
    mix-blend-mode: luminosity;
    opacity: .55;
}
```

---

## 5. Daftar Periksa Kontras & Pemecahan Masalah (*Troubleshooting*)

1. **Warna sudah diunggah tetapi tampilan belum berubah?**
   - Tekan **Hard Refresh** di browser (`Ctrl + Shift + R` / `Cmd + Shift + R`).
   - Pastikan Anda menulis selektor `body.nr_theme.nr_theme[class] { ... }`, bukan `:root { ... }` (karena token preset NusantaraReborn dideklarasikan pada elemen `body.nr_theme.nr_scheme_*`, sehingga `:root` akan kalah spesifik).
2. **Sisi kiri gambar Hero masih berwarna hijau/biru preset lama?**
   - Anda lupa mengubah `--nr-primary-dark-rgb` atau salah format. Pastikan nilainya hanya **tiga angka** dipisahkan koma, misalnya `--nr-primary-dark-rgb: 200, 79, 10;` (**jangan** menulis `rgb(200, 79, 10)` atau `#C84F0A` pada variabel `-rgb` ini).
3. **Tombol *Submit Manuscript* atau *Download PDF* sulit dibaca teks putihnya?**
   - Warna `--nr-accent` Anda terlalu terang (misalnya kuning muda atau oranye pastel). Gelapkan sedikit `--nr-accent` hingga rasio kontras dengan teks putih `#FFFFFF` mencapai minimal **4.5:1** (dapat dicek gratis di WebAIM Contrast Checker). Gunakan warna yang lebih terang pada `--nr-accent-bright` (untuk ikon dan garis aksen), bukan pada `--nr-accent`.
4. **Bagaimana cara kembali ke warna preset bawaan NusantaraReborn?**
   - Buka **Settings > Website > Appearance > Advanced > Journal style sheet**, klik tombol **Remove / Delete** pada berkas CSS yang terunggah, lalu klik **Save**.

---

## English Summary

All colours in **NusantaraReborn** across **OJS 3.3 (`1.x`), OJS 3.4 (`3.x`), and OJS 3.5 (`2.x`)** are driven by CSS Custom Properties (`--nr-*`). To apply your own custom brand colours without modifying theme files (so your colours survive every future theme update):

1. Create a `.css` file overriding the `--nr-*` variables inside `body.nr_theme.nr_theme[class] { ... }` (whose specificity automatically beats every built-in `body.nr_theme.nr_scheme_*` preset without `!important`).
2. Set `--nr-primary`, `--nr-primary-dark`, and `--nr-primary-dark-rgb` (three comma-separated decimal RGB numbers matching `--nr-primary-dark`, used for the hero/banner gradient overlay), `--nr-primary-soft`, `--nr-accent`, `--nr-accent-dark`, `--nr-accent-bright`, `--nr-nav-active-bg`, `--nr-nav-active-text`, `--nr-page-bg`, `--nr-surface`, `--nr-text`, `--nr-muted`, `--nr-border`, and set `--nr-ornament: none; --nr-ornament-strip: none;`. If `--nr-primary-dark` is a bright hue (such as vibrant orange), also set `--nr-ink` to a darker shade so headings on light backgrounds keep strong contrast.
3. Optionally style `body.nr_theme .nr_nav .dropdown-menu` if you prefer a tinted non-white navigation dropdown background, and include the `.nr_hero.is-preset` luminosity blend rule if the journal has not uploaded a custom *Homepage Image*.
4. Upload the `.css` file in **Settings > Website > Appearance > Advanced > Journal style sheet** and click **Save**.

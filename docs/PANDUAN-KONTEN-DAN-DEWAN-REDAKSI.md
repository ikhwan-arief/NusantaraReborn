# Panduan Penulisan Halaman Kebijakan (Custom Page) dan Dewan Redaksi — NusantaraReborn

> **Kelompok Panduan Pengguna NusantaraReborn (OJS 3.3 · 3.4 · 3.5):**
> **[Indeks Panduan](README.md)** · **[1. Panduan Pengaturan Theme](PANDUAN-PENGATURAN.md)** · **[2. Panduan Halaman Kebijakan & Dewan Redaksi](PANDUAN-KONTEN-DAN-DEWAN-REDAKSI.md)** · **[3. Panduan Warna Kustom (Custom Stylesheet)](PANDUAN-WARNA-KUSTOM.md)** · **[Contoh CSS Siap Unggah](nusantara-warna-kustom.css)**

Berlaku untuk **semua versi NusantaraReborn**:
- **OJS 3.3** (seri `1.x`)
- **OJS 3.4** (seri `3.x`)
- **OJS 3.5** (seri `2.x`)

Developed by Ikhwan Arief (ikhwan[at]unand.ac.id). Copyright (c) 2026 Ikhwan Arief. Dokumentasi: CC BY-NC 4.0.

---

## Ringkasan Cepat

Theme **NusantaraReborn** menyediakan tata letak khusus yang otomatis mengubah HTML bersih menjadi tampilan jurnal akademik modern **tanpa perlu menulis CSS atau atribut `class` manual**:

1. **Halaman Konten & Kebijakan Jurnal (*Custom Page*) — Sama di OJS 3.3, 3.4, dan 3.5:**
   - Dibuat melalui **Settings > Website > Setup > Navigation > Navigation Menu Items > Add Item (`Custom Page`)**.
   - Bila isi halaman memiliki **minimal dua `<h2>` (*Heading 2*)**, NusantaraReborn otomatis membentuk:
     - **Panel kiri *sticky* (`On this page` / `Di halaman ini`)** yang menyorot bagian yang sedang dibaca saat layar digulir (*scroll-spy*), dilengkapi kotak **Related Information** (*Author Guidelines*, *Submit Manuscript*, *Journal Contact*).
     - **Bagian bernomor otomatis (`1.`, `2.`, `3.`, …)** dengan **kotak ikon tematik** di sebelah kiri setiap `<h2>`.
     - **Kotak sorotan (*Callout Box*)** otomatis dari elemen `<blockquote>` (ikon uang untuk biaya/APC, ikon amplop untuk kontak/email, dan ikon informasi untuk catatan kebijakan).
     - **Daftar dua kolom otomatis** untuk daftar berpoin (`<ul>`) yang memiliki **6 butir atau lebih**.
     - **Tautan aksi berpanah (`→`)** untuk paragraf yang hanya berisi satu tautan (`<p><a href="...">...</a></p>`).
2. **Halaman Dewan Redaksi (*Editorial Team / Editorial Masthead*):**
   - **OJS 3.3 & OJS 3.4** menggunakan halaman teks HTML di **Settings > Journal > Masthead > Editorial Team**. NusantaraReborn otomatis mengubah `<h2>` + `<ul><li>...</li></ul>` menjadi **kartu profil bergambar/inisial** (untuk *Editor-in-Chief* & *Managing Editor*) dan **tabel redaksi berbendera negara** lengkap dengan lencana tautan profil (Scopus, ORCID, Google Scholar, CV).
   - **OJS 3.5** membangun **Editorial Masthead** langsung dari **data pengguna & peran OJS** (*Users & Roles*), bukan dari kolom HTML bebas. NusantaraReborn otomatis menata daftar tersebut menjadi kartu-kartu rapi dengan **lencana Scopus / Google Scholar** (dari kolom *Homepage URL* profil pengguna), **ikon ORCID terverifikasi** berdampingan, **urutan afiliasi lengkap**, **bendera negara** (dari kolom *Country* profil pengguna), serta opsi menampilkan/menyembunyikan *Editorial History*.

---

## Bagian 1 — Panduan Penulisan Halaman Konten & Kebijakan Jurnal (*Custom Page*)

*(Berlaku identik untuk **OJS 3.3, OJS 3.4, dan OJS 3.5**)*

### 1.1. Cara Membuat Halaman & Menyusun Menu Navigasi

1. Buka **Settings > Website > Setup > Navigation** (*Pengaturan > Situs Web > Pengaturan > Navigasi*).
2. Pada panel **Navigation Menu Items**, klik **Add Item**:
   - **Navigation Menu Type:** pilih **`Custom Page`**.
   - **Path:** gunakan huruf kecil dengan tanda hubung, tanpa spasi (contoh: `publication-ethics`, `peer-review-processes`, `author-fees`, `open-access-policy`).
   - **Title:** tulis judul halaman (misalnya `Peer Review Processes` atau `Proses Telaah Sejawat`). Jangan menulis ulang `<h1>` di dalam kotak *Content*, karena OJS dan theme sudah mencetak *Title* sebagai `<h1>` utama halaman.
   - **Content:** klik tombol **Source Code (`<>`)** pada editor TinyMCE OJS untuk menempelkan HTML terstruktur yang bersih (lihat templat siap pakai di Bagian 1.5). Jika jurnal multibahasa, isi tab setiap bahasa.
3. Setelah semua halaman dibuat, buka **Navigation Menus > Primary Navigation Menu**, tarik item-item tersebut ke dalam menu utama atau jadikan **submenu** di bawah menu induk seperti **Publication Ethics** dan **Policies**, lalu klik **Save**.
   - *Tip:* Bila halaman tersebut diletakkan sebagai submenu di *Primary Navigation Menu*, NusantaraReborn otomatis menyisipkan nama menu induk ke dalam jejak *breadcrumb* (`Home › Publication Ethics › Peer Review Processes`).

---

### 1.2. Aturan Elemen HTML yang Dikenali Otomatis oleh NusantaraReborn

Gunakan hanya HTML semantik standar di dalam kotak **Content**:

| Elemen HTML yang Anda Tulis | Hasil Tampilan Otomatis di NusantaraReborn |
|---|---|
| Paragraf pembuka `<p>...</p>` **sebelum** `<h2>` pertama | Ditampilkan sebagai **blok pengantar (*lead intro*)** dengan garis pembatas halus di bawah judul halaman `<h1>`. |
| `<p><a href="...">Back to Publication Ethics</a></p>` | Paragraf yang hanya berisi **satu tautan saja** otomatis diberi gaya tautan tebal dengan ikon panah kanan (`→`). Sangat cocok untuk tautan kembali ke halaman induk atau tautan rujukan antar-kebijakan. |
| Minimal **2 buah `<h2>Judul Bagian</h2>`** (level teratas, tidak dibungkus `<div>`) | Mengaktifkan mode halaman terstruktur: memunculkan navigasi kiri **`On this page` (`Di halaman ini`)**, memberi nomor urut `1. `, `2. `, `3. ` pada tiap `<h2>`, dan memasang kotak ikon di sebelah kiri bagian. |
| `<h2 id="peer-review">Peer Review Policy</h2>` | Atribut `id` opsional (huruf kecil + tanda hubung). Jika Anda menulis `id`, tautan jangkar internal (misalnya `<a href="#peer-review">`) dan daftar `On this page` akan memakai `id` tersebut. Jika tidak ditulis, theme membuatnya otomatis dari teks judul. |
| `<h3>Subjudul</h3>` di dalam bagian `<h2>` | Ditampilkan sebagai subjudul terstruktur di dalam bagian `<h2>` tersebut (tidak masuk ke daftar `On this page` agar navigasi tetap ringkas). |
| Daftar berpoin `<ul><li>...</li></ul>` (**1–5 butir**) | Daftar satu kolom dengan penanda titik (*bullet*) berwarna aksen preset theme. |
| Daftar berpoin `<ul><li>...</li></ul>` (**6 butir atau lebih**) | Otomatis dibagi menjadi **2 kolom berdampingan** di layar desktop (dan kembali 1 kolom di layar ponsel). Sangat cocok untuk daftar topik *Focus and Scope* atau daftar peran kontributor *CRediT*. |
| Daftar bernomor `<ol><li>...</li></ol>` | Cocok untuk prosedur penyelesaian masalah langkah demi langkah (misalnya alur banding, alur investigasi pelanggaran etika, atau tahapan *peer review*). |
| `<blockquote><p>...</p></blockquote>` **berisi mata uang + angka** (`IDR`, `Rp`, `USD`, `US$`, `€`, `£` diikuti angka, mis. `USD 0` atau `Rp 500.000`) | Otomatis menjadi **Kotak Sorotan Biaya (*Money Callout*)** dengan bingkai khusus dan ikon mata uang. |
| `<blockquote><p>...</p></blockquote>` **berisi `@`, `email`, `phone`, atau `telepon`** | Otomatis menjadi **Kotak Sorotan Kontak (*Contact Callout*)** dengan ikon amplop surat. |
| `<blockquote><p>...</p></blockquote>` **lainnya** | Otomatis menjadi **Kotak Catatan Penting (*Info Callout*)** dengan ikon informasi (`i`). |
| `<table><thead>...</thead><tbody>...</tbody></table>` | Tabel perbandingan atau jadwal tenggat waktu (*timeline* penyelesaian keluhan, jenis lisensi, jadwal terbit). |

> **Catatan Keamanan (`HTMLPurifier`):** NusantaraReborn menyaring seluruh konten Custom Page dengan HTMLPurifier bawaan OJS. Tag `<script>`, `<iframe>`, `<form>`, atribut `style="..."`, dan atribut event (`onclick`, dll.) selalu dibuang demi keamanan. Jangan menggunakan inline CSS (`style="..."`); biarkan stylesheet theme yang mengatur warna dan tipografi agar selalu selaras dengan preset warna maupun *custom stylesheet* jurnal.

---

### 1.3. Kata Kunci Judul `<h2>` untuk Memicu Ikon Otomatis

NusantaraReborn membaca teks di dalam setiap `<h2>` (tidak peka huruf besar/kecil, mendukung bahasa Inggris & Indonesia) dan memilih ikon FontAwesome yang sesuai secara otomatis:

| Kata Kunci di Dalam Judul `<h2>` | Ikon yang Muncul | Contoh Judul `<h2>` yang Disarankan |
|---|---|---|
| `focus`, `scope`, `aim` | Target (`fa-bullseye`) | `Aims and Scope` / `Focus and Scope` |
| `peer review`, `peer-review`, `review process`, `reviewer` | Kelompok Penelaah (`fa-users`) | `Peer Review Process` / `Reviewer Guidelines` |
| `ethic`, `malpractice`, `cope`, `misconduct` | Perisai Etika (`fa-shield`) | `Publication Ethics` / `Handling Allegations of Misconduct` |
| `open access` | Gembok Terbuka (`fa-unlock-alt`) | `Open Access Statement` / `Open Access Rights` |
| `charge`, `apc`, `fee`, `payment`, `biaya` | Koin/Basis Data (`fa-database`) | `Article Processing Charges (APC)` / `Fee Schedule` / `Biaya Publikasi` |
| `copyright`, `licen`, `hak cipta` | Hak Cipta (`fa-copyright`) | `Copyright and Licensing` / `Hak Cipta dan Lisensi` |
| `archiv`, `preserv`, `pengarsipan` | Kotak Arsip (`fa-archive`) | `Digital Archiving and Preservation` / `kebijakan Pengarsipan` |
| `plagiar`, `similarity`, `plagiasi` | Kaca Pembesar (`fa-search`) | `Plagiarism and Similarity Screening` / `Pemeriksaan Plagiasi` |
| `contact`, `kontak` | Amplop (`fa-envelope-o`) | `Contact and Escalation` / `Kontak Redaksi` |
| `author`, `guideline`, `penulis` | Dokumen (`fa-file-text-o`) | `Authorship Criteria` / `Author Responsibilities` / `Panduan Penulis` |
| `privacy`, `privasi` | Kunci (`fa-lock`) | `Privacy and Confidentiality` / `Privasi Data` |
| *(Judul `<h2>` lainnya)* | Dokumen (`fa-file-text-o`) | `Overview`, `Appeals Procedure`, `Corrections and Retractions`, dll. |

---

### 1.4. Arsitektur Halaman Kebijakan Sesuai Standar *Principles of Transparency & Best Practice in Scholarly Publishing* (COPE / DOAJ / OASPA / WAME v5)

Agar kebijakan jurnal lengkap, transparan, mudah diaudit pengindeks (DOAJ, Scopus, Web of Science, SINTA), dan mudah dipahami pembaca/penulis, gunakan **pola penulisan 4 lapis** pada setiap halaman kebijakan:
1. **Prinsip & Definisi Jelas** — Apa aturan jurnal dan istilah yang dipakai (misalnya *double-anonymised peer review*, *generative AI vs assistive tools*, *version of record*).
2. **Kewajiban Setiap Pihak** — Apa yang wajib dilakukan penulis, penelaah (*reviewer*), editor, dan penerbit.
3. **Prosedur Penyelesaian Masalah Langkah demi Langkah (`<ol>`)** — Kepada siapa laporan/permohonan dikirim, bukti apa yang disertakan, berapa lama batas waktu tanggapan, bagaimana pemeriksaan dilakukan secara adil (termasuk jika melibatkan konflik kepentingan editor sendiri), dan apa hasil akhirnya.
4. **Kotak Kontak / Biaya (`<blockquote>`)** — Ringkasan satu kotak di akhir bagian agar pembaca langsung tahu alamat email resmi atau rincian biaya.

#### Rekomendasi Peta Menu & Halaman Kebijakan

Susun di **Primary Navigation Menu** menjadi dua menu tarik-turun (*dropdown*) yang rapi:

1. **Menu Induk: `Publication Ethics`** *(tipe: Custom Page `publication-ethics` sebagai halaman ringkasan induk, atau Remote URL `#`)*
   - `Publication Ethics` (`publication-ethics`) — Komitmen umum, ringkasan tanggung jawab penulis/editor/penelaah/penerbit, dan tautan ke seluruh sub-halaman etika.
   - `Peer Review Processes` (`peer-review-processes`) — Penilaian awal editor, model *peer review* (sesuai terminologi ANSI/NISO Z39.106-2023), jumlah penelaah independen, aturan kerahasiaan penelaah, dan cara pengambilan keputusan akhir.
   - `Authorship and Contributorship` (`authorship-contributorship`) — Kriteria kepengarangan (mis. ICMJE), taksonomi kontributor (CRediT), prosedur perubahan urutan/nama penulis sebelum terbit (wajib persetujuan tertulis seluruh penulis), larangan *gift/ghost authorship*, dan penyelesaian sengketa kepengarangan.
   - `Conflicts of Interest` (`conflicts-of-interest`) — Kewajiban deklarasi konflik kepentingan finansial maupun non-finansial bagi penulis, penelaah, dan editor (termasuk penanganan naskah yang ditulis oleh anggota dewan redaksi sendiri melalui jalur editor independen).
   - `Ethical Oversight` (`ethical-oversight`) — Persetujuan komite etik penelitian manusia/hewan (nomor persetujuan etik), *informed consent* tertulis (termasuk untuk laporan kasus/foto pasien), deklarasi Helsinki, dan perlindungan kelompok rentan.
   - `Data and Reproducibility` (`data-reproducibility`) — Pernyataan ketersediaan data (*Data Availability Statement*), repositori data terbuka, pendaftaran uji klinis/protokol, dan kewajiban berbagi bahan untuk verifikasi.
   - `Use of AI and Automated Tools` (`ai-automated-tools`) — Larangan mencantumkan AI sebagai penulis, pembedaan alat bantu bahasa vs AI generatif, kewajiban deklarasi penggunaan AI pada naskah, serta larangan bagi editor dan penelaah mengunggah naskah rahasia ke layanan AI publik.
   - `Allegations of Misconduct` (`allegations-of-misconduct`) — Definisi fabrikasi, falsifikasi, plagiarisme, duplikasi/salami slicing, manipulasi sitasi/gambar, serta **prosedur investigasi berjenjang** mengacu alur COPE (termasuk hak jawab pihak terlapor dan koordinasi dengan institusi).
   - `Complaints and Appeals` (`complaints-appeals`) — Pembedaan keluhan layanan (*complaint*) vs banding keputusan editorial (*appeal*), cara mengajukan banding bermaterikan sanggahan ilmiah poin demi poin, peninjauan oleh editor kedua yang independen, dan jalur eskalasi ke penerbit bila keluhan menyangkut Pemimpin Redaksi.
   - `Post-Publication Discussions and Corrections` (`post-publication-actions`) — Surat kepada redaksi/diskusi pasca-terbit, prinsip *version of record* (tidak pernah mengubah/menghapus diam-diam), kriteria serta prosedur *Correction (Erratum/Corrigendum)*, *Expression of Concern*, dan *Retraction* yang ditautkan dua arah dengan artikel asli.

2. **Menu Induk: `Policies`** *(tipe: Remote URL `#`)*
   - `Focus and Scope` (`focus-and-scope`) — Tujuan jurnal, cakupan topik keilmuan, jenis artikel yang diterima, dan target pembaca.
   - `Open Access Policy` (`open-access-policy`) — Pernyataan akses terbuka penuh tanpa embargo dan tanpa registrasi pembaca, selaras dengan Budapest Open Access Initiative (BOAI).
   - `Copyright and Licensing` (`copyright-licensing`) — Siapa pemegang hak cipta (penulis tetap memegang hak cipta / *authors retain copyright*), lisensi Creative Commons yang dipakai (mis. `CC BY 4.0`), dan izin penggunaan ulang pihak ketiga.
   - `Author Fees and Waivers` (`author-fees`) — Pernyataan tunggal yang transparan mengenai seluruh biaya (*Submission Fee*, *Article Processing Charge / APC*, dan biaya lain), pemisahan mutlak antara pembayaran dan keputusan editorial, serta kebijakan pembebasan biaya (*waiver policy*) beserta cara mengajukannya.
   - `Self-Archiving and Repository Policy` (`repository-policy`) — Hak penulis menyimpan versi *preprint*, *accepted manuscript (AAM)*, dan *published version of record (VoR)* di repositori institusi atau repositori subjek tanpa embargo, dengan menyertakan sitasi dan tautan DOI resmi.
   - `Digital Preservation and Archiving` (`digital-archiving-preservation`) — Sistem pelestarian jangka panjang yang benar-benar aktif pada jurnal (mis. PKP Preservation Network / LOCKSS / CLOCKSS / repositori nasional) dan akses keberlanjutan konten jika jurnal berhenti terbit.
   - `Journal Management` (`journal-management`) — Kepemilikan dan badan hukum penerbit, struktur peran redaksi, kemandirian editorial (*editorial independence*), sumber pendapatan/model bisnis, dan penanda permanen (ISSN, DOI, ORCID, ROR).

---

### 1.5. Templat HTML Siap Salin-Tempel untuk *Custom Page*

Salin templat di bawah ini ke mode **Source Code (`<>`)** pada *Custom Page* OJS, lalu sesuaikan teks bertanda `[...]` dengan kebijakan resmi jurnal Anda.

> **Penting tentang daftar "On this page":** Anda **tidak perlu** membuat daftar `On this page` secara manual di dalam HTML karena NusantaraReborn otomatis membangun panel *sticky* **`On this page` / `Di halaman ini`** di kolom kiri dari seluruh tag `<h2>` Anda! Namun, bila Anda juga ingin menaruh tautan jangkar cepat di dalam paragraf pengantar, gunakan `id` pada `<h2>` seperti contoh di bawah.

#### Contoh A: Templat Halaman Kebijakan Lengkap dengan Prosedur Penyelesaian Masalah (mis. *Complaints and Appeals* / *Keluhan dan Banding*)

```html
<p>This page explains how <strong>[Journal Name]</strong> handles complaints about journal operations and appeals against editorial decisions. Clear, fair procedures protect authors, reviewers, readers, and the integrity of the scholarly record. This policy is informed by the <a href="https://doi.org/10.24318/cope.2019.1.12">Principles of Transparency and Best Practice in Scholarly Publishing</a> (COPE, DOAJ, OASPA, WAME, Version 5.0).</p>

<p><a href="[URL-to-Publication-Ethics-Page]">Back to Publication Ethics</a></p>

<h2 id="scope-definitions">Scope and Definitions</h2>
<p>To ensure every concern reaches the right workflow, the journal distinguishes three categories:</p>
<ul>
  <li><strong>Service or Process Complaint:</strong> dissatisfaction with administrative conduct, unexplained delays, communication failure, confidentiality breaches, or departure from published journal policies.</li>
  <li><strong>Editorial Appeal:</strong> a formal request by the authors of a rejected manuscript asking the editors to reconsider an editorial decision based on substantive scientific grounds or procedural error.</li>
  <li><strong>Misconduct Allegation:</strong> suspected fabrication, falsification, plagiarism, duplicate publication, undisclosed conflict of interest, or unethical research, which is investigated under our <a href="[URL-to-Misconduct-Page]">Allegations of Misconduct</a> policy.</li>
</ul>

<h2 id="appeals-process">Appeals Against Editorial Decisions</h2>
<p>Authors have the right to appeal a rejection if they have concrete evidence that a reviewer or editor misunderstood a critical technical aspect of the manuscript, or if documented bias compromised the review. Simple disagreement with editorial judgement is not grounds for appeal.</p>

<h3>Step-by-step resolution procedure</h3>
<ol>
  <li><strong>Submit a formal appeal letter within 30 days</strong> of the decision email. Do not submit a revised manuscript as a new submission while an appeal is pending.</li>
  <li><strong>Provide a point-by-point scientific rebuttal</strong> addressing every editor and reviewer comment objectively, citing evidence from the manuscript or published literature.</li>
  <li><strong>Acknowledgement within 5 working days:</strong> the Editorial Office logs the appeal and confirms receipt.</li>
  <li><strong>Independent reassessment:</strong> the Editor-in-Chief assigns an senior editor who was not involved in the original decision (and has no conflict of interest) to review the manuscript, original peer-review reports, and the authors' rebuttal, consulting an additional independent reviewer where needed.</li>
  <li><strong>Final decision within 21–30 working days:</strong> the journal communicates a written decision either upholding the rejection or inviting a revised submission for further peer review. Only one appeal is permitted per manuscript, and the appeal decision is final.</li>
</ol>

<h2 id="complaints-escalation">Complaints About Ethics, Staff, or Editorial Leadership</h2>
<p>Anyone affected by the journal's work—authors, reviewers, readers, or institutions—may submit a process complaint with supporting dates, manuscript ID (if applicable), and correspondence.</p>
<ol>
  <li><strong>Initial review:</strong> complaints regarding editorial workflow or communication are investigated by the Editor-in-Chief (or Managing Editor for administrative matters), with a substantive written response issued within <strong>15 working days</strong>.</li>
  <li><strong>Conflict-of-interest safeguard &amp; escalation:</strong> if a complaint concerns the Editor-in-Chief personally, the complainant should mark the message <em>For Independent Publisher/Board Review</em>. The Editor-in-Chief is recused, and an independent representative of the publishing organization reviews the records and responds directly.</li>
  <li><strong>External guidance:</strong> where an unresolved ethical dispute requires external procedural reference, the editors follow the applicable flowcharts of the <a href="https://publicationethics.org/guidance">Committee on Publication Ethics (COPE)</a>.</li>
</ol>

<h2 id="contact-submissions">Contact for Complaints and Appeals</h2>
<p>Send all complaints and appeal letters in writing with the subject line <code>[APPEAL - Manuscript ID]</code> or <code>[COMPLAINT]</code> so they can be tracked promptly.</p>
<blockquote>
  <p><strong>Editorial Office — [Journal Name]</strong><br>Email: <a href="mailto:editor@example.org">editor@example.org</a> | Independent Publisher Escalation: <a href="mailto:publisher@example.org">publisher@example.org</a></p>
</blockquote>
```

#### Contoh B: Templat Halaman Biaya & Pembebasan Biaya (*Author Fees and Waivers*) — Memicu Ikon Biaya & *Money Callout* Otomatis

```html
<p>Authors are entitled to full cost transparency before submitting their work. This page is the single, complete statement of all fees charged by <strong>[Journal Name]</strong>; no unlisted fee is ever requested from authors.</p>

<h2 id="fee-schedule">Article Processing Charges and Fee Schedule</h2>
<p>To support open-access publishing, production, DOI registration, and long-term digital preservation, the journal applies the following fee structure:</p>
<ul>
  <li><strong>Submission Fee:</strong> 0 (no charge to submit or undergo editorial and peer review).</li>
  <li><strong>Article Processing Charge (APC):</strong> [e.g., USD 0 — Free of charge / or USD 50 / IDR 750,000], payable only after formal editorial acceptance.</li>
  <li><strong>Page, Colour, or Supplementary File Charges:</strong> None.</li>
  <li><strong>Fast-Track Review Fee:</strong> None. The journal does not offer paid expedited peer review.</li>
</ul>
<blockquote>
  <p><strong>Total cost to authors upon acceptance:</strong> USD 0 (No submission fee, no APC, and no hidden publication charges). <em>[Ubah sesuai nominal jurnal Anda; keberadaan kode mata uang seperti USD/IDR/Rp otomatis memberi tampilan kotak biaya.]</em></p>
</blockquote>

<h2 id="editorial-independence">Separation of Payment and Editorial Decisions</h2>
<p>Editorial assessment and peer review are conducted strictly on scholarly merit, originality, methodological rigour, and relevance to the journal's scope. Editors and peer reviewers have no access to payment or waiver status during review, and ability to pay never influences editorial decisions.</p>

<h2 id="waiver-policy">Fee Waiver and Discount Policy</h2>
<p>Financial constraints should not prevent worthy research from being published. Full or partial APC waivers are available for unfunded research from low-income and lower-middle-income countries or authors experiencing documented financial hardship.</p>
<ol>
  <li>Send a brief waiver request at the time of manuscript submission (not after acceptance) stating the manuscript title, all authors' affiliations, and the reason for the request (including funding status).</li>
  <li>The Managing Office assesses waiver requests confidentially and communicates the decision within <strong>7 working days</strong>, separate from the peer-review workflow.</li>
</ol>
<blockquote>
  <p>Submit waiver enquiries at submission time to <a href="mailto:editor@example.org">editor@example.org</a>.</p>
</blockquote>
```

#### Contoh C: Templat *Focus and Scope* — Memicu Ikon Target & Daftar 2 Kolom Otomatis (`≥ 6` butir `<li>`)

```html
<p><strong>[Journal Name]</strong> is a peer-reviewed, open-access scholarly journal published by <strong>[Publisher Name]</strong>, dedicated to advancing rigorous empirical, theoretical, and applied research in [broad discipline].</p>

<h2 id="aims-scope">Aims and Scope</h2>
<p>The journal welcomes original contributions addressing regional and global challenges across the following core areas (lists with six or more items automatically display in two balanced columns on desktop):</p>
<ul>
  <li>[Topic Area 1 — e.g., Clinical Practice and Care Models]</li>
  <li>[Topic Area 2 — e.g., Maternal, Neonatal, and Child Health]</li>
  <li>[Topic Area 3 — e.g., Public Health Policy and Health Systems]</li>
  <li>[Topic Area 4 — e.g., Community Education and Health Promotion]</li>
  <li>[Topic Area 5 — e.g., Digital Health and Evidence-Based Innovation]</li>
  <li>[Topic Area 6 — e.g., Professional Ethics, Governance, and Workforce]</li>
</ul>

<h2 id="article-types">Article Types Accepted</h2>
<ul>
  <li><strong>Original Research Articles:</strong> full-length empirical studies reporting primary quantitative, qualitative, or mixed-methods research.</li>
  <li><strong>Systematic and Scoping Reviews:</strong> synthesis articles following recognized reporting standards (e.g., PRISMA).</li>
  <li><strong>Case Reports:</strong> well-documented novel clinical or field cases accompanied by written informed consent.</li>
</ul>
```

---

## Bagian 2 — Panduan Penulisan Halaman Dewan Redaksi (*Editorial Board / Editorial Team*)

Karena arsitektur OJS berubah pada versi 3.5, ikuti sub-bagian yang sesuai dengan versi OJS Anda:
- **Bagian 2.1** untuk **OJS 3.3** (seri `1.x`) dan **OJS 3.4** (seri `3.x`)
- **Bagian 2.2** untuk **OJS 3.5** (seri `2.x`)

---

### 2.1. Untuk OJS 3.3 dan OJS 3.4 (`Settings > Journal > Masthead > Editorial Team`)

Di OJS 3.3 dan OJS 3.4, halaman `/about/editorialTeam` diisi menggunakan editor teks kaya (TinyMCE) pada **Settings > Journal > Masthead > Editorial Team**. Skrip `enhanceEditorialTeam()` pada NusantaraReborn otomatis membaca HTML bersih Anda dan mengubahnya menjadi **kartu profil** dan **tabel redaksi berbendera negara** (tanpa JavaScript, daftar asli tetap tampil utuh dan rapi).

#### A. Standar Urutan Penulisan Afiliasi & Profil Anggota
Agar data editor informatif dan memenuhi kriteria transparansi pengindeks (DOAJ, Scopus, COPE), tuliskan informasi setiap anggota secara konsisten:
1. **Nama lengkap beserta gelar akademik** (dibungkus `<strong>...</strong>`).
2. **Jabatan spesifik** (opsional, misalnya `Editor-in-Chief`, `Managing Editor`, `Section Editor`).
3. **Afiliasi institusi berurutan** *(tuliskan hanya bagian yang datanya tersedia)*:
   `Departemen/Jurusan, Fakultas, Universitas/Institusi, Kota, Provinsi`
4. **Nama Negara di bagian paling akhir** (dipisahkan dengan `<br>` atau tanda pisah ` – `). NusantaraReborn mencocokkan baris terakhir ini dengan daftar negara ISO (bahasa Inggris maupun bahasa lokal, termasuk alias umum seperti `Indonesia`, `Malaysia`, `Tanzania`, `United Kingdom`, `UK`, `United States`, `USA`, `Australia`, `Japan`, `Netherlands`, `South Korea`, `Taiwan`, `Turkey`, `Vietnam`) dan **otomatis menampilkan bendera negara beserta namanya**.
5. **Tautan profil akademik eksternal** (`Scopus`, `ORCID`, `Google Scholar`, `CV`): setiap tautan `<a href="...">Label</a>` di luar tag nama otomatis dijadikan **tautan lencana profil** yang terbuka aman di tab baru (`target="_blank" rel="noopener noreferrer"`).

#### B. Bagaimana NusantaraReborn Memilih Kartu vs Tabel Secara Otomatis

- **Tampilan Kartu Profil (`2 kolom`, atau `1 kolom lebar` bila hanya 1 orang):**
  Aktif otomatis jika judul `<h2>` mengandung kata **`Chief`**, **`Managing`**, **`Pemimpin`**, atau **`Pelaksana`** — **ATAU** jika salah satu `<li>` di dalam daftar tersebut memiliki gambar foto (`<img src="...">`). Jika tidak ada `<img>`, theme otomatis menampilkan kotak avatar **inisial huruf nama** (mengabaikan gelar `Prof.`, `Dr.`, `Ir.`, `Eng.`).
- **Tampilan Tabel Redaksi Berbendera:**
  Aktif otomatis untuk kelompok `<h2>` lainnya (misalnya `Editorial Board`, `International Advisory Board`, `Section Editors`, `Dewan Penyunting`, `Mitra Bestari`) yang tidak memakai foto.
  - Jika setiap `<li>` memiliki **2 bagian** (Nama + Afiliasi + Negara), tabel otomatis memakai **3 kolom** (*Nama & Tautan Profil* | *Afiliasi* | *Bendera & Negara*).
  - Jika `<li>` memiliki **3 bagian** (Nama + Jabatan/Bidang + Afiliasi + Negara), tabel otomatis memakai **4 kolom** (*Nama & Tautan Profil* | *Jabatan/Bidang* | *Afiliasi* | *Bendera & Negara*).

#### C. Templat HTML Siap Salin-Tempel Dewan Redaksi (OJS 3.3 & OJS 3.4)

Buka **Settings > Journal > Masthead > Editorial Team**, klik **Source Code (`<>`)**, lalu gunakan pola berikut:

```html
<p>Our editorial board comprises active scholars and practitioners from diverse institutions and countries committed to rigorous, ethical peer review.</p>

<h2>Editor-in-Chief</h2>
<ul>
  <li>
    <img src="https://example.org/public/site/images/admin/eic-photo.jpg" alt="Prof. Jane Doe, Ph.D.">
    <strong>Prof. Jane Doe, MPH., Ph.D.</strong><br>
    Editor-in-Chief<br>
    Department of Midwifery, Faculty of Health Sciences, Example University, Yogyakarta, Special Region of Yogyakarta<br>
    Indonesia<br>
    <a href="https://www.scopus.com/authid/detail.uri?authorId=57200000000">Scopus</a>
    <a href="https://orcid.org/0000-0002-1825-0097">ORCID</a>
    <a href="https://scholar.google.com/citations?user=XXXXXXXX">Google Scholar</a>
  </li>
</ul>

<h2>Managing Editors</h2>
<ul>
  <li>
    <strong>Dr. Ahmad Pratama, M.Kes.</strong><br>
    Managing Editor<br>
    Department of Public Health, Faculty of Medicine, Universitas Contoh, Padang, West Sumatra<br>
    Indonesia<br>
    <a href="https://www.scopus.com/authid/detail.uri?authorId=57190000000">Scopus</a>
    <a href="https://orcid.org/0000-0001-5109-3700">ORCID</a>
  </li>
  <li>
    <strong>Dr. Siti Rahmah, M.Keb.</strong><br>
    Assistant Managing Editor<br>
    School of Nursing and Midwifery, Institut Kesehatan Nusantara, Bandung, West Java<br>
    Indonesia<br>
    <a href="https://orcid.org/0000-0003-1234-5678">ORCID</a>
  </li>
</ul>

<h2>Editorial Board</h2>
<ul>
  <li>
    <strong>Prof. Sarah Jenkins, RM, Ph.D.</strong> – Maternal and Neonatal Care – School of Healthcare, University of Leeds, Leeds, England – United Kingdom
    <a href="https://www.scopus.com/authid/detail.uri?authorId=56000000000">Scopus</a>
    <a href="https://orcid.org/0000-0002-9876-5432">ORCID</a>
  </li>
  <li>
    <strong>Assoc. Prof. Hiroshi Tanaka, Ph.D.</strong> – Reproductive Epidemiology – Graduate School of Medicine, Kyoto University, Kyoto – Japan
    <a href="https://www.scopus.com/authid/detail.uri?authorId=55000000000">Scopus</a>
  </li>
  <li>
    <strong>Dr. Amina Mwakasege, MPH., Ph.D.</strong> – Community Midwifery – School of Nursing and Public Health, University of Dodoma, Dodoma – Tanzania
    <a href="https://orcid.org/0000-0001-2345-6789">ORCID</a>
    <a href="https://scholar.google.com/citations?user=YYYYYYYY">Google Scholar</a>
  </li>
</ul>
```

> **Tips Penting OJS 3.3 & 3.4:**
> - Paragraf `<p>...</p>` paling atas (sebelum `<h2>` pertama) otomatis dipisahkan menjadi teks pengantar (*lead paragraph*).
> - Pada tampilan tabel (`Editorial Board`), Anda bebas memisahkan bagian dengan `<br>` **atau** spasi-tanda-pisah-spasi (` – ` / ` - `). Pastikan **nama negara berada di urutan teks terakhir** sebelum tautan `<a>`.
> - Bila Anda juga mengisi **Bidang Ilmu (*Subject Area*)** di pengaturan theme NusantaraReborn dan melengkapi ISSN, Penerbit, serta Kontak Jurnal di OJS, kolom kanan halaman Dewan Redaksi otomatis menampilkan kotak **Informasi Jurnal** dan **Kantor Redaksi (*Editorial Office*)**.

---

### 2.2. Untuk OJS 3.5 (`Users & Roles` → Halaman Native *Editorial Masthead*)

Mulai **OJS 3.5**, PKP mengganti halaman HTML bebas `editorialTeam` dengan fitur native **Editorial Masthead** (`/about/editorialMasthead`) yang dibangun otomatis dari akun dan peran pengguna. NusantaraReborn memperkaya halaman native ini sehingga mampu menampilkan **lencana ganda (Scopus/Google Scholar + ORCID)**, **afiliasi berurutan**, dan **bendera negara otomatis** tanpa hardcode.

#### A. Mengatur Kelompok Jabatan yang Tampil di Masthead
1. Buka **Users & Roles > Roles** (*Pengguna & Peran > Peran*).
2. Buat atau sunting peran editorial sesuai struktur dewan redaksi jurnal Anda (misalnya `Editor-in-Chief`, `Managing Editor`, `Editorial Board`), lalu centang opsi **"Appear on the masthead"** (*Tampilkan di masthead*).
3. Atur urutan kelompok jabatan di **Settings > Journal > Masthead**.

#### B. Mengisi Profil Setiap Anggota Redaksi agar Tampil Lengkap & Berbendera
Buka **Users & Roles > Users**, sunting profil masing-masing anggota dewan redaksi, dan isi kolom-kolom berikut:

| Kolom Profil Pengguna OJS 3.5 | Fungsi di Halaman `editorialMasthead` NusantaraReborn | Cara Pengisian yang Tepat |
|---|---|---|
| **Given Name / Family Name** (atau *Public Name*) | Nama lengkap anggota beserta gelar | Contoh: `Prof. Rina Kartika, MPH., Ph.D.` |
| **Affiliation** | Baris afiliasi institusi di bawah nama | Tuliskan berurutan dari unit terkecil hingga kota/provinsi (**tanpa perlu menulis ulang nama negara bila bendera sudah aktif**, atau boleh disertakan):<br>`Department of Midwifery, Faculty of Health Sciences, Example University, Yogyakarta, Special Region of Yogyakarta` |
| **Country** | **Bendera negara otomatis** di sebelah kanan afiliasi | Pilih negara asal anggota dari dropdown resmi OJS (mis. `Indonesia`, `United Kingdom`, `Tanzania`, `Australia`). NusantaraReborn otomatis mengubah kode ISO-2 negara tersebut menjadi bendera negara lengkap dengan *tooltip* nama negara. |
| **Homepage URL** (`URL`) | **Lencana Profil Eksternal (`Scopus` / `Scholar` / `Profile`)** di sebelah nama | - Jika diisi tautan `https://www.scopus.com/authid/detail.uri?authorId=...` → otomatis tampil lencana **`Scopus`** berwarna aksen.<br>- Jika diisi tautan `https://scholar.google.com/...` → otomatis tampil lencana **`Scholar`**.<br>- Jika diisi URL profil akademik `https://...` lainnya → otomatis tampil lencana **`Profile`**. |
| **ORCID iD** *(terverifikasi)* | **Ikon resmi ORCID** tampil **berdampingan** dengan lencana Scopus/Scholar | Bila pengguna memiliki Scopus Author ID **dan** ORCID terverifikasi, isi Scopus URL pada *Homepage URL* dan hubungkan ORCID pada kolom *ORCID iD* — **keduanya akan tampil berdampingan** di sebelah nama editor! |

#### C. Menyembunyikan Tahun Mulai (`2021 –`) atau Halaman *Editorial History* di OJS 3.5
- **Menyembunyikan angka tahun jabatan (`YYYY –`) di atas nama editor tanpa mengubah kode:**
  Angka tahun pada kartu Masthead OJS 3.5 berasal dari tanggal `date_start` penugasan peran pengguna (`user_user_groups`) saat opsi tampilan tanggal riwayat peran aktif, atau dapat dikosongkan/diatur melalui penugasan peran pengguna di OJS 3.5.
- **Menyembunyikan tautan & halaman *Editorial History* (`/about/editorialHistory`):**
  Buka **Settings > Website > Appearance > Theme (NusantaraReborn)**, cari pengaturan **Editorial History link and page (*Tautan dan halaman Riwayat Editorial*)**, lalu pilih **Hide (*Sembunyikan*)** dan klik **Save**. Tautan di bawah Masthead akan disembunyikan dan kunjungan langsung ke `/about/editorialHistory` otomatis dialihkan ke `/about/editorialMasthead`.

#### D. Menghubungkan Kartu *Editor-in-Chief* di Beranda
Untuk ketiga versi OJS (**3.3, 3.4, dan 3.5**), kartu khusus **Editor-in-Chief** pada baris 3 kolom di halaman depan diatur melalui **Settings > Website > Appearance > Theme**:
- Isi **Editor-in-Chief name**, **Role label** (opsional), **Affiliation**, **Photo URL** (`https://...`, atau URL pustaka media OJS pada domain yang sama), dan **Short biography**.
- Tombol *View Editorial Team / Lihat Dewan Redaksi* pada kartu tersebut otomatis mengarah ke `/about/editorialTeam` (pada OJS 3.3 & 3.4) atau `/about/editorialMasthead` (pada OJS 3.5).

---

## Bagian 3 — Daftar Periksa Kualitas Sebelum Publikasi

- [ ] Setiap *Custom Page* kebijakan memiliki **minimal dua `<h2>`** sehingga navigasi kiri **`On this page` / `Di halaman ini`**, penomoran bagian, dan ikon tematik aktif otomatis.
- [ ] Tidak ada tag `<h1>` atau atribut `style="..."` manual di dalam isi *Custom Page* (judul halaman cukup diisi pada kolom *Title* OJS).
- [ ] Setiap kebijakan etika utama memuat **prosedur penyelesaian masalah yang jelas** (langkah pengajuan, batas waktu tanggapan, mekanisme peninjauan independen bebas konflik kepentingan, serta alamat email kontak di dalam `<blockquote>`).
- [ ] Seluruh halaman kebijakan telah dimasukkan ke **Primary Navigation Menu** agar mudah ditemukan pembaca, penelaah, dan asesor pengindeks, serta mendapatkan *breadcrumb* induk otomatis.
- [ ] Halaman **Dewan Redaksi** mencantumkan afiliasi lengkap berurutan, negara asal (sehingga bendera negara tampil otomatis), dan tautan profil terverifikasi (Scopus / ORCID / Google Scholar).
- [ ] Kartu *Journal Information* di beranda (Frekuensi Terbit, Proses Telaah, APC, Bahasa) berisi fakta yang **persis sama** dengan yang tertulis pada halaman kebijakan *Peer Review Processes* dan *Author Fees*.

---

## English Summary

This guide applies to **NusantaraReborn across OJS 3.3 (`1.x`), OJS 3.4 (`3.x`), and OJS 3.5 (`2.x`)**:

1. **Policy & Content Pages (OJS Navigation `Custom Page` — identical in OJS 3.3, 3.4, and 3.5):**
   - Create policy pages under **Settings > Website > Setup > Navigation > Navigation Menu Items (`Custom Page`)** and place them in the **Primary Navigation Menu**.
   - Use clean semantic HTML with **at least two top-level `<h2>` headings** (do not put `<h1>` or inline `style` attributes in the body). NusantaraReborn automatically generates the sticky **`On this page`** sidebar navigation with scroll-spy, numbers each `<h2>` section, assigns thematic icons from `<h2>` keywords (`scope`, `peer review`, `ethics`, `misconduct`, `open access`, `fee`/`apc`, `copyright`/`license`, `archiving`, `plagiarism`, `author`, `privacy`, `contact`), formats `<ul>` lists with 6+ items into two desktop columns, styles standalone `<p><a href="...">...</a></p>` lines as arrow action links, and turns `<blockquote>` elements into money, contact, or info callout boxes.
   - Align policy content with the *Principles of Transparency and Best Practice in Scholarly Publishing* (COPE / DOAJ / OASPA / WAME, v5) by including clear definitions, stakeholder responsibilities, and numbered `<ol>` step-by-step dispute/problem resolution workflows with response timelines and escalation contacts.
2. **Editorial Board Page:**
   - **OJS 3.3 & 3.4 (`Settings > Journal > Masthead > Editorial Team`):** Structure each group with an `<h2>` followed by `<ul><li>...</li></ul>`. Put the member's name in `<strong>`, separate role/affiliation lines with `<br>` or ` – `, place the **Country name last** so NusantaraReborn renders the country flag automatically, and append external `<a href="...">Scopus</a>` / `ORCID` / `Google Scholar` links. Groups with `Chief`/`Managing` in the `<h2>` (or containing `<img>` photos) render as profile cards; other groups render as multi-column flagged tables.
   - **OJS 3.5 (`Users & Roles` → native `/about/editorialMasthead`):** Enable *Appear on the masthead* on editorial roles and fill each user's **Affiliation** (department, faculty, university, city, province), **Country** (renders the country flag automatically), **Homepage URL** (renders a `Scopus`, `Scholar`, or `Profile` badge automatically), and verified **ORCID iD** (displayed side-by-side with the Scopus/Scholar badge). Use the *Editorial History link and page* theme option to show or hide `/about/editorialHistory`.

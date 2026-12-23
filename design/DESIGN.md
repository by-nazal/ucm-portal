---
name: "Cakra Medika Academic Portal"
description: "Sistem desain resmi, modern, elegan, dan berwibawa untuk portal web Fakultas Kedokteran Universitas Cakra Medika dengan palet Deep Navy Blue, Warm Gold, dan latar putih bersih."
---

## Overview

Sistem desain **Cakra Medika Academic Portal** dirancang untuk mencerminkan otoritas akademik, ketelitian ilmiah, dan kewibawaan institusi pendidikan kedokteran. Mengusung gaya **Corporate / Modern** dengan pendekatan minimalisme fungsional, antarmuka ini memprioritaskan keterbacaan tinggi, hierarki informasi yang jelas, serta ruang putih yang lega agar calon mahasiswa, dosen, peneliti, dan masyarakat dapat mengakses informasi akademik, berita, dan agenda webinar dengan nyaman di desktop maupun perangkat seluler (360px).

## Colors

Palet warna berpusat pada **Deep Navy Blue** (`#0F172A` sebagai *primary*) untuk navbar, footer, tajuk utama, dan tombol utama guna menghadirkan kesan modern, elegan, dan berwibawa. Aksen **Warm Gold** (`#C5A059`) digunakan untuk badge akreditasi, garis pemisah tipis, dan status hover tombol. Latar belakang **Putih Bersih** (`#FFFFFF`) dipadukan dengan permukaan **Abu-abu Sangat Muda** (`#F8FAFC`) untuk kontras antar-seksi yang bersih.

- **Primary (Deep Navy Blue):** Digunakan untuk navbar, footer, heading utama, dan tombol aksi utama.
- **Warm Gold:** Aksen berwibawa untuk badge akreditasi, garis pemisah tipis, dan efek hover tombol.
- **Secondary:** Slate biru (`#475569`) untuk elemen pendukung, badge kategori, dan teks sekunder.
- **Surface & Surface Containers:** Putih bersih (`#FFFFFF`) sebagai kanvas utama, bertingkat ke abu-abu sangat muda (`#F8FAFC`, `#F1F5F9`) untuk kontras antar-seksi dan kartu.
- **Status Colors:** Hijau klinis (`success`), kuning peringatan (`warning`), dan merah (`error`) digunakan secara eksklusif untuk status pendaftaran, validasi form, dan indikator sistem.

```yaml
colors:
  warm-gold: "#C5A059"
  on-warm-gold: "#0F172A"
  success: "#146C2E"
  on-success: "#FFFFFF"
  success-container: "#D3F3D9"
  on-success-container: "#0B3B18"
  warning: "#8C5000"
  on-warning: "#FFFFFF"
  warning-container: "#FFE8CC"
  on-warning-container: "#4D2B00"
  light:
    primary: "#0F172A"
    on-primary: "#FFFFFF"
    primary-container: "#1E293B"
    on-primary-container: "#FFFFFF"
    secondary: "#475569"
    on-secondary: "#FFFFFF"
    secondary-container: "#E2E8F0"
    on-secondary-container: "#0F172A"
    tertiary: "#006666"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#D4F2F2"
    on-tertiary-container: "#003333"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFFFFF"
    on-background: "#0F172A"
    surface: "#FFFFFF"
    surface-dim: "#E2E8F0"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F8FAFC"
    surface-container: "#F1F5F9"
    surface-container-high: "#E2E8F0"
    surface-container-highest: "#CBD5E1"
    on-surface: "#0F172A"
    surface-variant: "#E2E8F0"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#0F172A"
    inverse-on-surface: "#F8FAFC"
    inverse-primary: "#C5A059"
  dark:
    primary: "#ADC7FF"
    on-primary: "#002E68"
    primary-container: "#0057B8"
    on-primary-container: "#FFFFFF"
    secondary: "#B3C7F3"
    on-secondary: "#1C3054"
    secondary-container: "#36496E"
    on-secondary-container: "#E3EBFA"
    tertiary: "#80D6D6"
    on-tertiary: "#003333"
    tertiary-container: "#004D4D"
    on-tertiary-container: "#D4F2F2"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#111319"
    on-background: "#E1E2EB"
    surface: "#111319"
    surface-dim: "#111319"
    surface-bright: "#373940"
    surface-container-lowest: "#0C0E14"
    surface-container-low: "#191C22"
    surface-container: "#1D2026"
    surface-container-high: "#272A30"
    surface-container-highest: "#32353B"
    on-surface: "#E1E2EB"
    surface-variant: "#424752"
    on-surface-variant: "#C2C6D4"
    outline: "#8C909E"
    outline-variant: "#424752"
    inverse-surface: "#E1E2EB"
    inverse-on-surface: "#2E3037"
    inverse-primary: "#0D5BBC"
```

## Typography

Sistem tipografi memadukan **Red Hat Text** untuk judul dan tajuk utama agar tampil tegas namun ramah, dengan **Instrument Sans** untuk seluruh teks isi, formulir, dan tabel data guna menjamin keterbacaan optimal pada ukuran kecil maupun layar 360px. **Spline Sans Mono** digunakan untuk kode registrasi, NIP/NIM, dan angka tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Text"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Red Hat Text"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
  title-lg:
    fontFamily: "Red Hat Text"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
  title-sm:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 20px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (maksimal `1280px` dengan 12 kolom pada desktop) dan **Fluid Grid** (1 kolom dengan margin sisi `16px` pada mobile 360px). Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal yang konsisten antar bagian halaman.

- Pada viewport desktop (`1280px`), bagian utama beranda menggunakan lebar maksimum `1280px` dengan padding horizontal `32px` dan jarak antar-seksi `64px` (`section`).
- Pada viewport mobile (`360px`), seluruh grid multi-kolom menyusut menjadi 1 kolom, navigasi utama masuk ke menu drawer/hamburger, dan tipografi tajuk beralih ke varian `-mobile`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant` 1px) daripada bayangan berat. Kartu konten berada di atas permukaan putih bersih dengan garis tepi tipis atau latar `surface-container-low` (`#F4F6FA`) agar tetap terlihat rapi, ringan, dan modern. Bayangan lembut hanya digunakan untuk elemen melayang seperti dropdown navigasi atau modal.

## Shapes

Bentuk elemen menggunakan sudut membulat moderat yang profesional: `8px` untuk tombol dan input form, `12px` untuk kartu berita, program studi, dan fasilitas, serta `9999px` untuk badge kategori dan avatar.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat fungsional, cepat, dan tenang. Perubahan status tombol dan tautan berlangsung dalam `120ms`, sedangkan perpindahan slide hero atau pembukaan panel menggunakan kurva deselerasi `250ms`. Tidak ada animasi dekoratif yang berputar terus-menerus, dan seluruh transisi menghormati `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Resmi, akademik, informatif, dan hangat. Menghindari bahasa pemasaran yang berlebihan atau hiperbola.
- **Kapitalisasi:** *Title Case* untuk nama institusi, menu navigasi, dan judul program studi; *Sentence case* untuk paragraf, label formulir, dan deskripsi berita.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas dalam bahasa Indonesia, seperti `Daftar Webinar`, `Baca Selengkapnya`, `Masuk ke Portal`, `Simpan Berita`.
- **Format Angka & Tanggal:** Format tanggal Indonesia lengkap (`23 Desember 2026`), waktu `WIB`, dan angka tabular (`tabular-nums`) untuk statistik serta tabel peserta.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

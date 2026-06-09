# StudyZone

StudyZone adalah website pendidikan sederhana berbasis Laravel yang dibuat untuk Challenge Praktikum Laravel Bab 2.

Website ini menggunakan:

* Laravel 13
* Blade Template Engine
* Bootstrap 5
* Blade Component
* Dark Mode Toggle
* Responsive Design

---

# Fitur Website

## Multi Halaman

Website memiliki beberapa halaman utama:

| Halaman    | URL         |
| ---------- | ----------- |
| Beranda    | /           |
| Tentang    | /tentang    |
| Portofolio | /portofolio |
| Blog       | /blog       |
| Kontak     | /kontak     |

---

# Halaman Website

## 1. Beranda

Halaman utama berisi:

* Hero section
* Alert component
* Badge component
* Card component
* Button component

---

## 2. Tentang

Halaman tentang berisi:

* Deskripsi StudyZone
* Tim pengembang
* Daftar mentor kursus

Menggunakan:

* @foreach
* Card Bootstrap
* Button component

---

## 3. Portofolio

Menampilkan daftar project menggunakan:

```blade
@foreach($projek as $item)
```

---

## 4. Blog

Menampilkan daftar artikel dummy.

---

## 5. Kontak

Berisi form:

* Nama
* Email
* Pesan

Form hanya tampilan dan belum terhubung ke backend.

---

# Blade Component Library

## 1. Alert Component

Component notifikasi dengan beberapa tipe.

### File

```txt
resources/views/components/alert.blade.php
```

### Penggunaan

```blade
<x-alert type="success">
    Selamat datang di StudyZone
</x-alert>

<x-alert type="danger">
    Pendaftaran ditutup sementara
</x-alert>

<x-alert type="warning">
    Deadline tugas segera berakhir
</x-alert>

<x-alert type="info">
    Update fitur terbaru tersedia
</x-alert>
```

### Tipe

* success
* danger
* warning
* info

### Fitur

* Bisa ditutup menggunakan tombol X
* Menggunakan Bootstrap Alert
* Reusable component

---

## 2. Card Component

Component card reusable menggunakan slot.

### File

```txt
resources/views/components/card.blade.php
```

### Penggunaan

```blade
<x-card>

    <x-slot name="title">
        Kursus Online
    </x-slot>

    Belajar kapan saja dan dimana saja.

    <x-slot name="footer">

        <x-button>
            Mulai Belajar
        </x-button>

    </x-slot>

</x-card>
```

### Slot

* title
* body (`$slot`)
* footer

---

## 3. Badge Component

Component badge atau label.

### File

```txt
resources/views/components/badge.blade.php
```

### Penggunaan

```blade
<x-badge color="primary">
    Education
</x-badge>

<x-badge color="success">
    Online Course
</x-badge>
```

### Warna

* primary
* success
* warning
* danger

---

## 4. Button Component

Component tombol reusable.

### File

```txt
resources/views/components/button.blade.php
```

### Penggunaan

```blade
<x-button>
    Simpan
</x-button>

<x-button variant="secondary">
    Edit
</x-button>

<x-button variant="outline">
    Detail
</x-button>
```

### Variant

* primary
* secondary
* outline

### Fitur

* Mendukung variant button
* Reusable component
* Menggunakan Bootstrap Button

---

## 5. Breadcrumb Component

Component breadcrumb navigasi.

### File

```txt
resources/views/components/breadcrumb.blade.php
```

### Penggunaan

```blade
<x-breadcrumb
    :items="[
        ['label' => 'StudyZone', 'url' => '/']
    ]"
/>
```

### Fitur

* Navigasi halaman
* Reusable component
* Dynamic breadcrumb

---

# Dark Mode

Website mendukung Dark Mode menggunakan:

* Bootstrap `data-bs-theme`
* JavaScript toggle
* localStorage

### Fitur Dark Mode

* Toggle dark/light mode
* Preferensi disimpan di browser
* Smooth transition
* Semua halaman mendukung dark mode

---

# Teknologi

* Laravel 13
* Blade Template Engine
* Bootstrap 5
* JavaScript
* CSS

---

# Cara Menjalankan Project

## Install Dependency

```bash
composer install
```

## Jalankan Server

```bash
php artisan serve
```

## Buka Browser

```txt
http://127.0.0.1:8000
```

---


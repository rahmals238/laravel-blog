# StudyZone

StudyZone adalah website pendidikan sederhana berbasis Laravel yang dibuat untuk challenge praktikum Laravel Bab 2.

## Fitur Website

* Multi halaman
* Blade Layout
* Blade Component
* Dark Mode Toggle
* Responsive Design
* Bootstrap 5

---

# Halaman Website

| Halaman    | URL         |
| ---------- | ----------- |
| Beranda    | /           |
| Tentang    | /tentang    |
| Portofolio | /portofolio |
| Blog       | /blog       |
| Kontak     | /kontak     |

---

# Blade Component Library

## 1. Alert Component

Digunakan untuk menampilkan notifikasi.

### Penggunaan

```blade
<x-alert type="success">
    Data berhasil disimpan!
</x-alert>
```

### Tipe

* success
* danger
* warning
* info

---

## 2. Card Component

Digunakan untuk membuat card reusable.

### Penggunaan

```blade
<x-card>

    <x-slot name="title">
        Card Title
    </x-slot>

    Isi body card.

    <x-slot name="footer">
        Footer Card
    </x-slot>

</x-card>
```

---

## 3. Badge Component

Digunakan untuk label atau badge.

### Penggunaan

```blade
<x-badge color="success">
    Aktif
</x-badge>
```

### Warna

* primary
* success
* danger
* warning

---

## 4. Button Component

Digunakan untuk tombol reusable.

### Penggunaan

```blade
<x-button>
    Simpan
</x-button>

<x-button variant="secondary">
    Edit
</x-button>
```

### Variant

* primary
* secondary
* outline

---

## 5. Breadcrumb Component

Digunakan untuk navigasi halaman.

### Penggunaan

```blade
<x-breadcrumb
    :items="[
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Blog', 'url' => '/blog']
    ]"
/>
```

---

# Dark Mode

Website menggunakan fitur dark mode dengan:

* Bootstrap `data-bs-theme`
* JavaScript toggle
* localStorage
* smooth transition

Preferensi tema disimpan di browser menggunakan localStorage.

---

# Teknologi

* Laravel
* Blade Template
* Bootstrap 5
* JavaScript
* CSS

---

# Cara Menjalankan Project

```bash
php artisan serve
```

Buka browser:

```txt
http://127.0.0.1:8000
```

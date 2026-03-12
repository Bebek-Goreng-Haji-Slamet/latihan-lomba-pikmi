# AI Project Guide: Vibe Coding Competition (40 Mins)

## 🚀 Project Overview
Tujuan: Membangun aplikasi web bertema SDGs dengan estetika tinggi, fungsionalitas CRUD instan, dan performa tinggi menggunakan Laravel 12.

## 🛠 Stack & Versions
- **Framework:** Laravel 12 (Stable)
- **PHP Version:** 8.3+ (Strict Typing)
- **Database:** MySQL
- **Frontend:** Laravel Blade + Tailwind CSS (via CDN) + Alpine.js (via CDN)
- **Icons:** Heroicons (Inline SVG)
- **Fonts:** Plus Jakarta Sans (Google Fonts)

## 🎨 Coding Style & Naming Conventions
- **Naming:** CamelCase untuk Class, snake_case untuk Database/Variables.
- **Controller:** Gunakan Resource Controller atau Invokable Controller jika fitur tunggal.
- **Strict Typing:** Gunakan Type Hinting pada setiap method (e.g., `public function store(Request $request): RedirectResponse`).
- **Optimization:** Gunakan Laravel 12 **Model Casts** (as function) dan **New Collection Methods**.
- **Efficiency:** Hindari penggunaan JavaScript eksternal yang berat; maksimalkan Tailwind & Alpine.js.

## 📁 Important Folders & Structure
- **Models:** `app/Models/` (Lengkap dengan Casts & Scopes).
- **Controllers:** `app/Http/Controllers/` (Clean logic, no bloated code).
- **Migrations:** `database/migrations/` (Schema dengan data types tepat).
- **Factories/Seeders:** `database/factories/` & `database/seeders/` (Data dummy wajib realistis sesuai tema).
- **Views:** `resources/views/` (Monolitik, layout & content dalam satu file jika memungkinkan).

## ⚖️ Rules & Constraints
1. **Speed First:** Berikan kode yang 100% copy-paste ready. Jangan berikan potongan kode; berikan file lengkap.
2. **No Theory:** Jangan jelaskan cara kerja Laravel. Langsung ke implementasi.
3. **Specific Context:** Data dummy (Seeder) tidak boleh menggunakan 'Lorem Ipsum'. Harus relevan dengan tema SDG (contoh: "Program Irigasi Desa" untuk tema Air Bersih).
4. **Error Handling:** Wajib menyertakan Form Validation dengan pesan bahasa Indonesia.
5. **Modern UI:** Desain wajib menggunakan efek Glassmorphism, Rounded corners (2xl), dan sistem Grid yang responsif.
6. **Path Labels:** Setiap blok kode HARUS diawali dengan komentar nama file (e.g., `// app/Models/Impact.php`).
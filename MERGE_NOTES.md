# EcoCycle: Merge Notes (versi gabungan final)

Base: `ecocycle-merged` (Laravel 12, Tailwind 4: landing, auth, dashboard, upcycle, impact).
Ditambahkan dari `ecocycle-main`: modul Donasi + upload foto + klasifikasi AI (Teachable Machine).
Ditambahkan baru: model AI hasil training tim, navbar responsif tunggal, tombol back, halaman review admin.

## Menjalankan
```
composer install
cp .env.example .env          # atur DB_CONNECTION (sqlite / mysql / pgsql)
php artisan key:generate
npm install
php artisan migrate:fresh --seed
php artisan storage:link      # foto upload disimpan di disk "public" saat development
npm run dev                   # terminal 1
php artisan serve             # terminal 2
```
Akun demo (password: `password`): admin@ecocycle.test, donor@ecocycle.test, craftsman@ecocycle.test

## Alur utama (sudah dites end-to-end)
1. Donor buka **Upload Clothes** (`/donate`) → pilih foto.
2. Model Teachable Machine (`public/models/clothing/`) jalan **di browser** dan menampilkan
   `Wearable` / `Damaged` + confidence. Model mulai di-download begitu halaman dibuka.
3. Donor boleh menerima atau mengoreksi prediksi.
4. Hasil:
   - confidence ≥ 70% + Wearable → `items.status = donation` + baris `donation_claims`
   - confidence ≥ 70% + Damaged → `items.status = upcycle` + baris `upcycle_requests` (status `pending`)
   - confidence < 70% / AI gagal → `pending_review` (claim/request ikut berstatus `pending_review`)
5. Admin membuka **Review** dari dashboard admin (`/admin/review/{item}`), memilih Wearable/Damaged.
   Kalau keputusan berbeda dari AI, alasan wajib diisi. Setiap keputusan tercatat di `ai_review_logs`,
   dan statistik "AI accuracy" di dashboard admin langsung terisi.

## Yang berubah
**Navbar** (`resources/views/components/navbar.blade.php`): satu navbar untuk semua halaman.
- Guest: Home, About Us, How It Works, Our Impact, Upcycle + Login / Get Started.
- Donor: Home, Dashboard, Upload Clothes, Upcycle, My Impact. Craftsman: tanpa Upload. Admin: tanpa My Impact.
- Desktop (≥1024px): link sejajar + menu profil (Edit profile, Log out).
- Mobile/tablet: tombol hamburger → panel berisi semua link, info user, Edit profile, Log out
  (tutup dengan tombol ×, tombol Esc, atau saat link diklik).
- `layouts/partials/app-header.blade.php` sekarang hanya `@include('components.navbar')`.

**Tombol back** (`<x-back-link>`): ada di Dashboard user/admin (→ Home), Upload, halaman konfirmasi,
My Impact, Profile (→ Dashboard), Upcycle (→ Dashboard/Home), Review admin (→ Admin dashboard),
dan halaman login/register (→ Home, sekarang juga tampil di mobile).

**AI**
- Model tim disimpan di `public/models/clothing/` (model.json, metadata.json, weights.bin). Label: `wearable`, `damaged`.
- `TM_MODEL_URL` di `.env` opsional (kosong = pakai model bawaan). Library TF.js 1.3.1 + `@teachablemachine/image` 0.8
  dimuat dari CDN jsdelivr, sama dengan snippet export resmi Teachable Machine.

**Data (satu kosakata untuk semua modul, di `config/ecocycle.php`)**
- `category`: tshirt, shirt, trousers, jeans, jacket, sweater (kunci sama dengan `config/impact.php`).
- `material`: cotton, denim, polyester, wool, other.
- `ai_prediction` / `keputusan_admin`: `Wearable` / `Damaged`.
- Label tampilan pakai accessor `$item->category_label` dan `$item->material_label`.

**Upcycle**: form upload upcycle lama (`upcycle/create.blade.php` + `UpcycleController@store`) dihapus;
semua upload lewat satu form AI. Route `upcycle.create` tetap ada dan redirect ke `/donate`.

**Perbaikan kecil**
- Grafik tren di dashboard user: garis CO₂ sebelumnya menempel di sumbu kanan (liter) sehingga terlihat 0.
- Input form donasi diberi `border` (Tailwind 4 tidak punya plugin forms) dan radio memakai `accent-leaf`.
- Antrian review admin tampil sebagai kartu di mobile supaya tombol Review selalu terlihat.

## Belum dikerjakan (langkah berikutnya)
- Halaman pengrajin: melihat & klaim `upcycle_requests` (status `pending`), update proses, tandai selesai.
- Admin menandai donasi selesai (`donation_claims.status = completed`).
- Saat item selesai, panggil `app(\App\Services\ImpactCalculator::class)->record($item, 'donation'|'upcycle')`
  supaya dampak masuk dashboard (seeder sudah memakai cara ini).
- Storage eksternal untuk Vercel: ganti `ECOCYCLE_PHOTO_DISK` ke disk Supabase/Cloudinary.
- Faktor dampak di `config/impact.php` masih PLACEHOLDER; ganti dengan angka bersumber.
- Sertifikat (Tahap 6) masih placeholder.
- Akurasi model: uji dengan foto baju asli (bukan foto training) dan catat angkanya untuk presentasi.

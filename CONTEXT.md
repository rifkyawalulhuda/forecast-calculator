# Forecast Calculator Context

Repo ini sedang dibangun sebagai aplikasi Laravel + Vue + Vite + TailAdmin-style shell untuk kalkulator profit pekerjaan.

## Status Saat Ini

- Tahap fondasi aplikasi sudah selesai.
- Tahap backend data model dan settings sudah berjalan.
- Public calculator sudah aktif dengan flow guest-to-save via session payload.
- Public calculator frontend sudah didesain ulang agar mobile-first, card-based, dan lebih jelas di layar 360px, tetap memakai backend sebagai source of truth.

## Fokus yang Sudah Aktif

- Bahasa produk: Bahasa Indonesia.
- Public route: `/calculator`, plus `/calculator/calculate` dan `/calculator/store-guest-payload`.
- Auth route: `/login`, `/register`, `/logout`.
- Protected route: `/dashboard`, `/jobs`, `/settings`.
- Settings user dengan default otomatis.
- Schema `user_settings` dan `jobs` sudah tersedia.
- `Job` memakai `SoftDeletes`.
- Backend jobs flow sudah aktif: create, edit, close, edit actual, delete, dan ownership check.
- Frontend authenticated job flow sudah dipisah menjadi screen `/jobs/create`, `/jobs/{job}`, `/jobs/{job}/edit`, `/jobs/{job}/close`, dan `/jobs/{job}/actuals/edit` agar mobile-first dan lebih jelas.
- Dashboard sudah aktif dengan KPI, search by nama, filter status, dan daftar job milik user.
- Dashboard frontend sudah mobile-first dengan header, KPI cards, search, filter chips, export dropdown, job cards, pagination, dan empty states yang jelas.
- Export jobs XLSX/CSV sudah aktif dan mengikuti search/filter dashboard.

## Prinsip

- Jangan overbuild.
- Backend data harus jadi sumber kebenaran.
- Semua kalkulasi profit akan masuk tahap berikutnya.
- Semua data settings yang disimpan hanya milik user yang login.

## QA Ringkas

- Kalkulasi inti, auth, dashboard, export, dan flow job sudah diuji lewat test suite dan lulus.
- Mobile-first dashboard dan kalkulator publik sudah dipoles agar nyaman di layar 360px.
- Browser automation Playwright tidak tersedia di environment ini, jadi smoke test live browser belum dijalankan dari tool tersebut.
- Tidak ada test user statis yang dibuat; flow login/register tetap memakai akun hasil registrasi.

## Catatan Penting

- `RTK for Codex` wajib dipakai untuk shell command di repo ini.
- Default currency tetap IDR.
- Default distance unit tetap KM.
- Default tax negara Indonesia dengan PPN 11%.
- Semua kalkulasi estimasi dan aktual lewat `App\Services\JobProfitCalculator`.
- Guest payload disimpan di session dengan key `guest_calculation_payload` lalu dipakai saat login/register untuk membuat job.
- Job list default hanya menampilkan job aktif milik user login.
- Dashboard dan jobs list memakai query filter yang sama dari service `App\Services\JobDashboardQuery`.
- Export memakai `App\Exports\JobsExport` dan hanya menyertakan job aktif milik user login.
- `resources/js/components/GuestCalculator.vue` adalah komponen Vue utama untuk kalkulator publik, dengan field kondisional asisten, CTA login/register setelah hasil, dan formatting IDR tanpa desimal.

Lihat detail operasional di [docs/codex_context.md](docs/codex_context.md).

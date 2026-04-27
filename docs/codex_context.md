# Codex Context

## Ringkasan

Repo `forecast-calculator` sekarang sudah melewati fondasi dan masuk tahap backend data model + settings.
Fokusnya:

- kalkulator publik tanpa kalkulasi logic,
- backend calculation service sebagai source of truth,
- login/register/logout,
- app shell mobile-first,
- schema `user_settings` dan `jobs`,
- default settings otomatis untuk user baru,
- halaman settings untuk update preferensi user,
- public calculator backend untuk guest,
- public calculator frontend Vue + TailAdmin-style yang mobile-first, card-based, dan nyaman di 360px,
- guest-to-save flow via session payload dan auth redirect ke job detail,
- backend jobs flow untuk create, edit estimasi, close, edit aktual, soft delete, dan ownership check.
- frontend authenticated job flow dengan screen terpisah untuk create, detail, edit estimasi, tutup pekerjaan, dan edit aktual agar alur mobile-first tetap sederhana.
- dashboard backend untuk KPI, search, filter status, dan daftar job aktif milik user.
- dashboard frontend mobile-first dengan header, KPI cards, search, filter chips, export dropdown, job cards, pagination, dan empty states.
- export backend untuk XLSX/CSV mengikuti filter dashboard.

## Stack Aktif

- Laravel 12
- Eloquent ORM
- MySQL
- Vue 3
- Vite 7
- Tailwind/TailAdmin-style layout

## Struktur Utama

- `app/Models/User.php` punya relasi `setting()` dan `jobs()`.
- `app/Models/UserSetting.php` menyimpan preferensi user dan default values.
- `app/Models/Job.php` memakai `SoftDeletes` dan relasi ke `User`.
- `database/migrations/2026_04_27_000001_create_user_settings_table.php` membuat schema settings.
- `database/migrations/2026_04_27_000002_create_jobs_table.php` membuat schema jobs.
- `app/Services/JobProfitCalculator.php` menangani estimasi, aktual, tax, overhead, dan assistant cost.
- `app/Http/Controllers/CalculatorController.php` menangani kalkulator publik, status hasil, dan penyimpanan payload guest.
- `app/Http/Controllers/AuthController.php` menangani login/register serta konversi payload guest menjadi job setelah auth.
- `app/Http/Controllers/SettingsController.php` menangani edit dan update settings.
- `app/Http/Requests/SettingsRequest.php` menangani validasi settings.
- `app/Http/Requests/CalculatorRequest.php` menangani validasi public calculator.
- `app/Http/Controllers/JobController.php` menangani jobs flow CRUD, close, actuals, dan soft delete.
- `app/Http/Controllers/DashboardController.php` menangani KPI dashboard dan job list user.
- `app/Services/JobDashboardQuery.php` menangani query bersama untuk dashboard dan jobs list.
- `app/Http/Controllers/ExportController.php` menangani download XLSX/CSV.
- `app/Exports/JobsExport.php` menangani mapping dan format export jobs.
- `app/Http/Requests/JobEstimateRequest.php` menangani validasi create/update job.
- `app/Http/Requests/JobActualRequest.php` menangani validasi close dan actual update.
- `resources/views/settings/edit.blade.php` adalah form settings sederhana.
- `resources/views/jobs/form.blade.php`, `resources/views/jobs/edit.blade.php`, `resources/views/jobs/close.blade.php`, dan `resources/views/jobs/actuals-edit.blade.php` adalah screen job yang dipakai untuk create/edit/close/actuals.
- `resources/views/jobs/show.blade.php` adalah layar detail dan actions, bukan form editing utama.
- `resources/views/dashboard/index.blade.php` adalah layar dashboard utama dengan search/filter/export dan kartu job.
- `resources/js/components/GuestCalculator.vue` menangani UI kalkulator publik, termasuk conditional assistant fields, loading/error state, CTA simpan, dan hasil yang hanya berasal dari backend.

## Routes

- Public:
  - `GET /calculator`
  - `POST /calculator/calculate`
  - `POST /calculator/store-guest-payload`
- Auth:
  - `GET /login`
  - `POST /login`
  - `GET /register`
  - `POST /register`
  - `POST /logout`
- Protected:
  - `GET /dashboard`
  - `GET /jobs`
- `GET /jobs/create`
- `GET /jobs/{job}/edit`
- `GET /jobs/{job}/close`
- `GET /jobs/{job}/actuals/edit`
- `GET /jobs/export/xlsx`
- `GET /jobs/export/csv`
  - `GET /jobs/{job}`
  - `POST /jobs`
  - `PUT /jobs/{job}`
  - `POST /jobs/{job}/close`
  - `PUT /jobs/{job}/actuals`
  - `DELETE /jobs/{job}`
  - `GET /settings`
  - `POST /settings`

## Notes

- `RTK for Codex` wajib dipakai untuk shell command.
- `jobs_per_month` divalidasi minimal `1`.
- Default currency adalah `IDR`.
- Default tax country adalah `ID` dengan label `PPN` dan tarif `11.00`.
- Semua money field pakai `decimal(15,2)`.
- Semua percentage field pakai `decimal(5,2)`.
- Semua hours/days/km field pakai `decimal(10,2)`.
- Soft-deleted jobs tidak muncul di list default.
- Test kalkulasi inti ada di `tests/Unit/JobProfitCalculatorTest.php`.
- Flow guest calculator, store payload, login/register save, dan expired session ada di `tests/Feature/PublicCalculatorTest.php`.
- Flow jobs CRUD ada di `tests/Feature/JobFlowTest.php`.
- Flow dashboard KPI dan search/filter ada di `tests/Feature/DashboardTest.php`.
- Flow export XLSX/CSV ada di `tests/Feature/ExportTest.php`.

## Validasi yang Wajib Dijaga

- `php artisan migrate`
- `php artisan test`
- `php artisan route:list`
- `npm run build`

## QA Notes

- Test suite lulus untuk kalkulasi, auth/security, dashboard, export, job flow, settings, dan UI route screens.
- Export dropdown di dashboard memakai `x-cloak` agar tidak flash saat load.
- Browser automation Playwright belum tersedia di environment ini, jadi QA live browser 360px belum dijalankan dari tool tersebut.
- Tidak ada test user statis; gunakan register/login normal untuk verifikasi manual.

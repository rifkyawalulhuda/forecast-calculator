# PRD Final — Mobile-Friendly Web App Calculator Profit Pekerjaan

**Produk:** Mobile-Friendly Web App Calculator  
**Target:** Pekerja lepas dan usaha kecil sektor jasa/perdagangan  
**Stack:** Laravel + Eloquent ORM + MySQL + Vue + Vite + TailAdmin Laravel  
**Versi:** MVP Final  
**Bahasa Produk:** Bahasa Indonesia  
**Default Currency:** Rupiah / IDR  
**Default Distance Unit:** Kilometer / KM  

---

## 1. TL;DR

Bangun aplikasi web kalkulator profit pekerjaan yang mobile-friendly untuk pekerja lepas dan usaha kecil di sektor jasa/perdagangan.

Aplikasi membantu user menghitung laba bersih dari pekerjaan setelah memperhitungkan:

- Harga penawaran sebelum pajak
- Pajak/PPN
- Jam kerja
- Biaya bahan
- Jarak tempuh KM
- Biaya kendaraan per KM
- Overhead
- Asisten harian atau per jam

Produk memiliki dua mode penggunaan:

1. **Guest Mode**
   - User bisa menghitung estimasi tanpa login.
   - Data tidak otomatis disimpan.
   - Setelah hasil muncul, user bisa login/register untuk menyimpan pekerjaan.

2. **Logged-in Mode**
   - User wajib login untuk menyimpan pekerjaan.
   - User bisa mengakses dashboard.
   - User bisa melihat semua jobs, edit jobs, close jobs, edit completed jobs, soft delete, dan export data ke XLSX/CSV.

Produk harus sederhana, praktis, mobile-first, dan tidak berubah menjadi software akuntansi kompleks.

---

## 2. Problem Statement

Pekerja lepas dan usaha kecil sering menentukan harga pekerjaan berdasarkan intuisi. Mereka mungkin menghitung biaya bahan dan jam kerja, tetapi sering lupa memasukkan biaya kendaraan, overhead, asisten, transportasi, dan pajak.

Akibatnya, pekerjaan yang terlihat menguntungkan bisa menghasilkan margin rendah, penghasilan per jam yang buruk, atau bahkan kerugian.

Masalah yang ingin diselesaikan:

1. User butuh cara cepat menghitung apakah pekerjaan layak diambil.
2. User sering tidak memasukkan overhead ke dalam biaya pekerjaan.
3. User sering tidak menghitung biaya kendaraan berdasarkan jarak tempuh.
4. User perlu membandingkan estimasi dengan hasil aktual setelah pekerjaan selesai.
5. User butuh dashboard sederhana untuk melihat performa semua pekerjaan.
6. User butuh export data ke XLSX/CSV untuk laporan atau analisis sederhana.

Produk ini harus menjadi alat keputusan kerja, bukan software accounting penuh.

---

## 3. Product Positioning

Produk ini adalah:

> Kalkulator keputusan profit pekerjaan untuk membantu user tahu apakah sebuah pekerjaan layak diambil, berapa laba bersihnya, dan apakah penghasilan per jam memenuhi target.

Produk ini bukan:

- Software akuntansi
- Aplikasi invoice lengkap
- Payroll system
- CRM
- Inventory management
- Tax filing system

Fokus MVP:

```text
Hitung estimasi → simpan pekerjaan → tutup pekerjaan → bandingkan aktual → lihat dashboard → export data
```

---

## 4. Target Users

### 4.1 Primary Users

Pekerja lepas bidang jasa/perdagangan, seperti:

- Tukang bangunan
- Tukang listrik
- Tukang ledeng
- Tukang cat
- Tukang kayu
- Teknisi servis
- Mekanik lapangan
- Kontraktor kecil
- Freelancer jasa proyek

### 4.2 Secondary Users

Pemilik usaha kecil dengan tim kecil, seperti:

- Usaha renovasi rumah
- Jasa maintenance
- Jasa instalasi
- Jasa perbaikan
- Usaha kontraktor kecil
- Jasa pekerjaan lapangan berbasis proyek

### 4.3 User Characteristics

- Mayoritas menggunakan HP.
- Butuh input cepat.
- Tidak ingin form rumit.
- Tidak selalu paham istilah keuangan kompleks.
- Butuh hasil yang mudah dimengerti.
- Membutuhkan export sederhana untuk laporan.

---

## 5. Goals

### 5.1 Business Goals

1. Membuat MVP yang siap digunakan oleh user nyata.
2. Memberi value cepat melalui kalkulator tanpa login.
3. Mendorong signup melalui fitur simpan pekerjaan, dashboard, dan export.
4. Membantu user memahami profitabilitas pekerjaan.
5. Menjadi fondasi untuk fitur lanjutan seperti invoice, laporan bulanan, multi-user, dan rekomendasi harga.

### 5.2 User Goals

1. User bisa menghitung profit pekerjaan tanpa login.
2. User bisa login untuk menyimpan pekerjaan.
3. User bisa memakai Rupiah sebagai default.
4. User bisa mengganti currency di Settings.
5. User bisa menggunakan KM, bukan mile.
6. User bisa mengatur target penghasilan per jam.
7. User bisa mengatur biaya kendaraan per KM.
8. User bisa mengatur overhead bulanan.
9. User bisa override overhead per job.
10. User bisa menghitung asisten harian atau per jam.
11. User bisa memasukkan pajak karena harga penawaran belum termasuk pajak.
12. User bisa menutup pekerjaan dengan data aktual.
13. User bisa mengedit completed job.
14. User bisa melihat semua jobs di dashboard.
15. User bisa search job berdasarkan nama.
16. User bisa filter jobs berdasarkan status.
17. User bisa export jobs ke XLSX dan CSV.

### 5.3 Non-Goals

Untuk MVP, produk tidak mencakup:

- Invoice resmi
- Payment gateway
- Payroll lengkap
- Multi-user company/team
- Role-based permission kompleks
- Accounting integration
- Inventory
- Receipt scanning
- AI pricing recommendation
- Native mobile app
- Offline-first mode
- e-Faktur integration
- Currency conversion otomatis
- Restore deleted jobs UI
- Audit log lengkap

---

## 6. Key Product Decisions

### 6.1 Default Currency

Default currency adalah:

```text
IDR / Rupiah
```

User bisa mengganti currency di Settings.

Currency options MVP:

- IDR — Rupiah
- USD — US Dollar
- SGD — Singapore Dollar
- MYR — Malaysian Ringgit
- AUD — Australian Dollar
- GBP — British Pound
- EUR — Euro

Currency hanya memengaruhi label, simbol, dan format tampilan angka. MVP tidak melakukan konversi mata uang otomatis.

### 6.2 Format IDR Tanpa Desimal

Untuk IDR, semua nominal harus ditampilkan tanpa desimal.

Contoh benar:

```text
Rp 1.500.000
Rp 250.000
Rp 0
```

Contoh salah:

```text
Rp 1.500.000,00
Rp 250000.00
```

Backend tetap menyimpan nilai uang sebagai `decimal(15,2)`. Format tanpa desimal hanya diterapkan di tampilan dan export.

### 6.3 Distance Unit

Default satuan jarak adalah:

```text
Kilometer / KM
```

Semua istilah “mileage” diganti menjadi bahasa Indonesia:

| Old Term | New Term |
|---|---|
| Mileage | Jarak tempuh |
| Vehicle cost per mile | Biaya kendaraan per KM |
| Estimated mileage | Estimasi jarak tempuh |
| Actual mileage | Jarak tempuh aktual |

### 6.4 Login Requirement

| Mode | Login Required | Bisa Simpan Data | Bisa Dashboard |
|---|---:|---:|---:|
| Kalkulator cepat | Tidak | Tidak | Tidak |
| Dashboard user | Ya | Ya | Ya |

Guest user bisa:

- Mengisi kalkulator
- Melihat hasil estimasi
- Login/register untuk menyimpan hasil

Guest user tidak bisa:

- Menyimpan job tanpa login
- Mengakses dashboard
- Melihat riwayat pekerjaan
- Menutup pekerjaan
- Export data

Logged-in user bisa:

- Menyimpan job
- Edit job
- Close job
- Edit completed job
- Soft delete job
- Search/filter dashboard
- Export XLSX/CSV

### 6.5 Pajak Indonesia

Harga penawaran belum termasuk pajak.

Default pajak untuk Indonesia harus mengikuti aturan pajak yang sedang berlaku.

Untuk MVP:

```text
Default tax country: Indonesia
Default tax label: PPN
Default effective tax rate: 11%
Default technical VAT rate: 12%
Default DPP multiplier: 11/12
```

Untuk mayoritas barang/jasa non-mewah, beban efektif PPN adalah 11%. Produk harus menyediakan konfigurasi agar tarif pajak dapat diubah jika aturan berubah atau jenis pekerjaan memiliki perlakuan pajak khusus.

Pajak tidak dihitung sebagai laba.

Calculation:

```text
revenue = quote_price

tax_amount = quote_price * effective_tax_rate / 100

total_invoice_amount = quote_price + tax_amount

profit = quote_price - total_cost
```

Bukan:

```text
profit = total_invoice_amount - total_cost
```

### 6.6 Overhead Override Per Job

Default overhead per job dihitung dari Settings:

```text
default_overhead_per_job = monthly_overhead / jobs_per_month
```

User bisa override overhead per job.

Jika override aktif:

```text
job_overhead_cost = custom_overhead_amount
```

Jika tidak:

```text
job_overhead_cost = monthly_overhead / jobs_per_month
```

### 6.7 Assistant Cost

Asisten bisa dihitung dengan dua metode:

1. Harian
2. Per jam

Settings menyimpan:

```text
Tarif asisten per hari
Tarif asisten per jam
```

Job form menyimpan:

```text
Pakai asisten? Ya/Tidak
Metode biaya asisten: Harian / Per jam
Jumlah hari asisten
Jumlah jam asisten
```

Calculation:

```text
if assistant_method = daily:
  assistant_cost = assistant_days * assistant_daily_rate

if assistant_method = hourly:
  assistant_cost = assistant_hours * assistant_hourly_rate
```

Jika user belum mengisi tarif asisten di Settings, user tetap bisa mengisi custom assistant rate di job form.

### 6.8 Completed Job Can Be Edited

User boleh mengedit completed job.

Rules:

- Jika estimate fields diedit, sistem recalculates estimate.
- Jika actual fields diedit, sistem recalculates actual.
- Job tetap `completed` selama actual fields valid.
- MVP tidak perlu full revision history.

### 6.9 Soft Delete

Jobs harus menggunakan soft delete.

Requirements:

- Deleted jobs tidak muncul di dashboard default.
- Deleted jobs tidak muncul di export.
- Data tetap ada di database.
- MVP tidak wajib punya restore UI.

Laravel implementation:

```php
use Illuminate\Database\Eloquent\SoftDeletes;
```

### 6.10 Dashboard Shows All Jobs

Dashboard harus menampilkan semua jobs aktif:

- Status estimated
- Status completed

Dashboard bukan hanya untuk completed jobs.

---

## 7. User Experience Overview

### 7.1 Design Principles

1. **Mobile-first**  
   Semua screen harus nyaman digunakan di HP.

2. **Cepat dipakai**  
   User harus bisa menghitung estimasi dalam kurang dari 2 menit.

3. **Bahasa sederhana**  
   Hindari istilah accounting yang rumit jika tidak perlu.

4. **Angka harus punya makna**  
   Jangan hanya menampilkan angka. Beri interpretasi: rugi, di bawah target, atau sesuai target.

5. **Satu aksi utama per screen**  
   CTA utama harus jelas.

6. **Jangan overbuild**  
   Fokus pada kalkulasi, penyimpanan, dashboard, dan export.

### 7.2 Recommended Navigation

Untuk logged-in user:

- Dashboard
- Pekerjaan Baru
- Daftar Pekerjaan
- Pengaturan

Untuk public/guest user:

- Kalkulator
- Login
- Daftar

---

## 8. Functional Requirements

## 8.1 Public Calculator / Guest Mode

### Purpose

Memberi user cara cepat menghitung profit tanpa login.

### Access

```text
Public route
No login required
```

### User Can

- Mengisi input kalkulator
- Menghitung estimasi
- Melihat hasil
- Mengubah input
- Login/register untuk menyimpan hasil

### User Cannot

- Save job tanpa login
- Access dashboard
- Close job
- Export data
- See history

### Required Fields

| Field | Type | Required | Label Indonesia |
|---|---:|---:|---|
| Nama pekerjaan | Text | Optional | Nama pekerjaan |
| Harga penawaran sebelum pajak | Decimal | Yes | Harga penawaran |
| Persentase pajak | Decimal | No | Pajak % |
| Estimasi jam kerja | Decimal | Yes | Jam kerja |
| Estimasi biaya bahan | Decimal | Yes | Biaya bahan |
| Estimasi jarak tempuh KM | Decimal | Yes | Jarak tempuh |
| Biaya kendaraan per KM | Decimal | Yes | Biaya kendaraan |
| Target penghasilan per jam | Decimal | Yes | Target per jam |
| Overhead pekerjaan | Decimal | Yes | Overhead |
| Pakai asisten | Boolean | Yes | Asisten |
| Metode biaya asisten | Enum | Conditional | Harian / Per jam |
| Tarif asisten | Decimal | Conditional | Tarif asisten |
| Jumlah hari/jam asisten | Decimal | Conditional | Jumlah asisten |

### Guest Result

Tampilkan:

- Estimasi total biaya
- Estimasi laba
- Estimasi margin %
- Estimasi penghasilan per jam
- Pajak
- Total tagihan termasuk pajak
- Status pekerjaan:
  - Menguntungkan
  - Di bawah target
  - Rugi

### CTA

Setelah hasil muncul:

```text
Login untuk menyimpan pekerjaan ini dan membandingkan hasil aktual nanti.
```

Buttons:

- Login & Simpan
- Daftar & Simpan
- Hitung Lagi

---

## 8.2 Guest Calculation → Login/Register → Save Job

### Requirement

Guest user harus bisa menghitung tanpa login, lalu login/register dan menyimpan kalkulasi yang sudah dibuat.

### Flow

1. User membuka kalkulator publik.
2. User mengisi input pekerjaan.
3. User klik **Hitung Laba**.
4. Sistem menampilkan hasil.
5. Sistem menampilkan CTA:
   - Login & Simpan Pekerjaan
   - Daftar & Simpan Pekerjaan
6. Jika user klik CTA, sistem menyimpan payload kalkulasi sementara.
7. User login/register.
8. Setelah berhasil, sistem membuat job baru dari payload kalkulasi sebelumnya.
9. User diarahkan ke Job Detail.

### Recommended Implementation

Gunakan Laravel session untuk MVP:

```text
guest_calculation_payload
```

Jika session expired, tampilkan pesan:

```text
Data kalkulasi sebelumnya sudah kedaluwarsa. Silakan hitung ulang.
```

---

## 8.3 Authentication

### Requirement

Login wajib untuk fitur penyimpanan, dashboard, dan export.

### MVP Auth Features

- Register
- Login
- Logout
- Forgot password optional

### Authenticated User Can

- Save settings
- Save jobs
- View dashboard
- Edit jobs
- Close jobs
- Edit completed jobs
- Soft delete jobs
- Export XLSX/CSV

---

## 8.4 Settings Screen

### Purpose

Menyimpan preferensi user dan nilai default kalkulasi.

### Fields

| Field | Type | Required | Default |
|---|---:|---:|---:|
| Currency | Enum | Yes | IDR |
| Negara pajak | Enum | Yes | Indonesia |
| Jenis pajak | Text/Enum | Yes | PPN |
| Tarif pajak efektif | Decimal | Yes | 11 |
| Tarif pajak teknis | Decimal | Optional | 12 |
| DPP multiplier | Decimal | Optional | 0.9166667 |
| Gunakan pajak default negara | Boolean | Yes | true |
| Target penghasilan per jam | Decimal | Yes | 0 |
| Biaya kendaraan per KM | Decimal | Yes | 0 |
| Overhead bulanan | Decimal | Yes | 0 |
| Jumlah pekerjaan per bulan | Integer | Yes | 1 |
| Tarif asisten per hari | Decimal | No | 0 |
| Tarif asisten per jam | Decimal | No | 0 |

### Calculated Default

```text
overhead_per_job = overhead_bulanan / jumlah_pekerjaan_per_bulan
```

### Validation

- Currency required.
- Target penghasilan per jam >= 0.
- Biaya kendaraan per KM >= 0.
- Overhead bulanan >= 0.
- Jumlah pekerjaan per bulan harus > 0.
- Tarif asisten per hari >= 0.
- Tarif asisten per jam >= 0.
- Pajak default >= 0.

### Helper Copy

**Target penghasilan per jam**  
Angka minimum yang ingin Anda hasilkan dari setiap jam kerja.

**Biaya kendaraan per KM**  
Perkiraan biaya bahan bakar, servis, dan penggunaan kendaraan untuk setiap kilometer.

**Overhead bulanan**  
Biaya tetap bisnis seperti alat kerja, sewa, internet, software, administrasi, dan biaya operasional lain.

**Pajak**  
Pajak ditambahkan ke total tagihan, tetapi tidak dihitung sebagai laba.

---

## 8.5 New Job Screen — Logged-in Mode

### Purpose

Membuat estimasi pekerjaan dan menyimpannya.

### Fields

| Field | Type | Required |
|---|---:|---:|
| Nama pekerjaan | Text | Yes |
| Harga penawaran sebelum pajak | Decimal | Yes |
| Persentase pajak | Decimal | No |
| Estimasi jam kerja | Decimal | Yes |
| Estimasi biaya bahan | Decimal | Yes |
| Estimasi jarak tempuh KM | Decimal | Yes |
| Pakai overhead default | Boolean | Yes |
| Overhead custom | Decimal | Conditional |
| Pakai asisten | Boolean | Yes |
| Metode asisten | Enum daily/hourly | Conditional |
| Tarif asisten custom | Decimal | Optional |
| Jumlah hari asisten | Decimal | Conditional |
| Jumlah jam asisten | Decimal | Conditional |

### Estimate Calculation

```text
revenue = quote_price

tax_amount = quote_price * tax_percent / 100

total_invoice_amount = quote_price + tax_amount

estimated_labor_cost = estimated_labor_hours * target_hourly_rate

estimated_vehicle_cost = estimated_distance_km * vehicle_cost_per_km

estimated_overhead_cost =
  if use_default_overhead:
    monthly_overhead / jobs_per_month
  else:
    custom_overhead_amount

estimated_assistant_cost =
  if assistant_required = false:
    0
  else if assistant_method = daily:
    assistant_days * assistant_daily_rate_used
  else if assistant_method = hourly:
    assistant_hours * assistant_hourly_rate_used

estimated_total_cost =
  estimated_labor_cost
  + estimated_materials
  + estimated_vehicle_cost
  + estimated_overhead_cost
  + estimated_assistant_cost

estimated_profit = revenue - estimated_total_cost

estimated_margin_percent =
  if revenue > 0:
    estimated_profit / revenue * 100
  else:
    0

estimated_hourly_return =
  if estimated_labor_hours > 0:
    estimated_profit / estimated_labor_hours
  else:
    0
```

### Result Interpretation

| Condition | Label | Meaning |
|---|---|---|
| estimated_profit < 0 | Rugi | Pekerjaan ini berpotensi rugi |
| estimated_profit >= 0 and estimated_hourly_return < target_hourly_rate | Di bawah target | Profit ada, tapi penghasilan per jam kurang |
| estimated_hourly_return >= target_hourly_rate | Sesuai target | Pekerjaan memenuhi target penghasilan |

---

## 8.6 Job Detail Screen

### Purpose

Melihat detail pekerjaan, estimasi, aktual, dan status.

### Status

| Status | Meaning |
|---|---|
| estimated | Baru dihitung/disimpan |
| completed | Sudah ditutup dengan data aktual |

### Sections

1. Informasi pekerjaan
2. Ringkasan penawaran dan pajak
3. Hasil estimasi
4. Breakdown biaya estimasi
5. Hasil aktual, jika completed
6. Perbandingan estimasi vs aktual
7. Actions

### Actions for Estimated Job

- Edit estimasi
- Tutup pekerjaan
- Hapus pekerjaan

### Actions for Completed Job

- Edit estimasi
- Edit aktual
- Hitung ulang
- Hapus pekerjaan

---

## 8.7 Close Job Screen

### Purpose

Memasukkan data aktual setelah pekerjaan selesai.

### Fields

| Field | Type | Required |
|---|---:|---:|
| Jam kerja aktual | Decimal | Yes |
| Biaya bahan aktual | Decimal | Yes |
| Jarak tempuh aktual KM | Decimal | Yes |
| Overhead aktual | Decimal | Optional |
| Jumlah hari asisten aktual | Decimal | Conditional |
| Jumlah jam asisten aktual | Decimal | Conditional |

### Actual Calculation

```text
actual_labor_cost = actual_labor_hours * target_hourly_rate

actual_vehicle_cost = actual_distance_km * vehicle_cost_per_km

actual_overhead_cost =
  if actual_overhead_override exists:
    actual_overhead_override
  else:
    estimated_overhead_cost

actual_assistant_cost =
  if assistant_required = false:
    0
  else if assistant_method = daily:
    assistant_actual_days * assistant_daily_rate_used
  else if assistant_method = hourly:
    assistant_actual_hours * assistant_hourly_rate_used

actual_total_cost =
  actual_labor_cost
  + actual_materials
  + actual_vehicle_cost
  + actual_overhead_cost
  + actual_assistant_cost

actual_profit = quote_price - actual_total_cost

actual_margin_percent =
  if quote_price > 0:
    actual_profit / quote_price * 100
  else:
    0

actual_hourly_rate =
  if actual_labor_hours > 0:
    actual_profit / actual_labor_hours
  else:
    0
```

### Variance Calculation

```text
profit_variance = actual_profit - estimated_profit
hourly_rate_variance = actual_hourly_rate - estimated_hourly_return
material_variance = actual_materials - estimated_materials
labor_hours_variance = actual_labor_hours - estimated_labor_hours
distance_variance = actual_distance_km - estimated_distance_km
```

---

## 8.8 Final Result Screen

### Must Display

- Laba aktual
- Margin aktual
- Penghasilan per jam aktual
- Total biaya aktual
- Selisih vs estimasi

### Status Logic

| Condition | Message |
|---|---|
| actual_profit < 0 | Pekerjaan ini rugi. |
| actual_hourly_rate < target_hourly_rate | Pekerjaan ini menghasilkan laba, tetapi di bawah target penghasilan per jam. |
| actual_hourly_rate >= target_hourly_rate | Pekerjaan ini memenuhi atau melebihi target. |

### Primary Actions

- Kembali ke Dashboard
- Edit Aktual
- Buat Pekerjaan Baru

---

## 8.9 Dashboard

### Purpose

Memberi ringkasan semua pekerjaan user.

### Dashboard Must Show

- Semua jobs aktif
- Status estimated
- Status completed
- KPI cards
- Search by job name
- Filter status
- Export XLSX/CSV
- Recent/all jobs list

### KPI Cards

| Metric | Calculation |
|---|---|
| Total jobs | Count all non-deleted jobs |
| Jobs estimasi | Count status estimated |
| Jobs selesai | Count status completed |
| Total laba aktual | Sum actual_profit for completed jobs |
| Rata-rata laba aktual | Avg actual_profit for completed jobs |
| Rata-rata penghasilan per jam aktual | Avg actual_hourly_rate for completed jobs |
| Total estimasi laba | Sum estimated_profit for all jobs |

### Search

Placeholder:

```text
Cari nama pekerjaan...
```

Search wajib mendukung:

```text
Search by job name
```

Search dan filter harus bisa dipakai bersamaan.

### Filters

- Semua
- Estimasi
- Selesai

### Job List/Card Fields

Setiap job card menampilkan:

- Nama pekerjaan
- Status
- Harga penawaran
- Estimasi laba
- Laba aktual, jika selesai
- Tanggal dibuat
- Quick action

### Mobile Layout

```text
Header
KPI Cards
Search
Filter Chips
Export Button
Job Cards
Pagination / Load More
```

---

## 8.10 Export XLSX & CSV

### Requirement

MVP harus menyediakan export data pekerjaan ke:

```text
XLSX
CSV
```

### Export Location

Tambahkan tombol di Dashboard:

```text
Export
```

Saat diklik, user melihat pilihan:

- Export XLSX
- Export CSV

### Export Scope

Export mengikuti filter dashboard saat ini.

| Dashboard State | Export Result |
|---|---|
| Semua jobs | Export semua jobs |
| Filter Estimasi | Export estimated jobs only |
| Filter Selesai | Export completed jobs only |
| Search “renovasi” | Export hasil search “renovasi” |
| Filter Selesai + Search “renovasi” | Export completed jobs yang cocok dengan search |

### Export Columns

Wajib export field berikut:

| Column |
|---|
| Nama pekerjaan |
| Status |
| Currency |
| Harga penawaran |
| Pajak % |
| Nilai pajak |
| Total tagihan |
| Estimasi jam kerja |
| Estimasi biaya bahan |
| Estimasi jarak KM |
| Estimasi biaya kendaraan |
| Estimasi overhead |
| Estimasi biaya asisten |
| Estimasi total biaya |
| Estimasi laba |
| Estimasi margin % |
| Estimasi penghasilan per jam |
| Jam kerja aktual |
| Biaya bahan aktual |
| Jarak aktual KM |
| Biaya kendaraan aktual |
| Overhead aktual |
| Biaya asisten aktual |
| Total biaya aktual |
| Laba aktual |
| Margin aktual % |
| Penghasilan per jam aktual |
| Tanggal dibuat |
| Tanggal selesai |

### Export File Naming

```text
jobs-export-YYYY-MM-DD.xlsx
jobs-export-YYYY-MM-DD.csv
```

Example:

```text
jobs-export-2026-04-27.xlsx
jobs-export-2026-04-27.csv
```

### Technical Recommendation

Gunakan Laravel package:

```bash
composer require maatwebsite/excel
```

Routes:

```text
GET /jobs/export/xlsx
GET /jobs/export/csv
```

Export class:

```php
App\Exports\JobsExport
```

### Export Acceptance Criteria

- User bisa export XLSX.
- User bisa export CSV.
- Export hanya berisi jobs milik user login.
- Export tidak memasukkan soft-deleted jobs.
- Export mengikuti search/filter dashboard.
- Format IDR di export tanpa desimal.
- CSV readable di Excel/Google Sheets.
- File memiliki nama dengan tanggal export.

---

## 9. User Stories

### Settings

1. Sebagai user, saya ingin mengatur currency agar tampilan nominal sesuai negara saya.
2. Sebagai user, saya ingin default currency IDR agar langsung cocok untuk Indonesia.
3. Sebagai user, saya ingin mengatur target penghasilan per jam agar tahu apakah pekerjaan layak.
4. Sebagai user, saya ingin mengatur biaya kendaraan per KM agar perjalanan masuk ke perhitungan.
5. Sebagai user, saya ingin mengatur overhead bulanan agar biaya tetap bisnis tidak terlupakan.
6. Sebagai user, saya ingin mengatur jumlah pekerjaan per bulan agar overhead bisa dibagi per job.
7. Sebagai user, saya ingin mengatur tarif asisten harian dan per jam.
8. Sebagai user, saya ingin pajak default mengikuti aturan yang berlaku tetapi tetap bisa diedit.

### Public Calculator

1. Sebagai guest user, saya ingin menghitung estimasi profit tanpa login.
2. Sebagai guest user, saya ingin melihat laba, margin, dan penghasilan per jam.
3. Sebagai guest user, saya ingin login/register untuk menyimpan kalkulasi saya.

### Jobs

1. Sebagai logged-in user, saya ingin membuat pekerjaan baru dan menyimpannya.
2. Sebagai user, saya ingin override overhead per job.
3. Sebagai user, saya ingin memilih asisten harian atau per jam.
4. Sebagai user, saya ingin edit pekerjaan yang masih estimasi.
5. Sebagai user, saya ingin menutup pekerjaan dengan data aktual.
6. Sebagai user, saya ingin edit completed job jika ada data salah.
7. Sebagai user, saya ingin soft delete job.

### Dashboard

1. Sebagai user, saya ingin melihat semua pekerjaan.
2. Sebagai user, saya ingin melihat pekerjaan estimasi dan selesai.
3. Sebagai user, saya ingin search berdasarkan nama pekerjaan.
4. Sebagai user, saya ingin filter berdasarkan status.
5. Sebagai user, saya ingin melihat KPI sederhana.
6. Sebagai user, saya ingin export data ke XLSX/CSV.

---

## 10. Data Model

## 10.1 users

Gunakan Laravel default users table.

```text
id
name
email
password
created_at
updated_at
```

---

## 10.2 user_settings

```text
id
user_id

currency_code varchar(3) default 'IDR'

tax_country_code varchar(2) default 'ID'
tax_label varchar(20) default 'PPN'
default_tax_percent decimal(5,2) default 11.00
tax_technical_rate decimal(5,2) nullable
tax_dpp_multiplier decimal(10,7) nullable
use_country_default_tax boolean default true

target_hourly_rate decimal(15,2) default 0
vehicle_cost_per_km decimal(15,2) default 0

monthly_overhead decimal(15,2) default 0
jobs_per_month integer default 1

assistant_daily_rate decimal(15,2) nullable
assistant_hourly_rate decimal(15,2) nullable

created_at
updated_at
```

Relationships:

```php
User hasOne UserSetting
UserSetting belongsTo User
```

---

## 10.3 jobs

```text
id
user_id nullable

name varchar(255) nullable
status enum('estimated', 'completed') default 'estimated'

currency_code varchar(3) default 'IDR'

tax_country_code varchar(2) default 'ID'
tax_label varchar(20) default 'PPN'
tax_percent decimal(5,2) default 11.00
tax_amount decimal(15,2) default 0
total_invoice_amount decimal(15,2) default 0

quote_price decimal(15,2)

target_hourly_rate_used decimal(15,2)
vehicle_cost_per_km_used decimal(15,2)

estimated_labor_hours decimal(10,2)
estimated_materials decimal(15,2)
estimated_distance_km decimal(10,2)

use_default_overhead boolean default true
estimated_overhead_cost decimal(15,2)

assistant_required boolean default false
assistant_method enum('daily', 'hourly') nullable
assistant_daily_rate_used decimal(15,2) nullable
assistant_hourly_rate_used decimal(15,2) nullable
assistant_estimated_days decimal(10,2) nullable
assistant_estimated_hours decimal(10,2) nullable

estimated_labor_cost decimal(15,2)
estimated_vehicle_cost decimal(15,2)
estimated_assistant_cost decimal(15,2)
estimated_total_cost decimal(15,2)
estimated_profit decimal(15,2)
estimated_margin_percent decimal(8,2)
estimated_hourly_return decimal(15,2)

actual_labor_hours decimal(10,2) nullable
actual_materials decimal(15,2) nullable
actual_distance_km decimal(10,2) nullable
actual_overhead_cost decimal(15,2) nullable

assistant_actual_days decimal(10,2) nullable
assistant_actual_hours decimal(10,2) nullable

actual_labor_cost decimal(15,2) nullable
actual_vehicle_cost decimal(15,2) nullable
actual_assistant_cost decimal(15,2) nullable
actual_total_cost decimal(15,2) nullable
actual_profit decimal(15,2) nullable
actual_margin_percent decimal(8,2) nullable
actual_hourly_rate decimal(15,2) nullable

completed_at timestamp nullable

deleted_at timestamp nullable
created_at
updated_at
```

Relationship:

```php
User hasMany Jobs
Job belongsTo User
```

Use SoftDeletes:

```php
use Illuminate\Database\Eloquent\SoftDeletes;
```

---

## 11. API / Routes

### Public Calculator

```text
GET  /calculator
POST /calculator/calculate
POST /calculator/store-guest-payload
```

### Auth

```text
GET  /login
POST /login
GET  /register
POST /register
POST /logout
```

### Dashboard & Jobs

```text
GET  /dashboard
GET  /jobs
POST /jobs
GET  /jobs/{id}
PUT  /jobs/{id}
POST /jobs/{id}/close
PUT  /jobs/{id}/actuals
DELETE /jobs/{id}
```

### Export

```text
GET /jobs/export/xlsx
GET /jobs/export/csv
```

### Settings

```text
GET  /settings
POST /settings
```

---

## 12. Calculation Service

Create dedicated service:

```php
App\Services\JobProfitCalculator
```

Methods:

```php
calculateEstimate(array $input, ?UserSetting $settings = null): array

calculateActual(Job $job, array $input): array

calculateTax(float $quotePrice, float $taxPercent): array

getOverheadCost(array $input, ?UserSetting $settings = null): float

getAssistantCost(array $input, string $mode): float
```

Rules:

- Backend calculation is source of truth.
- Vue can preview, but saved values must come from backend.
- Guest and logged-in calculators must use the same calculation service.
- Do not duplicate calculation logic in controllers.

---

## 13. Validation Rules

### Settings Validation

```text
currency_code: required string size:3
tax_country_code: required string size:2
tax_label: required string max:20
default_tax_percent: required numeric min:0
tax_technical_rate: nullable numeric min:0
tax_dpp_multiplier: nullable numeric min:0
use_country_default_tax: required boolean
target_hourly_rate: required numeric min:0
vehicle_cost_per_km: required numeric min:0
monthly_overhead: required numeric min:0
jobs_per_month: required integer min:1
assistant_daily_rate: nullable numeric min:0
assistant_hourly_rate: nullable numeric min:0
```

### Job Estimate Validation

```text
name: required string max:255
quote_price: required numeric min:0
tax_percent: nullable numeric min:0
estimated_labor_hours: required numeric min:0
estimated_materials: required numeric min:0
estimated_distance_km: required numeric min:0
use_default_overhead: required boolean
custom_overhead_amount: required_if use_default_overhead false numeric min:0
assistant_required: required boolean
assistant_method: required_if assistant_required true in:daily,hourly
assistant_estimated_days: required_if assistant_method daily numeric min:0
assistant_estimated_hours: required_if assistant_method hourly numeric min:0
```

### Job Close Validation

```text
actual_labor_hours: required numeric min:0
actual_materials: required numeric min:0
actual_distance_km: required numeric min:0
actual_overhead_cost: nullable numeric min:0
assistant_actual_days: required_if assistant_method daily numeric min:0
assistant_actual_hours: required_if assistant_method hourly numeric min:0
```

---

## 14. Technical Architecture

### Stack

- Laravel
- Eloquent ORM
- MySQL
- Vue
- Vite
- TailAdmin Laravel

### Recommended Architecture

```text
Laravel Routes / Controllers
↓
Form Requests for Validation
↓
Service Layer for Calculation
↓
Eloquent Models
↓
MySQL Database
↓
Vue Components for Interactive UI
↓
TailAdmin Layout / Styling
```

### Laravel

Use:

- Controllers for routes
- Form Requests for validation
- Policies or ownership checks
- Services for calculations
- Eloquent models
- SoftDeletes for jobs

### Vue

Use Vue for:

- Calculator form interactions
- Result card update
- Conditional assistant fields
- Conditional overhead override
- Dashboard filters/search if needed

### MySQL Data Types

Money:

```text
decimal(15,2)
```

Percentage:

```text
decimal(5,2)
```

Hours/days/km:

```text
decimal(10,2)
```

---

## 15. UI Copy — Bahasa Indonesia

### Navigation

| English | Indonesian |
|---|---|
| Dashboard | Dashboard |
| New Job | Pekerjaan Baru |
| Jobs | Daftar Pekerjaan |
| Settings | Pengaturan |
| Calculator | Kalkulator |

### Job Labels

| English | Indonesian |
|---|---|
| Job name | Nama pekerjaan |
| Quote price | Harga penawaran |
| Labor hours | Jam kerja |
| Materials | Biaya bahan |
| Mileage | Jarak tempuh |
| Vehicle cost | Biaya kendaraan |
| Assistant | Asisten |
| Overhead | Overhead |
| Tax | Pajak |
| Profit | Laba |
| Margin | Margin |
| Hourly return | Penghasilan per jam |
| Estimated | Estimasi |
| Actual | Aktual |
| Completed | Selesai |

### Result Copy

Jika rugi:

```text
Pekerjaan ini berpotensi rugi. Pertimbangkan menaikkan harga atau mengurangi biaya.
```

Jika di bawah target:

```text
Pekerjaan ini masih menghasilkan laba, tetapi belum mencapai target penghasilan per jam Anda.
```

Jika sesuai target:

```text
Pekerjaan ini memenuhi target penghasilan per jam Anda.
```

---

## 16. Success Metrics

### Activation Metrics

| Metric | Target |
|---|---:|
| Guest users who complete calculation | 60%+ |
| Users who click Login/Register after calculation | 15%+ |
| Users who complete settings | 80%+ |
| Users who create first saved job | 60%+ |

### Engagement Metrics

| Metric | Target |
|---|---:|
| Avg jobs created per active user | 3+ per month |
| % estimated jobs later closed | 40%+ |
| Repeat usage within 30 days | 30%+ |
| Users exporting XLSX/CSV | Track |

### Product Value Metrics

| Metric | Target |
|---|---:|
| Users identifying below-target jobs | Track |
| Avg profit variance estimate vs actual | Track |
| Avg hourly return across completed jobs | Track |
| % jobs below target hourly rate | Track |

### Quality Metrics

| Metric | Target |
|---|---:|
| Calculation error reports | 0 critical |
| Mobile usability issues | Low |
| Form completion time | < 2 minutes |
| Export failure rate | < 1% |

---

## 17. Acceptance Criteria

### Public Calculator

- User bisa menghitung tanpa login.
- Result tampil tanpa menyimpan data.
- Currency default IDR.
- Jarak menggunakan KM.
- Pajak default Indonesia mengikuti aturan berlaku.
- IDR tampil tanpa desimal.
- CTA login/register muncul setelah hasil.
- Pajak dihitung sebagai tambahan total tagihan, bukan laba.

### Guest-to-Save

- Guest bisa klik Login & Simpan.
- Guest payload disimpan di session.
- Setelah login/register, job otomatis tersimpan.
- User diarahkan ke Job Detail.
- Jika session expired, user melihat pesan yang jelas.

### Auth

- User wajib login untuk dashboard.
- User wajib login untuk menyimpan pekerjaan.
- User hanya bisa melihat datanya sendiri.

### Settings

- User bisa set currency.
- Default currency adalah IDR.
- User bisa set pajak default.
- User bisa set target hourly rate.
- User bisa set biaya kendaraan per KM.
- User bisa set overhead bulanan.
- User bisa set jumlah pekerjaan per bulan.
- User bisa set tarif asisten harian dan per jam.

### Jobs

- User bisa create job.
- User bisa override overhead per job.
- User bisa memilih asisten harian atau per jam.
- User bisa edit estimated job.
- User bisa close job.
- User bisa edit completed job.
- User bisa soft delete job.

### Dashboard

- Dashboard menampilkan semua jobs non-deleted.
- Dashboard punya filter semua/estimasi/selesai.
- Dashboard punya search by job name.
- Dashboard menampilkan KPI.
- Dashboard bisa export XLSX.
- Dashboard bisa export CSV.
- Export mengikuti search/filter.

### Mobile

- App usable pada lebar layar 360px.
- Forms menggunakan numeric keyboard untuk field angka.
- CTA utama terlihat jelas.
- Job list menggunakan card di mobile.
- Tidak ada table besar yang sulit dibaca di mobile.

---

## 18. QA Test Scenarios

### Scenario 1 — Profitable Job, IDR, No Assistant

Settings:

```text
currency = IDR
target_hourly_rate = 100000
vehicle_cost_per_km = 3000
monthly_overhead = 3000000
jobs_per_month = 20
default_tax_percent = 11
```

Job:

```text
quote_price = 2500000
estimated_labor_hours = 10
estimated_materials = 500000
estimated_distance_km = 20
assistant_required = false
use_default_overhead = true
```

Expected:

```text
labor cost = 1000000
vehicle cost = 60000
overhead = 150000
assistant cost = 0
total cost = 1710000
profit = 790000
margin = 31.60%
hourly return = 79000
tax = 275000
total invoice = 2775000
```

Interpretation:

```text
Di bawah target
```

Karena penghasilan per jam Rp 79.000 lebih kecil dari target Rp 100.000.

### Scenario 2 — Assistant Daily

Job:

```text
assistant_required = true
assistant_method = daily
assistant_daily_rate = 150000
assistant_estimated_days = 2
```

Expected:

```text
assistant cost = 300000
```

### Scenario 3 — Assistant Hourly

Job:

```text
assistant_required = true
assistant_method = hourly
assistant_hourly_rate = 25000
assistant_estimated_hours = 8
```

Expected:

```text
assistant cost = 200000
```

### Scenario 4 — Overhead Override

Settings default overhead:

```text
monthly_overhead = 3000000
jobs_per_month = 20
default overhead per job = 150000
```

Job override:

```text
use_default_overhead = false
custom_overhead_amount = 250000
```

Expected:

```text
estimated_overhead_cost = 250000
```

### Scenario 5 — Guest Login Save

1. Guest mengisi kalkulator.
2. Guest melihat hasil.
3. Guest klik Login & Simpan.
4. Guest login.
5. Sistem membuat job.
6. User diarahkan ke Job Detail.

Expected:

- Data input tidak hilang.
- Job tersimpan dengan status estimated.

### Scenario 6 — Export Filtered Jobs

Dashboard state:

```text
filter = completed
search = renovasi
```

Expected export:

```text
Only completed jobs where name contains renovasi
```

### Scenario 7 — Soft Delete

1. User delete job.
2. Job soft-deleted.
3. Job tidak muncul di dashboard.
4. Job tidak muncul di export.
5. Data masih ada di database.

---

## 19. Milestones & Sequencing

### Milestone 1 — Project Setup & Auth, XX weeks

Deliverables:

- Laravel project setup
- MySQL setup
- TailAdmin Laravel setup
- Vue + Vite setup
- Auth setup
- Mobile-first app shell
- Base navigation

Success criteria:

- User can register/login/logout.
- App shell works on mobile.
- Dashboard route is protected.

### Milestone 2 — Public Calculator, XX weeks

Deliverables:

- Public calculator route
- Calculator form
- Calculation service
- IDR default
- KM labels
- PPN default Indonesia
- Assistant daily/hourly logic
- Overhead input
- Result card

Success criteria:

- Guest can calculate without login.
- Results are accurate.
- IDR displays without decimals.

### Milestone 3 — Guest Login & Save, XX weeks

Deliverables:

- Session payload for guest calculation
- Login & Save CTA
- Register & Save CTA
- Auto-create job after auth
- Redirect to job detail

Success criteria:

- Guest calculation can be saved after login/register.
- Payload does not disappear during auth flow.

### Milestone 4 — Settings, XX weeks

Deliverables:

- User settings table
- Settings screen
- Currency setting
- Tax setting
- Vehicle cost per KM
- Target hourly rate
- Overhead settings
- Assistant daily/hourly rates

Success criteria:

- User can save and update settings.
- Settings are reused in job calculations.

### Milestone 5 — Saved Jobs & Job Detail, XX weeks

Deliverables:

- Jobs table
- Create job screen
- Save estimate
- Job detail
- Edit estimate
- Soft delete
- Ownership checks

Success criteria:

- User can create, view, edit, and delete jobs.
- User cannot access other users’ jobs.

### Milestone 6 — Close Job & Edit Completed Job, XX weeks

Deliverables:

- Close job screen
- Actual calculation
- Final result screen
- Estimate vs actual comparison
- Edit actuals
- Recalculate completed job

Success criteria:

- User can close a job.
- User can edit completed job.
- Dashboard metrics update correctly.

### Milestone 7 — Dashboard, Search, Export, XX weeks

Deliverables:

- Dashboard all jobs
- KPI cards
- Search by job name
- Status filters
- XLSX export
- CSV export
- Export respects filters/search

Success criteria:

- Dashboard is usable on mobile.
- Export output is accurate.
- Export excludes soft-deleted jobs.

### Milestone 8 — QA & Handover, XX weeks

Deliverables:

- Calculation QA
- Mobile QA
- Auth/security QA
- Export QA
- Source code handover
- Setup documentation
- Known limitations

Success criteria:

- App is ready to use.
- Source code and documentation are complete.

---

## 20. Handover Requirements

Developer must provide:

1. Source code repository or ZIP.
2. Database migration files.
3. `.env.example`.
4. Setup instructions.
5. Build instructions.
6. Basic deployment notes.
7. Test user credentials.
8. Explanation of calculation logic.
9. List of editable files/components.
10. Export implementation notes.
11. Known limitations.

### Basic Setup Commands

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Production build:

```bash
npm run build
```

Export package:

```bash
composer require maatwebsite/excel
```

---

## 21. Final MVP Scope

### Must Have

- Public calculator tanpa login
- Login/register wajib untuk save dan dashboard
- Guest calculation → login/register → save job
- Default currency IDR
- Currency bisa diganti di Settings
- IDR tampil tanpa desimal
- Satuan jarak KM
- Pajak default Indonesia mengikuti aturan berlaku
- Settings
- New job
- Job detail
- Edit job
- Close job
- Edit completed job
- Soft delete job
- Dashboard semua jobs
- Search dashboard by job name
- Filter dashboard by status
- Export XLSX
- Export CSV
- Laravel + Eloquent + MySQL
- Vue + Vite
- TailAdmin Laravel
- Source code handover
- Basic setup documentation

### Should Have

- Estimate vs actual comparison
- Color-coded result status
- Empty states
- Recent jobs list
- Clean mobile navigation
- Pagination or load more on dashboard

### Could Have Later

- Export PDF
- Invoice
- Customer database
- Charts
- Advanced tax categories
- Accounting integration
- Job templates
- Quote recommendation
- Offline support
- PWA install prompt
- Restore deleted jobs UI
- Audit log

### Not MVP

- Payment gateway
- e-Faktur integration
- Payroll
- Inventory
- Team permissions
- Currency conversion otomatis
- AI pricing recommendation

---

## 22. Final Product Recommendation

Produk ini harus dibangun sebagai **alat keputusan profit pekerjaan**, bukan accounting app.

Prioritas paling penting:

1. Kalkulasi harus akurat.
2. Guest calculation harus cepat dan frictionless.
3. Login & Save harus mulus.
4. Dashboard harus mudah dipahami di mobile.
5. Export XLSX/CSV harus mengikuti filter/search.
6. Pajak harus configurable, bukan hardcode permanen.

Fitur paling bernilai dalam MVP ini adalah kombinasi:

```text
Public calculator + saved dashboard + estimate vs actual + export
```

Itu sudah cukup kuat untuk dipakai user nyata, sambil tetap menjaga scope tetap ramping dan praktis.


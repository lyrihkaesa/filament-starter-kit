---
trigger: always_on
description: Enforces strict UTC database storage, UI timezone conversion, and UTC boundary queries across the application.
---

# Standar Timezone & UTC

Aturan ini bersifat **baku dan tunggal** agar tidak ada ambiguitas antara storage database, logika backend, dan tampilan UI.

## 1. Database & Backend Storage: 100% UTC
- `config('app.timezone')` wajib `'UTC'`.
- **Semua kolom `timestamp` dan `datetime` di database WAJIB disimpan dalam UTC** (misalnya `created_at`, `updated_at`, `published_at`, `expires_at`).
- Semua timestamp JSON/API sebaiknya dikembalikan dalam format ISO 8601 UTC (`toIso8601ZuluString()` / default Laravel UTC serialization).
- **Pengecualian kolom `DATE` murni**: Kolom bertipe `date` tanpa jam (misalnya `birth_date`) merepresentasikan tanggal kalender lokal dan tidak dikonversi ke UTC.

## 2. Tampilan & Input UI
- Jangan pernah hardcode offset atau timezone tertentu di logika bisnis backend (seperti men-set `date_default_timezone_set`).
- Biarkan backend bekerja penuh dalam `'UTC'`, dan lakukan konversi ke timezone user/aplikasi hanya di layer tampilan UI (Filament `->timezone(...)` atau `FilamentTimezone::set(...)` jika diaktifkan) atau di client.
- Di tabel Filament (`TextColumn`), gunakan `->dateTime(...)` untuk kolom datetime UTC agar konversi timezone panel berjalan konsisten.

## 3. Query Rentang Tanggal (Boundary Queries)
- Saat memfilter kolom datetime UTC berdasarkan tanggal lokal user (misalnya filter tanggal dari-sampai):
  - Konversi awal hari (`startOfDay()`) dan akhir hari (`endOfDay()`) di timezone lokal user terlebih dahulu, lalu ubah ke `->utc()` sebelum dikirim ke query `whereBetween` / `where('>=', ...)` / `where('<=', ...)`.
  - Hindari `whereDate('created_at', $localDate)` pada kolom UTC bila ada perbedaan hari akibat offset timezone.

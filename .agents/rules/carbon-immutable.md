---
trigger: model_decision
description: when handling date and time objects, model date casts, or Carbon instances
---

# Carbon — Gunakan CarbonImmutable

## Use When
- Mendeklarasikan tipe tanggal/waktu di PHPDoc model (`@property`).
- Mendeklarasikan parameter fungsi/closure yang menerima tanggal dari Eloquent.
- Membuat instance tanggal baru di dalam kode aplikasi.
- Mengimport class tanggal untuk digunakan di PHP.

## Aturan

**Selalu gunakan `Carbon\CarbonImmutable`, bukan `Illuminate\Support\Carbon`.**

```php
// ✅ Benar
use Carbon\CarbonImmutable;

/** @property ?CarbonImmutable $created_at */
$date = CarbonImmutable::now()->addDays(7);
fn (?CarbonImmutable $state): ?string => ...

// ❌ Salah
use Illuminate\Support\Carbon;
use Carbon\Carbon;

/** @property ?Carbon $created_at */
$date = Carbon::now()->addDays(7);
```

## Alasan

- `Illuminate\Support\Carbon` memperluas `Carbon\Carbon` (mutable) — operasi seperti `addDays()` **memodifikasi objek aslinya**, menyebabkan bug yang sulit dilacak.
- `CarbonImmutable` **selalu mengembalikan instance baru** — operasi date tidak pernah mengubah objek asal.
- PHPStan bisa membedakan `Carbon` dan `CarbonImmutable` — menggunakan tipe yang tepat menghilangkan ambiguitas dan memungkinkan error detection yang lebih akurat.
- `AppServiceProvider` mengonfigurasi `Date::use(CarbonImmutable::class)`, sehingga Eloquent `'datetime'` cast mengembalikan `CarbonImmutable`.

## Import yang Benar

```php
use Carbon\CarbonImmutable;  // ✅ selalu ini
```

## Di PHPDoc Model

```php
/**
 * @property ?CarbonImmutable $created_at
 * @property ?CarbonImmutable $updated_at
 * @property ?CarbonImmutable $deleted_at
 */
```

## Di Closure / Type Hint

```php
->color(fn (?CarbonImmutable $state): ?string => $state?->isPast() ? 'danger' : null)
```

## Membuat Instance Baru

```php
CarbonImmutable::now()               // ✅
CarbonImmutable::now()->addDays(7)   // ✅ — mengembalikan instance baru
CarbonImmutable::parse('2026-01-01') // ✅
```

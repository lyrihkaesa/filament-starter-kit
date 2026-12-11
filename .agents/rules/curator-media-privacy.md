---
trigger: model_decision
description: when uploading, querying, deleting, or managing media files, curator privacy levels, or media usage tracking
---

# Curator Media Privacy & Access Control Rules

## Use When
- Mengunggah, mengelola, melakukan query, atau menghapus file media via Awcodes Curator / `App\Models\CuratorMedia`.
- Mengonfigurasi privacy level dan storage visibility.
- Menulis policy, scope, atau form yang berkaitan dengan aset media.

---

## 1. Ownership & Permission Scoping (`CuratorMediaScope`)

- Model: `App\Models\CuratorMedia` (table: `curator`).
- Setiap media yang diunggah mencatat `created_by` dan `privacy`.
- Global Scope: `App\Query\CuratorMediaScope` membatasi daftar media agar user hanya melihat media miliknya sendiri (`created_by = $user->id`), kecuali memiliki permission `View:CuratorMedia` (atau `super_admin` via Shield `Gate::before`).

---

## 2. Three Privacy Levels (`App\Enums\Privacy`)

| Mode | Value | Visible To | Storage Visibility |
| :--- | :--- | :--- | :---: |
| **Private** | `'private'` | Hanya pengunggah (`created_by`) & admin berizin. | `private` |
| **Member** | `'member'` | Semua pengguna yang sudah terautentikasi (login). | `private` |
| **Public** | `'public'` | Semua orang (termasuk tamu yang belum login). | `public` |

- Untuk aset privat (`private`, `member`), akses file harus melalui temporary signed URL atau endpoint otorisasi yang sesuai, jangan mengekspos path disk secara publik.

---

## 3. Media Usage Tracking (`SyncMediaUsageAction`)

- **Tujuan**: Memastikan setiap media yang dipakai oleh model lain (misalnya `User` avatar, `Post` thumbnail) terlacak di tabel `curator_media_usages` agar media yang masih digunakan tidak terhapus sembarangan.
- **Aturan Implementasi**:
  1. Setiap model yang memiliki kolom referensi media (`*_curator_id`) wajib menyinkronkan pemakaiannya via `App\Actions\Media\SyncMediaUsageAction`.
  2. Panggil `SyncMediaUsageAction` secara eksplisit di Action:
     - `Create...Action`: panggil `$syncMediaUsageAction->handle($model, 'field_curator_id', $model->field_curator_id)`.
     - `Update...Action`: jika kolom media berubah atau ada di payload, panggil `$syncMediaUsageAction->handle($model, 'field_curator_id', $model->field_curator_id)`.
     - `Delete...Action`: panggil `$syncMediaUsageAction->handle($model, 'field_curator_id', null)`.
  3. Daftarkan model baru pada `App\Actions\Media\ListCuratorMediaUsagesAction` agar daftar lokasi penggunaan media di Curator menampilkan label dan tautan yang jelas.

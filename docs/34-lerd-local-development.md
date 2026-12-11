# Local Development dengan Lerd (Linux, macOS, Windows)

Starter kit ini sudah dilengkapi konfigurasi dasar untuk **Lerd** (`.lerd.yaml` dan `.php-version`), sehingga developer dapat langsung menjalankan project di **Linux**, **macOS**, maupun **Windows (WSL2)** dengan versi PHP, Nginx, HTTPS, dan service pendukung yang konsisten.

---

## 1. Apa itu Lerd?

**Lerd** adalah local PHP development environment berbasis **rootless Podman** (tanpa Docker Desktop maupun konfigurasi virtual host manual). Fitur utamanya:

- Domain otomatis `*.test` (atau `*.localhost` jika DNS mode dimatikan)
- HTTPS/TLS lokal dengan satu perintah (`lerd secure`)
- Isolasi versi PHP per project via `.php-version` / `.lerd.yaml`
- Service bawaan dalam container (`postgres`, `mysql`, `redis`, `mailpit`, `rustfs`, dll.)
- Background workers (`queue`, `schedule`, `vite`)

---

## 2. Instalasi Lerd per Sistem Operasi

### Linux

Jalankan script instalasi resmi Lerd di terminal:

```bash
curl -fsSL https://lerd.sh/install.sh | bash
```

### macOS

Jalankan script instalasi yang sama di terminal macOS:

```bash
curl -fsSL https://lerd.sh/install.sh | bash
```

> **Catatan macOS:** Jika menggunakan container kustom dengan file watcher (seperti Vite), aktifkan polling bila hot-reload tidak terdeteksi karena keterbatasan `inotify` di virtiofs.

### Windows (via WSL2)

Lerd menggunakan container rootless Linux (Podman), sehingga di Windows **wajib dijalankan di dalam WSL2** (misalnya Ubuntu di WSL2):

1. Pastikan **WSL2** sudah aktif dan terinstall distro Linux (seperti Ubuntu).
2. Buka terminal **WSL2** (bukan PowerShell/CMD biasa).
3. Clone atau simpan project di filesystem Linux WSL2 (misalnya `~/Projects/filament-starter-kit`) agar performa I/O optimal.
4. Jalankan instalasi Lerd di dalam WSL2:

```bash
curl -fsSL https://lerd.sh/install.sh | bash
```

---

## 3. Setup Starter Kit dengan Lerd

### A. Clone & Install Dependency

```bash
git clone <url-repo-anda> my-app
cd my-app
composer install
npm install
npm run build
```

### B. Daftarkan Project ke Lerd

Jalankan salah satu cara berikut:

- **Link satu project:**

```bash
lerd link
```

- **Atau park seluruh folder project** (cukup sekali untuk folder induk, misalnya `~/Projects`):

```bash
cd ~/Projects
lerd park
```

Project akan otomatis dapat diakses di `filament-starter-kit.test` (atau sesuai nama folder/domain yang di-link).

### C. Aktifkan HTTPS (Wajib untuk Starter Kit Ini)

Di `app/Providers/AppServiceProvider.php`, aplikasi ini memanggil `URL::forceHttps()`. Jika TLS belum aktif di Lerd, browser akan menampilkan error `ERR_SSL_UNRECOGNIZED_NAME_ALERT`.

Aktifkan TLS dengan:

```bash
lerd secure
```

Setelah itu akses melalui `https://filament-starter-kit.test`.

### D. Setup Database & Environment

Project ini mendukung **PostgreSQL** maupun **SQLite** di Lerd:

- **Menggunakan PostgreSQL (sesuai `.lerd.yaml`):**

```bash
lerd db set postgres
```

Perintah di atas otomatis:
- Menyalakan service `postgres` (dan service terdeteksi lain seperti `redis`, `mailpit`, `rustfs`)
- Membuat database project dan database `_testing`
- Menulis koneksi yang sesuai ke `.env` (dengan host container `lerd-postgres`, bukan `127.0.0.1`)

- **Atau menggunakan SQLite (ringan tanpa service database):**

```bash
lerd db set sqlite
```

Lalu jalankan migrasi dan seeder:

```bash
lerd artisan migrate:fresh --seed
```

---

## 4. Command Harian di Lerd

Gunakan prefix `lerd` agar perintah berjalan di container PHP yang sesuai dengan `.php-version` (`8.5`):

```bash
# Artisan & Composer
lerd artisan migrate
lerd artisan tinker
lerd composer update

# Menyalakan worker (queue, schedule, vite HMR)
lerd queue:start
lerd schedule:start
lerd vite:start

# Cek status site, service, dan worker
lerd status
```

---

## 5. Catatan Penting untuk Starter Kit Ini

### Memory Limit saat Menjalankan Pest / PHPStan

Default `memory_limit` PHP CLI di Lerd adalah `128M`, sedangkan test suite Pest (360+ test dengan Filament & Livewire) membutuhkan memori lebih besar agar tidak terkena `Allowed memory size exhausted`.

Pilih salah satu:

1. **Jalankan dengan flag `-d memory_limit=512M`:**

```bash
lerd composer exec -- php -d memory_limit=512M vendor/bin/pest --compact
lerd composer exec -- php -d memory_limit=512M vendor/bin/pest --type-coverage --min=100
```

2. **Atau naikkan `memory_limit` secara permanen di Lerd:**

```bash
lerd php:ini shared
```

Lalu uncomment `memory_limit = 512M` pada konfigurasi PHP shared Lerd.

### Override Konfigurasi Lokal (`.lerd.local.yaml`)

File `.lerd.yaml` di-commit ke repository sebagai konfigurasi standar project. Jika kamu ingin mengubah setting khusus mesinmu (misalnya domain tambahan, isolasi DB per branch, atau override worker), simpan di `.lerd.local.yaml` yang sudah masuk `.gitignore`.

---
trigger: model_decision
description: Writing or refactoring PHP classes, Filament Resources/Tables, and Blade templates.
---

# IDE Compatibility & Code Style Conventions

## 1. Filament UI Components

- **Deprecated `TagsColumn`**: Gunakan `Filament\Tables\Columns\TextColumn` dengan `->badge()` dan `->separator(',')` alih-alih `TagsColumn`.
- **Deprecated `Placeholder`**: Di Filament v5 form/action schema, `Placeholder` sudah deprecated. Gunakan `Filament\Infolists\Components\TextEntry` dengan `->state(...)` alih-alih `Filament\Forms\Components\Placeholder` dengan `->content(...)`.
- **Action Organization**: Kelompokkan beberapa tombol row action menggunakan `Filament\Actions\ActionGroup` agar baris tabel tidak terlalu padat.
- **Table Modularization**: Pecah method `configure(Table $table)` yang besar menjadi private static method terpisah (`columns()`, `filters()`, `recordActions()`, `toolbarActions()`). Ini mencegah warning kedalaman tipe di IDE (seperti Intelephense) dan menjaga kode tetap bersih.

## 2. Tailwind CSS v4 Syntax in Blade Templates

- Gunakan sintaks linear gradient Tailwind v4: `bg-linear-to-r`, `bg-linear-to-tr`, `bg-linear-to-br` alih-alih `bg-gradient-to-*`.
- Utamakan token skala native Tailwind v4 dibanding nilai piksel arbitrer:
  - `w-125` / `h-125` alih-alih `w-[500px]` / `h-[500px]` (`125 * 4px = 500px`).
  - `w-md` alih-alih `w-[448px]`.
  - `leading-5` alih-alih `leading-[20px]`.
  - `aspect-16/10` alih-alih `aspect-[16/10]`.
- **LARANGAN KERAS: JANGAN PERNAH gunakan `cdn.tailwindcss.com`**:
  - Jangan menyertakan `<script src="https://cdn.tailwindcss.com"></script>` atau script `tailwind.config = ...` di Blade template mana pun.
  - Selalu gunakan `@vite(['resources/css/app.css'])` dengan konfigurasi tema Tailwind v4 (`@theme`) di `resources/css/app.css`.

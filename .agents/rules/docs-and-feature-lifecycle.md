---
trigger: model_decision
description: when planning, starting, implementing, refactoring, or verifying any feature or architectural change
---

# Feature Lifecycle & Documentation Protocol

## Core Principle
- **Rules Stay Lean**: Jangan membuat file `.agents/rules/` terpisah untuk setiap fitur bisnis individual. Dokumentasi fitur, arsitektur, dan panduan teknis disimpan di `docs/` (dengan nomor urut `NN-nama-topik.md` dan ditautkan di `README.md`).
- **Docusaurus / MDX Compliance**: Setiap kali membuat atau mengubah file di `docs/`, patuhi aturan di `.agents/rules/docusaurus-mdx.md` agar kompatibel dengan build Docusaurus.

## Pre-Flight Check (Sebelum Menulis Kode)
1. **Periksa Dokumentasi & Rules Terkait**:
   - Baca dokumen relevan di `docs/` (misalnya `01-architecture-overview.md`, `02-action-pattern.md`, `03-query-pattern.md`) sebelum mengubah pola arsitektur.
   - Cek `.agents/rules/` yang berlaku untuk domain kode yang akan disentuh (`action-pattern.md`, `eloquent-query-pattern.md`, `roles-permissions.md`, dll.).
2. **Verifikasi Invariant**:
   - Pastikan mutasi tetap berada di `app/Actions`, query read di scope/builder, dan authorization lewat Policy/Shield.

## Post-Flight Check (Setelah Implementasi)
1. Jalankan verifikasi kualitas (`pest`, `phpstan`, `pint`, `rector` sesuai cakupan perubahan).
2. Jika ada perubahan arsitektur, command baru, atau fitur baru yang berdampak ke developer lain, perbarui dokumentasi terkait di `docs/` dan tautannya di `README.md`.

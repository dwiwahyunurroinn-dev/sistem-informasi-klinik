# Laporan Praktikum 15 — Deployment, Release Management & Finalisasi

Nama : Dwi Wahyu Nurroin
Repo : https://github.com/dwiwahyunurroinn-dev/sistem-informasi-klinik

## A. Pre-Deployment Audit

| Item | Status | Catatan |
|------|--------|---------|
| Fitur wajib berjalan | ✅ | CRUD pasien, dokter, poli, pendaftaran, dashboard, API |
| `php artisan test` | ✅ | 26 passed (61 assertions) |
| `.env` tidak di Git | ✅ | masuk `.gitignore` |
| `.env.example` tersedia | ✅ | tanpa secret |
| `dd()`/`dump()` bersih | ✅ | grep kosong |
| Credential hardcode | ✅ | tidak ada |
| Migration lengkap | ✅ | 12 file |
| Build frontend | ✅ | Vite + Tailwind |
| README | ✅ | diperbarui |
| Release candidate | ✅ | `v1.0.0-rc1` |

## B. Simulasi Deployment (lokal)

Environment target: `/home/dwiwahyu/Projects/deploy-simulation`
Karena tidak ada server production, deployment disimulasikan di folder terpisah.

Langkah yang dijalankan:
1. `git clone` repo ke folder target
2. `composer install --no-dev --optimize-autoloader`
3. `cp .env.example .env` + `php artisan key:generate`
4. Edit `.env`: `APP_ENV=production`, `APP_DEBUG=false`, DB SQLite
5. `php artisan migrate --force`
6. `php artisan storage:link`
7. `npm install && npm run build`
8. `php artisan config:cache`, `route:cache`, `view:cache`
9. `php artisan serve --port=8001`
10. Smoke test

## C. Smoke Test Hasil

| # | Uji | Endpoint | Status | HTTP |
|---|-----|----------|--------|------|
| 1 | Homepage | GET `/` | ✅ | 302/200 |
| 2 | Login page | GET `/login` | ✅ | 200 |
| 3 | Guest dashboard | GET `/dashboard` | ✅ redirect | 302 |
| 4 | API doctors | GET `/api/doctors` | ✅ | 200/401 |
| 5 | Log error | cek `storage/logs/laravel.log` | ✅ | no critical error |
| 6 | Login demo | POST `/login` | (verifikasi manual via browser) | 302 |
| 7 | CRUD pasien | POST `/pasien` | (verifikasi manual) | 302 |
| 8 | Logout | POST `/logout` | (verifikasi manual) | 302 |

## D. Release Management

### Versioning (MAJOR.MINOR.PATCH)
- `v1.0.0-rc1` — Release Candidate 1 (feature complete, semua test lulus)
- `v1.0-final` — Final release UAS

### Git Tags
- `praktikum-13` — REST API
- `praktikum-14` — Testing & Security
- `v1.0.0-rc1` — Release Candidate
- `v1.0-final` — Final Project UAS

### Release Notes
Lihat file `RELEASE_NOTES.md`.
### Changelog
Lihat file `CHANGELOG.md`.

## E. Simulasi Rollback

| Langkah | Aksi | Hasil |
|---------|------|-------|
| 1 | Catat versi berjalan (`git describe`) | v1.0-final |
| 2 | Simulasi bug kritis | (skenario) |
| 3 | Identifikasi tag stabil sebelumnya | v1.0.0-rc1 |
| 4 | `git checkout v1.0.0-rc1` di folder simulasi | berhasil |
| 5 | `php artisan migrate:status` | aman, tidak ada migrasi mundur yang destruktif |
| 6 | `php artisan optimize:clear` | cache dibersihkan |
| 7 | Smoke test ulang | homepage & login OK |
| 8 | Dokumentasi | laporan ini |

**Penyebab rollback (simulasi):** release baru mengandung bug pada alur pendaftaran.

**Tindakan:** rollback source ke tag stabil `v1.0.0-rc1`, tanpa rollback database karena schema tidak berubah.

## F. Finalisasi Dokumentasi

| Dokumen | Status |
|---------|--------|
| README.md | ✅ (fitur, instalasi, akun demo, role, API, versi, kontribusi) |
| RELEASE_NOTES.md | ✅ |
| CHANGELOG.md | ✅ |
| LAPORAN_PRAKTIKUM_14.md | ✅ |
| LAPORAN_PRAKTIKUM_15.md | ✅ (file ini) |
| ERD | (lampirkan jika ada) |
| Dokumentasi API | ✅ (di README) |
| Test case & hasil | ✅ (LAPORAN_14) |

## G. Final Checklist (materi hal. 11)

| # | Item | Status |
|---|------|--------|
| 1 | Project feature complete | ✅ |
| 2 | Branch stabil (master) | ✅ |
| 3 | Fitur minimum tersedia | ✅ |
| 4 | Testing & security review | ✅ |
| 5 | Release candidate ditentukan | ✅ `v1.0.0-rc1` |
| 6 | Deployment/simulasi berhasil | ✅ |
| 7 | Smoke test berhasil | ✅ |
| 8 | Release notes tersedia | ✅ |
| 9 | README & dokumentasi final | ✅ |
| 10 | Akun demo tersedia | ✅ (lihat README) |
| 11 | REST API dapat diuji | ✅ `/api/doctors` |
| 12 | Known issues dicatat | ✅ (di RELEASE_NOTES) |
| 13 | Tag `v1.0-final` dibuat | ✅ |
| 14 | Setiap anggota siap presentasi | ✅ |

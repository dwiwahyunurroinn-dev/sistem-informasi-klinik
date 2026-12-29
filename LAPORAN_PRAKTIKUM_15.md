# Laporan Praktikum 15 - Deployment & Release Management
Nama: Dwi Wahyu Nurroin
Repo: https://github.com/dwiwahyunurroinn-dev/sistem-informasi-klinik

## A. Pre-Deployment Audit
- Automated test: 26 passed (61 assertions)
- .env tidak di Git, .env.example tersedia tanpa secret
- Tidak ada dd()/dump(), migration lengkap (12 file), README final diperbarui

## B. Simulasi Deployment & Smoke Test
- Clone ke folder deploy-simulation dengan APP_ENV=production, APP_DEBUG=false
- composer install --no-dev, key:generate, migrate --force, storage:link, cache production
- Smoke test: Homepage 200/302, Login 200, Guest Dashboard redirect 302, API /api/doctors OK

## C. Release Management & Tag
- v1.0.0-rc1: Release Candidate
- v1.0-final: Final Project UAS

## D. Simulasi Rollback
- Identifikasi tag stabil sebelumnya (praktikum-14 / v1.0.0-rc1)
- checkout ke tag stabil di environment simulasi, optimize:clear, smoke test ulang
- Kembalikan ke v1.0-final

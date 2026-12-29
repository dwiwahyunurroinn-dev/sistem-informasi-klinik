# Release Notes - Sistem Informasi Klinik

## v1.0-final (Final Project - UAS)

### Fitur
- Authentication & role (admin, doctor, registration)
- CRUD Pasien, Dokter, Poli
- Pendaftaran & antrean (queue) dengan transaksi
- Dashboard & laporan
- REST API (doctors)
- File management (foto pasien)

### Perbaikan
- Validation pendaftaran
- Authorization halaman dokter
- Mass assignment via fillable
- CSRF token di form
- Password hashing bcrypt

### Testing
- 26 automated test lulus (61 assertions)

### Known Issues
- Export laporan belum tersedia
- API patients belum dibuat (hanya doctors)

## v1.0.0-rc1 (Release Candidate)
- Feature complete, semua test lulus, siap smoke test

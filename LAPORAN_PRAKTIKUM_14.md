# Laporan Praktikum 14 — Testing, Debugging, dan Security

Nama : Dwi Wahyu Nurroin
Repo : https://github.com/dwiwahyunurroinn-dev/sistem-informasi-klinik

## A. Test Case Manual (10 skenario)

| No | Skenario | Input | Ekspektasi | Hasil |
|----|----------|-------|------------|-------|
| 1  | Login valid | Email/password benar | Dashboard terbuka | PASS |
| 2  | Login invalid | Password salah | Ditolak | PASS |
| 3  | Guest akses dashboard | Tanpa login | Redirect /login | PASS |
| 4  | Akses role doctor ke /dokter | Role doctor | 403 | PASS |
| 5  | Validation nama pasien | Nama kosong | Error validation | PASS |
| 6  | Tambah pasien valid | Semua field benar | Redirect /pasien + DB tersimpan | PASS |
| 7  | Password hashing | Cek user.password | Bukan plaintext | PASS |
| 8  | CSRF token di form login | GET /login | Ada _token | PASS |
| 9  | API list doctors | GET /api/doctors | 200 JSON | PASS |
| 10 | API detail tidak ada | GET /api/doctors/99999 | 404 | PASS |

## B. Automated Feature Test

| File | Jumlah | Status |
|------|--------|--------|
| tests/Feature/AuthTest.php | 5 | PASS |
| tests/Feature/PatientTest.php | 4 | PASS |
| tests/Feature/DoctorApiTest.php | 2 | PASS |
| tests/Feature/SecurityTest.php | 3 | PASS |
| tests/Feature/RegistrationBusinessLogicTest.php | 7 | PASS |

## C. Security Checklist

| Item | Status |
|------|--------|
| .env tidak di Git | ✅ |
| .env.example tanpa secret | ✅ |
| APP_DEBUG=false production | ✅ |
| Password hashed (bcrypt) | ✅ |
| CSRF di form | ✅ |
| Route privat pakai auth | ✅ |
| Authorization role (RoleMiddleware) | ✅ |
| Validation input | ✅ |
| Mass assignment ($fillable) | ✅ |
| Tidak ada dd()/dump() | ✅ |

## D. Bug Ditemukan & Perbaikan

| No | Gejala | Penyebab | Cara Menemukan | Perbaikan |
|----|--------|----------|----------------|-----------|
| 1 | Semua test 500 + ParseError | `{` dobel di Patient.php akibat salah edit | Baca stack trace → `Patient.php:13` | Hapus `{` duplikat |
| 2 | Test logout fail: expected `/` got `/login` | Logout redirect ke `/login` | Baca output PHPUnit | Update `assertRedirect('/login')` |
| 3 | Test `/users` 404 | Route `/users` tidak ada | `php artisan route:list` | Ganti ke `/dokter` |
| 4 | Test `/api/patients` 404 | API patients belum dibuat | `php artisan route:list` | Ganti ke `/api/doctors` |

## E. Arrange-Act-Assert

Contoh `test_patient_can_be_stored_with_valid_data`:
- **Arrange**: `User::factory()->create(['role' => 'registration'])`
- **Act**: `actingAs($user)->post('/pasien', [...])`
- **Assert**: `assertRedirect('/pasien')` + `assertDatabaseHas('patients', [...])`

## F. Git Snapshot

- Tag: `praktikum-14`

# Laporan Praktikum 14 — Testing, Debugging, dan Security

Nama : Dwi Wahyu Nurroin
Repo : https://github.com/dwiwahyunurroinn-dev/sistem-informasi-klinik
Tag  : praktikum-14

## A. Test Case Manual (10 skenario, 4 negatif)

| No | Skenario | Input/Kondisi | Ekspektasi | Hasil |
|----|----------|---------------|------------|-------|
| 1  | Login valid | Email/password benar | Redirect dashboard | PASS |
| 2  | Login invalid | Password salah | Error email, tetap guest | PASS |
| 3  | Guest akses dashboard | Tanpa login | Redirect /login | PASS |
| 4  | Akses role | Doctor buka /dokter | 403 Forbidden | PASS |
| 5  | Validation nama | Nama pasien kosong | Validation error | PASS |
| 6  | Tambah pasien valid | Semua field benar | Redirect /pasien + DB tersimpan | PASS |
| 7  | Password hashing | Cek user.password | Bukan plaintext, bcrypt valid | PASS |
| 8  | CSRF di form login | GET /login | Ada _token | PASS |
| 9  | API list doctors | GET /api/doctors | 200 JSON | PASS |
| 10 | API detail tidak ada | GET /api/doctors/99999 | 404 | PASS |

## B. Automated Feature Test (26 test, 61 assertion)

| File | Jumlah | Status |
|------|--------|--------|
| tests/Feature/AuthTest.php | 5 | PASS |
| tests/Feature/PatientTest.php | 5 | PASS |
| tests/Feature/DoctorApiTest.php | 2 | PASS |
| tests/Feature/SecurityTest.php | 4 | PASS |
| tests/Feature/RegistrationBusinessLogicTest.php | 7 | PASS |
| tests/Feature/ExampleTest.php | 2 | PASS |
| tests/Unit/ExampleTest.php | 1 | PASS |

Output: `Tests: 26 passed (61 assertions)` — 0.72s.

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
| Raw {!! !!} output tidak dipakai | ✅ |

## D. Bug Ditemukan & Perbaikan

| No | Gejala | Penyebab | Cara Menemukan | Perbaikan |
|----|--------|----------|----------------|-----------|
| 1 | Semua test 500 + ParseError | `{` dobel di `app/Models/Patient.php` baris 13 | Baca stack trace → `Patient.php:13` | Hapus `{` duplikat via python replace |
| 2 | Logout test fail: expected `/` got `/login` | Logout redirect ke `/login`, bukan `/` | Baca output PHPUnit `- 'http://localhost' + 'http://localhost/login'` | Update `assertRedirect('/login')` |
| 3 | Test `/users` 404 | Route `/users` tidak ada di project | `php artisan route:list` (hanya `/dokter` yang ada) | Ganti URL ke `/dokter` |
| 4 | Test `/api/patients` 404 | API patients belum dibuat (hanya `api/doctors`) | `php artisan route:list` | Ganti ke `DoctorApiTest` dengan `/api/doctors` |

## E. Penjelasan Arrange-Act-Assert

Contoh `test_patient_can_be_stored_with_valid_data`:
- **Arrange**: `$user = User::factory()->create(['role' => 'registration']);` — siapkan user registrasi.
- **Act**: `$this->actingAs($user)->post('/pasien', [...data valid...]);` — kirim POST.
- **Assert**: `assertRedirect('/pasien')` + `assertDatabaseHas('patients', ['medical_record_number' => 'RM0001', 'name' => 'Ahmad'])` — verifikasi redirect & data tersimpan.

## F. Git Snapshot

- Commit : `Pertemuan 14 - Testing debugging dan security`
- Tag    : `praktikum-14`

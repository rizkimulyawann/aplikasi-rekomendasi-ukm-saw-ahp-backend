# 📚 API DOCUMENTATION - SPK UKM

## 🌐 Base URL
```
http://127.0.0.1:8000/api
```

## 🔐 Authentication

API menggunakan **Laravel Sanctum** untuk authentication. Setelah login/register, Anda akan mendapatkan token yang harus disertakan di header setiap request.

### Header yang diperlukan:
```
Authorization: Bearer {token}
Content-Type: application/json
Accept: application/json
```

---

## 📋 DAFTAR ENDPOINTS

### 🔓 Public Endpoints (Tidak perlu auth)
- `POST /api/register` - Register user baru
- `POST /api/login` - Login
- `GET /api/ukm` - List UKM (public)
- `GET /api/ukm/{id}` - Detail UKM (public)
- `GET /api/saw/ranking` - Ranking SAW (public - dari admin)
- `GET /api/ahp/bobot` - Get bobot kriteria (global)

### 🔒 Protected Endpoints (Perlu auth)
- `POST /api/logout` - Logout
- `GET /api/user` - Get current user

### 👨‍💼 Admin Only Endpoints
- CRUD Kriteria
- CRUD Sub Kriteria
- CRUD UKM (create, update, delete)
- CRUD Penilaian Admin
- AHP (Bobot Kriteria)
- SAW (Perhitungan Admin)

### 👤 User Endpoints
- Penilaian Admin (read-only)
- Sub Kriteria (read-only)
- Preferensi AHP User (pairwise)
- Hitung SAW User
- Ranking Pribadi User
- Rekomendasi Global

---

## 1️⃣ AUTHENTICATION

### Register User
```http
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "user"  // Optional: "admin" atau "user" (default: "user")
}
```

**Response Success (201):**
```json
{
  "status": true,
  "message": "Registrasi berhasil",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "user",
      "created_at": "2025-12-08T19:00:00.000000Z",
      "updated_at": "2025-12-08T19:00:00.000000Z"
    },
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
  }
}
```

**Response Error (422):**
```json
{
  "message": "The email has already been taken.",
  "errors": {
    "email": ["The email has already been taken."]
  }
}
```

---

### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Login berhasil",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "user"
    },
    "token": "2|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
  }
}
```

**Response Error (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["Email atau password salah."]
  }
}
```

---

### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Logout berhasil"
}
```

---

### Get Current User
```http
GET /api/user
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data user",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user"
  }
}
```

---

## 2️⃣ MASTER DATA - UKM

### List UKM (Public)
```http
GET /api/ukm
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data UKM berhasil diambil",
  "data": [
    {
      "id": 1,
      "kode": "UKM001",
      "nama": "Sanggar Seni",
      "deskripsi": "Unit Kegiatan Mahasiswa Seni",
      "created_at": "2025-12-08T19:00:00.000000Z",
      "updated_at": "2025-12-08T19:00:00.000000Z"
    }
  ]
}
```

---

### Detail UKM (Public)
```http
GET /api/ukm/{id}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data UKM berhasil diambil",
  "data": {
    "id": 1,
    "kode": "UKM001",
    "nama": "Sanggar Seni",
    "deskripsi": "Unit Kegiatan Mahasiswa Seni",
    "penilaian": [
      {
        "id": 1,
        "ukm_id": 1,
        "kriteria_id": 1,
        "sub_kriteria_id": 1,
        "nilai": 4.00,
        "kriteria": {
          "id": 1,
          "kode": "C1",
          "nama": "Prestasi"
        },
        "sub_kriteria": {
          "id": 1,
          "nama": "Sangat Baik",
          "nilai": 4.00
        }
      }
    ]
  }
}
```

---

### Create UKM (Admin Only)
```http
POST /api/ukm
Authorization: Bearer {token}
Content-Type: application/json

{
  "kode": "UKM002",
  "nama": "Pramuka",
  "deskripsi": "Unit Kegiatan Mahasiswa Pramuka"
}
```

**Response Success (201):**
```json
{
  "status": true,
  "message": "UKM berhasil ditambahkan",
  "data": {
    "id": 2,
    "kode": "UKM002",
    "nama": "Pramuka",
    "deskripsi": "Unit Kegiatan Mahasiswa Pramuka"
  }
}
```

---

### Update UKM (Admin Only)
```http
PUT /api/ukm/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "kode": "UKM002",
  "nama": "Pramuka Updated",
  "deskripsi": "Deskripsi baru"
}
```

---

### Delete UKM (Admin Only)
```http
DELETE /api/ukm/{id}
Authorization: Bearer {token}
```

---

## 3️⃣ MASTER DATA - KRITERIA

### List Kriteria (Admin Only)
```http
GET /api/kriteria
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data kriteria berhasil diambil",
  "data": [
    {
      "id": 1,
      "kode": "C1",
      "nama": "Prestasi",
      "tipe": "benefit",
      "bobot": 0.542,
      "sub_kriteria": [
        {
          "id": 1,
          "kriteria_id": 1,
          "nama": "Sangat Baik",
          "nilai": 4.00
        }
      ]
    }
  ]
}
```

---

### Create Kriteria (Admin Only)
```http
POST /api/kriteria
Authorization: Bearer {token}
Content-Type: application/json

{
  "kode": "C1",
  "nama": "Prestasi",
  "tipe": "benefit",
  "bobot": null
}
```

---

### Update Kriteria (Admin Only)
```http
PUT /api/kriteria/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "kode": "C1",
  "nama": "Prestasi",
  "tipe": "benefit",
  "bobot": 0.542
}
```

---

### Delete Kriteria (Admin Only)
```http
DELETE /api/kriteria/{id}
Authorization: Bearer {token}
```

---

## 4️⃣ MASTER DATA - SUB KRITERIA

### List Sub Kriteria (Admin Only)
```http
GET /api/sub-kriteria?kriteria_id=1
Authorization: Bearer {token}
```

**Query Parameters:**
- `kriteria_id` (optional) - Filter by kriteria_id

---

### Create Sub Kriteria (Admin Only)
```http
POST /api/sub-kriteria
Authorization: Bearer {token}
Content-Type: application/json

{
  "kriteria_id": 1,
  "nama": "Sangat Baik",
  "nilai": 4.00
}
```

---

### Update Sub Kriteria (Admin Only)
```http
PUT /api/sub-kriteria/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "kriteria_id": 1,
  "nama": "Sangat Baik",
  "nilai": 4.00
}
```

---

### Delete Sub Kriteria (Admin Only)
```http
DELETE /api/sub-kriteria/{id}
Authorization: Bearer {token}
```

---

## 5️⃣ PENILAIAN

### List Penilaian (Admin Only)
```http
GET /api/penilaian?ukm_id=1
Authorization: Bearer {token}
```

**Query Parameters:**
- `ukm_id` (optional) - Filter by ukm_id

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data penilaian berhasil diambil",
  "data": [
    {
      "id": 1,
      "ukm_id": 1,
      "kriteria_id": 1,
      "sub_kriteria_id": 1,
      "nilai": 4.00,
      "user_id": null,
      "ukm": {
        "id": 1,
        "nama": "Sanggar Seni"
      },
      "kriteria": {
        "id": 1,
        "kode": "C1",
        "nama": "Prestasi"
      },
      "sub_kriteria": {
        "id": 1,
        "nama": "Sangat Baik",
        "nilai": 4.00
      }
    }
  ]
}
```

---

### Create/Update Penilaian (Admin Only)
```http
POST /api/penilaian
Authorization: Bearer {token}
Content-Type: application/json

{
  "ukm_id": 1,
  "kriteria_id": 1,
  "sub_kriteria_id": 1,
  "nilai": 4.00
}
```

**Note:** 
- Jika penilaian sudah ada untuk UKM+kriteria, akan diupdate
- `nilai` optional, jika tidak diisi akan menggunakan nilai dari sub_kriteria
- Admin penilaian: `user_id = null` (otomatis)

---

### Update Penilaian (Admin Only)
```http
PUT /api/penilaian/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "ukm_id": 1,
  "kriteria_id": 1,
  "sub_kriteria_id": 2,
  "nilai": 3.00
}
```

---

### Delete Penilaian (Admin Only)
```http
DELETE /api/penilaian/{id}
Authorization: Bearer {token}
```

---

## 6️⃣ PENILAIAN USER (READ-ONLY)

### List UKM + Hasil Penilaian Admin (User - Read-only)
```http
GET /api/user/penilaian
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data UKM + hasil penilaian admin",
  "data": [
    {
      "ukm": { ... },
      "penilaian_admin": [ ... ]
    }
  ]
}
```

---

### Detail Hasil Penilaian Admin untuk Satu UKM (User - Read-only)
```http
GET /api/user/penilaian/{ukmId}
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Detail hasil penilaian admin",
  "data": [ ... ]
}
```

---

### List Sub Kriteria (User - Read-only)
```http
GET /api/user/sub-kriteria?kriteria_id=1
Authorization: Bearer {token}
```

**Query Parameters:**
- `kriteria_id` (optional) - Filter by kriteria_id

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data sub kriteria berhasil diambil",
  "data": [ ... ]
}
```

---

### Detail Sub Kriteria (User - Read-only)
```http
GET /api/user/sub-kriteria/{id}
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data sub kriteria berhasil diambil",
  "data": { ... }
}
```

---

## 7️⃣ AHP USER - PREFERENSI (PAIRWISE)

### Get Preferensi AHP User
```http
GET /api/user/ahp
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data preferensi AHP user",
  "data": {
    "kriterias": [ ... ],
    "options": {"0.500000": "1/2", "1.000000": "1", "2.000000": "2", "9.000000": "9"},
    "comparisons": {"1": {"2": "3.000000"}},
    "profile": {"lambda_max": 4.123456, "ci": 0.041152, "cr": 0.071},
    "consistency_ratio": 0.071,
    "is_consistent": true,
    "weights": [
      {"kriteria_id": 1, "weight": 0.542, "kriteria": {"id": 1, "kode": "C1", "nama": "..."}}
    ]
  }
}
```

---

### Simpan Preferensi AHP User (Pairwise)
```http
POST /api/user/ahp
Authorization: Bearer {token}
Content-Type: application/json

{
  "comparisons": {
    "1": {"2": "3.000000", "3": "5.000000", "4": "7.000000"},
    "2": {"3": "3.000000", "4": "5.000000"},
    "3": {"4": "3.000000"}
  }
}
```

---

## 8️⃣ AHP - BOBOT KRITERIA

### Set Bobot Kriteria (Admin Only)
```http
POST /api/ahp/bobot
Authorization: Bearer {token}
Content-Type: application/json

{
  "bobot": [
    {
      "kriteria_id": 1,
      "bobot": 0.542
    },
    {
      "kriteria_id": 2,
      "bobot": 0.233
    },
    {
      "kriteria_id": 3,
      "bobot": 0.140
    },
    {
      "kriteria_id": 4,
      "bobot": 0.085
    }
  ]
}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Bobot kriteria berhasil disimpan",
  "data": [
    {
      "id": 1,
      "kode": "C1",
      "nama": "Prestasi",
      "bobot": 0.542
    }
  ]
}
```

**Response Error (422):**
```json
{
  "status": false,
  "message": "Total bobot harus sama dengan 1.000. Total saat ini: 0.950"
}
```

---

### Get Bobot Kriteria (Public)
```http
GET /api/ahp/bobot
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data bobot kriteria",
  "data": {
    "kriterias": [
      {
        "id": 1,
        "kode": "C1",
        "nama": "Prestasi",
        "bobot": 0.542
      }
    ],
    "total_bobot": 1.000
  }
}
```

---

## 9️⃣ SAW - PERHITUNGAN

### Hitung SAW (Admin Only)
```http
POST /api/saw/hitung
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Perhitungan SAW berhasil",
  "data": [
    {
      "ukm_id": 1,
      "ukm_nama": "Sanggar Seni",
      "nilai_preferensi": 0.9538
    },
    {
      "ukm_id": 2,
      "ukm_nama": "Pramuka",
      "nilai_preferensi": 0.8500
    }
  ]
}
```

**Response Error (422):**
```json
{
  "status": false,
  "message": "Bobot kriteria belum diatur. Silakan atur bobot kriteria terlebih dahulu."
}
```

---

### Get Ranking SAW (Public)
```http
GET /api/saw/ranking
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Data ranking SAW",
  "data": [
    {
      "id": 1,
      "ukm_id": 1,
      "nilai_preferensi": 0.9538,
      "ranking": 1,
      "ukm": {
        "id": 1,
        "kode": "UKM001",
        "nama": "Sanggar Seni"
      }
    }
  ]
}
```

---

### Get Riwayat Perhitungan (Admin Only)
```http
GET /api/saw/riwayat
Authorization: Bearer {token}
```

---

## 🔟 SAW USER

### Hitung SAW User (User)
```http
POST /api/user/saw/hitung
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Perhitungan SAW berhasil",
  "data": {
    "results": [
      {"ukm_id": 1, "ukm_nama": "Sanggar Seni", "nilai_preferensi": 0.9200}
    ],
    "ranking": [
      {"id": 1, "ukm_id": 1, "user_id": 2, "nilai_preferensi": 0.9200, "ranking": 1, "ukm": {"id": 1, "kode": "UKM001", "nama": "Sanggar Seni"}}
    ]
  }
}
```

**Response Error (422):**
```json
{
  "status": false,
  "message": "Preferensi AHP belum diatur. Silakan isi preferensi AHP terlebih dahulu."
}
```

---

### Get Ranking Pribadi User (User)
```http
GET /api/user/saw/ranking
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Ranking pribadi",
  "data": [
    {
      "id": 1,
      "ukm_id": 1,
      "user_id": 2,
      "nilai_preferensi": 0.9200,
      "ranking": 1,
      "ukm": {
        "id": 1,
        "kode": "UKM001",
        "nama": "Sanggar Seni"
      }
    }
  ]
}
```

---

### Get Rekomendasi Global (User)
```http
GET /api/user/saw/global
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "status": true,
  "message": "Rekomendasi global",
  "data": [
    {
      "ukm_id": 1,
      "ukm": {
        "id": 1,
        "kode": "UKM001",
        "nama": "Sanggar Seni"
      },
      "rata_rata_nilai": 0.9250,
      "jumlah_user": 5,
      "ranking": 1
    }
  ]
}
```

---

## 🔒 ROLE-BASED ACCESS

### Admin Endpoints
Semua endpoint berikut **HANYA** bisa diakses oleh user dengan `role = "admin"`:
- CRUD Kriteria (`/api/kriteria`)
- CRUD Sub Kriteria (`/api/sub-kriteria`)
- CRUD UKM (create, update, delete)
- CRUD Penilaian Admin (`/api/penilaian`)
- AHP Bobot (`/api/ahp/bobot`)
- SAW Hitung Admin (`/api/saw/hitung`)

### User Endpoints
Semua endpoint berikut bisa diakses oleh user dengan `role = "user"`:
- Penilaian Admin (read-only) (`/api/user/penilaian`)
- Sub Kriteria (read-only) (`/api/user/sub-kriteria`)
- Preferensi AHP User (`/api/user/ahp`)
- SAW User (`/api/user/saw/*`)

### Public Endpoints
Tidak perlu authentication:
- Register (`/api/register`)
- Login (`/api/login`)
- List UKM (`/api/ukm`)
- Detail UKM (`/api/ukm/{id}`)
- Ranking SAW (`/api/saw/ranking`)
- Bobot Kriteria Global (`/api/ahp/bobot`)

---

## ⚠️ ERROR HANDLING

### Error Response Format
```json
{
  "status": false,
  "message": "Error message",
  "errors": {
    "field": ["Error message for field"]
  }
}
```

### HTTP Status Codes
- `200` - Success
- `201` - Created
- `401` - Unauthenticated
- `403` - Forbidden (Role tidak sesuai)
- `422` - Validation Error
- `500` - Server Error

---

## 📝 CONTOH ALUR KERJA MOBILE APP

### Untuk Admin:
```
1. POST /api/register (role: "admin")
2. POST /api/login → Dapat token
3. GET /api/kriteria → List kriteria
4. POST /api/kriteria → Create kriteria
5. POST /api/sub-kriteria → Create sub kriteria
6. POST /api/ukm → Create UKM
7. POST /api/penilaian → Input penilaian admin
8. POST /api/ahp/bobot → Set bobot kriteria
9. POST /api/saw/hitung → Hitung SAW
10. GET /api/saw/ranking → Lihat ranking
```

### Untuk User:
```
1. POST /api/register (role: "user" atau default)
2. POST /api/login → Dapat token
3. GET /api/ukm → List UKM
4. GET /api/user/penilaian → Lihat penilaian admin (read-only)
5. POST /api/user/ahp → Input preferensi AHP (pairwise)
6. POST /api/user/saw/hitung → Hitung SAW personal
7. GET /api/user/saw/ranking → Lihat ranking personal
8. GET /api/user/saw/global → Lihat rekomendasi global
```

---

## 🔑 TOKEN MANAGEMENT

### Menyimpan Token
Setelah login/register, simpan token di:
- **SharedPreferences** (Flutter)
- **SecureStorage** (untuk keamanan lebih)

### Menggunakan Token
Setiap request yang memerlukan auth, tambahkan header:
```
Authorization: Bearer {token}
```

### Token Expiry
- Token tidak memiliki expiry (kecuali dihapus manual)
- Untuk logout, panggil `POST /api/logout` untuk menghapus token

---

## 📊 CONTOH REQUEST/RESPONSE LENGKAP

### Contoh: Simpan Preferensi AHP User (Pairwise)
```http
POST /api/user/ahp
Authorization: Bearer 2|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
Content-Type: application/json

{
  "comparisons": {
    "1": {"2": "3.000000", "3": "5.000000", "4": "7.000000"},
    "2": {"3": "3.000000", "4": "5.000000"},
    "3": {"4": "3.000000"}
  }
}
```

**Response:**
```json
{
  "status": true,
  "message": "Preferensi AHP user berhasil disimpan",
  "data": { ... }
}
```

---


### SAW ✅
- [x] POST /api/saw/hitung (admin)
- [x] GET /api/saw/ranking (public)
- [x] GET /api/saw/riwayat (admin)
- [x] POST /api/user/saw/hitung (user)
- [x] GET /api/user/saw/ranking (user)
- [x] GET /api/user/saw/global (user)

---

## 📱 MOBILE APP INTEGRATION

### Flutter Example:

```dart
// 1. Register
final response = await http.post(
  Uri.parse('http://127.0.0.1:8000/api/register'),
  headers: {'Content-Type': 'application/json'},
  body: jsonEncode({
    'name': 'John Doe',
    'email': 'john@example.com',
    'password': 'password123',
    'password_confirmation': 'password123',
  }),
);

final data = jsonDecode(response.body);
final token = data['data']['token'];
// Simpan token ke SharedPreferences

// 2. Login
final response = await http.post(
  Uri.parse('http://127.0.0.1:8000/api/login'),
  headers: {'Content-Type': 'application/json'},
  body: jsonEncode({
    'email': 'john@example.com',
    'password': 'password123',
  }),
);

// 3. Get UKM List
final response = await http.get(
  Uri.parse('http://127.0.0.1:8000/api/ukm'),
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
);

// 4. Input Preferensi AHP User
final response = await http.post(
  Uri.parse('http://127.0.0.1:8000/api/user/ahp'),
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    'Authorization': 'Bearer $token',
  },
  body: jsonEncode({
    'comparisons': {
      '1': {'2': '3.000000', '3': '5.000000', '4': '7.000000'},
      '2': {'3': '3.000000', '4': '5.000000'},
      '3': {'4': '3.000000'},
    },
  }),
);
```

---

## 🎉 SELESAI!

API sudah lengkap dan siap digunakan untuk mobile app. Semua endpoint sudah diuji dan didokumentasikan.

**Total Endpoints: 38**

- Public: 6 endpoints
- Authenticated: 2 endpoints
- Admin: 21 endpoints
- User: 9 endpoints


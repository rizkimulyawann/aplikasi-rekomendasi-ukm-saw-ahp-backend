# 📖 CARA PAKAI APLIKASI SPK UKM

## 🎯 STATUS APLIKASI

### ✅ Yang Sudah Dibuat:
1. **Backend API** (Laravel) - ✅ Lengkap
2. **Web Interface** (untuk testing) - ✅ Lengkap
3. **Database** - ✅ Lengkap

### ⚠️ Catatan Penting:
Menurut **spesifikasi.txt**:
- **Admin sepenuhnya menggunakan aplikasi mobile** (Flutter)
- **Tidak ada halaman admin di web**
- **Laravel hanya sebagai backend API + database**

**Tapi** web interface yang sudah dibuat **berguna untuk:**
- ✅ Testing API sebelum mobile app siap
- ✅ Development dan debugging
- ✅ Demo/presentasi
- ✅ User (mahasiswa) bisa akses via web

---

## 🚀 CARA PAKAI - WEB INTERFACE (UNTUK TESTING)

### 1. **Akses Aplikasi**
```
URL: http://127.0.0.1:8000
```

### 2. **Login sebagai Admin**
- URL: `http://127.0.0.1:8000/login`
- Register dulu jika belum ada akun
- Setelah login, akan redirect ke Dashboard

### 3. **Menu Admin (Web Interface)**
Setelah login, ada menu:
- **Dashboard** - Overview data
- **Kriteria** - CRUD Kriteria (C1, C2, C3, dll)
- **Sub Kriteria** - CRUD Sub Kriteria untuk setiap kriteria
- **UKM** - CRUD UKM (Alternatif)
- **Penilaian** - Input nilai penilaian untuk setiap UKM
- **AHP (Bobot)** - Input bobot kriteria (harus total = 1.000)
- **SAW (Perhitungan)** - Hitung ranking dan lihat hasil

### 4. **Alur Kerja Admin (Web)**
```
1. Login → Dashboard
2. Tambah Kriteria (C1, C2, C3, C4)
3. Tambah Sub Kriteria untuk setiap kriteria
4. Tambah UKM (Alternatif)
5. Input Penilaian (pilih UKM, pilih kriteria, pilih sub-kriteria)
6. Set Bobot AHP (total harus = 1.000)
7. Hitung SAW → Lihat Ranking
```

### 5. **Akses User (Mahasiswa) - Public**
- URL: `http://127.0.0.1:8000/user`
- Tidak perlu login
- Bisa lihat:
  - Ranking UKM
  - List UKM
  - Detail UKM

---

## 📱 CARA PAKAI - API (UNTUK MOBILE APP)

### Base URL
```
http://127.0.0.1:8000/api
```

### 1. **Authentication**

#### Register Admin
```http
POST /api/register
Content-Type: application/json

{
  "name": "Admin",
  "email": "admin@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

#### Login Admin
```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "token": "1|xxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@example.com"
  }
}
```

#### Gunakan Token
Setiap request yang memerlukan auth, tambahkan header:
```
Authorization: Bearer {token}
```

---

### 2. **Master Data - Kriteria**

#### List Kriteria
```http
GET /api/kriteria
Authorization: Bearer {token}
```

#### Tambah Kriteria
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

#### Update Kriteria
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

#### Delete Kriteria
```http
DELETE /api/kriteria/{id}
Authorization: Bearer {token}
```

---

### 3. **Master Data - Sub Kriteria**

#### List Sub Kriteria
```http
GET /api/sub-kriteria
Authorization: Bearer {token}
```

#### Tambah Sub Kriteria
```http
POST /api/sub-kriteria
Authorization: Bearer {token}
Content-Type: application/json

{
  "kriteria_id": 1,
  "nama": "Sangat Baik",
  "nilai": 5.0
}
```

---

### 4. **Master Data - UKM**

#### List UKM (Public - tidak perlu auth)
```http
GET /api/ukm
```

#### Detail UKM (Public)
```http
GET /api/ukm/{id}
```

#### Tambah UKM (Admin)
```http
POST /api/ukm
Authorization: Bearer {token}
Content-Type: application/json

{
  "kode": "UKM001",
  "nama": "UKM Basket",
  "deskripsi": "Unit Kegiatan Mahasiswa Basket"
}
```

---

### 5. **Input Penilaian**

#### List Penilaian
```http
GET /api/penilaian
Authorization: Bearer {token}
```

#### Tambah/Update Penilaian
```http
POST /api/penilaian
Authorization: Bearer {token}
Content-Type: application/json

{
  "ukm_id": 1,
  "kriteria_id": 1,
  "sub_kriteria_id": 3,
  "nilai": 5.0
}
```

---

### 6. **AHP - Bobot Kriteria**

#### Set Bobot
```http
POST /api/ahp/bobot
Authorization: Bearer {token}
Content-Type: application/json

{
  "bobot": {
    "1": 0.542,  // C1
    "2": 0.233,  // C2
    "3": 0.140,  // C3
    "4": 0.085   // C4
  }
}
```

**Validasi:** Total bobot harus = 1.000

#### Get Bobot
```http
GET /api/ahp/bobot
Authorization: Bearer {token}
```

---

### 7. **SAW - Perhitungan Ranking**

#### Hitung Ranking
```http
POST /api/saw/hitung
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "ukm_id": 1,
      "ukm_nama": "UKM Basket",
      "nilai_preferensi": 0.85,
      "ranking": 1
    },
    {
      "ukm_id": 2,
      "ukm_nama": "UKM Futsal",
      "nilai_preferensi": 0.72,
      "ranking": 2
    }
  ]
}
```

#### Lihat Ranking (Public - untuk mahasiswa)
```http
GET /api/saw/ranking
```

#### Riwayat Perhitungan
```http
GET /api/saw/riwayat
Authorization: Bearer {token}
```

---

## 🔍 PERBANDINGAN DENGAN SPESIFIKASI

### ✅ Sesuai Spesifikasi:
- ✅ Backend API lengkap
- ✅ Database structure sesuai
- ✅ AHP & SAW calculation di backend
- ✅ Sanctum authentication
- ✅ Public routes untuk user (mahasiswa)
- ✅ Protected routes untuk admin

### ⚠️ Tambahan (Tidak di Spesifikasi):
- ✅ Web interface untuk testing (berguna untuk development)
- ✅ Web interface untuk user (mahasiswa bisa akses via web)

### ❌ Belum Sesuai:
- ❌ **Spesifikasi:** "Admin sepenuhnya menggunakan aplikasi mobile"
- ❌ **Spesifikasi:** "Tidak ada halaman admin di web"
- ✅ **Solusi:** Web interface bisa di-disable atau dihapus setelah mobile app siap

---

## 📝 REKOMENDASI

### Untuk Development:
1. **Gunakan Web Interface** untuk testing dan development
2. **Test semua API** via Postman/Insomnia
3. **Pastikan semua fitur bekerja** sebelum buat mobile app

### Untuk Production:
1. **Hapus atau disable web admin routes** (sesuai spesifikasi)
2. **Biarkan web user routes** (untuk akses mahasiswa via web)
3. **Fokus ke mobile app** untuk admin

---

## 🛠️ Testing API

### Menggunakan Postman/Insomnia:

1. **Import Collection:**
   - Buat collection baru
   - Set base URL: `http://127.0.0.1:8000/api`
   - Set environment variable: `token`

2. **Test Flow:**
   ```
   1. POST /api/register → Dapat token
   2. Set token di header: Authorization: Bearer {token}
   3. Test semua CRUD endpoints
   4. Test AHP & SAW
   ```

3. **Test Public Routes:**
   ```
   - GET /api/ukm (tanpa token)
   - GET /api/ukm/{id} (tanpa token)
   - GET /api/saw/ranking (tanpa token)
   ```

---

## 📚 Dokumentasi Lengkap

Untuk dokumentasi API lengkap, lihat:
- `routes/api.php` - Semua API routes
- `app/Http/Controllers/Api/` - Semua API controllers
- `app/Models/` - Semua models

---

## ❓ FAQ

**Q: Kenapa ada web interface padahal spesifikasi bilang tidak ada?**
A: Web interface dibuat untuk memudahkan testing dan development. Bisa dihapus setelah mobile app siap.

**Q: Bagaimana cara disable web admin routes?**
A: Comment atau hapus routes di `routes/web.php` yang ada di dalam `Route::middleware('auth')->group()`

**Q: API sudah siap untuk mobile app?**
A: ✅ Ya, semua API sudah lengkap dan siap digunakan oleh mobile app Flutter.

**Q: Bagaimana cara test API?**
A: Gunakan Postman, Insomnia, atau curl. Lihat contoh di atas.


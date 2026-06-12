# PERBEDAAN ADMIN vs USER (MAHASISWA)

## 🎯 **ADMIN (Backend Management)**
**URL:** `/login` → `/dashboard`

### Fitur Admin:
1. **Login/Register** - Autentikasi admin
2. **Dashboard** - Statistik dan quick actions
3. **CRUD Kriteria** - Kelola kriteria penilaian
4. **CRUD Sub Kriteria** - Kelola sub kriteria
5. **CRUD UKM** - Kelola data UKM
6. **Input Penilaian** - Input nilai setiap UKM per kriteria
7. **AHP (Bobot)** - Atur bobot kriteria (total = 1.000)
8. **SAW (Perhitungan)** - Hitung ranking dan lihat hasil

### Tampilan Admin:
- **Layout:** Sidebar navigation dengan menu lengkap
- **Style:** Professional, banyak form dan tabel
- **Fokus:** Management & Data Entry
- **Warna:** Biru/Abu-abu (professional)

---

## 👥 **USER/MAHASISWA (Public View)**
**URL:** `/` atau `/user/*`

### Fitur User:
1. **Beranda** - Top 3 rekomendasi + semua ranking
2. **Ranking** - Daftar lengkap ranking UKM
3. **Daftar UKM** - Lihat semua UKM yang tersedia
4. **Detail UKM** - Informasi lengkap + ranking + penilaian

### Tampilan User:
- **Layout:** Navbar sederhana, card-based
- **Style:** Modern, colorful, user-friendly
- **Fokus:** Rekomendasi & Informasi
- **Warna:** Gradient purple/blue (attractive)

---

## 📱 **Mapping ke Mobile**

### **Admin Mobile App:**
- Semua fitur admin (CRUD, Input, AHP, SAW)
- Menggunakan API endpoints yang sudah ada
- Endpoint: `/api/*` (dengan auth:sanctum)

### **User Mobile App:**
- Hanya fitur user (Lihat ranking, Detail UKM)
- Menggunakan API endpoints public
- Endpoint: 
  - `GET /api/ukm` (public)
  - `GET /api/ukm/{id}` (public)
  - `GET /api/saw/ranking` (public)

---

## 🔐 **Perbedaan Authentication**

### Admin:
- **Login Required:** ✅ Ya
- **Middleware:** `auth` (web session)
- **API:** `auth:sanctum` (token)

### User:
- **Login Required:** ❌ Tidak (Public)
- **Middleware:** Tidak ada
- **API:** Public endpoints

---

## 🎨 **Visual Differences**

### Admin Interface:
```
┌─────────────────────────────────┐
│  [Sidebar]  │  Main Content     │
│             │                    │
│  Dashboard  │  [Forms/Tables]   │
│  Kriteria   │                    │
│  Sub Kriteria│                   │
│  UKM        │                    │
│  Penilaian  │                    │
│  AHP        │                    │
│  SAW        │                    │
└─────────────────────────────────┘
```

### User Interface:
```
┌─────────────────────────────────┐
│  [Navbar: Beranda | Ranking | UKM]│
├─────────────────────────────────┤
│                                  │
│  [Top 3 Cards - Colorful]       │
│                                  │
│  [Ranking Table]                 │
│                                  │
└─────────────────────────────────┘
```

---

## 📋 **Routes Summary**

### Admin Routes (Protected):
- `/login`, `/register`
- `/dashboard`
- `/kriteria/*`
- `/sub-kriteria/*`
- `/ukm/*` (admin)
- `/penilaian/*`
- `/ahp`
- `/saw`

### User Routes (Public):
- `/` → User home
- `/user` → User home
- `/user/ranking` → Ranking page
- `/user/ukm` → List UKM
- `/user/ukm/{id}` → Detail UKM

---

## 🚀 **Cara Testing**

1. **Test Admin:**
   - Buka: `http://localhost:8000/login`
   - Register/Login sebagai admin
   - Test semua fitur CRUD

2. **Test User:**
   - Buka: `http://localhost:8000/` (langsung ke user home)
   - Atau: `http://localhost:8000/user`
   - Lihat ranking, detail UKM (tanpa login)

---

## 📱 **Untuk Mobile Development**

### Admin Mobile:
- Gunakan semua endpoint `/api/*` dengan token
- Implement semua fitur seperti web admin

### User Mobile:
- Gunakan endpoint public:
  - `GET /api/ukm` - List UKM
  - `GET /api/ukm/{id}` - Detail UKM
  - `GET /api/saw/ranking` - Ranking
- Tidak perlu authentication
- UI lebih simple, fokus pada rekomendasi









# 🚀 API QUICK REFERENCE - SPK UKM

## Base URL
```
http://127.0.0.1:8000/api
```

## Authentication Header
```
Authorization: Bearer {token}
Content-Type: application/json
Accept: application/json
```

---

## 📋 ENDPOINTS SUMMARY

### 🔓 PUBLIC (No Auth)
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register user baru |
| POST | `/api/login` | Login |
| GET | `/api/ukm` | List UKM |
| GET | `/api/ukm/{id}` | Detail UKM |
| GET | `/api/saw/ranking` | Ranking SAW (admin) |
| GET | `/api/ahp/bobot` | Get bobot kriteria (global) |

### 🔒 AUTHENTICATED
| Method | Endpoint | Description | Role |
|--------|----------|-------------|------|
| POST | `/api/logout` | Logout | All |
| GET | `/api/user` | Get current user | All |

### 👨‍💼 ADMIN ONLY
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/kriteria` | List kriteria |
| POST | `/api/kriteria` | Create kriteria |
| GET | `/api/kriteria/{id}` | Detail kriteria |
| PUT | `/api/kriteria/{id}` | Update kriteria |
| DELETE | `/api/kriteria/{id}` | Delete kriteria |
| GET | `/api/sub-kriteria` | List sub kriteria |
| POST | `/api/sub-kriteria` | Create sub kriteria |
| GET | `/api/sub-kriteria/{id}` | Detail sub kriteria |
| PUT | `/api/sub-kriteria/{id}` | Update sub kriteria |
| DELETE | `/api/sub-kriteria/{id}` | Delete sub kriteria |
| POST | `/api/ukm` | Create UKM |
| PUT | `/api/ukm/{id}` | Update UKM |
| DELETE | `/api/ukm/{id}` | Delete UKM |
| GET | `/api/penilaian` | List penilaian admin |
| POST | `/api/penilaian` | Create penilaian admin |
| GET | `/api/penilaian/{id}` | Detail penilaian |
| PUT | `/api/penilaian/{id}` | Update penilaian |
| DELETE | `/api/penilaian/{id}` | Delete penilaian |
| POST | `/api/ahp/bobot` | Set bobot kriteria |
| POST | `/api/saw/hitung` | Hitung SAW admin |
| GET | `/api/saw/riwayat` | Riwayat perhitungan |

### 👤 USER ONLY
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/user/penilaian` | List UKM + hasil penilaian admin (read-only) |
| GET | `/api/user/penilaian/{ukmId}` | Detail hasil penilaian admin untuk UKM (read-only) |
| GET | `/api/user/sub-kriteria` | List sub kriteria (read-only) |
| GET | `/api/user/sub-kriteria/{id}` | Detail sub kriteria (read-only) |
| GET | `/api/user/ahp` | Get preferensi AHP user (comparisons + weights + CR) |
| POST | `/api/user/ahp` | Simpan preferensi AHP user (pairwise) |
| POST | `/api/user/saw/hitung` | Hitung SAW personal (pakai bobot AHP user + penilaian admin) |
| GET | `/api/user/saw/ranking` | Ranking personal |
| GET | `/api/user/saw/global` | Rekomendasi global |

---

## 🔑 KEY REQUEST/RESPONSE

### Register
```json
POST /api/register
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "user"  // optional
}
```

### Login
```json
POST /api/login
{
  "email": "john@example.com",
  "password": "password123"
}
```

### Simpan Preferensi AHP User (Pairwise)
```json
POST /api/user/ahp
{
  "comparisons": {
    "1": {"2": "3.000000", "3": "5.000000", "4": "7.000000"},
    "2": {"3": "3.000000", "4": "5.000000"},
    "3": {"4": "3.000000"}
  }
}
```

### Hitung SAW Personal
```json
POST /api/user/saw/hitung
{}
```

### Response: Get Preferensi AHP User
```json
GET /api/user/ahp
{
  "status": true,
  "message": "Data preferensi AHP user",
  "data": {
    "kriterias": [ ... ],
    "options": {"0.500000": "1/2", "1.000000": "1", "2.000000": "2", "9.000000": "9"},
    "comparisons": {"1": {"2": "3.000000"}},
    "profile": {"lambda_max": 4.123456, "ci": 0.041152, "cr": 0.071
    },
    "consistency_ratio": 0.071,
    "is_consistent": true,
    "weights": [
      {"kriteria_id": 1, "weight": 0.542, "kriteria": {"id": 1, "kode": "C1", "nama": "..."}}
    ]
  }
}
```

### Response: Hitung SAW Personal
```json
POST /api/user/saw/hitung
{
  "status": true,
  "message": "Perhitungan SAW berhasil",
  "data": {
    "results": [
      {"ukm_id": 1, "ukm_nama": "UKM A", "nilai_preferensi": 0.8123}
    ],
    "ranking": [
      {"id": 10, "ukm_id": 1, "user_id": 5, "nilai_preferensi": 0.8123, "ranking": 1, "ukm": {"id": 1, "nama": "UKM A"}}
    ]
  }
}
```

### Set Bobot AHP
```json
POST /api/ahp/bobot
{
  "bobot": [
    {"kriteria_id": 1, "bobot": 0.542},
    {"kriteria_id": 2, "bobot": 0.233},
    {"kriteria_id": 3, "bobot": 0.140},
    {"kriteria_id": 4, "bobot": 0.085}
  ]
}
```

---

## 📊 RESPONSE FORMAT

### Success
```json
{
  "status": true,
  "message": "Success message",
  "data": { ... }
}
```

### Error
```json
{
  "status": false,
  "message": "Error message",
  "errors": { ... }
}
```

---

## ⚠️ HTTP STATUS CODES
- `200` - Success
- `201` - Created
- `401` - Unauthenticated
- `403` - Forbidden (Role tidak sesuai)
- `422` - Validation Error
- `500` - Server Error

---

## 🎯 ALUR KERJA

### Admin Flow
1. Register/Login → Get Token
2. Create Kriteria & Sub Kriteria
3. Create UKM
4. Input Penilaian Admin
5. Set Bobot AHP
6. Hitung SAW
7. Lihat Ranking

### User Flow
1. Register/Login → Get Token
2. List UKM
3. Lihat Penilaian Admin (read-only)
4. Input Preferensi AHP (pairwise) → dapat bobot personal + CR
5. Hitung SAW Personal
6. Lihat Ranking Personal
7. Lihat Rekomendasi Global

Catatan sumber data:
- `GET /api/saw/ranking` adalah ranking SAW dari hasil perhitungan admin.
- `GET /api/user/saw/global` adalah rekomendasi global dari agregasi hasil SAW personal semua user.

---

**Total: 38 Endpoints**
- Public: 6
- Authenticated: 2
- Admin: 21
- User: 9


# 📱 Mobile Menu Guide (Admin vs User) — SPK UKM

Dokumen ini membantu kamu menyusun menu aplikasi mobile berdasarkan **role**:
- **Admin**: mengelola data + input penilaian + set bobot kriteria + hitung SAW admin.
- **User**: melihat data & hasil penilaian admin (read-only) + input preferensi AHP personal + hitung ranking personal.

> Referensi teknis endpoint lengkap: `API_QUICK_REFERENCE.md`

---

## 🔐 Auth & Role

- Login API: `POST /api/login`
- Simpan token Bearer di mobile.
- Semua request protected wajib header:
  - `Authorization: Bearer {token}`
  - `Accept: application/json`

Role yang dipakai:
- `admin`
- `user`

---

## 👨‍💼 Menu Mobile — ADMIN

### Struktur menu yang disarankan
- **Dashboard**
- **Master Data**
  - **Kriteria**
  - **Sub Kriteria**
  - **UKM**
- **Penilaian (Admin)**
- **AHP (Bobot Kriteria / Preferensi)**
- **SAW (Perhitungan & Ranking)**
- **Akun**
  - **Profil Saya**
  - **Logout**

### Pemetaan layar → endpoint

#### 1) Dashboard
- Data ringkas bisa diambil dari beberapa endpoint list (opsional).

#### 2) Kriteria
- `GET /api/kriteria`
- `POST /api/kriteria`
- `GET /api/kriteria/{id}`
- `PUT /api/kriteria/{id}`
- `DELETE /api/kriteria/{id}`

#### 3) Sub Kriteria
- `GET /api/sub-kriteria`
- `POST /api/sub-kriteria`
- `GET /api/sub-kriteria/{id}`
- `PUT /api/sub-kriteria/{id}`
- `DELETE /api/sub-kriteria/{id}`

#### 4) UKM (Alternatif)
- List/detail UKM sebenarnya **public**, tapi admin tetap bisa akses dari mobile.
- Create/update/delete khusus admin:
  - `POST /api/ukm`
  - `PUT /api/ukm/{id}`
  - `DELETE /api/ukm/{id}`

#### 5) Penilaian (Admin)
- `GET /api/penilaian`
- `POST /api/penilaian`
- `GET /api/penilaian/{id}`
- `PUT /api/penilaian/{id}`
- `DELETE /api/penilaian/{id}`

#### 6) AHP (Bobot Kriteria)
- Untuk **API mobile saat ini**, setting bobot dilakukan via input bobot langsung:
  - `POST /api/ahp/bobot`
- Ambil bobot global untuk ditampilkan:
  - `GET /api/ahp/bobot` (public)

> Catatan: **AHP admin versi pairwise + CR** saat ini baru tersedia di **WEB** (`/ahp`), belum ada endpoint API khusus pairwise. Kalau mau admin pairwise juga di mobile, perlu endpoint baru (opsional).

#### 7) SAW (Perhitungan Admin)
- Hitung SAW admin:
  - `POST /api/saw/hitung`
- Riwayat:
  - `GET /api/saw/riwayat`
- Ranking SAW admin (public):
  - `GET /api/saw/ranking`

---

## 👤 Menu Mobile — USER

### Struktur menu yang disarankan
- **Home / Dashboard**
- **UKM**
  - List UKM
  - Detail UKM
- **Hasil Penilaian (Read-only)**
- **Preferensi AHP (Personal)**
- **SAW Personal**
  - Hitung Ranking
  - Ranking Personal
- **Rekomendasi Global**
- **Akun**
  - Profil Saya
  - Logout

### Pemetaan layar → endpoint

#### 1) UKM (List & Detail)
- `GET /api/ukm` (public)
- `GET /api/ukm/{id}` (public)

#### 2) Hasil Penilaian (Read-only)
- `GET /api/user/penilaian`
- `GET /api/user/penilaian/{ukmId}`

#### 3) Preferensi AHP (Personal)
- Ambil preferensi & bobot AHP user (jika sudah pernah isi):
  - `GET /api/user/ahp`
- Simpan preferensi pairwise + hitung bobot & CR:
  - `POST /api/user/ahp`

#### 4) SAW Personal
- Hitung ranking personal (pakai bobot AHP user + penilaian admin):
  - `POST /api/user/saw/hitung`
- Ambil ranking personal:
  - `GET /api/user/saw/ranking`

#### 5) Rekomendasi Global (Agregasi seluruh user)
- `GET /api/user/saw/global`

---

## 🎯 Alur singkat (Flow)

### Admin Flow (minimal)
1. Login (ambil token)
2. Input master data: Kriteria → Sub Kriteria → UKM
3. Input Penilaian Admin
4. Set Bobot Kriteria (AHP)
5. Hitung SAW admin
6. Publik bisa lihat ranking `GET /api/saw/ranking`

### User Flow (minimal)
1. Login (ambil token)
2. Lihat UKM & detail
3. Lihat Hasil Penilaian admin (read-only)
4. Isi Preferensi AHP personal (pairwise) → dapat bobot + CR
5. Hitung SAW personal
6. Lihat Ranking personal
7. Lihat Rekomendasi global

---

## ✅ Checklist implementasi menu mobile

- Admin:
  - Menu CRUD master data tampil
  - Menu Penilaian tampil
  - Menu AHP (Bobot Kriteria) tampil
  - Menu SAW admin tampil
- User:
  - Menu input penilaian **tidak ada**
  - Menu Preferensi AHP (personal) ada
  - Menu SAW personal & ranking ada
  - Menu rekomendasi global ada

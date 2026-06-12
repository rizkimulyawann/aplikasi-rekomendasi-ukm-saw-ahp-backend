# 📊 PENJELASAN SISTEM PENILAIAN

## 🎯 Cara Kerja Input Penilaian

### 1. **Alur Input Penilaian**

```
1. Pilih UKM (misal: Sanggar Seni)
2. Pilih Kriteria (misal: C1 - Prestasi)
3. Pilih Sub Kriteria (misal: "Sangat Baik" dengan nilai 4)
4. Nilai otomatis terisi dari Sub Kriteria (bisa diubah manual)
5. Simpan
```

### 2. **Tentang Nilai "Max"**

Dari `perhitungan.txt`:
- **C1 (Max 4)** → Nilai maksimal untuk kriteria C1 adalah 4
- **C2 (Max 3)** → Nilai maksimal untuk kriteria C2 adalah 3
- **C3 (Max 3)** → Nilai maksimal untuk kriteria C3 adalah 3
- **C4 (Max 3)** → Nilai maksimal untuk kriteria C4 adalah 3

**Artinya:**
- Untuk C1, nilai yang bisa diinput: **1, 2, 3, atau 4**
- Untuk C2, C3, C4, nilai yang bisa diinput: **1, 2, atau 3**

### 3. **Cara Setup Sub Kriteria**

#### **Untuk C1 (Max 4):**
Buat Sub Kriteria dengan nilai:
- "Sangat Baik" = 4
- "Baik" = 3
- "Cukup" = 2
- "Kurang" = 1

#### **Untuk C2, C3, C4 (Max 3):**
Buat Sub Kriteria dengan nilai:
- "Sangat Baik" = 3
- "Baik" = 2
- "Cukup" = 1

### 4. **Contoh Data Penilaian (dari perhitungan.txt)**

| UKM | C1 (Max 4) | C2 (Max 3) | C3 (Max 3) | C4 (Max 3) |
|-----|------------|------------|------------|------------|
| Sanggar Seni | 4 | 3 | 2 | 3 |
| Pramuka | 3 | 3 | 1 | 3 |
| Mapato | 3 | 3 | 1 | 3 |
| SHC | 3 | 2 | 3 | 2 |
| PMK | 2 | 2 | 3 | 3 |
| LDK MPM | 2 | 2 | 3 | 3 |

**Cara Input:**
1. Pilih UKM: "Sanggar Seni"
2. Pilih Kriteria: "C1 - Prestasi"
3. Pilih Sub Kriteria: "Sangat Baik" (nilai 4)
   - Atau input manual: 4
4. Simpan
5. Ulangi untuk C2, C3, C4

### 5. **Nilai Otomatis vs Manual**

#### **Nilai Otomatis:**
- Saat memilih Sub Kriteria, nilai otomatis terisi dari `sub_kriteria.nilai`
- Contoh: Pilih "Sangat Baik" → nilai otomatis = 4

#### **Nilai Manual:**
- Anda bisa mengubah nilai setelah memilih Sub Kriteria
- Contoh: Pilih "Sangat Baik" (nilai 4) → ubah menjadi 3.5
- **Catatan:** Nilai manual tidak boleh melebihi nilai maksimal Sub Kriteria untuk kriteria tersebut

### 6. **Perhitungan SAW**

Sistem menggunakan nilai dari `penilaian.nilai` (bukan langsung dari sub-kriteria):

1. **Matriks X (Nilai Awal):**
   - Mengambil nilai dari `penilaian.nilai`
   - Jika `penilaian.nilai` kosong, gunakan `sub_kriteria.nilai`

2. **Normalisasi (R):**
   ```
   R = nilai / max(nilai kolom)
   ```
   - Contoh: C1 max = 4, nilai UKM = 4 → R = 4/4 = 1.0
   - Contoh: C1 max = 4, nilai UKM = 2 → R = 2/4 = 0.5

3. **Nilai Preferensi (V):**
   ```
   V = Σ(wᵢ × rᵢ)
   ```
   - wᵢ = bobot kriteria (dari AHP)
   - rᵢ = nilai ternormalisasi

### 7. **Contoh Perhitungan Manual (Sanggar Seni)**

**Data Input:**
- C1 = 4 (Max C1 = 4)
- C2 = 3 (Max C2 = 3)
- C3 = 2 (Max C3 = 3)
- C4 = 3 (Max C4 = 3)

**Bobot (dari AHP):**
- W1 = 0.542 (C1)
- W2 = 0.233 (C2)
- W3 = 0.140 (C3)
- W4 = 0.085 (C4)

**Normalisasi:**
- R1 = 4/4 = 1.0
- R2 = 3/3 = 1.0
- R3 = 2/3 = 0.67
- R4 = 3/3 = 1.0

**Nilai Preferensi:**
```
V = (0.542 × 1.0) + (0.233 × 1.0) + (0.140 × 0.67) + (0.085 × 1.0)
V = 0.542 + 0.233 + 0.0938 + 0.085
V = 0.9538
```

### 8. **Tips Setup**

1. **Setup Kriteria dulu:**
   - C1 - Prestasi (Max 4)
   - C2 - Skill (Max 3)
   - C3 - Jadwal (Max 3)
   - C4 - Lingkungan (Max 3)

2. **Setup Sub Kriteria sesuai Max:**
   - C1: Buat 4 sub-kriteria (nilai 1, 2, 3, 4)
   - C2, C3, C4: Buat 3 sub-kriteria (nilai 1, 2, 3)

3. **Input Penilaian:**
   - Pilih UKM → Kriteria → Sub Kriteria
   - Nilai otomatis terisi, bisa diubah jika perlu
   - Pastikan nilai tidak melebihi Max

4. **Set Bobot AHP:**
   - Total bobot harus = 1.000
   - Contoh: C1=0.542, C2=0.233, C3=0.140, C4=0.085

5. **Hitung SAW:**
   - Klik "Hitung SAW"
   - Sistem otomatis menghitung ranking

---

## ✅ Checklist Setup

- [ ] Buat 4 Kriteria (C1, C2, C3, C4)
- [ ] Buat Sub Kriteria untuk setiap kriteria sesuai Max
- [ ] Buat UKM (Alternatif)
- [ ] Input Penilaian untuk setiap UKM × Kriteria
- [ ] Set Bobot AHP (total = 1.000)
- [ ] Hitung SAW
- [ ] Lihat Ranking

---

## ❓ FAQ

**Q: Apakah nilai harus bulat?**
A: Tidak, nilai bisa desimal (misal: 3.5), tapi tidak boleh melebihi Max.

**Q: Apakah harus pilih Sub Kriteria?**
A: Ya, Sub Kriteria wajib dipilih. Nilai bisa diubah manual setelahnya.

**Q: Bagaimana jika nilai melebihi Max?**
A: Sistem akan menolak dan menampilkan error: "Nilai tidak boleh melebihi maksimal untuk kriteria ini (Max: X)"

**Q: Apakah nilai dari Sub Kriteria bisa diubah?**
A: Ya, nilai bisa diubah manual di form penilaian, asalkan tidak melebihi Max.

**Q: Bagaimana cara melihat nilai yang sudah diinput?**
A: Lihat di menu "Penilaian" → akan menampilkan semua penilaian yang sudah diinput.








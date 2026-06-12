# 🔍 LOGGING SYSTEM - Debug Authentication Issues

## 📋 **Cara Melihat Log**

### 1. **Real-time Log (Recommended)**
```bash
# Windows PowerShell
Get-Content storage\logs\laravel.log -Wait -Tail 50

# Atau menggunakan tail (jika ada)
tail -f storage/logs/laravel.log
```

### 2. **Lihat Log Terakhir**
```bash
# Windows
Get-Content storage\logs\laravel.log -Tail 100

# Linux/Mac
tail -n 100 storage/logs/laravel.log
```

### 3. **Cari Log Spesifik**
```bash
# Cari log UKM Store
Select-String -Path storage\logs\laravel.log -Pattern "UKM Store"

# Cari log Auth
Select-String -Path storage\logs\laravel.log -Pattern "Auth Middleware"
```

---

## 📊 **Informasi yang Di-log**

### **1. Auth Middleware Log**
Setiap request POST/PUT/DELETE akan di-log:
- URL & Method
- Route name
- User authenticated status
- User ID & Email
- Session ID
- IP Address

### **2. Controller Store Log**
Setiap operasi store akan di-log:
- **Start**: Sebelum validasi
  - User authentication status
  - Input data
  - Session ID
  
- **Success**: Setelah berhasil
  - ID data yang dibuat
  - Data penting
  
- **Error**: Jika terjadi error
  - Error message
  - Stack trace

---

## 🔍 **Cara Debug Masalah**

### **Masalah: Redirect ke Login saat Simpan**

1. **Cek Log Auth Middleware:**
   ```
   Cari: "Auth Middleware Check"
   Periksa: user_authenticated = false?
   ```

2. **Cek Log Controller Store:**
   ```
   Cari: "UKM Store - Start" atau "Kriteria Store - Start"
   Periksa: user_authenticated = false?
   ```

3. **Cek Session:**
   ```
   Periksa: session_id sama atau berbeda?
   Periksa: has_session = true?
   ```

### **Contoh Log yang Normal:**
```
[2025-11-26 10:00:00] local.INFO: Auth Middleware Check {"url":"http://localhost:8000/ukm","method":"POST","user_authenticated":true,"user_id":1,"user_email":"admin@example.com"}

[2025-11-26 10:00:01] local.INFO: UKM Store - Start {"user_authenticated":true,"user_id":1,"input":{"kode":"UKM01","nama":"Test UKM"}}

[2025-11-26 10:00:02] local.INFO: UKM Store - Success {"ukm_id":1,"kode":"UKM01"}
```

### **Contoh Log yang Bermasalah:**
```
[2025-11-26 10:00:00] local.INFO: Auth Middleware Check {"url":"http://localhost:8000/ukm","method":"POST","user_authenticated":false,"user_id":null}

[2025-11-26 10:00:00] local.WARNING: Auth Middleware - User not authenticated, redirecting to login

[2025-11-26 10:00:01] local.WARNING: UKM Store - User not authenticated, redirecting to login
```

---

## 🛠️ **Troubleshooting**

### **Jika user_authenticated = false:**

1. **Cek Session Table:**
   ```sql
   SELECT * FROM sessions ORDER BY last_activity DESC LIMIT 5;
   ```

2. **Cek Session Lifetime:**
   - File: `config/session.php`
   - Default: 480 menit (8 jam)

3. **Clear Session:**
   ```bash
   php artisan session:clear
   ```

4. **Test Login Lagi:**
   - Login ulang
   - Centang "Ingat saya"
   - Coba simpan lagi

---

## 📝 **File Log Location**

- **Path**: `storage/logs/laravel.log`
- **Rotation**: Laravel otomatis rotate log setiap hari
- **Size**: Monitor ukuran file log

---

## 🎯 **Next Steps Setelah Melihat Log**

1. **Jika user_authenticated = false:**
   - Cek session table
   - Cek session lifetime
   - Test login ulang

2. **Jika ada error di log:**
   - Copy error message
   - Cek stack trace
   - Fix sesuai error

3. **Jika session_id berbeda:**
   - Kemungkinan session expired
   - Atau browser clear cookies
   - Login ulang









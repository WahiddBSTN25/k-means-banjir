# Dokumentasi Validasi Duplikat dan Feedback System

## 📋 Daftar Isi
1. [Penjelasan Umum](#penjelasan-umum)
2. [Alur Logika Program](#alur-logika-program)
3. [Komponen-Komponen Sistem](#komponen-komponen-sistem)
4. [Penjelasan Detail per Fungsi](#penjelasan-detail-per-fungsi)
5. [Flowchart Alur](#flowchart-alur)
6. [Contoh Skenario](#contoh-skenario)
7. [Teknologi yang Digunakan](#teknologi-yang-digunakan)

---

## Penjelasan Umum

### Apa itu Validasi Duplikat?
Validasi duplikat adalah proses pemeriksaan untuk memastikan data yang akan diinput atau diupdate tidak sama (duplikat) dengan data yang sudah ada di database. Ini penting untuk menjaga **integritas data** dan mencegah **data redundansi**.

### Mengapa Perlu Feedback System?
Feedback system memberikan informasi kepada user tentang hasil operasi yang dilakukan. Daripada menampilkan error bawaan database (seperti "Duplicate entry for key 'PRIMARY'"), sistem memberikan pesan yang **user-friendly** dan **informatif**.

### Fitur yang Sudah Diimplementasi:
- ✅ Validasi duplikat saat **menambah data kelurahan** (tambah)
- ✅ Validasi duplikat saat **mengubah data kelurahan** (edit)
- ✅ Validasi duplikat saat **menambah data kriteria banjir** (tambah)
- ✅ Validasi duplikat saat **mengubah data kriteria banjir** (edit)
- ✅ Feedback elegan untuk semua operasi CRUD
- ✅ Validasi duplikat saat **import data Excel**

---

## Alur Logika Program

### 1. Alur Tambah Data (INSERT)

```
START
  ↓
User mengisi form tambah data
  ↓
User klik tombol "Simpan"
  ↓
Data dikirim ke Controller via POST
  ↓
Controller menerima data dari form
  ↓
╔═══════════════════════════════════╗
║   VALIDASI DUPLIKAT DIMULAI       ║
╚═══════════════════════════════════╝
  ↓
Query ke database: 
"Apakah ada data dengan ID/Kode/Nama yang sama?"
  ↓
Database melakukan pencarian
  ↓
┌─────────────────────────────────┐
│  Apakah ditemukan data duplikat? │
└─────────────────────────────────┘
        │
        ├─── YA (Data duplikat ditemukan)
        │      ↓
        │    Set flashdata dengan pesan error spesifik
        │    "ID Kelurahan XXX sudah digunakan!"
        │      ↓
        │    Redirect ke halaman form tambah
        │      ↓
        │    Tampilkan alert merah (danger)
        │      ↓
        │    END (Gagal)
        │
        └─── TIDAK (Data tidak duplikat)
               ↓
             Insert data ke database
               ↓
             Set flashdata dengan pesan sukses
             "Data berhasil ditambahkan!"
               ↓
             Redirect ke halaman list data
               ↓
             Tampilkan alert hijau (success)
               ↓
             END (Berhasil)
```

### 2. Alur Edit Data (UPDATE)

```
START
  ↓
User klik tombol "Edit" pada salah satu data
  ↓
Sistem load data yang akan diedit ke form
  ↓
User mengubah data di form
  ↓
User klik tombol "Update"
  ↓
Data dikirim ke Controller via POST
  ↓
Controller menerima data dari form + ID data yang diedit
  ↓
╔═══════════════════════════════════╗
║   VALIDASI DUPLIKAT DIMULAI       ║
╚═══════════════════════════════════╝
  ↓
Query ke database: 
"Apakah ada data LAIN (bukan data ini) 
dengan ID/Kode/Nama yang sama?"
  ↓
┌─────────────────────────────────┐
│  Apakah ditemukan data duplikat? │
└─────────────────────────────────┘
        │
        ├─── YA (Data duplikat dengan data lain)
        │      ↓
        │    Set flashdata dengan pesan error
        │    "ID XXX sudah digunakan oleh kelurahan lain!"
        │      ↓
        │    Redirect ke halaman form edit
        │      ↓
        │    Tampilkan alert merah (danger)
        │      ↓
        │    END (Gagal)
        │
        └─── TIDAK (Tidak ada duplikat)
               ↓
             Update data di database
               ↓
             Set flashdata dengan pesan sukses
             "Data berhasil diperbarui!"
               ↓
             Redirect ke halaman list data
               ↓
             Tampilkan alert hijau (success)
               ↓
             END (Berhasil)
```

### 3. Alur Import Excel dengan Validasi

```
START
  ↓
User upload file Excel
  ↓
Sistem membaca file Excel baris per baris
  ↓
Untuk setiap baris data:
  ↓
╔═══════════════════════════════════╗
║   VALIDASI DUPLIKAT DIMULAI       ║
╚═══════════════════════════════════╝
  ↓
Cek 1: Apakah kombinasi (Kelurahan + Tahun) 
       sudah ada dalam file Excel yang sama?
  ↓
├─── YA → Simpan ke array "duplicate_in_file"
│         Skip baris ini, lanjut ke baris berikutnya
│
└─── TIDAK → Lanjut ke Cek 2
             ↓
           Cek 2: Apakah kombinasi (Kelurahan + Tahun) 
                  sudah ada di database?
             ↓
           ├─── YA → Simpan ke array "duplicate_data"
           │         Skip baris ini, lanjut ke baris berikutnya
           │
           └─── TIDAK → Data valid!
                        Simpan ke array "temp_data"
                        Tandai kombinasi ini sebagai "sudah diproses"
                        Lanjut ke baris berikutnya
  ↓
Setelah semua baris diproses:
  ↓
┌─────────────────────────────────┐
│ Apakah ada data valid untuk     │
│ diimport (temp_data tidak kosong)?│
└─────────────────────────────────┘
        │
        ├─── YA → Insert batch ke database
        │         Set pesan: "Berhasil import X data"
        │
        └─── TIDAK → Skip proses insert
  ↓
Buat pesan feedback lengkap:
  - Jumlah data berhasil diimport
  - Daftar data duplikat di database (warning)
  - Daftar data duplikat dalam file (error)
  ↓
Set flashdata dengan pesan feedback
  ↓
Redirect ke halaman kriteria
  ↓
Tampilkan alert dengan warna sesuai status
  ↓
END
```

---

## Komponen-Komponen Sistem

### 1. **Controller (Otak Sistem)**
**File:** `application/controllers/Dist.php`

**Fungsi:**
- Menerima input dari user (form)
- Melakukan validasi duplikat dengan query database
- Menangani logic bisnis
- Mengatur alur redirect dan feedback

**Contoh Method:**
```php
public function tambah_datadesa_act() {
    // 1. Terima data dari form
    $alternatif_id = $this->input->post('id');
    
    // 2. Validasi duplikat
    $check = $this->db->where('alternatif_id', $alternatif_id)->get('alternatif');
    
    // 3. Cek hasil validasi
    if ($check->num_rows() > 0) {
        // Data duplikat - beri feedback error
        $this->session->set_flashdata('error', 'ID sudah digunakan!');
        redirect('dist/tambah_datadesa?notif=error');
    } else {
        // Data valid - proses insert
        $this->m_vic->insert_data($data, 'alternatif');
        $this->session->set_flashdata('suces', 'Data berhasil ditambahkan!');
        redirect('dist/datadesa?notif=suces');
    }
}
```

### 2. **Session Flashdata (Penyimpan Pesan Sementara)**

**Konsep:**
Session flashdata adalah data temporary yang disimpan di session dan **hanya tersedia untuk 1 request berikutnya**, setelah itu otomatis terhapus.

**Cara Kerja:**
```php
// Set flashdata (di controller)
$this->session->set_flashdata('error', 'Pesan error');

// Setelah redirect, flashdata masih tersedia
redirect('dist/tambah_datadesa?notif=error');

// Di halaman tujuan, ambil flashdata (di view)
$this->session->flashdata('error'); // Output: "Pesan error"

// Request berikutnya, flashdata sudah hilang
$this->session->flashdata('error'); // Output: NULL
```

**Keuntungan:**
- Pesan tidak permanen di session
- Tidak perlu cleanup manual
- Cocok untuk notifikasi sekali tampil

### 3. **Query Parameter (Penanda Jenis Notifikasi)**

**Konsep:**
Parameter `?notif=error` atau `?notif=suces` di URL digunakan untuk menentukan jenis alert yang akan ditampilkan.

**Contoh:**
```
http://localhost/skripsi/dist/tambah_datadesa?notif=error
                                               ↑
                                     Parameter notifikasi
```

**Fungsi:**
```php
// Di view, cek apakah ada parameter notif
if (isset($_GET['notif'])) {
    // Ambil flashdata sesuai jenis notif
    _notif($this->session->flashdata($_GET['notif']));
}
```

### 4. **Helper _notif() (Penampil Feedback)**
**File:** `application/helpers/my_helper.php`

**Fungsi:**
Mengubah pesan text menjadi alert Bootstrap yang cantik.

**Code:**
```php
function _notif($message) {
    $notif = $_GET['notif'];
    $notif_cut = substr($notif, 0, 5); // Ambil 5 karakter pertama
    
    if ($message) {
        if ($notif_cut == 'suces') {
            // Tampilkan alert hijau
            echo '<div class="alert alert-success">...</div>';
        } elseif ($notif_cut == 'error') {
            // Tampilkan alert merah
            echo '<div class="alert alert-danger">...</div>';
        }
    }
}
```

**Output Visual:**
- ✅ **Success:** Alert hijau dengan icon check
- ❌ **Error:** Alert merah dengan icon warning

### 5. **Database Query (Pemeriksaan Data)**

**Query untuk Validasi INSERT:**
```sql
SELECT * FROM alternatif 
WHERE alternatif_id = '20211'

-- Jika hasil > 0 → Data duplikat
-- Jika hasil = 0 → Data tidak duplikat (aman)
```

**Query untuk Validasi UPDATE:**
```sql
SELECT * FROM alternatif 
WHERE alternatif_id = '20211' 
AND alternatif_id != '20210'  -- Kecualikan data yang sedang diedit

-- Jika hasil > 0 → Ada data LAIN yang sama (duplikat)
-- Jika hasil = 0 → Tidak ada duplikat
```

**Mengapa perlu kecualikan data yang diedit?**
Karena saat edit, user mungkin tidak mengubah ID/Kode/Nama, jadi sistem harus mengabaikan data dirinya sendiri.

---

## Penjelasan Detail per Fungsi

### A. Validasi Data Kelurahan

#### 1. **Tambah Data Kelurahan**
**File:** `Dist.php` → `tambah_datadesa_act()`

**3 Validasi yang Dilakukan:**

**a. Validasi ID Kelurahan**
```php
// Cek: Apakah ID sudah digunakan?
$check_duplicate_id = $this->db
    ->where('alternatif_id', $alternatif_id)
    ->get('alternatif');

if ($check_duplicate_id->num_rows() > 0) {
    // ID duplikat - tolak!
    $pesan = 'ID Kelurahan "' . $alternatif_id . '" sudah digunakan!';
    $this->session->set_flashdata('error', $pesan);
    redirect('dist/tambah_datadesa?notif=error');
    return; // Stop eksekusi
}
```

**b. Validasi Kode Kelurahan**
```php
// Cek: Apakah Kode sudah digunakan?
$check_duplicate_kode = $this->db
    ->where('alternatif_kode', $alternatif_kode)
    ->get('alternatif');

if ($check_duplicate_kode->num_rows() > 0) {
    // Kode duplikat - tolak!
    $pesan = 'Kode Kelurahan "' . $alternatif_kode . '" sudah digunakan!';
    $this->session->set_flashdata('error', $pesan);
    redirect('dist/tambah_datadesa?notif=error');
    return;
}
```

**c. Validasi Nama Kelurahan**
```php
// Cek: Apakah Nama sudah terdaftar?
$check_duplicate_nama = $this->db
    ->where('alternatif_nama', $alternatif_nama)
    ->get('alternatif');

if ($check_duplicate_nama->num_rows() > 0) {
    // Nama duplikat - tolak!
    $pesan = 'Nama Kelurahan "' . $alternatif_nama . '" sudah terdaftar!';
    $this->session->set_flashdata('error', $pesan);
    redirect('dist/tambah_datadesa?notif=error');
    return;
}
```

**Jika semua validasi lolos:**
```php
// Semua aman, proses insert
$this->m_vic->insert_data($data, 'alternatif');
$this->session->set_flashdata('suces', 'Data kelurahan berhasil ditambahkan!');
redirect('dist/datadesa?notif=suces');
```

#### 2. **Edit Data Kelurahan**
**File:** `Dist.php` → `update_datadesa($id)`

**Perbedaan dengan Tambah:**
- Harus mengecualikan data yang sedang diedit (`WHERE id != $id`)
- Pesan error lebih spesifik: "sudah digunakan oleh kelurahan lain"

**Contoh Validasi ID:**
```php
$check_duplicate_id = $this->db
    ->where('alternatif_id', $alternatif_id)
    ->where('alternatif_id !=', $id)  // ← PENTING! Kecualikan data sendiri
    ->get('alternatif');

if ($check_duplicate_id->num_rows() > 0) {
    $pesan = 'ID "' . $alternatif_id . '" sudah digunakan oleh kelurahan lain!';
    $this->session->set_flashdata('error', $pesan);
    redirect('dist/edit_datadesa/' . $id . '?notif=error');
    return;
}
```

### B. Validasi Data Kriteria Banjir

#### 1. **Tambah Data Kriteria**
**File:** `Dist.php` → `tambah_kriteria_act()`

**Validasi Kombinasi (Kelurahan + Tahun):**
```php
$alternatif_id = $this->input->post('alternatif_id'); // ID Kelurahan
$tahun = $this->input->post('tahun');                 // Tahun data

// Cek: Apakah kombinasi kelurahan + tahun sudah ada?
$check_duplicate = $this->db
    ->where('alternatif_id', $alternatif_id)
    ->where('tahun', $tahun)
    ->get('kriteria');

if ($check_duplicate->num_rows() > 0) {
    // Ambil nama kelurahan untuk pesan yang informatif
    $kelurahan = $this->db
        ->where('alternatif_id', $alternatif_id)
        ->get('alternatif')
        ->row();
    
    $nama_kelurahan = $kelurahan ? $kelurahan->alternatif_nama : 'ID ' . $alternatif_id;
    
    $pesan = 'Data kriteria untuk kelurahan "' . $nama_kelurahan . 
             '" pada tahun ' . $tahun . ' sudah ada!';
    
    $this->session->set_flashdata('error', $pesan);
    redirect('dist/tambah_kriteria?notif=error');
    return;
}
```

**Mengapa validasi kombinasi?**
- Primary key tabel kriteria adalah kombinasi `(alternatif_id, tahun)`
- 1 kelurahan bisa punya banyak data kriteria, tapi untuk tahun berbeda
- Contoh:
  - ✅ Kelurahan A - Tahun 2020 (boleh)
  - ✅ Kelurahan A - Tahun 2021 (boleh)
  - ❌ Kelurahan A - Tahun 2020 (duplikat!)

#### 2. **Edit Data Kriteria**
**File:** `Dist.php` → `update_kriteria($id)`

**Validasi dengan Pengecualian:**
```php
$check_duplicate = $this->db
    ->where('alternatif_id', $alternatif_id)
    ->where('tahun', $tahun)
    ->where('kriteria_id !=', $id)  // ← Kecualikan data yang sedang diedit
    ->get('kriteria');
```

#### 3. **Import Excel dengan Validasi Ganda**
**File:** `Dist.php` → `import_excel()`

**Fitur Khusus:**
1. **Validasi duplikat dalam file Excel itu sendiri**
2. **Validasi duplikat dengan database**
3. **Pesan detail: mana yang duplikat**

**Logika:**
```php
$imported_combinations = [];  // Track kombinasi yang sudah diproses
$duplicate_in_file = [];      // Duplikat dalam file
$duplicate_data = [];         // Duplikat dengan database
$temp_data = [];              // Data valid

foreach ($rows as $row) {
    $combination_key = $alternatif_id . '_' . $tahun;
    
    // CEK 1: Duplikat dalam file?
    if (in_array($combination_key, $imported_combinations)) {
        $duplicate_in_file[] = "...";
        continue; // Skip
    }
    
    // CEK 2: Duplikat dengan database?
    $check = $this->db
        ->where('alternatif_id', $alternatif_id)
        ->where('tahun', $tahun)
        ->get('kriteria');
    
    if ($check->num_rows() > 0) {
        $duplicate_data[] = "...";
        continue; // Skip
    }
    
    // Data valid!
    $temp_data[] = $row_data;
    $imported_combinations[] = $combination_key;
}

// Buat pesan feedback lengkap
$message = '';
if (count($temp_data) > 0) {
    $message .= 'Berhasil import ' . count($temp_data) . ' data.';
}
if (count($duplicate_data) > 0) {
    $message .= '<br>⚠️ ' . count($duplicate_data) . ' data dilewati (sudah ada)';
}
if (count($duplicate_in_file) > 0) {
    $message .= '<br>❌ ' . count($duplicate_in_file) . ' data duplikat dalam file';
}
```

---

## Flowchart Alur

### Flowchart Validasi INSERT
```
┌─────────────────┐
│  User Input Data │
└────────┬─────────┘
         │
         ▼
┌─────────────────┐
│ Submit Form      │
└────────┬─────────┘
         │
         ▼
╔═════════════════════╗
║ Controller Menerima ║
║ Data dari POST      ║
╚══════════┬══════════╝
           │
           ▼
    ┌──────────────┐
    │ Query DB:    │
    │ WHERE id = X │
    └──────┬───────┘
           │
           ▼
    ┌──────────────────┐
    │ Ada hasil?       │
    └──────┬───────────┘
           │
      ┌────┴────┐
      │         │
     YA        TIDAK
      │         │
      ▼         ▼
┌──────────┐  ┌──────────┐
│ DUPLIKAT │  │ AMAN     │
│ TOLAK!   │  │ PROSES!  │
└────┬─────┘  └────┬─────┘
     │             │
     ▼             ▼
┌──────────┐  ┌──────────┐
│Set Error │  │ INSERT   │
│Flashdata │  │ Database │
└────┬─────┘  └────┬─────┘
     │             │
     ▼             ▼
┌──────────┐  ┌──────────┐
│Redirect  │  │Set Suces │
│ke Form   │  │Flashdata │
└────┬─────┘  └────┬─────┘
     │             │
     ▼             ▼
┌──────────┐  ┌──────────┐
│Tampil    │  │Redirect  │
│Alert ❌  │  │ke List   │
└──────────┘  └────┬─────┘
                   │
                   ▼
              ┌──────────┐
              │Tampil    │
              │Alert ✅  │
              └──────────┘
```

### Flowchart Validasi UPDATE
```
┌─────────────────┐
│ User Edit Data  │
└────────┬─────────┘
         │
         ▼
┌─────────────────┐
│ Submit Form     │
└────────┬─────────┘
         │
         ▼
╔═════════════════════╗
║ Controller Menerima ║
║ Data + ID Original  ║
╚══════════┬══════════╝
           │
           ▼
    ┌──────────────────┐
    │ Query DB:        │
    │ WHERE id = X     │
    │ AND id != $id    │ ← Kecualikan data sendiri
    └──────┬───────────┘
           │
           ▼
    ┌──────────────────────┐
    │ Ada data LAIN yang   │
    │ sama?                │
    └──────┬───────────────┘
           │
      ┌────┴────┐
      │         │
     YA        TIDAK
      │         │
      ▼         ▼
┌──────────┐  ┌──────────┐
│ DUPLIKAT │  │ AMAN     │
│ DENGAN   │  │ UPDATE!  │
│ DATA LAIN│  └────┬─────┘
└────┬─────┘       │
     │             ▼
     ▼        ┌──────────┐
┌──────────┐  │ UPDATE   │
│Set Error │  │ Database │
│Flashdata │  └────┬─────┘
└────┬─────┘       │
     │             ▼
     ▼        ┌──────────┐
┌──────────┐  │Set Suces │
│Redirect  │  │Flashdata │
│ke Edit   │  └────┬─────┘
│Form      │       │
└────┬─────┘       ▼
     │        ┌──────────┐
     ▼        │Redirect  │
┌──────────┐  │ke List   │
│Tampil    │  └────┬─────┘
│Alert ❌  │       │
└──────────┘       ▼
              ┌──────────┐
              │Tampil    │
              │Alert ✅  │
              └──────────┘
```

---

## Contoh Skenario

### Skenario 1: User Coba Input Data Duplikat

**Situasi:**
User ingin menambah kelurahan baru dengan ID "20211", padahal ID tersebut sudah ada.

**Alur:**
1. User mengisi form:
   - ID: 20211
   - Kode: 12.13.01.2002
   - Nama: Kelurahan A
2. User klik "Simpan"
3. Data POST dikirim ke `tambah_datadesa_act()`
4. Controller query database:
   ```sql
   SELECT * FROM alternatif WHERE alternatif_id = '20211'
   ```
5. Hasil query: **1 row ditemukan** (data sudah ada!)
6. Sistem set flashdata:
   ```php
   $this->session->set_flashdata('error', 
       'ID Kelurahan "20211" sudah digunakan! Gunakan ID yang berbeda.'
   );
   ```
7. Redirect ke `dist/tambah_datadesa?notif=error`
8. View memanggil `_notif()` dan tampilkan alert merah:
   ```html
   <div class="alert alert-danger">
       ID Kelurahan "20211" sudah digunakan! Gunakan ID yang berbeda.
   </div>
   ```
9. User melihat pesan error yang jelas dan bisa memperbaiki input

### Skenario 2: User Edit Data Tanpa Ubah ID

**Situasi:**
User edit kelurahan ID "20211", hanya mengubah nama, ID tetap "20211".

**Alur:**
1. User klik edit kelurahan "20211"
2. Form muncul dengan data existing
3. User ubah nama: "Kelurahan A" → "Kelurahan A Baru"
4. ID tetap: "20211" (tidak diubah)
5. User klik "Update"
6. Controller query database:
   ```sql
   SELECT * FROM alternatif 
   WHERE alternatif_id = '20211' 
   AND alternatif_id != '20211'  ← Hasilnya KOSONG!
   ```
7. Hasil query: **0 row** (tidak ada data lain dengan ID sama)
8. Validasi lolos ✅
9. Proses update berjalan
10. Pesan sukses ditampilkan

**Kenapa lolos?**
Karena query mengecualikan data dirinya sendiri (`WHERE id != '20211'`), jadi sistem tahu bahwa "20211" adalah ID milik data yang sedang diedit.

### Skenario 3: Import Excel dengan Data Mixed

**Situasi:**
User import Excel berisi 10 baris:
- 5 data valid (baru)
- 3 data duplikat dengan database
- 2 data duplikat dalam file Excel itu sendiri

**Alur:**
1. User upload file Excel
2. Sistem proses baris demi baris:
   - **Baris 1-5:** Valid → masuk array `temp_data`
   - **Baris 6-8:** Duplikat DB → masuk array `duplicate_data`
   - **Baris 9-10:** Duplikat dalam file → masuk array `duplicate_in_file`
3. Sistem insert 5 data valid ke database
4. Sistem buat pesan feedback:
   ```
   Berhasil import 5 data.
   ⚠️ 3 data dilewati (sudah ada di database):
   Kelurahan A (Tahun 2020), Kelurahan B (Tahun 2021), ...
   ❌ 2 data duplikat dalam file Excel:
   Kelurahan C (Tahun 2020) - Baris 9, ...
   ```
5. User melihat detail lengkap: mana yang berhasil, mana yang gagal

---

## Teknologi yang Digunakan

### 1. **PHP CodeIgniter 3**
- Framework MVC untuk struktur aplikasi
- Built-in session library untuk flashdata
- Database query builder untuk validasi

### 2. **MySQL Database**
- Storage data kelurahan dan kriteria
- Constraint PRIMARY KEY untuk integritas data
- Query SELECT untuk validasi duplikat

### 3. **Bootstrap Alert**
- Komponen UI untuk tampilkan feedback
- Class `.alert-success` untuk pesan sukses
- Class `.alert-danger` untuk pesan error

### 4. **Session Flash Data**
- Temporary storage untuk pesan feedback
- Auto-delete setelah 1 request
- Lebih aman dari cookie

### 5. **GET Parameter**
- `?notif=suces` atau `?notif=error`
- Trigger tampilan alert di view
- Simple dan mudah di-debug

---

## Keunggulan Sistem Ini

✅ **User-Friendly**
- Pesan error jelas dan spesifik
- User tahu persis apa yang salah
- Tidak ada error teknis yang membingungkan

✅ **Informatif**
- Menyebutkan data yang duplikat
- Memberi saran solusi (gunakan ID berbeda)
- Pesan import Excel detail per kategori

✅ **Integritas Data Terjaga**
- Mencegah data redundansi
- Validasi di level aplikasi (bukan hanya database)
- Multiple check untuk keamanan

✅ **Maintainable**
- Code terstruktur dan mudah dibaca
- Setiap validasi punya pesan sendiri
- Mudah ditambah validasi baru

✅ **Professional**
- Feedback system yang elegan
- Tidak menampilkan error localhost
- User experience yang baik

---

## Pertanyaan Umum untuk Bimbingan

### Q1: "Kenapa tidak langsung andalkan PRIMARY KEY database?"
**Jawaban:**
PRIMARY KEY database memang mencegah duplikat, tapi:
- Error yang muncul sangat teknis: `Duplicate entry '20211' for key 'PRIMARY'`
- User awam tidak paham maksudnya
- Tidak informatif dan tidak elegan
- Dengan validasi di aplikasi, kita bisa:
  - Customize pesan error
  - Beri context yang jelas
  - Tampilkan solusi yang actionable

### Q2: "Apa bedanya validasi INSERT dan UPDATE?"
**Jawaban:**
**INSERT:** Cek apakah data sudah ada (tanpa pengecualian)
```php
WHERE alternatif_id = '20211'
```

**UPDATE:** Cek apakah ada data LAIN yang sama (kecualikan data sendiri)
```php
WHERE alternatif_id = '20211' AND alternatif_id != '20211'
```

Ini penting karena saat edit, user mungkin tidak mengubah ID, jadi sistem harus mengabaikan data dirinya sendiri.

### Q3: "Bagaimana sistem tahu harus tampilkan alert apa?"
**Jawaban:**
Melalui 3 komponen yang bekerja sama:

1. **Controller:** Set flashdata dengan key 'error' atau 'suces'
   ```php
   $this->session->set_flashdata('error', 'Pesan...');
   ```

2. **Redirect dengan parameter:** `?notif=error`
   ```php
   redirect('dist/tambah?notif=error');
   ```

3. **View:** Cek parameter dan ambil flashdata
   ```php
   if (isset($_GET['notif'])) {
       _notif($this->session->flashdata($_GET['notif']));
   }
   ```

4. **Helper:** Render alert sesuai jenis notif
   ```php
   if ($notif == 'suces') {
       echo '<div class="alert alert-success">...</div>';
   } elseif ($notif == 'error') {
       echo '<div class="alert alert-danger">...</div>';
   }
   ```

### Q4: "Kenapa perlu validasi di import Excel?"
**Jawaban:**
Import Excel lebih kompleks karena:
1. **Volume besar:** Bisa ratusan baris sekaligus
2. **Duplikat internal:** Dalam 1 file bisa ada data duplikat
3. **Duplikat dengan DB:** Data di file mungkin sudah ada di database
4. **User perlu tahu detail:** Mana yang berhasil, mana yang gagal

Tanpa validasi detail, user tidak tahu:
- Berapa data yang masuk?
- Mana yang gagal?
- Kenapa gagal?

Dengan sistem ini, user mendapat laporan lengkap.

### Q5: "Apa yang terjadi jika flashdata tidak dihapus?"
**Jawaban:**
Flashdata otomatis terhapus setelah 1 request. Tapi jika pakai session biasa:
- Pesan akan terus muncul di setiap halaman
- Harus dihapus manual dengan `unset($_SESSION['error'])`
- Bisa menyebabkan bug jika lupa cleanup

Flashdata mengatasi masalah ini dengan auto-cleanup.

---

## Tips untuk Presentasi Bimbingan

1. **Mulai dari konsep umum → detail**
   - Jelaskan dulu apa itu validasi duplikat
   - Lalu jelaskan kenapa perlu feedback system
   - Baru masuk ke implementasi teknis

2. **Gunakan analogi**
   - "Seperti saat mendaftar email, jika username sudah dipakai, sistem kasih tahu dengan pesan yang jelas"
   - "Flashdata seperti sticky note yang otomatis hilang setelah dibaca"

3. **Tunjukkan perbandingan**
   - Tanpa sistem: Error teknis "Duplicate entry for key 'PRIMARY'"
   - Dengan sistem: "ID Kelurahan 20211 sudah digunakan! Gunakan ID yang berbeda."

4. **Siapkan contoh real**
   - Buka aplikasi
   - Demo input data duplikat
   - Tunjukkan pesan error yang muncul

5. **Tekankan manfaat**
   - User experience lebih baik
   - Sistem lebih profesional
   - Data integrity terjaga

---

## Kesimpulan

Sistem validasi duplikat dengan feedback elegan ini bekerja melalui **4 tahap utama**:

1. **Validasi di Controller** → Cek database apakah ada data duplikat
2. **Set Flashdata** → Simpan pesan sementara di session
3. **Redirect dengan Parameter** → Bawa informasi jenis notif ke halaman tujuan
4. **Render Alert di View** → Tampilkan pesan dengan styling yang sesuai

Sistem ini meningkatkan **user experience**, menjaga **integritas data**, dan membuat aplikasi terlihat lebih **profesional**.

---

**Dibuat untuk:** Bimbingan Skripsi  
**Tanggal:** 24 Desember 2025  
**Fitur:** Validasi Duplikat & Feedback System pada Sistem Informasi Clustering Banjir

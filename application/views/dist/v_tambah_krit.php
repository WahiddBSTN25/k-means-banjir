<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
<style>
.card-form {
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  background: rgba(45, 55, 72, 0.4);
  backdrop-filter: blur(20px);
}
.card-form .card-body {
  background: transparent;
}
.card-form .card-footer {
  background: rgba(55, 81, 126, 0.1);
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}
.form-group label {
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
  font-size: 0.875rem;
  margin-bottom: 8px;
}
.text-danger {
  color: #ef4444 !important;
}
.form-control {
  border-radius: 8px;
  border: 1px solid rgba(255, 255, 255, 0.15);
  font-size: 0.875rem;
  background: rgba(30, 41, 59, 0.5);
  color: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  transition: all 0.3s ease;
}
.form-control:focus {
  border-color: #6366f1;
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
  background: rgba(30, 41, 59, 0.7);
  color: #ffffff;
}
.form-control::placeholder {
  color: rgba(255, 255, 255, 0.4);
}
.form-control:disabled {
  background: rgba(30, 41, 59, 0.3);
  color: rgba(255, 255, 255, 0.5);
}
.form-text {
  font-size: 0.75rem;
  color: rgba(255, 255, 255, 0.6);
}
.alert-info {
  background: linear-gradient(135deg, rgba(33, 150, 243, 0.15) 0%, rgba(25, 118, 210, 0.15) 100%);
  border: 1px solid rgba(33, 150, 243, 0.3);
  color: rgba(255, 255, 255, 0.9);
  border-radius: 8px;
}
.btn-secondary {
  background: rgba(100, 116, 139, 0.5);
  border: 1px solid rgba(255, 255, 255, 0.15);
  color: rgba(255, 255, 255, 0.9);
}
.btn-secondary:hover {
  background: rgba(100, 116, 139, 0.7);
  color: #ffffff;
}
.icon-preview {
  background: rgba(99, 102, 241, 0.1);
  border: 2px dashed rgba(99, 102, 241, 0.3);
  border-radius: 8px;
  padding: 20px;
  text-align: center;
  margin-top: 10px;
  min-height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.icon-preview i {
  font-size: 32px;
  color: #6366f1;
}
.icon-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
  gap: 10px;
  margin-top: 10px;
  max-height: 200px;
  overflow-y: auto;
  padding: 10px;
  background: rgba(30, 41, 59, 0.3);
  border-radius: 8px;
}
.icon-item {
  padding: 15px;
  background: rgba(55, 81, 126, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 6px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
}
.icon-item:hover {
  background: rgba(99, 102, 241, 0.2);
  border-color: #6366f1;
  transform: scale(1.1);
}
.icon-item.selected {
  background: rgba(99, 102, 241, 0.3);
  border-color: #6366f1;
}
.icon-item i {
  font-size: 20px;
  color: rgba(255, 255, 255, 0.8);
}
</style>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Tambah Kriteria Baru</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="<?php echo base_url(); ?>dist/isikriteria">Kriteria</a></div>
              <div class="breadcrumb-item">Tambah</div>
            </div>
          </div>

          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card card-form">
                  <div class="card-header">
                    <h4>Form Tambah Kriteria Baru</h4>
                  </div>
                  <?php echo form_open('dist/tambah_isikriteria_act', ['class' => 'form-horizontal']); ?>
                  <div class="card-body">
                    <div class="alert alert-info">
                      <i class="fas fa-info-circle"></i> 
                      <strong>Perhatian:</strong> Menambah kriteria baru akan menambahkan kolom baru pada tabel kriteria. 
                      Pastikan nama field yang digunakan sesuai standar database (huruf kecil, tanpa spasi, gunakan underscore).
                    </div>

                    <div class="form-group">
                      <label>Nama Kriteria <span class="text-danger">*</span></label>
                      <input type="text" 
                             id="nama_kriteria"
                             name="nama" 
                             class="form-control"
                             placeholder="Contoh: Curah Hujan Rata-rata" 
                             autocomplete="off" 
                             required
                             onkeyup="generateFieldName()">
                      <small class="form-text text-muted">Nama yang akan ditampilkan pada sistem</small>
                    </div>
                    
                    <div class="form-group">
                      <label>Field Name (Nama Kolom Database) <span class="text-danger">*</span></label>
                      <input type="text" 
                             id="field_name"
                             name="isi" 
                             class="form-control"
                             placeholder="Contoh: curah_hujan_rata_rata"
                             autocomplete="off" 
                             required
                             pattern="[a-z0-9_]+"
                             title="Hanya huruf kecil, angka, dan underscore">
                      <small class="form-text text-muted">
                        Nama kolom di database. Auto-generate dari nama kriteria. 
                        <strong>Hanya huruf kecil, angka, dan underscore (_)</strong>
                      </small>
                    </div>

                    <div class="form-group">
                      <label>Icon Kriteria</label>
                      <input type="text" 
                             id="icon_input"
                             name="klas" 
                             class="form-control"
                             placeholder="Contoh: fas fa-cloud-rain"
                             autocomplete="off"
                             onkeyup="updateIconPreview()">
                      <small class="form-text text-muted">
                        Gunakan icon dari <a href="https://fontawesome.com/icons" target="_blank" style="color: #6366f1;">Font Awesome</a>
                        atau pilih dari daftar di bawah
                      </small>
                      <div class="icon-preview" id="icon_preview">
                        <i class="fas fa-question-circle"></i>
                      </div>
                    </div>

                    <div class="form-group">
                      <label>Pilih Icon Populer</label>
                      <div class="icon-list">
                        <div class="icon-item" onclick="selectIcon('fas fa-water')">
                          <i class="fas fa-water"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-cloud-rain')">
                          <i class="fas fa-cloud-rain"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-mountain')">
                          <i class="fas fa-mountain"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-building')">
                          <i class="fas fa-building"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-tree')">
                          <i class="fas fa-tree"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-home')">
                          <i class="fas fa-home"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-map-marked-alt')">
                          <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-chart-line')">
                          <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-users')">
                          <i class="fas fa-users"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-exclamation-triangle')">
                          <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-tint')">
                          <i class="fas fa-tint"></i>
                        </div>
                        <div class="icon-item" onclick="selectIcon('fas fa-sun')">
                          <i class="fas fa-sun"></i>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <label>Tipe Data <span class="text-danger">*</span></label>
                      <select name="tipe_data" id="tipe_data" class="form-control" required>
                        <option value="">Pilih Tipe Data</option>
                        <option value="INT" selected>Integer (Angka Bulat)</option>
                        <option value="DECIMAL">Decimal (Angka Desimal)</option>
                        <option value="VARCHAR">Text (VARCHAR)</option>
                      </select>
                      <small class="form-text text-muted">Tipe data untuk kolom di database</small>
                    </div>

                    <div class="form-group" id="length_group">
                      <label>Panjang Data</label>
                      <input type="number" 
                             id="length_data"
                             name="length_data" 
                             class="form-control"
                             placeholder="Contoh: 15"
                             value="15"
                             autocomplete="off">
                      <small class="form-text text-muted">Panjang maksimal data (default: 15 untuk INT, 10,2 untuk DECIMAL, 255 untuk VARCHAR)</small>
                    </div>
                  </div>
                  
                  <div class="card-footer">
                    <a href="<?php echo base_url(); ?>dist/isikriteria" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit" onclick="return confirm('Yakin ingin menambah kriteria baru? Ini akan menambahkan kolom baru pada tabel kriteria.')">
                      <i class="fas fa-save"></i> Simpan Kriteria
                    </button>
                  </div>
                  <?php echo form_close(); ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

<script>
function generateFieldName() {
  const nama = document.getElementById('nama_kriteria').value;
  const fieldName = nama.toLowerCase()
    .replace(/\s+/g, '_')
    .replace(/[^a-z0-9_]/g, '')
    .replace(/_+/g, '_')
    .replace(/^_|_$/g, '');
  document.getElementById('field_name').value = fieldName;
}

function updateIconPreview() {
  const iconClass = document.getElementById('icon_input').value;
  const preview = document.getElementById('icon_preview');
  if (iconClass.trim() !== '') {
    preview.innerHTML = '<i class="' + iconClass + '"></i>';
  } else {
    preview.innerHTML = '<i class="fas fa-question-circle"></i>';
  }
}

function selectIcon(iconClass) {
  document.getElementById('icon_input').value = iconClass;
  updateIconPreview();
  
  // Remove selected class from all items
  document.querySelectorAll('.icon-item').forEach(item => {
    item.classList.remove('selected');
  });
  
  // Add selected class to clicked item
  event.currentTarget.classList.add('selected');
}

// Update length field based on data type
document.getElementById('tipe_data').addEventListener('change', function() {
  const lengthInput = document.getElementById('length_data');
  const lengthGroup = document.getElementById('length_group');
  
  if (this.value === 'INT') {
    lengthInput.value = '15';
    lengthGroup.style.display = 'block';
  } else if (this.value === 'DECIMAL') {
    lengthInput.value = '10,2';
    lengthGroup.style.display = 'block';
  } else if (this.value === 'VARCHAR') {
    lengthInput.value = '255';
    lengthGroup.style.display = 'block';
  } else {
    lengthGroup.style.display = 'none';
  }
});
</script>

<?php $this->load->view('dist/_partials/footer'); ?>

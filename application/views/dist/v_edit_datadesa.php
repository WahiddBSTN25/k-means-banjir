<?php
defined('BASEPATH') OR exit('No direct script access allowed');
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
.form-control, .custom-file-label {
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
.custom-file-label::after {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  color: #ffffff;
  border-left: 1px solid rgba(255, 255, 255, 0.15);
}
.form-text {
  font-size: 0.75rem;
  color: rgba(255, 255, 255, 0.6);
}
.current-file {
  display: inline-block;
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
  padding: 8px 16px;
  border-radius: 8px;
  margin-top: 8px;
  font-size: 0.8rem;
  color: #ffffff;
  border: 1px solid rgba(99, 102, 241, 0.3);
  font-weight: 600;
}
.btn-warning-custom {
  background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important;
  border: 1px solid rgba(251, 191, 36, 0.3) !important;
  color: #ffffff !important;
  font-weight: 500;
  border-radius: 8px;
  transition: all 0.3s ease;
}
.btn-warning-custom:hover {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
  border-color: rgba(245, 158, 11, 0.5) !important;
  color: #ffffff !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(251, 191, 36, 0.5);
}
.btn-primary-white {
  color: #ffffff !important;
}
.btn-primary-white:hover {
  color: #ffffff !important;
}
</style>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Edit Kelurahan</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="<?php echo base_url(); ?>dist/datadesa">Data Kelurahan</a></div>
              <div class="breadcrumb-item">Edit</div>
            </div>
          </div>

          <div class="section-body">
            <?php if (isset($_GET['notif'])) : _notif($this->session->flashdata($_GET['notif'])); endif; ?>
            
            <div class="row">
              <div class="col-12">
                <div class="card card-form">
                  <div class="card-header">
                    <h4>Edit: <?php echo $alternatif->alternatif_nama; ?></h4>
                  </div>
                  <?php echo form_open_multipart('dist/update_datadesa/' . $alternatif->alternatif_id, ['class' => 'form-horizontal']); ?>
                  <div class="card-body">
                    <div class="form-group">
                      <label>ID Kelurahan <span class="text-danger">*</span></label>
                      <input type="text" 
                             name="id" 
                             value="<?php echo $alternatif->alternatif_id; ?>" 
                             class="form-control"
                             autocomplete="off" 
                             required>
                      <small class="form-text text-muted">Format: tahun + nomor urut</small>
                    </div>
                    
                    <div class="form-group">
                      <label>Kode Kelurahan <span class="text-danger">*</span></label>
                      <input type="text" 
                             name="kode" 
                             value="<?php echo $alternatif->alternatif_kode; ?>" 
                             class="form-control"
                             autocomplete="off" 
                             required>
                      <small class="form-text text-muted">Kode wilayah administratif</small>
                    </div>
                    
                    <div class="form-group">
                      <label>Nama Kelurahan <span class="text-danger">*</span></label>
                      <input type="text" 
                             name="nama"
                             value="<?php echo $alternatif->alternatif_nama; ?>" 
                             class="form-control" 
                             autocomplete="off"
                             required>
                    </div>
                    
                    <div class="form-group">
                      <label>File GeoJSON</label>
                      <div class="custom-file">
                        <input type="file" 
                               name="file" 
                               id="fileInput"
                               accept=".geojson,.json"
                               class="custom-file-input"
                               onchange="updateFileName(this)">
                        <label class="custom-file-label" for="fileInput" id="fileLabel">Pilih file baru (opsional)...</label>
                      </div>
                      <div class="current-file">File saat ini: <?php echo $alternatif->alternatif_file; ?></div>
                      <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah file (Max. 500KB)</small>
                    </div>
                  </div>
                  
                  <div class="card-footer">
                    <a href="<?php echo base_url(); ?>dist/datadesa" class="btn btn-primary btn-primary-white">Kembali</a>
                    <button class="btn btn-warning-custom" type="submit">Update</button>
                  </div>
                  <?php echo form_close(); ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

<script>
function updateFileName(input) {
  const fileName = input.files[0]?.name || 'Pilih file baru (opsional)...';
  document.getElementById('fileLabel').textContent = fileName;
}
</script>

<?php $this->load->view('dist/_partials/footer'); ?>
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
.form-control:disabled {
  background: rgba(30, 41, 59, 0.3);
  color: rgba(255, 255, 255, 0.5);
  cursor: not-allowed;
}
.form-text {
  font-size: 0.75rem;
  color: rgba(255, 255, 255, 0.6);
}
.alert-info {
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
  border: 1px solid rgba(245, 158, 11, 0.3);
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
.badge-field {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
  color: #ffffff;
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 0.8rem;
  border: 1px solid rgba(99, 102, 241, 0.3);
  font-family: 'Courier New', monospace;
  font-weight: 600;
  display: inline-block;
  margin-top: 5px;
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
            <h1>Edit Kriteria</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="<?php echo base_url(); ?>dist/isikriteria">Kriteria</a></div>
              <div class="breadcrumb-item">Edit</div>
            </div>
          </div>

          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card card-form">
                  <div class="card-header">
                    <h4>Form Edit Kriteria</h4>
                  </div>
                  <?php echo form_open('dist/update_isikriteria/' . $tes->id, ['class' => 'form-horizontal']); ?>
                  <div class="card-body">
                    <div class="alert alert-info">
                      <i class="fas fa-info-circle"></i> 
                      <strong>Info:</strong> Silakan ubah nama kriteria sesuai kebutuhan.
                    </div>

                    <div class="form-group">
                      <label>ID Kriteria</label>
                      <input type="text" 
                             disabled 
                             name="id" 
                             value="<?php echo $tes->id; ?>" 
                             class="form-control">
                      <small class="form-text text-muted">ID kriteria tidak dapat diubah</small>
                    </div>

                    <div class="form-group">
                      <label>Nama Kriteria <span class="text-danger">*</span></label>
                      <input type="text" 
                             class="form-control" 
                             name="nama"
                             value="<?php echo $tes->nama; ?>" 
                             autocomplete="off" 
                             autofocus
                             required 
                             placeholder="Contoh: Indeks Kejadian Banjir"
                             oninvalid="this.setCustomValidity('Nama kriteria tidak boleh kosong')"
                             oninput="setCustomValidity('')">
                      <small class="form-text text-muted">Nama yang akan ditampilkan pada sistem</small>
                    </div>
                  </div>
                  
                  <div class="card-footer">
                    <a href="<?php echo base_url(); ?>dist/isikriteria" class="btn btn-primary btn-primary-white">
                      <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button class="btn btn-warning-custom" type="submit">
                      <i class="fas fa-save"></i> Update Kriteria
                    </button>
                  </div>
                  <?php echo form_close(); ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
<?php $this->load->view('dist/_partials/footer');?>
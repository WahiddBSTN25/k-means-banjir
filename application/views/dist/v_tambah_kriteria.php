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
.form-control, .form-control-sm {
  border-radius: 8px;
  border: 1px solid rgba(255, 255, 255, 0.15);
  font-size: 0.875rem;
  background: rgba(30, 41, 59, 0.5);
  color: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  transition: all 0.3s ease;
}
.form-control:focus, .form-control-sm:focus {
  border-color: #6366f1;
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
  background: rgba(30, 41, 59, 0.7);
  color: #ffffff;
}
.form-control::placeholder {
  color: rgba(255, 255, 255, 0.4);
}
.form-text {
  font-size: 0.75rem;
  color: rgba(255, 255, 255, 0.6);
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
.btn-warning-custom {
  background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important;
  border: 1px solid rgba(251, 191, 36, 0.3) !important;
  color: #ffffff !important;
  font-weight: 700;
  border-radius: 8px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4) !important;
}
.btn-warning-custom:hover {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
  border-color: rgba(245, 158, 11, 0.5) !important;
  color: #ffffff !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(251, 191, 36, 0.5) !important;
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
            <h1>Tambah Data Kriteria Banjir</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="<?php echo base_url(); ?>dist/kriteria">Data Kriteria</a></div>
              <div class="breadcrumb-item">Tambah</div>
            </div>
          </div>

          <div class="section-body">

            <?php if (!empty($this->session->flashdata('error'))) {?>
			<div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%); border: 1px solid rgba(239, 68, 68, 0.3); color: rgba(255, 255, 255, 0.9); border-radius: 8px;">
        <i class="fas fa-exclamation-triangle"></i> <?=$this->session->flashdata('error');?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: rgba(255, 255, 255, 0.9);">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
			<?php }?>

            <div class="row">
              <div class="col-12">
                <div class="card card-form">
                  <div class="card-header">
                    <h4>Form Tambah Data Kriteria Per Kelurahan</h4>
                  </div>
                  <?php echo form_open_multipart('dist/tambah_kriteria_act', ['class' => 'form-horizontal']); ?>
                  <div class="card-body">
                    <div class="form-group">
                      <label>Alternatif ID</label>
                      <select class="form-control form-control-sm" name="alternatif_id">
                      <?php
foreach ($alternatif->result_array() as $s) {?>

                        <option value="<?php echo $s['alternatif_id']; ?>"><?php echo $s['alternatif_id'] . ' | ' . $s['alternatif_nama']; ?></option>
                      <?php }?>
                      </select>
                    </div>
<?php foreach ($tes->result() as $t_krit) {
    $n_krit = $t_krit->nama;
    $i_krit = $t_krit->isi;?>
    <?php if ($i_krit != "struktur_tanah") {?>
                    <div class="form-group">
                      <label><?php echo $n_krit; ?></label>
                      <input type="number" name="<?php echo $i_krit; ?>" autocomplete="off" autofocus required oninvalid="this.setCustomValidity('Tidak boleh kosong')" oninput="setCustomValidity('')" class="form-control form-control-sm">
                    </div>
                    <?php } elseif ($i_krit == "struktur_tanah") {?>

                    <div class="form-group">
                      <label>Topografi sebagian besar wilayah Kelurahan</label>
                      <select class="form-control form-control-sm" name="<?php echo $i_krit; ?>">
                        <option value="0">Pilih</option>
                        <option value="1">1 | Puncak/Tebing</option>
                        <option value="2">2 | Lereng</option>
                        <option value="3">3 | Dataran</option>
                        <option value="4">4 | Lembah</option>
                      </select>
                    </div>
                    <?php }}?>

                    <div class="form-group">
                      <label>Tahun</label>
                      <input type="number" name="tahun" autocomplete="off" autofocus required oninvalid="this.setCustomValidity('Tidak boleh kosong')" oninput="setCustomValidity('')" class="form-control form-control-sm">
                    </div>

                  </div>
                  
                  <div class="card-footer">
                    <a href="<?php echo base_url(); ?>dist/kriteria" class="btn btn-primary btn-primary-white">
                      <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button class="btn btn-warning-custom" type="submit">
                      <i class="fas fa-save"></i> Simpan Data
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
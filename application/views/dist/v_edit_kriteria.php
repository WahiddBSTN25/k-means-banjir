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
            <h1>Edit Data Kriteria Banjir</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="<?php echo base_url(); ?>dist/kriteria">Data Kriteria</a></div>
              <div class="breadcrumb-item">Edit</div>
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
                    <h4>Form Edit Data Kriteria Per Kelurahan</h4>
                  </div>
                  <?php echo form_open_multipart('dist/update_kriteria/' . $kriteria->kriteria_id, ['class' => 'form-horizontal']); ?>
				          <div class="card-body">

                    <div class="form-group">
                      <label>Alternatif ID</label>
                      <select class="form-control form-control-sm" name="alternatif_id">
                      <?php
foreach ($alternatif->result_array() as $s) {?>

                        <option <?php if ($kriteria->alternatif_id == $s['alternatif_id']) {echo 'selected';}?> value="<?php echo $s['alternatif_id']; ?>"><?php echo $s['alternatif_id'] . ' | ' . $s['alternatif_nama']; ?></option>
                      <?php }?>
                      </select>

                    </div>
                    <?php foreach ($tes->result() as $tt) {
    $nama_t = $tt->nama;
    $isi_t = $tt->isi;?>
                      <?php if ($isi_t != "struktur_tanah") {?>
                    <div class="form-group">
                      <label><?php echo $tt->nama; ?></label>
                      <input type="text" class="form-control" name="<?php echo $isi_t; ?>"
									    value="<?php echo $kriteria->$isi_t; ?>" autocomplete="off" autofocus
									    required oninvalid="this.setCustomValidity('Tidak boleh kosong')"
									    oninput="setCustomValidity('')">
                    </div>
                    <?php } elseif ($isi_t == "struktur_tanah") {?>
                    <div class="form-group">
                      <label><?php echo $nama_t; ?></label>
                      <select class="form-control form-control-sm" name="<?php echo $isi_t; ?>">
                      <?php foreach ($krit->result_array() as $b) {?>
                        <option <?php if ($kriteria->$isi_t == $b['nilai']) {echo 'selected';}?> value="<?php echo $b['nilai']; ?>">
                        <?php echo $b['nilai'] . ' | ' . $b['nama']; ?>
                      </option>
                        <?php }?>
                      </select>
                    </div>

                    <?php }}?>
                    <div class="form-group">
                      <label>Tahun</label>
                      <input type="text" class="form-control" name="tahun"
									    value="<?php echo $kriteria->tahun; ?>" autocomplete="off" autofocus
									    required oninvalid="this.setCustomValidity('Tidak boleh kosong')"
									    oninput="setCustomValidity('')">
                    </div>

                  </div>
                  
                  <div class="card-footer">
                    <a href="<?php echo base_url(); ?>dist/kriteria" class="btn btn-primary btn-primary-white">
                      <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button class="btn btn-warning-custom" type="submit">
                      <i class="fas fa-save"></i> Update Data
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
<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
<style>
.year-filter-card {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 20px;
  border: 1px solid rgba(239, 68, 68, 0.3);
  box-shadow: 0 8px 32px rgba(239, 68, 68, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
}
.year-filter-card h6 {
  color: #ffffff;
  font-weight: 700;
  margin-bottom: 15px;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.year-filter-card select {
  background: rgba(30, 41, 59, 0.5);
  border: 1px solid rgba(255, 255, 255, 0.15);
  color: rgba(255, 255, 255, 0.95);
  border-radius: 8px;
  padding: 8px 12px;
  font-weight: 600;
}
.year-filter-card select:focus {
  border-color: #ef4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
  background: rgba(30, 41, 59, 0.7);
  outline: none;
}
.stats-card {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(139, 92, 246, 0.15) 100%);
  border-radius: 12px;
  padding: 16px 20px;
  margin-bottom: 20px;
  border-left: 4px solid #6366f1;
  border: 1px solid rgba(99, 102, 241, 0.3);
  box-shadow: 0 8px 32px rgba(99, 102, 241, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.stats-card:hover {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.25) 0%, rgba(139, 92, 246, 0.25) 100%);
  transform: translateY(-3px);
  box-shadow: 0 12px 40px rgba(99, 102, 241, 0.4);
}
.stats-number {
  font-size: 2rem;
  font-weight: 800;
  color: #ffffff;
  margin-bottom: 4px;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
}
.stats-label {
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.875rem;
  font-weight: 600;
  letter-spacing: 0.5px;
}
.card-clean {
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  background: rgba(45, 55, 72, 0.4);
  backdrop-filter: blur(20px);
}
.table thead th {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  border: none;
  color: #ffffff !important;
  font-weight: 700;
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 1px;
  padding: 16px 12px;
}
.table tbody td {
  padding: 14px 12px;
  vertical-align: middle;
  color: rgba(255, 255, 255, 0.9);
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}
.table tbody tr {
  background: transparent;
  transition: all 0.3s ease;
}
.table tbody tr:hover {
  background-color: rgba(55, 81, 126, 0.15);
  transform: scale(1.01);
}
.btn-sm {
  padding: 6px 12px;
  font-size: 0.8rem;
  border-radius: 6px;
  font-weight: 600;
  transition: all 0.3s ease;
}
.btn-sm i {
  color: #ffffff !important;
}
.card-header-action .btn-primary,
.section-tambah .btn-primary {
  background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%) !important;
  color: #37517e !important;
  border: 1px solid rgba(255, 255, 255, 0.3) !important;
  box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2) !important;
  font-weight: 700;
}
.card-header-action .btn-primary i,
.section-tambah .btn-primary i {
  color: #37517e !important;
}
.card-header-action .btn-primary:hover,
.section-tambah .btn-primary:hover {
  background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%) !important;
  box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3) !important;
  transform: translateY(-2px);
}
.btn-danger {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
  border: none !important;
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3) !important;
}
.btn-danger:hover {
  background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
  box-shadow: 0 6px 18px rgba(239, 68, 68, 0.5) !important;
  transform: translateY(-2px);
}
.btn-success {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
  border: none !important;
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3) !important;
}
.btn-success:hover {
  background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
  box-shadow: 0 6px 18px rgba(16, 185, 129, 0.5) !important;
  transform: translateY(-2px);
}
.alert-info {
  background: linear-gradient(135deg, rgba(33, 150, 243, 0.15) 0%, rgba(25, 118, 210, 0.15) 100%);
  border: 1px solid rgba(33, 150, 243, 0.3);
  color: rgba(255, 255, 255, 0.9);
  border-radius: 8px;
}
.inkk {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
  padding: 12px 16px;
  border-radius: 8px;
  border: 1px solid rgba(16, 185, 129, 0.3);
}
.inkk input[type="file"] {
  background: rgba(30, 41, 59, 0.5);
  border: 1px solid rgba(255, 255, 255, 0.15);
  color: rgba(255, 255, 255, 0.95);
  border-radius: 6px;
  padding: 6px 12px;
  font-size: 0.85rem;
}
.inkk input[type="file"]::file-selector-button {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  border: none;
  color: white;
  padding: 6px 12px;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
  margin-right: 10px;
}
.inkk input[type="file"]::file-selector-button:hover {
  background: linear-gradient(135deg, #059669 0%, #047857 100%);
}
.action-bar {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  padding: 15px;
  background: rgba(55, 81, 126, 0.1);
  border-radius: 10px;
  margin-bottom: 20px;
}
</style>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Data Kriteria Banjir</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item">Data Kriteria Banjir</div>
            </div>
          </div>

          <div class="section-body">

            <?php if (!empty($this->session->flashdata('status'))) {?>
			<div class="alert alert-info" role="alert">
        <i class="fas fa-check-circle"></i> <?=$this->session->flashdata('status');?>
      </div>
			<?php }?>


            <?php if (isset($_GET['notif'])): _notif($this->session->flashdata($_GET['notif']));
endif;?>
          
          <div class="row">
              <div class="col-12">
                <div class="card card-clean">
                  <div class="card-header">
                    <h4>Data Kriteria Banjir Per Kelurahan</h4>
                  </div>
                  <div class="card-body">
                    <div class="action-bar">
                      <a href="<?php echo base_url(); ?>dist/tambah_kriteria" class="btn btn-warning btn-sm" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important; border: 1px solid rgba(251, 191, 36, 0.3) !important; color: #ffffff !important; font-weight: 700; box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4) !important;">
                        <i class="fas fa-plus"></i> Tambah Data
                      </a>
                      
                      <?php echo form_open('dist/kriteria', ['style' => 'display: inline-flex; align-items: center; gap: 10px; margin: 0;']); ?>
                        <div class="year-filter-card" style="margin: 0; padding: 12px 16px; display: inline-flex; align-items: center; gap: 10px;">
                          <h6 style="margin: 0; font-size: 12px;">
                            <i class="fas fa-trash-alt"></i> Hapus Data Tahun:
                          </h6>
                          <select name="n_tahun" style="width: 120px; margin: 0;">
                            <?php foreach ($data_tahun->result_array() as $s) {?>
                              <option value="<?php echo $s['tahun']; ?>"><?php echo $s['tahun']; ?></option>
                            <?php }?>
                          </select>
                          <button class="btn btn-danger btn-sm" name="sub" type="submit" onclick="return confirm('Yakin hapus semua data tahun ini?')">
                            <i class="fas fa-trash"></i> Hapus
                          </button>
                        </div>
                      <?php echo form_close(); ?>
                      
                      <form class="inkk" action="<?=base_url('dist/import_excel');?>" method="post" enctype="multipart/form-data" style="margin: 0;">
                        <input type="file" name="fileExcel" required accept=".xls,.xlsx">
                        <button class='btn btn-success btn-sm' type="submit">
                          <i class="fas fa-file-upload"></i> Import Excel
                        </button>
                      </form>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table" id="table-1">
                        <thead>
                          <tr>
                            <th class="text-center" width="40">#</th>
                            <th width="120">Alternatif ID</th>
                            <?php foreach ($tes->result() as $t_krit) {?>
                            <th>
                              <?php echo $t_krit->klas; ?>
                              <?php echo $t_krit->nama; ?>
                            </th>
                            <?php }?>
                            <th width="100">Tahun</th>
                            <th width="180">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
$no = 1;
foreach ($kriteria->result() as $a) {
    ?>
                          <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><strong><?php echo $a->alternatif_id; ?></strong></td>
                            <?php foreach ($tes->result() as $t_krit) {
                              $nama_t=$t_krit->isi;?>
                            <td><?php echo $a->$nama_t; ?></td>
                            <?php } ?>
                            <td>
                              <span style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%); color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; border: 1px solid rgba(99, 102, 241, 0.3); font-weight: 600;">
                                <?php echo $a->tahun; ?>
                              </span>
                            </td>
                            <td>
                              <a href="<?php echo base_url() . 'dist/edit_kriteria/' . $a->kriteria_id ?>" 
                                 class="btn btn-sm btn-primary"
                                 title="Edit Data">
                                <i class="fas fa-edit"></i>
                              </a>
                              <a href="<?php echo base_url() . 'dist/delete_kriteria/' . $a->kriteria_id ?>" 
                                 class="btn btn-sm btn-danger"
                                 onclick="return confirm('Yakin hapus data ini?')"
                                 title="Hapus Data">
                                <i class="fas fa-trash"></i>
                              </a>
                            </td>
                          </tr>
                        <?php
}
?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
<?php $this->load->view('dist/_partials/footer');?>
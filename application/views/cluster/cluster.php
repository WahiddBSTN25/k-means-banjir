<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
<style>
.process-card {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(139, 92, 246, 0.15) 100%);
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  border: 1px solid rgba(99, 102, 241, 0.3);
  box-shadow: 0 8px 32px rgba(99, 102, 241, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
}
.process-card h5 {
  color: #ffffff;
  font-weight: 700;
  margin-bottom: 20px;
  font-size: 16px;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.year-select {
  background: rgba(30, 41, 59, 0.5);
  border: 1px solid rgba(255, 255, 255, 0.15);
  color: rgba(255, 255, 255, 0.95);
  border-radius: 8px;
  padding: 10px 15px;
  font-weight: 600;
  font-size: 14px;
  min-width: 120px;
}
.year-select:focus {
  border-color: #6366f1;
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
  background: rgba(30, 41, 59, 0.7);
  outline: none;
}
.centroid-card {
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  background: rgba(45, 55, 72, 0.4);
  backdrop-filter: blur(20px);
  margin-bottom: 20px;
}
.centroid-card .card-header {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  color: #ffffff;
  font-weight: 700;
  border-radius: 12px 12px 0 0;
  padding: 20px;
}
.centroid-card .card-body {
  padding: 30px;
}
.centroid-table {
  width: 100%;
  max-width: 600px;
  margin: 0 auto;
}
.centroid-table td {
  padding: 10px;
  color: rgba(255, 255, 255, 0.9);
  text-align: center;
}
.centroid-table label {
  font-weight: 700;
  font-size: 18px;
  color: #6366f1;
  text-shadow: 0 2px 8px rgba(99, 102, 241, 0.5);
}
.inku {
  background: rgba(30, 41, 59, 0.5);
  border: 1px solid rgba(255, 255, 255, 0.15);
  color: rgba(255, 255, 255, 0.95);
  border-radius: 8px;
  padding: 10px 15px;
  font-weight: 600;
  width: 100%;
  transition: all 0.3s ease;
}
.inku:focus {
  border-color: #6366f1;
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
  background: rgba(30, 41, 59, 0.7);
  outline: none;
}
.inku::placeholder {
  color: rgba(255, 255, 255, 0.4);
}
.centroid-note {
  color: #ef4444;
  font-size: 13px;
  font-style: italic;
  text-align: right;
  padding-top: 10px;
  font-weight: 600;
}
.action-bar {
  display: flex;
  align-items: center;
  gap: 15px;
  flex-wrap: wrap;
  padding: 20px;
  background: rgba(55, 81, 126, 0.1);
  border-radius: 10px;
  margin-bottom: 20px;
}
.card-clean {
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  background: rgba(45, 55, 72, 0.4);
  backdrop-filter: blur(20px);
}
.table thead th,
.table thead td {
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
.btn-primary {
  background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%) !important;
  color: #37517e !important;
  border: 1px solid rgba(255, 255, 255, 0.3) !important;
  box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2) !important;
  font-weight: 700;
  padding: 12px 30px;
  border-radius: 8px;
  font-size: 15px;
}
.btn-primary:hover {
  background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%) !important;
  box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3) !important;
  transform: translateY(-2px);
}
.btn-warning {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
  border: none !important;
  box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3) !important;
  color: #ffffff !important;
  font-weight: 700;
}
.btn-warning:hover {
  background: linear-gradient(135deg, #d97706 0%, #b45309 100%) !important;
  box-shadow: 0 6px 18px rgba(245, 158, 11, 0.5) !important;
  transform: translateY(-2px);
}
.btn-filter-year {
  background: rgba(55, 81, 126, 0.3) !important;
  border: 1px solid rgba(255, 255, 255, 0.2) !important;
  color: rgba(255, 255, 255, 0.8) !important;
  padding: 8px 20px;
  font-weight: 600;
  font-size: 13px;
  border-radius: 8px;
  margin: 0 5px;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
.btn-filter-year:hover {
  background: rgba(99, 102, 241, 0.3) !important;
  border-color: rgba(99, 102, 241, 0.5) !important;
  color: #ffffff !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}
.btn-filter-year.active {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%) !important;
  border-color: transparent !important;
  color: #ffffff !important;
  box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
  transform: scale(1.05);
}
.btn-group {
  display: inline-flex;
  gap: 5px;
}
</style>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Proses Clustering K-Means</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item">Proses Clustering</div>
            </div>
          </div>

          <div class="section-body">
            <?php if (isset($_GET['notif'])): _notif($this->session->flashdata($_GET['notif']));endif;?>
            
            <div class="row">
              <div class="col-12">
                <div class="card card-clean">
                  <div class="card-header" style="display: block;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                      <div style="display: flex; align-items: center; gap: 15px;">
                        <h4 style="margin: 0;">Data Kriteria Kelurahan</h4>
                        <?php if (isset($is_normalized) && $is_normalized): ?>
                          <span style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);">
                            <i class="fas fa-check-circle"></i> DATA TERNORMALISASI
                          </span>
                        <?php else: ?>
                          <span style="background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%); color: #ffffff; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(107, 114, 128, 0.3);">
                            <i class="fas fa-database"></i> DATA ASLI
                          </span>
                        <?php endif; ?>
                      </div>
                      <!-- Form Normalisasi -->
                      <?php echo form_open('cluster/normali', ['style' => 'display: inline-flex; align-items: center; gap: 10px; margin: 0;']); ?>
                        <div style="display: flex; align-items: center; gap: 10px;">
                          <label style="color: rgba(255, 255, 255, 0.9); font-weight: 600; margin: 0; font-size: 13px;">Normalisasi:</label>
                          <select class="year-select" name="n_tahun" style="min-width: 100px; padding: 8px 12px;">
                            <?php foreach ($data_tahun->result_array() as $s) {?>
                              <option value="<?php echo $s['tahun']; ?>" <?php echo (isset($tahun_dipilih) && $tahun_dipilih == $s['tahun']) ? 'selected' : ''; ?>>
                                <?php echo $s['tahun']; ?>
                              </option>
                            <?php }?>
                          </select>
                          <button class="btn btn-warning btn-sm" name="sub" type="submit">
                            <i class="fas fa-random"></i> Normalisasi
                          </button>
                        </div>
                      <?php echo form_close(); ?>
                    </div>
                    
                    <!-- Filter Tahun dengan Button Pills -->
                    <div style="display: flex; align-items: center; gap: 10px; padding: 10px 0;">
                      <label style="color: rgba(255, 255, 255, 0.9); font-weight: 600; margin: 0; font-size: 13px;">
                        <i class="fas fa-filter"></i> Filter Tahun:
                      </label>
                      <div class="btn-group" role="group">
                        <?php foreach ($data_tahun->result_array() as $s) {?>
                          <button type="button" 
                                  class="btn btn-filter-year <?php echo (isset($tahun_dipilih) && $tahun_dipilih == $s['tahun']) ? 'active' : ''; ?>" 
                                  onclick="filterByYearBtn(<?php echo $s['tahun']; ?>)">
                            <?php echo $s['tahun']; ?>
                          </button>
                        <?php }?>
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table" id="table-1">
                        <thead>
                          <tr>
                            <th>Kode Kelurahan</th>
                            <th>Nama Kelurahan</th>
                            <?php foreach ($tes->result() as $tes_t) {?>
                            <th>
                              <?php echo $tes_t->klas; ?>
                              <?php echo $tes_t->nama; ?>
                            </th>
                            <?php }?>
                            <th>Tahun</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($alternatif->result_array() as $s) {?>
                          <tr>
                            <td><strong><?php echo $s['alternatif_kode']; ?></strong></td>
                            <td><?php echo $s['alternatif_nama']; ?></td>
                            <td>
                              <?php 
                              if (isset($is_normalized) && $is_normalized) {
                                echo number_format($s['banyak_kejadian_banjir'], 4, '.', '');
                              } else {
                                echo $s['banyak_kejadian_banjir'];
                              }
                              ?>
                            </td>
                            <td>
                              <?php 
                              if (isset($is_normalized) && $is_normalized) {
                                echo number_format($s['korban_jiwa_banjir'], 4, '.', '');
                              } else {
                                echo $s['korban_jiwa_banjir'];
                              }
                              ?>
                            </td>
                            <td>
                              <?php 
                              if (isset($is_normalized) && $is_normalized) {
                                echo number_format($s['jumlah_bangunan_di_bantaran_sungai'], 4, '.', '');
                              } else {
                                echo $s['jumlah_bangunan_di_bantaran_sungai'];
                              }
                              ?>
                            </td>
                            <td>
                              <span style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%); color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; border: 1px solid rgba(99, 102, 241, 0.3); font-weight: 600;">
                                <?php echo $s['tahun']; ?>
                              </span>
                            </td>
                          </tr>
                          <?php }?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <?php echo form_open('cluster/iterasi_kmeans'); ?>

            <div class="row">
              <div class="col-12">
                <div class="centroid-card">
                  <div class="card-header">
                    <h4 style="margin: 0;">
                      <i class="fas fa-crosshairs"></i> Input Centroid Awal & Proses Clustering
                    </h4>
                  </div>
                  <div class="card-body">
                    <div style="margin-bottom: 25px; padding: 15px; background: rgba(99, 102, 241, 0.1); border-radius: 8px; border: 1px solid rgba(99, 102, 241, 0.3);">
                      <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                          <label style="color: rgba(255, 255, 255, 0.9); font-weight: 600; margin: 0;">Pilih Tahun:</label>
                          <select class="year-select" name="k_tahun">
                            <?php foreach ($data_tahun->result_array() as $s) {?>
                              <option value="<?php echo $s['tahun']; ?>"><?php echo $s['tahun']; ?></option>
                            <?php }?>
                          </select>
                        </div>
                        <button type="submit" name="proses" class="btn btn-warning">
                          <i class="fas fa-calculator"></i> Mulai Perhitungan K-Means
                        </button>
                      </div>
                    </div>
                    
                    <table class="centroid-table">
                      <tr>
                        <td colspan="3" style="padding-bottom: 20px;">
                          <p style="color: rgba(255, 255, 255, 0.7); margin: 0; font-size: 14px;">
                            Masukkan nilai centroid awal untuk 3 cluster atau kosongkan untuk generate otomatis
                          </p>
                        </td>
                      </tr>
                      
                      <tr><td colspan="3"><label>C1 (Sangat Rawan)</label></td></tr>
                      <tr>
                        <td><input type="number" name="x1" class="inku" placeholder="x1 (0-1)" step="0.01" min="0" max="1"></td>
                        <td><input type="number" name="y1" class="inku" placeholder="y1 (0-1)" step="0.01" min="0" max="1"></td>
                        <td><input type="number" name="z1" class="inku" placeholder="z1 (0-1)" step="0.01" min="0" max="1"></td>
                      </tr>
                      
                      <tr><td colspan="3" style="padding-top: 15px;"><label>C2 (Rawan)</label></td></tr>
                      <tr>
                        <td><input type="number" name="x2" class="inku" placeholder="x2 (0-1)" step="0.01" min="0" max="1"></td>
                        <td><input type="number" name="y2" class="inku" placeholder="y2 (0-1)" step="0.01" min="0" max="1"></td>
                        <td><input type="number" name="z2" class="inku" placeholder="z2 (0-1)" step="0.01" min="0" max="1"></td>
                      </tr>
                      
                      <tr><td colspan="3" style="padding-top: 15px;"><label>C3 (Tidak Rawan)</label></td></tr>
                      <tr>
                        <td><input type="number" name="x3" class="inku" placeholder="x3 (0-1)" step="0.01" min="0" max="1"></td>
                        <td><input type="number" name="y3" class="inku" placeholder="y3 (0-1)" step="0.01" min="0" max="1"></td>
                        <td><input type="number" name="z3" class="inku" placeholder="z3 (0-1)" step="0.01" min="0" max="1"></td>
                      </tr>
                      
                      <tr>
                        <td colspan="3" class="centroid-note">
                          <i class="fas fa-info-circle"></i> Kosongkan jika centroid ingin digenerate otomatis oleh sistem
                        </td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            
            <?php echo form_close(); ?>
          </div>
        </section>
      </div>

<script>
function filterByYearBtn(tahun) {
  window.location.href = '<?php echo base_url('cluster/cluster'); ?>?tahun=' + tahun;
}
</script>

<?php $this->load->view('dist/_partials/footer');?>
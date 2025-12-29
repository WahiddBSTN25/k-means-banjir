<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
<style>
.iteration-matrix-card {
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  background: rgba(45, 55, 72, 0.4);
  backdrop-filter: blur(20px);
  margin-bottom: 24px;
}

.iteration-matrix-card .card-header {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  color: #ffffff;
  font-weight: 700;
  border-radius: 12px 12px 0 0;
  padding: 20px;
  border: none;
}

.iteration-matrix-card .card-header h4 {
  margin: 0;
  color: #ffffff !important;
  font-size: 1.1rem;
}

.iteration-matrix-card .card-body {
  padding: 24px;
}

.iteration-number {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
  border: 2px solid rgba(16, 185, 129, 0.4);
  border-radius: 10px;
  padding: 16px;
  margin-bottom: 20px;
  text-align: center;
}

.iteration-number h3 {
  margin: 0;
  color: #10b981;
  font-size: 1.5rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.table-matrix {
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 0;
}

.table-matrix thead th {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
  border: 1px solid rgba(255, 255, 255, 0.1) !important;
  color: #ffffff !important;
  font-weight: 700;
  font-size: 0.95rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 14px 12px;
  text-align: center;
  vertical-align: middle;
}

.table-matrix tbody td {
  padding: 12px;
  vertical-align: middle;
  color: rgba(255, 255, 255, 0.9);
  border: 1px solid rgba(255, 255, 255, 0.05);
  background: rgba(30, 41, 59, 0.3);
  text-align: center;
  font-size: 0.95rem;
  font-weight: 600;
}

.table-matrix tbody tr:hover {
  background-color: rgba(55, 81, 126, 0.15);
}

.cell-active-c1 {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.4) 0%, rgba(220, 38, 38, 0.4) 100%) !important;
  border: 2px solid #ef4444 !important;
  color: #ffffff !important;
  font-weight: 800;
}

.cell-active-c2 {
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.4) 0%, rgba(217, 119, 6, 0.4) 100%) !important;
  border: 2px solid #f59e0b !important;
  color: #ffffff !important;
  font-weight: 800;
}

.cell-active-c3 {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.4) 0%, rgba(5, 150, 105, 0.4) 100%) !important;
  border: 2px solid #10b981 !important;
  color: #ffffff !important;
  font-weight: 800;
}

.cell-inactive {
  background: rgba(71, 85, 105, 0.2) !important;
  color: rgba(255, 255, 255, 0.3) !important;
}

.btn-results {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
  color: #ffffff !important;
  border: none !important;
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3) !important;
  font-weight: 700;
  padding: 12px 24px;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.btn-results:hover {
  background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
  box-shadow: 0 6px 18px rgba(16, 185, 129, 0.5) !important;
  transform: translateY(-2px);
}

.btn-primary {
  background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%) !important;
  color: #37517e !important;
  border: 1px solid rgba(255, 255, 255, 0.3) !important;
  box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2) !important;
  font-weight: 700;
  padding: 12px 24px;
  border-radius: 8px;
  transition: all 0.3s ease;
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
  padding: 12px 24px;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.btn-warning:hover {
  background: linear-gradient(135deg, #d97706 0%, #b45309 100%) !important;
  box-shadow: 0 6px 18px rgba(245, 158, 11, 0.5) !important;
  transform: translateY(-2px);
}

.action-buttons {
  margin-bottom: 24px;
}

.legend-section {
  background: rgba(45, 55, 72, 0.4);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 10px;
  padding: 16px;
  margin-bottom: 24px;
  backdrop-filter: blur(10px);
}

.legend-section h6 {
  color: #ffffff;
  font-weight: 700;
  margin-bottom: 12px;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.legend-items {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 8px;
}

.legend-box {
  width: 24px;
  height: 24px;
  border-radius: 4px;
  border: 2px solid;
}

.legend-box.c1 {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.4) 0%, rgba(220, 38, 38, 0.4) 100%);
  border-color: #ef4444;
}

.legend-box.c2 {
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.4) 0%, rgba(217, 119, 6, 0.4) 100%);
  border-color: #f59e0b;
}

.legend-box.c3 {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.4) 0%, rgba(5, 150, 105, 0.4) 100%);
  border-color: #10b981;
}

.legend-text {
  color: rgba(255, 255, 255, 0.9);
  font-size: 0.85rem;
  font-weight: 600;
}
</style>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Data Hasil Iterasi Tahun <?php $d = $_GET['tahun'];
echo $d;?></h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item">Hasil Iterasi</div>
            </div>
          </div>

          <div class="section-body">
            <?php error_reporting(0);?>

            <!-- Action Buttons -->
            <div class="action-buttons">
              <a class="btn btn-primary" href="<?php echo base_url(); ?>cluster/cluster">
                <i class="fas fa-redo"></i> Mulai Awal
              </a>
              <?php 
              if ($d == 1) {
                  $tahun = '?tahun=' . $d;
              } else {
                  $tahun = '?tahun=' . $d;
              }
              ?>
              <a class="btn btn-warning" href="<?php echo base_url(); ?>dist/tampil_peta<?php echo $tahun ?>">
                <i class="fas fa-map"></i> Lihat Peta
              </a>
              <a class="btn btn-results" href="<?php echo base_url(); ?>cluster/hasil_clustering<?php echo $tahun ?>">
                <i class="fas fa-chart-bar"></i> Lihat Hasil Clustering
              </a>
            </div>

            <!-- Legend Section -->
            <div class="legend-section">
              <h6><i class="fas fa-info-circle"></i> Keterangan Warna</h6>
              <div class="legend-items">
                <div class="legend-item">
                  <div class="legend-box c1"></div>
                  <span class="legend-text">C1 - Sangat Rawan</span>
                </div>
                <div class="legend-item">
                  <div class="legend-box c2"></div>
                  <span class="legend-text">C2 - Rawan</span>
                </div>
                <div class="legend-item">
                  <div class="legend-box c3"></div>
                  <span class="legend-text">C3 - Tidak Rawan</span>
                </div>
              </div>
            </div>
            <!-- Iteration Matrix Cards -->
            <?php
            foreach ($q->result_array() as $hq) {
            ?>
            <div class="row">
              <div class="col-12">
                <div class="card iteration-matrix-card">
                  <div class="card-header">
                    <h4><i class="fas fa-sync-alt"></i> Matriks Iterasi ke-<?php echo $hq['iterasi']; ?></h4>
                  </div>
                  <div class="card-body">
                    <div class="iteration-number">
                      <h3>Iterasi #<?php echo $hq['iterasi']; ?></h3>
                    </div>
                    <div class="table-responsive">
                      <table class="table table-matrix">
                        <thead>
                          <tr>
                            <th width="33%">C1 (Sangat Rawan)</th>
                            <th width="33%">C2 (Rawan)</th>
                            <th width="33%">C3 (Tidak Rawan)</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $q2 = $this->db->query('select * from centroid_temp where iterasi=' . $hq['iterasi'] . '');
                          foreach ($q2->result() as $tq) {
                              $class_c1 = ($tq->c1 == 1) ? 'cell-active-c1' : 'cell-inactive';
                              $class_c2 = ($tq->c2 == 1) ? 'cell-active-c2' : 'cell-inactive';
                              $class_c3 = ($tq->c3 == 1) ? 'cell-active-c3' : 'cell-inactive';
                          ?>
                          <tr>
                            <td class="<?php echo $class_c1; ?>"><?php echo $tq->c1; ?></td>
                            <td class="<?php echo $class_c2; ?>"><?php echo $tq->c2; ?></td>
                            <td class="<?php echo $class_c3; ?>"><?php echo $tq->c3; ?></td>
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
            <?php
            }
            ?>
 </section>
      </div>
<?php $this->load->view('dist/_partials/footer');?>
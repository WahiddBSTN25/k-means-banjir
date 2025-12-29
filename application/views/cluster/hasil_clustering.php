<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
<style>
.result-card {
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  background: rgba(45, 55, 72, 0.4);
  backdrop-filter: blur(20px);
  margin-bottom: 24px;
}

.result-card .card-header {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  color: #ffffff;
  font-weight: 700;
  border-radius: 12px 12px 0 0;
  padding: 20px;
  border: none;
}

.result-card .card-header h4 {
  margin: 0;
  color: #ffffff !important;
  font-size: 1.25rem;
}

.result-card .card-body {
  padding: 24px;
}

.result-sangat-rawan {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  padding: 10px 16px;
  border-radius: 8px;
  display: inline-block;
  min-width: 140px;
  text-align: center;
}

.result-rawan {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  padding: 10px 16px;
  border-radius: 8px;
  display: inline-block;
  min-width: 140px;
  text-align: center;
}

.result-tidak-rawan {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  padding: 10px 16px;
  border-radius: 8px;
  display: inline-block;
  min-width: 140px;
  text-align: center;
}

.table {
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 0;
}

.table thead th {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
  border: 1px solid rgba(255, 255, 255, 0.1) !important;
  color: #ffffff !important;
  font-weight: 700;
  font-size: 0.85rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 16px 12px;
  text-align: center;
  vertical-align: middle;
}

.table tbody td {
  padding: 16px 12px;
  vertical-align: middle;
  color: rgba(255, 255, 255, 0.9);
  border: 1px solid rgba(255, 255, 255, 0.05);
  background: rgba(30, 41, 59, 0.3);
  text-align: center;
}

.table tbody tr:hover {
  background-color: rgba(55, 81, 126, 0.15);
}

.btn-back {
  background: linear-gradient(135deg, #64748b 0%, #475569 100%) !important;
  color: #ffffff !important;
  border: none !important;
  box-shadow: 0 4px 12px rgba(100, 116, 139, 0.3) !important;
  font-weight: 700;
  padding: 12px 24px;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.btn-back:hover {
  background: linear-gradient(135deg, #475569 0%, #334155 100%) !important;
  box-shadow: 0 6px 18px rgba(100, 116, 139, 0.5) !important;
  transform: translateY(-2px);
}

.summary-cards {
  margin-bottom: 24px;
}

.summary-card {
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  border: 2px solid;
  backdrop-filter: blur(10px);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.summary-card.sangat-rawan {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(220, 38, 38, 0.2) 100%);
  border-color: #ef4444;
}

.summary-card.rawan {
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(217, 119, 6, 0.2) 100%);
  border-color: #f59e0b;
}

.summary-card.tidak-rawan {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(5, 150, 105, 0.2) 100%);
  border-color: #10b981;
}

.summary-card h3 {
  font-size: 2.5rem;
  font-weight: 800;
  margin: 0;
  color: #ffffff;
}

.summary-card p {
  margin: 8px 0 0 0;
  font-size: 0.9rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}
</style>

<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Hasil Clustering Tahun <?php echo $_GET['tahun']; ?></h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="<?php echo base_url(); ?>cluster/iterasi_kmeans_hasil?tahun=<?php echo $_GET['tahun']; ?>">Hasil Iterasi</a></div>
        <div class="breadcrumb-item">Hasil Clustering</div>
      </div>
    </div>

    <div class="section-body">
      <!-- Summary Cards -->
      <div class="row summary-cards">
        <div class="col-lg-4 col-md-6">
          <div class="summary-card sangat-rawan">
            <h3><?php echo $count_sangat_rawan; ?></h3>
            <p>Sangat Rawan</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="summary-card rawan">
            <h3><?php echo $count_rawan; ?></h3>
            <p>Rawan</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="summary-card tidak-rawan">
            <h3><?php echo $count_tidak_rawan; ?></h3>
            <p>Tidak Rawan</p>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="row mb-3">
        <div class="col-12">
          <a class="btn btn-back" href="<?php echo base_url(); ?>cluster/iterasi_kmeans_hasil?tahun=<?php echo $_GET['tahun']; ?>">
            <i class="fas fa-arrow-left"></i> Kembali ke Hasil Iterasi
          </a>
          <a class="btn btn-primary" href="<?php echo base_url(); ?>cluster/cluster">
            <i class="fas fa-redo"></i> Mulai Awal
          </a>
          <a class="btn btn-warning" href="<?php echo base_url(); ?>dist/tampil_peta?tahun=<?php echo $_GET['tahun']; ?>">
            <i class="fas fa-map"></i> Lihat Peta
          </a>
        </div>
      </div>

      <!-- Results Table -->
      <div class="row">
        <div class="col-12">
          <div class="card result-card">
            <div class="card-header">
              <h4><i class="fas fa-table"></i> Data Hasil Clustering per Kelurahan</h4>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Kode Kelurahan</th>
                      <th>Nama Kelurahan</th>
                      <th>Predikat</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    foreach ($data_hasil->result() as $h) {
                        // Determine result class based on hasil
                        if ($h->hasil == 'Sangat Rawan') {
                            $result_class = 'result-sangat-rawan';
                        } else if ($h->hasil == 'Rawan') {
                            $result_class = 'result-rawan';
                        } else if ($h->hasil == 'Tidak Rawan') {
                            $result_class = 'result-tidak-rawan';
                        } else {
                            $result_class = '';
                        }
                    ?>
                    <tr>
                      <td><?php echo $no++; ?></td>
                      <td><?php echo $h->alternatif_kode; ?></td>
                      <td style="text-align: left;"><?php echo $h->alternatif_nama; ?></td>
                      <td>
                        <span class="<?php echo $result_class; ?>">
                          <?php echo $h->hasil; ?>
                        </span>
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

<?php $this->load->view('dist/_partials/footer'); ?>

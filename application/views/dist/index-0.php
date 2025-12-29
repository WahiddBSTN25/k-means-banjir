<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Dashboard</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
              <div class="breadcrumb-item">dashboard</div>
            </div>
          </div>

          <!-- Hero Info Card -->
          <div class="row mb-4">
            <div class="col-12">
              <div class="card hero-info-card">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-lg-9 col-md-8">
                      <div style="display: flex; align-items: center; margin-bottom: 20px;">
                        <div class="icon-box-hero">
                          <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div>
                          <h3 class="hero-title">Sistem Informasi Geografis Rawan Banjir</h3>
                          <p class="hero-subtitle">K-Means Clustering Analysis Dashboard</p>
                        </div>
                      </div>
                      
                      <p class="hero-description">
                        <i class="fas fa-chart-line"></i>
                        Dashboard ini menyajikan analisis komprehensif mengenai tingkat kerawanan banjir di berbagai kelurahan menggunakan 
                        algoritma <strong>K-Means Clustering</strong>. Sistem ini memproses data historis bencana, 
                        karakteristik geografis, dan parameter lingkungan untuk menghasilkan klasifikasi kerawanan yang akurat dan dapat diandalkan.
                      </p>
                    </div>
                    
                    <div class="col-lg-3 col-md-4">
                      <div class="total-card">
                        <div class="total-icon">
                          <i class="fas fa-globe"></i>
                        </div>
                        <p class="total-label">TOTAL KELURAHAN</p>
                        <h2 class="total-number">
                          <?php foreach ($hit->result_array() as $ok) { echo $ok['tot']; } ?>
                        </h2>
                      </div>
                    </div>
                  </div>
                  
                  <div class="classification-grid">
                    <div class="class-card danger-card">
                      <div class="class-icon"><i class="fas fa-times-circle"></i></div>
                      <div class="class-content">
                        <h6>SANGAT RAWAN</h6>
                        <p>Wilayah dengan tingkat kerawanan sangat tinggi yang memerlukan perhatian prioritas dan mitigasi intensif.</p>
                      </div>
                    </div>
                    
                    <div class="class-card warning-card">
                      <div class="class-icon"><i class="fas fa-exclamation-triangle"></i></div>
                      <div class="class-content">
                        <h6>RAWAN</h6>
                        <p>Wilayah dengan tingkat kerawanan menengah yang membutuhkan monitoring berkala dan upaya pencegahan.</p>
                      </div>
                    </div>
                    
                    <div class="class-card success-card">
                      <div class="class-icon"><i class="fas fa-check-circle"></i></div>
                      <div class="class-content">
                        <h6>TIDAK RAWAN</h6>
                        <p>Wilayah dengan tingkat kerawanan rendah yang relatif aman namun tetap memerlukan pengawasan rutin.</p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="benefit-box">
                    <i class="fas fa-lightbulb"></i>
                    <div>
                      <strong>Manfaat Sistem:</strong> Data yang disajikan dapat digunakan sebagai dasar pengambilan keputusan strategis 
                      dalam perencanaan mitigasi bencana, alokasi sumber daya tanggap darurat, pengembangan infrastruktur drainase, 
                      dan penyusunan kebijakan penanggulangan banjir yang efektif dan terukur di tingkat kelurahan.
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
            <?php
$tahun = "SELECT COUNT(DISTINCT(tahun)) as tahun from predikat";
$tahunt = "SELECT  DISTINCT(tahun) as th from predikat";
$ta1 = $this->db->query($tahun);
$ta2 = $this->db->query($tahunt);
foreach ($ta2->result_array() as $o) {
    foreach ($ta1->result_array() as $ok) {
        $hasil = $ok['tahun']?>
            <?php
$cek = $o['th'];
        $q1 = "SELECT COUNT(hasil=$cek)  as ok from predikat WHERE hasil='sangat rawan' and tahun=$cek";
        $q2 = "SELECT COUNT(hasil=$cek) as ok from predikat WHERE hasil='rawan' and tahun=$cek";
        $q3 = "SELECT COUNT(hasil) as ok from predikat WHERE hasil='tidak rawan' and tahun=$cek";
        $tampil1 = $this->db->query($q1);
        $tampil2 = $this->db->query($q2);
        $tampil3 = $this->db->query($q3);
        ?>

          <div class="row">
            <div class="col-auto">
              <div class="card year-card">
                <div class="card-body">
                  <h2><?php echo $o['th']; ?></h2>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
              <div class="card card-statistic-1">
                <div class="card-icon bg-danger">
                <i class="fas fa-times"></i>
                </div>
                <div class="card-wrap">
                  <div class="card-header">
                    <h4>Sangat Rawan</h4>
                  </div>
                  <div class="card-body">

                    <?php
foreach ($tampil1->result_array() as $t1) {
            echo $t1['ok'];
        }
        ?> Kelurahan
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
              <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="card-wrap">
                  <div class="card-header">
                    <h4>Rawan</h4>
                  </div>
                  <div class="card-body">
                  <?php
foreach ($tampil2->result_array() as $t2) {
            echo $t2['ok'];
        }
        ?> Kelurahan
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
              <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                <i class="fas fa-check"></i>
                </div>
                <div class="card-wrap">
                  <div class="card-header">
                    <h4>Tidak Rawan</h4>
                  </div>
                  <div class="card-body">
                  <?php
foreach ($tampil3->result_array() as $t3) {
            echo $t3['ok'];
        }
        ?> Kelurahan
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php }}?>
        </section>
      </div>
<?php $this->load->view('dist/_partials/footer');?>
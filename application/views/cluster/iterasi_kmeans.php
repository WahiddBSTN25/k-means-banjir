<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
<style>
.iteration-card {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 24px;
  border: 1px solid rgba(16, 185, 129, 0.3);
  box-shadow: 0 8px 32px rgba(16, 185, 129, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
}
.card-clean {
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  background: rgba(45, 55, 72, 0.4);
  backdrop-filter: blur(20px);
}
.card-clean .card-header {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  color: #ffffff;
  font-weight: 700;
  border-radius: 12px 12px 0 0;
  padding: 20px;
}
.card-clean .card-header h4 {
  margin: 0;
  color: #ffffff !important;
}
.table {
  color: rgba(255, 255, 255, 0.9);
}
.table thead th,
.table thead td {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
  border: 1px solid rgba(255, 255, 255, 0.1) !important;
  color: #ffffff !important;
  font-weight: 700;
  font-size: 0.7rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 12px 8px;
  text-align: center;
}
.table tbody td {
  padding: 12px 8px;
  vertical-align: middle;
  color: rgba(255, 255, 255, 0.9);
  border: 1px solid rgba(255, 255, 255, 0.05);
  background: rgba(30, 41, 59, 0.3);
  text-align: center;
}
.table tbody tr:hover {
  background-color: rgba(55, 81, 126, 0.15);
}
.cluster-c1 {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.4) 0%, rgba(220, 38, 38, 0.4) 100%) !important;
  border: 2px solid #ef4444 !important;
  color: #ffffff !important;
  font-weight: 700;
}
.cluster-c2 {
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.4) 0%, rgba(217, 119, 6, 0.4) 100%) !important;
  border: 2px solid #f59e0b !important;
  color: #ffffff !important;
  font-weight: 700;
}
.cluster-c3 {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.4) 0%, rgba(5, 150, 105, 0.4) 100%) !important;
  border: 2px solid #10b981 !important;
  color: #ffffff !important;
  font-weight: 700;
}
.cluster-inactive {
  background: rgba(100, 116, 139, 0.2) !important;
  color: rgba(255, 255, 255, 0.4) !important;
}
.result-sangat-rawan {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  padding: 8px;
  border-radius: 6px;
}
.result-rawan {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  padding: 8px;
  border-radius: 6px;
}
.result-tidak-rawan {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  padding: 8px;
  border-radius: 6px;
}
.btn-primary {
  background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%) !important;
  color: #37517e !important;
  border: 1px solid rgba(255, 255, 255, 0.3) !important;
  box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2) !important;
  font-weight: 700;
  padding: 12px 30px;
  border-radius: 8px;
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
</style>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Iterasi K-Means - Perhitungan Awal</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="<?php echo base_url(); ?>cluster/cluster">Proses Clustering</a></div>
              <div class="breadcrumb-item">Iterasi 1</div>
            </div>
          </div>

          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="iteration-card">
                  <h5 style="color: #ffffff; font-weight: 700; margin-bottom: 15px;">
                    <i class="fas fa-forward"></i> Langkah Selanjutnya
                  </h5>
                  <a class="btn btn-primary" href="<?php echo base_url(); ?>cluster/iterasi_kmeans_lanjut?tahun=<?php echo $tahun; ?>">
                    <i class="fas fa-arrow-right"></i> Proses Iterasi Selanjutnya
                  </a>
                </div>
              </div>
            </div>

            <?php if (isset($_GET['notif'])): _notif($this->session->flashdata($_GET['notif']));endif;?>
            
            <div class="row">
              <div class="col-12">
                <div class="card card-clean">
                  <div class="card-header">
                    <h4><i class="fas fa-table"></i> Data Perhitungan Iterasi 1 (Tahun <?php echo $tahun; ?>)</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table" id="table-1">
                      <tr align="center"><td rowspan="2">Kode Kelurahan</td><td rowspan="2">Nama Kelurahan</td>
              <td colspan="3">Centroid 1</td><td colspan="3">Centroid 2</td><td colspan="3">Centroid 3</td><td rowspan="2">C1</td><td rowspan="2">C2</td><td rowspan="2">C3</td><td rowspan="2">Hasil</td>
              </tr>
              <tr align="center">
                <!-- centroid Awal -->
              <?php foreach ($mam->result_array() as $mx) {?>
              <td>
                <!-- ada lagi? -->
               
                <!-- menentukan centroid awal --> 
<?php

// c1 x1 -->
if ($x1 == '') {
    echo 0.75;   // Auto-generate
} else {
    echo $x1;    // ✅ PAKAI INPUT USER
}
?>

<!-- c1 y1 -->
<td><?php 
if ($y1 == '') {
    echo 0.75;   // Auto-generate
} else {
    echo $y1;    // ✅ PAKAI INPUT USER
}
?></td>

<!-- c1 z1 -->  
<td><?php 
if ($z1 == '') {
    echo 0.75;   // Auto-generate
} else {
    echo $z1;    // ✅ PAKAI INPUT USER
}
?></td>

<!-- c2 x2 -->
<td><?php 
if ($x2 == '') {
    echo 0.45;   // Auto-generate
} else {
    echo $x2;    // ✅ PAKAI INPUT USER
}
?></td>

<!-- c2 y2 -->
<td><?php 
if ($y2 == '') {
    echo 0.45;   // Auto-generate
} else {
    echo $y2;    // ✅ PAKAI INPUT USER
}
?></td>

<!-- c2 z2 -->
<td><?php 
if ($z2 == '') {
    echo 0.45;   // Auto-generate
} else {
    echo $z2;    // ✅ PAKAI INPUT USER
}
?></td>

<!-- c3 x3 -->
<td><?php 
if ($x3 == '') {
    echo 0.15;  // Auto-generate
} else {
    echo $x3;    // ✅ PAKAI INPUT USER
}
?></td>

<!-- c3 y3 -->
<td>
    <?php 
if ($y3 == '') {
    echo 0.15;      // Auto-generate
} else {
    echo $y3;    // ✅ PAKAI INPUT USER
}
?></td>

<!-- c3 z3 -->
<td><?php 
if ($z3 == '') {
    echo 0.15;    // Auto-generate
} else {
    echo $z3;    // ✅ PAKAI INPUT USER
}
?></td>
                            <?php }?>
                            </tr>		
                       
                <!-- yang dihitung -->
                <!-- c1 x1 -->
                <!-- yang dihitung -->
<?php
// c1 x1
if ($x1 == '') {
    $c1a = 0.75;
} else {
    $c1a = $x1;  // ✅ PAKAI INPUT USER
}

// c1 y1
if ($y1 == '') {
    $c1b = 0.75;
} else {
    $c1b = $y1;  // ✅ PAKAI INPUT USER
}

// c1 z1
if ($z1 == '') {
    $c1c = 0.75;
} else {
    $c1c = $z1;  // ✅ PAKAI INPUT USER
}

// c2 x2
if ($x2 == '') {
    $c2a = 0.45;
} else {
    $c2a = $x2;  // ✅ PAKAI INPUT USER
}

// c2 y2
if ($y2 == '') {
    $c2b = 0.45;
} else {
    $c2b = $y2;  // ✅ PAKAI INPUT USER
}

// c2 z2
if ($z2 == '') {
    $c2c = 0.45;
} else {
    $c2c = $z2;  // ✅ PAKAI INPUT USER
}

// c3 x3
if ($x3 == '') {
    $c3a = 0.15;
} else {
    $c3a = $x3;  // ✅ PAKAI INPUT USER
}

// c3 y3
if ($y3 == '') {
    $c3b = 0.15;
} else {
    $c3b = $y3;  // ✅ PAKAI INPUT USER
}

// c3 z3
if ($z3 == '') {
    $c3c = 0.15;
} else {
    $c3c = $z3;  // ✅ PAKAI INPUT USER
}
?>
<?php

$c1a_b = "";
$c1b_b = "";
$c1c_b = "";

$c2a_b = "";
$c2b_b = "";
$c2c_b = "";

$c3a_b = "";
$c3b_b = "";
$c3c_b = "";

$hc1 = 0;
$hc2 = 0;
$hc3 = 0;

$no = 0;
$arr_c1 = array();
$arr_c2 = array();
$arr_c3 = array();

$arr_c1_temp = array();
$arr_c2_temp = array();
$arr_c3_temp = array();

$this->db->query('truncate table centroid_temp');
$this->db->query('truncate table hasil_centroid');
                //proses perhitungan Kmeans awal
        foreach ($alternatif->result_array() as $s) {?>
        <?php $cu = $s['banyak_kejadian_banjir'];
            $su = $s['korban_jiwa_banjir'];
            $ke = $s['jumlah_bangunan_di_bantaran_sungai'];
            ?>
                    <tr><td><?php echo $s['alternatif_kode']; ?></td><td><?php echo $s['alternatif_nama']; ?></td>

                    <td colspan="3"><?php
        $hc1 = sqrt(pow(($s['banyak_kejadian_banjir'] - $c1a), 2) + pow(($s['korban_jiwa_banjir'] - $c1b), 2) + pow(($s['jumlah_bangunan_di_bantaran_sungai'] - $c1c), 2));
            $hc1hasil = number_format($hc1,6, '.', '');    
            echo $hc1hasil;
            ?></td>
                    <td colspan="3"><?php
        $hc2 = sqrt(pow(($s['banyak_kejadian_banjir'] - $c2a), 2) + pow(($s['korban_jiwa_banjir'] - $c2b), 2) + pow(($s['jumlah_bangunan_di_bantaran_sungai'] - $c2c), 2));
            $hc2hasil = number_format($hc2,6, '.', '');       
            echo $hc2hasil;
            ?></td>
                    <td colspan="3"><?php
        $hc3 = sqrt(pow(($s['banyak_kejadian_banjir'] - $c3a), 2) + pow(($s['korban_jiwa_banjir'] - $c3b), 2) + pow(($s['jumlah_bangunan_di_bantaran_sungai'] - $c3c), 2));
            $hc3hasil = number_format($hc3,6, '.', '');     
            echo $hc3hasil;
            ?></td>
              <?php

    if ($hc1 <= $hc2) {
        if ($hc1 <= $hc3) {
            $arr_c1[$no] = 1;
        } else {
            $arr_c1[$no] = '0';
        }
    } else {
        $arr_c1[$no] = '0';
    }

    if ($hc2 <= $hc1) {
        if ($hc2 <= $hc3) {
            $arr_c2[$no] = 1;
        } else {
            $arr_c2[$no] = '0';
        }
    } else {
        $arr_c2[$no] = '0';
    }

    if ($hc3 <= $hc1) {
        if ($hc3 <= $hc2) {
            $arr_c3[$no] = 1;
        } else {
            $arr_c3[$no] = '0';
        }
    } else {
        $arr_c3[$no] = '0';
    }

    $arr_c1_temp[$no] = $s['banyak_kejadian_banjir'];
    $arr_c2_temp[$no] = $s['korban_jiwa_banjir'];
    $arr_c3_temp[$no] = $s['jumlah_bangunan_di_bantaran_sungai'];

    $warna1 = "";
    $warna2 = "";
    $warna3 = "";
    ?>
              <?php 
                $class_c1 = ($arr_c1[$no] == 1) ? 'cluster-c1' : 'cluster-inactive';
                $class_c2 = ($arr_c2[$no] == 1) ? 'cluster-c2' : 'cluster-inactive';
                $class_c3 = ($arr_c3[$no] == 1) ? 'cluster-c3' : 'cluster-inactive';
              ?>
              <td class="<?php echo $class_c1; ?>"><?php echo $arr_c1[$no]; ?></td>
              <td class="<?php echo $class_c2; ?>"><?php echo $arr_c2[$no]; ?></td>
              <td class="<?php echo $class_c3; ?>"><?php echo $arr_c3[$no]; ?></td>
              <?php 
                if ($arr_c1[$no] == 1) {
                    $s = 'Sangat Rawan';
                    $result_class = 'result-sangat-rawan';
                } else {
                    $s = '';
                }
                
                if ($arr_c2[$no] == 1) {
                    $r = 'Rawan';
                    $result_class = 'result-rawan';
                } else {
                    $r = '';
                }
                
                if ($arr_c3[$no] == 1) {
                    $t = 'Tidak Rawan';
                    $result_class = 'result-tidak-rawan';
                } else {
                    $t = '';
                }
                
                $hasil = $s . $r . $t;
              ?>
              <td class="<?php echo $result_class; ?>"><?php echo $hasil; ?></td>
              </tr>
              <?php

    $q = "insert into centroid_temp(iterasi,c1,c2,c3) values(1,'" . $arr_c1[$no] . "','" . $arr_c2[$no] . "','" . $arr_c3[$no] . "')";
    $this->db->query($q);

    $no++;}

//centroid baru 1.a
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c1); $i++) {
    $arr[$i] = $arr_c1_temp[$i] * $arr_c1[$i];
    if ($arr_c1[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c1a_b = array_sum($arr) / $jum;
}

//centroid baru 1.b
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c2); $i++) {
    $arr[$i] = $arr_c2_temp[$i] * $arr_c1[$i];
    if ($arr_c1[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c1b_b = array_sum($arr) / $jum;
}

//centroid baru 1.c
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c3); $i++) {
    $arr[$i] = $arr_c3_temp[$i] * $arr_c1[$i];
    if ($arr_c1[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c1c_b = array_sum($arr) / $jum;
}

//centroid baru 2.a
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c1); $i++) {
    $arr[$i] = $arr_c1_temp[$i] * $arr_c2[$i];
    if ($arr_c2[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c2a_b = array_sum($arr) / $jum;
}

//centroid baru 2.b
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c2); $i++) {
    $arr[$i] = $arr_c2_temp[$i] * $arr_c2[$i];
    if ($arr_c2[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c2b_b = array_sum($arr) / $jum;
}

//centroid baru 2.c
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c3); $i++) {
    $arr[$i] = $arr_c3_temp[$i] * $arr_c2[$i];
    if ($arr_c2[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c2c_b = array_sum($arr) / $jum;
}

//centroid baru 3.a
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c1); $i++) {
    $arr[$i] = $arr_c1_temp[$i] * $arr_c3[$i];
    if ($arr_c3[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c3a_b = array_sum($arr) / $jum;
}

//centroid baru 3.b
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c2); $i++) {
    $arr[$i] = $arr_c2_temp[$i] * $arr_c3[$i];
    if ($arr_c3[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c3b_b = array_sum($arr) / $jum;
}

//centroid baru 3.c
$jum = 0;
$arr = array();
for ($i = 0; $i < count($arr_c3); $i++) {
    $arr[$i] = $arr_c3_temp[$i] * $arr_c3[$i];
    if ($arr_c3[$i] == 1) {
        $jum++;
    }
}
if ($arr > 0 && $jum > 0) {
    $c3c_b = array_sum($arr) / $jum;
}

$delete = "delete from predikat where tahun=$tahun";
$this->db->query($delete);
$q = "insert into hasil_centroid(c1a,c1b,c1c,c2a,c2b,c2c,c3a,c3b,c3c) values('" . $c1a_b . "','" . $c1b_b . "','" . $c1c_b . "','" . $c2a_b . "','" . $c2b_b . "','" . $c2c_b . "','" . $c3a_b . "','" .
    $c3b_b . "','" . $c3c_b . "')";
$this->db->query($q);

?>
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

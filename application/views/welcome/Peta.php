<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('dist/_partials/user/header_user');
?>

<style>
#portfolio {
    padding: 60px 0;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    min-height: 100vh;
    position: relative;
}

#portfolio::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 50%, rgba(16, 185, 129, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(245, 158, 11, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 40% 20%, rgba(239, 68, 68, 0.05) 0%, transparent 50%);
    pointer-events: none;
}

.section-title h2 {
    font-size: 2.5rem;
    font-weight: 800;
    color: #ffffff;
    position: relative;
    padding-bottom: 20px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.section-title h2::after {
    content: '';
    position: absolute;
    display: block;
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #10b981 0%, #059669 100%);
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
}

.section-title p {
    font-size: 1.2rem;
    color: rgba(255, 255, 255, 0.8);
    margin-top: 15px;
    font-weight: 500;
}

/* Filter Tahun */
#portfolio-flterss {
    list-style: none;
    padding: 0;
    margin: 30px 0;
    gap: 15px;
}

#portfolio-flterss li {
    cursor: pointer;
    padding: 12px 30px;
    border-radius: 50px;
    background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
    border: 2px solid #e0e7ff;
    color: #37517e;
    font-weight: 700;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
}

#portfolio-flterss li:hover {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-color: #10b981;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6);
}

#portfolio-flterss li.filter-active {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    border-color: #f59e0b;
    color: white;
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.6);
    font-weight: 800;
}

/* Card Statistik */
.card-statistic-1 {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    background: #ffffff;
    transition: all 0.3s;
    overflow: hidden;
}

.card-statistic-1:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.6);
}

.card-icon {
    width: 80px;
    height: 80px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
    float: left;
    margin-right: 20px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
}

.card-wrap {
    padding: 20px;
}

.card-header h4 {
    font-size: 1rem;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.card-body {
    font-size: 1.8rem;
    font-weight: 800;
    color: #1e293b;
}

/* Peta */
#mapid {
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    border: 3px solid rgba(255, 255, 255, 0.1);
}

.portfolio-item {
    margin-top: 30px;
}

/* Legend Styling */
.legend {
    background: rgba(30, 41, 59, 0.95) !important;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
    line-height: 25px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
}

.legend i {
    width: 25px;
    height: 25px;
    float: left;
    margin-right: 10px;
    border-radius: 5px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.info1 {
    background: rgba(30, 41, 59, 0.95) !important;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
}

/* Tooltip Label Desa */
.styleLabelDesa {
    background: rgba(30, 41, 59, 0.95) !important;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 6px;
    padding: 6px 12px;
    font-weight: 700;
    font-size: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(10px);
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

/* Popup Styling */
.leaflet-popup-content-wrapper {
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
    background: rgba(30, 41, 59, 0.98) !important;
    color: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.leaflet-popup-content {
    margin: 15px;
}

.leaflet-popup-content table {
    color: rgba(255, 255, 255, 0.9);
}

.leaflet-popup-content th,
.leaflet-popup-content td {
    border-color: rgba(255, 255, 255, 0.1) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .section-title h2 {
        font-size: 2rem;
    }
    
    .card-body {
        font-size: 1.5rem;
    }
    
    #mapid {
        height: 400px !important;
    }
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card-statistic-1 {
    animation: fadeInUp 0.6s ease-out;
}

.card-statistic-1:nth-child(1) { animation-delay: 0.1s; }
.card-statistic-1:nth-child(2) { animation-delay: 0.2s; }
.card-statistic-1:nth-child(3) { animation-delay: 0.3s; }
</style>

<main id="main">

<!-- ======= Portfolio Section ======= -->
<section id="portfolio" class="portfolio">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Peta Sebaran</h2>
      <p>Daerah Rawan Banjir Kota Kendari</p>
      <?php
    $tahunt = "SELECT  DISTINCT(tahun) as th from predikat";
    $ta2 = $this->db->query($tahunt);
    ?>
    </div>
    
    <?php
    foreach ($ta2->result_array() as $tess) { 
        $tahunnya=$tess['th'];
    }
  $_th = $_GET['tahun'];
  if ($_th==''){
    $tahundapat=$tahunnya;
  }else{
    $tahundapat=$_th;
  }
  ?>
  
    <!-- Filter Tahun -->
    <ul id="portfolio-flterss" class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="100">
    <?php foreach ($ta2->result_array() as $ok) { ?>
        <a href="<?php echo base_url()?>welcome/peta?tahun=<?php echo $ok['th'];?>" style="text-decoration: none;">
            <li data-filter=".<?php echo $ok['th'];?>" class="<?php echo $tahundapat == $ok['th'] ? 'filter-active' : ''; ?>">
                <?php echo $ok['th'];?>
            </li>
        </a>
      <?php } ?>
    </ul>

    
 <!-- Statistik -->
 <div class="main-contentt">
        <section class="section">
         
            <?php
$tahunt = "SELECT  DISTINCT(tahun) as th from predikat";
$ta22 = $this->db->query($tahunt);

    ?>
            <?php

    foreach ($ta22->result_array() as $tesss) { 
        $tahunnyaa=$tesss['th'];
    }
  $_thhh = $_GET['tahun'];
  if ($_thhh==''){
    $cek=$tahunnyaa;
  }else{
    $cek=$_thhh;
  }

        $q1 = "SELECT COUNT(hasil=$cek)  as ok from predikat WHERE hasil='sangat rawan' and tahun=$cek";
        $q2 = "SELECT COUNT(hasil=$cek) as ok from predikat WHERE hasil='rawan' and tahun=$cek";
        $q3 = "SELECT COUNT(hasil) as ok from predikat WHERE hasil='tidak rawan' and tahun=$cek";
        $tampil1 = $this->db->query($q1);
        $tampil2 = $this->db->query($q2);
        $tampil3 = $this->db->query($q3);
        ?>

          <div class="row" data-aos="fade-up" data-aos-delay="200">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-4">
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

            <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-4">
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
            
            <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-4">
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
        </section>
      </div>


    <!-- Peta -->
    <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="300">
      <div class="col-lg-12 col-md-12 portfolio-item <?php echo $tahundapat;?>">
        <div id="mapid" style="height:600px;"></div>
      </div>
    </div>

  </div>
</section><!-- End Portfolio Section -->

</main><!-- End #main -->

<script>
                    
var map = L.map("mapid").setView([-3.9949, 122.5158], 12);

var basemap = L.tileLayer(
    "https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}",
    {
        maxZoom: 20,
        subdomains: ["mt0", "mt1", "mt2", "mt3"],
        attribution: 'Google | <a href="#">Sistem Rawan Banjir Kota Kendari</a>',
    }
);
basemap.addTo(map);

// control that shows state info on hover
var info = L.control();

info.onAdd = function (map) {
    this._div = L.DomUtil.create('div', 'info1');
    this.update();
    return this._div;
};

info.update = function (props) {

};

info.addTo(map);

function getColor(d) {
    return d == 3 ? '#dc3545' :
        d == 2 ? '#ffc107' :
        d == 1 ? '#28a745' :
        '#28a745';
}

function style(feature) {
    return {
        weight: 2,
        opacity: 0.8,
        color: 'white',
        fillOpacity: 0.6,
        fillColor: getColor(feature)
    };
}

function highlightFeature(e) {
    var layer = e.target;
    var placeId = layer.feature.properties.GID_4;
    layer.setStyle({
        weight: 4,
        opacity: 1,
        color: '#37517e',
        dashArray: '',
        fillOpacity: 0.8
    });

    if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
        layer.bringToFront();
    }
}

var jsonData;

function resetHighlight(e) {
    var layer = e.target;
    layer.setStyle({
        weight: 2,
        opacity: 0.8,
        color: 'white',
        fillOpacity: 0.6,
    });

    if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
        layer.bringToFront();
    }

    info.update();
}

function zoomToFeature(e) {
    map.fitBounds(e.target.getBounds());
}

function onEachFeature(feature, layer) {
    layer.on({
        mouseover: highlightFeature,
        mouseout: resetHighlight,
    });
    var content = layer.feature.properties.name.toString();
    layer.bindTooltip(content, {
        direction: "center",
        permanent: true,
        className: "styleLabelDesa",
    });
}

<?php
$tahunt2 = "SELECT  DISTINCT(tahun) as th from predikat";
$ta22 = $this->db->query($tahunt2);
foreach ($ta22->result_array() as $tess2) { 
    $tahunnya2=$tess2['th'];
}
$_thh =$_GET['tahun'];
if ($_thh==''){
    $th=$tahunnya2;
}else{
    $th=$_thh;
}

foreach ($rendah->result_array() as $r) {
    $_r = $r['alternatif_id'];
    $data_kamp = $this->db->query("SELECT alternatif_file FROM alternatif WHERE alternatif_id = '$_r'")->row();
    $data_krit = $this->db->query("SELECT * FROM kriteria WHERE alternatif_id = '$_r'  and tahun='$th'")->row();
    $nama = $this->db->query("SELECT alternatif_nama FROM alternatif WHERE alternatif_id = '$_r'")->row();?>
        var jsonData = new L.GeoJSON.AJAX([
            "<?php echo base_url() ?>assets/geojson/<?=$data_kamp->alternatif_file?>"
        ], {
            onEachFeature:  onEachFeature,
            style: style(1)
        },
        
        )
        .addTo(map)
        .bindPopup("<?php echo '<center><b style=color:green;>' . $nama->alternatif_nama . ' ' . $th . '<br>' . '<img width=100px src=' . base_url('assets/img/check.gif') . '>' . '</b></center>'; ?> <div class='table-responsive'><table class='table table-striped'><thead align='center'><?php foreach ($tes->result() as $tb) {$namak = $tb->nama;$isik = $tb->isi;$klask = $tb->klas;?><tr><th width='30px'><?php echo $klask; ?></th><th style='text-align:left';> <?php echo $namak; ?></th><th><?php echo $data_krit->$isik; ?></th></tr><?php }?></thead></table></div>");
        
<?php
}
foreach ($sedang->result_array() as $s) {
    $_s = $s['alternatif_id'];
    $data_kamp = $this->db->query("SELECT alternatif_file FROM alternatif WHERE alternatif_id = '$_s'")->row();
    $data_krit2 = $this->db->query("SELECT * FROM kriteria WHERE alternatif_id = '$_s' and tahun='$th'")->row();
    $nama = $this->db->query("SELECT alternatif_nama FROM alternatif WHERE alternatif_id = '$_s'")->row();?>
        var jsonData = new L.GeoJSON.AJAX([
            "<?php echo base_url() ?>assets/geojson/<?=$data_kamp->alternatif_file?>"
        ], {
            onEachFeature:  onEachFeature,
            style: style(2)
        }).addTo(map)
        .bindPopup("<?php echo '<center><b style=color:orange;>' . $nama->alternatif_nama . ' ' . $th . '<br>' . '<img width=100px src=' . base_url('assets/img/warning.gif') . '>' . '</b></center>'; ?> <div class='table-responsive'><table class='table table-striped'><thead align='center'><?php foreach ($tes->result() as $tb) {$namak = $tb->nama;$isik = $tb->isi;$klask = $tb->klas;?><tr><th width='30px'><?php echo $klask; ?></th><th style='text-align:left';> <?php echo $namak; ?></th><th><?php echo $data_krit2->$isik; ?></th></tr><?php }?></thead></table></div>");
<?php
}
foreach ($tinggi->result_array() as $t) {
    $_t = $t['alternatif_id'];
    $data_kamp = $this->db->query("SELECT alternatif_file FROM alternatif WHERE alternatif_id = '$_t'")->row();
    $data_krit3 = $this->db->query("SELECT * FROM kriteria WHERE alternatif_id = '$_t' and tahun='$th'")->row();
    $nama = $this->db->query("SELECT alternatif_nama FROM alternatif WHERE alternatif_id = '$_t'")->row();?>
            var jsonData = new L.GeoJSON.AJAX([
                "<?php echo base_url() ?>assets/geojson/<?=$data_kamp->alternatif_file?>"
            ], {
                onEachFeature:  onEachFeature,
                style: style(3)
            }).addTo(map)
            .bindPopup("<?php echo '<center><b style=color:red;>' . $nama->alternatif_nama . ' ' . $th . '<br>' . '<img width=100px src=' . base_url('assets/img/danger.gif') . '>' . '</b></center>'; ?> <div class='table-responsive'><table class='table table-striped'><thead align='center'><?php foreach ($tes->result() as $tb) {$namak = $tb->nama;$isik = $tb->isi;$klask = $tb->klas;?><tr><th width='30px'><?php echo $klask; ?></th><th style='text-align:left';> <?php echo $namak; ?></th><th><?php echo $data_krit3->$isik; ?></th></tr><?php }?></thead></table></div>");
    <?php
}?>

// Legend
var legend = L.control({
    position: 'bottomright'
});

legend.onAdd = function (map) {

    var label = ['Tidak Rawan', 'Rawan', 'Sangat Rawan'];

    var div = L.DomUtil.create('div', 'info1 legend'),
        grades = [1, 2, 3],
        labels = [],
        from, to;

    for (var i = 0; i < grades.length; i++) {
        from = grades[i];
        to = grades[i + 1];

        labels.push(
            '<i style="background:' + getColor(from) + '"></i> ' + label[i]);
    }

    div.innerHTML = labels.join('<br>');
    return div;
};

legend.addTo(map);

</script>

<?php $this->load->view('dist/_partials/footer_user'); ?>
<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>

<?php
$n1 = $_GET['c'];
$n2 = $_GET['s'];
$n3 = $_GET['k'];

$x1 = $_GET['x1'];
$y1 = $_GET['y1'];
$z1 = $_GET['z1'];

$x2 = $_GET['x2'];
$y2 = $_GET['y2'];
$z2 = $_GET['z2'];

$x3 = $_GET['x3'];
$y3 = $_GET['y3'];
$z3 = $_GET['z3'];

?>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Detail Perhitungan </h1>
            <input style="margin-left:10px;"class="btn btn-warning"type="button" value="Kembali" onclick="history.back(-1)" />
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
              <div class="breadcrumb-item">Detail</div>
            </div>
          </div>

          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">

                    <h4>Detail</h4>
                    <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan='1'>c1</th>
                                <th colspan='1'>c2</th>
                                <th colspan='1'>c3</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                            <td>
                                <i>c1</i> = <span style="font-size: 150%;">&radic;</span>
                                (<?php echo '(' . $n1 . '-' . $x1 . ')'; ?><sup>2</sup>+
                                <?php echo '(' . $n2 . '-' . $y1 . ')'; ?><sup>2</sup>+
                                <?php echo '(' . $n3 . '-' . $z1 . ')'; ?><sup>2</sup>)
<br>
                                <i>c1</i> = <span style="font-size: 150%;">&radic;</span>
                                ((<?php echo pow($n1 - $x1, 2); ?>)+
                                (<?php echo pow($n2 - $y1, 2); ?>)+
                                (<?php echo pow($n3 - $z1, 2); ?>))
<br>
                                <i>c1</i> = <span style="font-size: 150%;">&radic;</span>
                                (<?php echo pow($n1 - $x1, 2) + pow($n2 - $y1, 2) + pow($n3 - $z1, 2); ?>)
<br>
                                <i>c1</i> =
                                <?php echo SQRT(pow($n1 - $x1, 2) + pow($n2 - $y1, 2) + pow($n3 - $z1, 2)); ?>
                                <?php $c1_h = SQRT(pow($n1 - $x1, 2) + pow($n2 - $y1, 2) + pow($n3 - $z1, 2))?>
                            </td>

                            <td>
                                <i>c2</i> = <span style="font-size: 150%;">&radic;</span>
                                (<?php echo '(' . $n1 . '-' . $x2 . ')'; ?><sup>2</sup>+
                                <?php echo '(' . $n2 . '-' . $y2 . ')'; ?><sup>2</sup>+
                                <?php echo '(' . $n3 . '-' . $z2 . ')'; ?><sup>2</sup>)
<br>
                                <i>c2</i> = <span style="font-size: 150%;">&radic;</span>
                                ((<?php echo pow($n1 - $x2, 2); ?>)+
                                (<?php echo pow($n2 - $y2, 2); ?>)+
                                (<?php echo pow($n3 - $z2, 2); ?>))
<br>
                                <i>c2</i> = <span style="font-size: 150%;">&radic;</span>
                                (<?php echo pow($n1 - $x2, 2) + pow($n2 - $y2, 2) + pow($n3 - $z2, 2); ?>)
<br>
                                <i>c2</i> =
                                <?php echo SQRT(pow($n1 - $x2, 2) + pow($n2 - $y2, 2) + pow($n3 - $z2, 2)); ?>
                                <?php $c2_h = SQRT(pow($n1 - $x2, 2) + pow($n2 - $y2, 2) + pow($n3 - $z2, 2))?>
                            </td>

                            <td>
                                <i>c3</i> = <span style="font-size: 150%;">&radic;</span>
                                (<?php echo '(' . $n1 . '-' . $x3 . ')'; ?><sup>2</sup>+
                                <?php echo '(' . $n2 . '-' . $y3 . ')'; ?><sup>2</sup>+
                                <?php echo '(' . $n3 . '-' . $z3 . ')'; ?><sup>2</sup>)
<br>
                                <i>c3</i> = <span style="font-size: 150%;">&radic;</span>
                                ((<?php echo pow($n1 - $x3, 2); ?>)+
                                (<?php echo pow($n2 - $y3, 2); ?>)+
                                (<?php echo pow($n3 - $z3, 2); ?>))
<br>
                                <i>c3</i> = <span style="font-size: 150%;">&radic;</span>
                                (<?php echo pow($n1 - $x3, 2) + pow($n2 - $y3, 2) + pow($n3 - $z3, 2); ?>)
<br>
                                <i>c3</i> =
                                <?php echo SQRT(pow($n1 - $x3, 2) + pow($n2 - $y3, 2) + pow($n3 - $z3, 2)); ?>
                                <?php $c3_h = SQRT(pow($n1 - $x3, 2) + pow($n2 - $y3, 2) + pow($n3 - $z3, 2))?>
                            </td>
                            </tr>
                            <tr>
                            <td colspan='3'>
                                <b>Hasil</b><br>
<i> Jarak Terdekat Adalah </i>
<?php if ($c1_h < $c2_h && $c1_h < $c3_h) {
    echo '<b>C1</b> dengan nilai <b>' . $c1_h . '</b>';
} elseif ($c2_h < $c1_h && $c2_h < $c3_h . '</b>') {
    echo '<b>C2</b> dengan nilai <b>' . $c2_h . '</b>';
} elseif ($c3_h < $c1_h && $c3_h < $c2_h) {
    echo '<b>C3</b> dengan nilai <b>' . $c3_h . '</b>';
}
?>
                            </td>

                            </tr>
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

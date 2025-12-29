<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
<style>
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
  display: inline-block;
  width: auto;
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
.card-header-action .btn-primary {
  background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%) !important;
  color: #37517e !important;
  border: 1px solid rgba(255, 255, 255, 0.3) !important;
  box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2) !important;
  font-weight: 700;
}
.card-header-action .btn-primary i {
  color: #37517e !important;
}
.card-header-action .btn-primary:hover {
  background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%) !important;
  box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3) !important;
  transform: translateY(-2px);
}
.badge-id {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
  color: #ffffff;
  padding: 6px 12px;
  border-radius: 6px;
  font-weight: 700;
  font-size: 0.75rem;
  border: 1px solid rgba(99, 102, 241, 0.3);
  text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}
.badge-file {
  background: linear-gradient(135deg, rgba(33, 150, 243, 0.2) 0%, rgba(25, 118, 210, 0.2) 100%);
  color: #ffffff;
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 0.75rem;
  border: 1px solid rgba(33, 150, 243, 0.3);
  font-weight: 600;
}
</style>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Data Kelurahan</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist">Dashboard</a></div>
              <div class="breadcrumb-item">Data Kelurahan</div>
            </div>
          </div>

          <div class="section-body">
            
            <div class="row">
              <div class="col-lg-4 col-md-6 col-12">
                <div class="stats-card">
                  <div class="stats-number"><?php echo $alternatif->num_rows(); ?></div>
                  <div class="stats-label">Total Kelurahan</div>
                </div>
              </div>
            </div>

            <?php if (isset($_GET['notif'])) : _notif($this->session->flashdata($_GET['notif'])); endif; ?>
            
          <div class="row">
              <div class="col-12">
                <div class="card card-clean">
                  <div class="card-header">
                    <h4>Daftar Kelurahan</h4>
                    <div class="card-header-action">
                      <a href="<?php echo base_url(); ?>dist/tambah_datadesa" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus"></i> Tambah
                      </a>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table" id="table-1">
                        <thead>                                 
                          <tr>
                            <th width="40">#</th>
                            <th width="80">ID</th>
                            <th width="140">Kode</th>
                            <th>Nama Kelurahan</th>
                            <th width="180">File GeoJSON</th>
                            <th width="140">Aksi</th>
                          </tr>
                        </thead>
                        <tbody> 
                        <?php
                        $no = 1;
                        foreach ($alternatif->result() as $a) {
                        ?>                                
                          <tr>
                            <td><?php echo $no++;?></td>
                            <td><span class="badge-id"><?php echo $a->alternatif_id;?></span></td>
                            <td><?php echo $a->alternatif_kode;?></td>
                            <td><?php echo $a->alternatif_nama;?></td>
                            <td>
                              <?php if(!empty($a->alternatif_file)): ?>
                                <span class="badge-file"><?php echo $a->alternatif_file;?></span>
                              <?php else: ?>
                                <span class="text-muted">-</span>
                              <?php endif; ?>
                            </td>
                            <td>
                              <a href="<?php echo base_url() . 'dist/edit_datadesa/' . $a->alternatif_id ?>" 
                                 class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                              </a> 
                              <a href="<?php echo base_url() . 'dist/delete_datadesa/' . $a->alternatif_id ?>" 
                                 class="btn btn-sm btn-danger" 
                                 onclick="return confirm('Yakin hapus <?php echo $a->alternatif_nama;?>?')">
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
<?php $this->load->view('dist/_partials/footer'); ?>
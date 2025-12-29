<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="<?php echo base_url(); ?>">K-Means Rawan Banjir</a>
          </div>
          <div class="sidebar-brand sidebar-brand-sm">
            <a href="<?php echo base_url(); ?>dist/index">Km</a>
          </div>
          <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>
            <li class="<?php echo $this->uri->segment(2) == '' ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo base_url(); ?>dist/"><i class="fas fa-fire"></i> <span>Dashboard</span></a></li>
            <li class="menu-header">Data Master</li>
            <li class="<?php echo $this->uri->segment(2) == 'datadesa' ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo base_url(); ?>dist/datadesa"><i class="far fa-map"></i> <span>Data Kelurahan</span></a></li>
            <li class="<?php echo $this->uri->segment(2) == 'isikriteria' ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo base_url(); ?>dist/isikriteria"><i class="fas fa-clipboard-list"></i> <span>Kriteria</span></a></li>
            <li class="<?php echo $this->uri->segment(2) == 'kriteria' ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo base_url(); ?>dist/kriteria"><i class="fas fa-globe"></i> <span>Data Kriteria Banjir</span></a></li>
            <!-- <li class="<?php echo $this->uri->segment(2) == 'pengisian_data' ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo base_url(); ?>dist/pengisian_data"><i class="fas fa-upload"></i> <span>Import Data Set</span></a></li> -->

            <li class="menu-header">Clusterisasi Data</li>

            <li class="<?php echo $this->uri->segment(2) == 'cluster' ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo base_url(); ?>cluster/cluster"><i class="fas fa-tasks"></i> <span>Proses Clustering</span></a></li>
            <li class="menu-header">Akun</li>

            <li class="<?php echo $this->uri->segment(2) == 'profile' ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo base_url(); ?>dist/profile"><i class="fas fa-user-circle"></i> <span>User</span></a></li>

            <li class="<?php echo $this->uri->segment(2) == 'b6' ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo base_url(); ?>dist/logout"><i class="fas fa-times-circle"></i> <span>Keluar</span></a></li>


          <!-- <div class="mt-4 mb-4 p-3 hide-sidebar-mini">
            <a href="https://getstisla.com/docs" class="btn btn-primary btn-lg btn-block btn-icon-split">
              <i class="fas fa-rocket"></i> Documentation
            </a>
          </div> -->
        </aside>
      </div>

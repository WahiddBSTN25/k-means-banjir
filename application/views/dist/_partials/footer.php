<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
      <footer class="main-footer">
        <div class="footer-left">
          
        </div>
        <div class="footer-right">

        </div>
      </footer>
    </div>
  </div>

<style>
/* Footer Modern - Sesuai Tema */
.main-footer {
  background: linear-gradient(135deg, #1a1f35 0%, #2d3748 100%) !important;
  border-top: 2px solid rgba(255, 215, 0, 0.2) !important;
  box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.4);
  backdrop-filter: blur(10px);
  padding: 20px 30px !important;
  color: rgba(255, 6, 6, 0.88) !important;
}

.main-footer .footer-left,
.main-footer .footer-right {
  color: rgba(255, 255, 255, 0.7) !important;
}

.main-footer a {
  color: #000000ff !important;
  font-weight: 600;
  transition: all 0.3s ease;
}

.main-footer a:hover {
  color: #ffffff !important;
  text-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
}

.main-footer .bullet {
  background-color: rgba(0, 0, 0, 0.5) !important;
}

/* Fix White Space - Paksa */
.main-content {
  padding-bottom: 0 !important;
  margin-bottom: 0 !important;
}

.main-content .section:last-child {
  margin-bottom: 0 !important;
}

.main-footer {
  margin-top: 0 !important;
}

.main-wrapper {
  min-height: auto !important;
}

#app {
  min-height: auto !important;
}
</style>

<?php $this->load->view('dist/_partials/js');?>
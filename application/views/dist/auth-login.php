<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/v_header');
?>
<style>
body {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
  min-height: 100vh;
  position: relative;
}

body::before {
  content: '';
  position: absolute;
  width: 400px;
  height: 400px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  top: -200px;
  right: -200px;
  animation: float 6s ease-in-out infinite;
  z-index: 0;
}

body::after {
  content: '';
  position: absolute;
  width: 300px;
  height: 300px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  bottom: -150px;
  left: -150px;
  animation: float 8s ease-in-out infinite reverse;
  z-index: 0;
}

@keyframes float {
  0%, 100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-20px);
  }
}

#app {
  position: relative;
  z-index: 1;
}

.section {
  padding-top: 80px !important;
  padding-bottom: 80px !important;
}

.login-brand {
  text-align: center;
  margin-bottom: 35px;
  animation: fadeInDown 0.8s ease;
}

.login-brand .logo-container {
  display: inline-flex;
  justify-content: center;
  align-items: center;
  gap: 25px;
}

.login-brand img {
  width: 85px;
  height: 85px;
  border-radius: 50%;
  border: 4px solid white;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
  transition: all 0.3s ease;
  background: white;
  padding: 5px;
}

.login-brand img:hover {
  transform: scale(1.08) rotate(5deg);
}

.card {
  background: rgba(255, 255, 255, 0.98) !important;
  backdrop-filter: blur(10px);
  border: none !important;
  border-radius: 20px !important;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
  overflow: hidden;
  animation: fadeInUp 0.8s ease;
}

@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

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

.card-header {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
  border: none !important;
  padding: 30px 25px !important;
  text-align: center;
}

.card-header h4 {
  color: white !important;
  font-weight: 600 !important;
  font-size: 24px !important;
  margin: 0 !important;
  letter-spacing: 0.5px;
}

.card-body {
  padding: 40px 35px !important;
}

.form-group {
  margin-bottom: 25px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  color: #333;
  font-weight: 500;
  font-size: 14px;
}

.form-control {
  width: 100%;
  padding: 14px 18px !important;
  border: 2px solid #e0e0e0 !important;
  border-radius: 12px !important;
  font-size: 15px;
  transition: all 0.3s ease;
  background: #f8f9fa !important;
}

.form-control:focus {
  outline: none !important;
  border-color: #37517e !important;
  background: white !important;
  box-shadow: 0 0 0 4px rgba(55, 81, 126, 0.15) !important;
  transform: translateY(-2px);
}

.form-control:hover {
  border-color: #37517e !important;
}

.text-danger {
  color: #e74c3c;
  font-size: 13px;
  margin-top: 5px;
  display: block;
}

.btn-primary {
  width: 100%;
  padding: 14px !important;
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
  border: none !important;
  border-radius: 12px !important;
  color: white !important;
  font-size: 16px !important;
  font-weight: 600 !important;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(55, 81, 126, 0.45) !important;
  letter-spacing: 0.5px;
}

.btn-primary:hover {
  transform: translateY(-3px) !important;
  box-shadow: 0 8px 25px rgba(55, 81, 126, 0.6) !important;
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
}

.btn-primary:active {
  transform: translateY(-1px) !important;
}

.invalid-feedback {
  color: #e74c3c;
  font-size: 13px;
  margin-top: 5px;
}

.alert {
  border-radius: 12px;
  padding: 12px 18px;
  margin-bottom: 20px;
  border: none;
  animation: fadeInDown 0.5s ease;
}

.simple-footer {
  color: white !important;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

@media (max-width: 576px) {
  .section {
    padding-top: 50px !important;
    padding-bottom: 50px !important;
  }
  
  .card-body {
    padding: 30px 25px !important;
  }
  
  .login-brand img {
    width: 70px;
    height: 70px;
  }
}
</style>

<body>
  <div id="app">
    <section class="section">
      <div class="container">
        <div class="row">
          <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-6 offset-xl-3">
            <?php echo form_open('auth/cek', ['class' => 'login100-form validate-form']); ?>
            
            <div class="login-brand">
              <div class="logo-container">
                <img src="<?php echo base_url(); ?>assets/img/ilkom.jpeg" alt="logo">
                <img src="<?php echo base_url(); ?>assets/img/bnpb.png" alt="logo">
              </div>
            </div>

            <div class="card card-primary">
              <div class="card-header">
                <h4>Login Admin</h4>
              </div>
              
              <?php if (isset($_GET['notif'])): _notif($this->session->flashdata($_GET['notif']));
endif;?>
              
              <div class="card-body">
                <form method="POST" action="#" class="needs-validation" novalidate="">
                  <div class="form-group">
                    <label for="email">Username</label>
                    <input id="email" type="text" class="form-control" name="username" tabindex="1" required autofocus placeholder="Masukkan username">
                    <?php echo form_error('username', '<small><span class="text-danger">', '</span></small>'); ?>
                    <div class="invalid-feedback">
                      Please fill in your email
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="password" class="control-label">Password</label>
                    <input id="password" type="password" class="form-control" name="password" tabindex="2" required placeholder="Masukkan password">
                    <?php echo form_error('password', '<small><span class="text-danger">', '</span></small>'); ?>
                    <div class="invalid-feedback">
                      please fill in your password
                    </div>
                  </div>

                  <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                      Log in
                    </button>
                  </div>
                </form>
              </div>
            </div>
            
            <?php echo form_close(); ?>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('dist/_partials/js');?>
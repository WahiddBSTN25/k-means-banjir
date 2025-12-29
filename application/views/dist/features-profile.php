<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('dist/_partials/header');
?>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1><i class="fas fa-user-circle"></i> Profile</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo base_url(); ?>dist"><i class="fas fa-home"></i> Dashboard</a></div>
              <div class="breadcrumb-item">Profile</div>
            </div>
          </div>
          <div class="section-body">
          <?php foreach ($user->result() as $u) {?>
            <h2 class="section-title">Hi, <?php echo $u->admin_nama; ?> 👋</h2>
            <?php }?>
            <p class="section-lead">
               <i class="fas fa-info-circle"></i> Kelola informasi profil dan pengaturan akun Anda di halaman ini
            </p>
            <?php foreach ($user->result() as $u) {?>
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-4">
                <div class="card card-profile-modern">
                  <div class="card-header-profile">
                    <div class="profile-image-wrapper">
                      <?php 
                      $foto_path = !empty($u->admin_foto) ? $u->admin_foto : 'avatar/avatar-1.png';
                      ?>
                      <img alt="image" src="<?php echo base_url(); ?>assets/img/<?php echo $foto_path; ?>" class="profile-image-modern" id="preview-foto">
                      <div class="profile-status-badge">
                        <i class="fas fa-check-circle"></i>
                      </div>
                    </div>
                    
                    <div class="profile-info-header">
                      <h4 class="profile-name-modern"><?php echo $u->admin_nama; ?></h4>
                      <p class="profile-role-modern"><i class="fas fa-graduation-cap"></i> <?php echo $u->jurusan; ?></p>
                      <p class="profile-username-modern">@<?php echo $u->admin_username; ?></p>
                    </div>
                  </div>

                  <div class="card-body-profile">
                    <div class="profile-stats-wrapper">
                      <div class="profile-stat-item">
                        <div class="stat-icon">
                          <i class="fas fa-id-card"></i>
                        </div>
                        <div class="stat-content">
                          <div class="stat-label">NIM</div>
                          <div class="stat-value"><?php echo $u->nim; ?></div>
                        </div>
                      </div>

                      <div class="profile-stat-item">
                        <div class="stat-icon">
                          <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="stat-content">
                          <div class="stat-label">Alamat</div>
                          <div class="stat-value"><?php echo !empty($u->alamat) ? $u->alamat : '-'; ?></div>
                        </div>
                      </div>
                    </div>

                    <div class="profile-bio-modern">
                      <div class="bio-header">
                        <i class="fas fa-quote-left"></i>
                        <span>Bio</span>
                      </div>
                      <p class="bio-content">
                        <?php echo !empty($u->bio) ? $u->bio : 'Belum ada bio. Ceritakan tentang diri Anda!'; ?>
                      </p>
                    </div>
                  </div>
                  <?php }?>
                </div>
              </div>
              <div class="col-12 col-md-12 col-lg-8">
                <div class="card card-form-modern">
                <?php if (isset($_GET['notif'])): _notif($this->session->flashdata($_GET['notif']));endif;?>

                <?php foreach ($user->result() as $u) {?>
                <?php echo form_open_multipart('dist/update_user/' . $u->admin_id, ['class' => 'form-horizontal']); ?>

                    <div class="card-header card-header-modern">
                      <h4><i class="fas fa-edit"></i> Edit Profile</h4>
                      <div class="card-header-action">
                        <span class="badge badge-primary">Informasi Akun</span>
                      </div>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="form-section-header">
                          <i class="fas fa-camera"></i>
                          <span>Foto Profile</span>
                        </div>
                        <div class="row">
                          <div class="form-group col-12">
                            <label class="form-label-modern"><i class="fas fa-image"></i> Upload Foto Profile</label>
                            <div class="custom-file custom-file-modern">
                              <input type="file" class="custom-file-input" id="admin_foto" name="admin_foto" accept="image/*" onchange="previewImage(this)">
                              <label class="custom-file-label" for="admin_foto">
                                <i class="fas fa-cloud-upload-alt"></i> Pilih foto...
                              </label>
                            </div>
                            <small class="form-text text-muted">
                              <i class="fas fa-info-circle"></i> Format: JPG, JPEG, PNG. Maksimal 2MB. Foto akan tampil di header navbar.
                            </small>
                          </div>
                        </div>
                        
                        <div class="form-section-header">
                          <i class="fas fa-user-lock"></i>
                          <span>Keamanan Akun</span>
                        </div>
                        <div class="row">
                         <div class="form-group col-md-6 col-12">
                            <label class="form-label-modern"><i class="fas fa-user"></i> Username</label>
                            <input name="admin_username" type="text" class="form-control form-control-modern" value="<?php echo $u->admin_username ?>" required="">
                            <div class="invalid-feedback">
                              Mohon isi username
                            </div>
                          </div>
                          <div class="form-group col-md-6 col-12">
                            <label class="form-label-modern"><i class="fas fa-lock"></i> Password</label>
                            <input name="admin_password" type="text" class="form-control form-control-modern" value="<?php echo $u->trust ?>" required="">
                            <div class="invalid-feedback">
                              Mohon isi password
                            </div>
                          </div>
                        </div>

                        <div class="form-section-header">
                          <i class="fas fa-id-card-alt"></i>
                          <span>Informasi Personal</span>
                        </div>
                        <div class="row">
                          <div class="form-group col-md-6 col-12">
                            <label class="form-label-modern"><i class="fas fa-signature"></i> Nama Lengkap</label>
                            <input name="nama" type="text" class="form-control form-control-modern" value="<?php echo $u->admin_nama ?>" required="">
                            <div class="invalid-feedback">
                              Mohon isi nama lengkap
                            </div>
                          </div>
                          <div class="form-group col-md-6 col-12">
                            <label class="form-label-modern"><i class="fas fa-graduation-cap"></i> Program Studi</label>
                            <input name="jurusan" type="text" class="form-control form-control-modern" value="<?php echo $u->jurusan ?>" required="">
                            <div class="invalid-feedback">
                              Mohon isi program studi
                            </div>
                          </div>
                        </div>

                        <div class="row">
                          <div class="form-group col-md-6 col-12">
                            <label class="form-label-modern"><i class="fas fa-id-badge"></i> NIM</label>
                            <input name="nim" type="text" class="form-control form-control-modern" value="<?php echo $u->nim ?>" required="">
                            <div class="invalid-feedback">
                              Mohon isi NIM
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-12">
                            <label class="form-label-modern"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                            <input name="alamat" type="text" class="form-control form-control-modern" value="<?php echo $u->alamat ?>" required="">
                            <div class="invalid-feedback">
                              Mohon isi alamat
                            </div>
                          </div>
                        </div>

                        <div class="form-section-header">
                          <i class="fas fa-align-left"></i>
                          <span>Tentang Saya</span>
                        </div>
                        <div class="row">
                          <div class="form-group col-12">
                            <label class="form-label-modern"><i class="fas fa-quote-right"></i> Bio</label>
                            <textarea name="bio" class="form-control form-control-modern" rows="4" placeholder="Ceritakan tentang diri Anda..."><?php echo $u->bio ?></textarea>
                            <div class="invalid-feedback">
                              Mohon isi bio
                            </div>
                          </div>
                        </div>

                        <!-- <div class="row">
                          <div class="form-group mb-0 col-12">
                            <div class="custom-control custom-checkbox">
                              <input type="checkbox" name="remember" class="custom-control-input" id="newsletter">
                              <label class="custom-control-label" for="newsletter">Subscribe to newsletter</label>
                              <div class="text-muted form-text">
                                You will get new information about products, offers and promotions
                              </div>
                            </div>
                          </div>
                        </div> -->
                    </div>
                    <div class="card-footer card-footer-modern text-right">
                      <button type="submit" class="btn btn-primary btn-modern">
                        <i class="fas fa-save"></i> Simpan Perubahan
                      </button>
                      <button type="reset" class="btn btn-secondary btn-modern">
                        <i class="fas fa-undo"></i> Reset
                      </button>
                    </div>

                  <?php echo form_close(); ?>
                  <?php }?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

<style>
/* ========================================
   PROFILE PAGE - MODERN STYLING
   ======================================== */

/* Profile Card Modern */
.card-profile-modern {
  background: linear-gradient(135deg, rgba(30, 58, 95, 0.4) 0%, rgba(45, 74, 111, 0.4) 100%);
  backdrop-filter: blur(20px);
  border-radius: 20px !important;
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.08);
  overflow: hidden;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  animation: fadeInUp 0.6s ease-out;
}

.card-profile-modern:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.1);
}

/* Card Header Profile */
.card-header-profile {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  padding: 40px 30px 30px;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.card-header-profile::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 60%);
  animation: rotate 20s linear infinite;
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Profile Image Wrapper */
.profile-image-wrapper {
  position: relative;
  display: inline-block;
  margin-bottom: 20px;
}

.profile-image-modern {
  width: 140px;
  height: 140px;
  border-radius: 50%;
  object-fit: cover;
  border: 5px solid rgba(255, 215, 0, 0.3);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.1);
  transition: all 0.4s ease;
  position: relative;
  z-index: 1;
}

.profile-image-modern:hover {
  transform: scale(1.05);
  border-color: rgba(255, 215, 0, 0.6);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6), 0 0 30px rgba(255, 215, 0, 0.3);
}

.profile-status-badge {
  position: absolute;
  bottom: 10px;
  right: 10px;
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 3px solid rgba(45, 74, 111, 0.9);
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.5);
  z-index: 2;
}

.profile-status-badge i {
  color: #ffffff;
  font-size: 16px;
}

/* Profile Info Header */
.profile-info-header {
  position: relative;
  z-index: 1;
}

.profile-name-modern {
  color: #ffffff;
  font-size: 26px;
  font-weight: 800;
  margin: 0 0 8px 0;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
  font-family: 'Poppins', sans-serif;
}

.profile-role-modern {
  color: rgba(255, 215, 0, 0.95);
  font-size: 15px;
  font-weight: 600;
  margin: 0 0 5px 0;
  letter-spacing: 0.5px;
}

.profile-role-modern i {
  margin-right: 5px;
}

.profile-username-modern {
  color: rgba(255, 255, 255, 0.7);
  font-size: 13px;
  margin: 0;
  font-weight: 500;
}

/* Card Body Profile */
.card-body-profile {
  padding: 30px;
  background: transparent;
}

/* Profile Stats Wrapper */
.profile-stats-wrapper {
  display: flex;
  flex-direction: column;
  gap: 15px;
  margin-bottom: 25px;
}

.profile-stat-item {
  display: flex;
  align-items: center;
  background: linear-gradient(135deg, rgba(55, 81, 126, 0.15) 0%, rgba(44, 64, 102, 0.15) 100%);
  padding: 18px 20px;
  border-radius: 12px;
  border-left: 4px solid #37517e;
  transition: all 0.3s ease;
  border: 1px solid rgba(255, 255, 255, 0.05);
}

.profile-stat-item:hover {
  background: linear-gradient(135deg, rgba(55, 81, 126, 0.25) 0%, rgba(44, 64, 102, 0.25) 100%);
  transform: translateX(5px);
  border-left-color: #ffd700;
  box-shadow: 0 4px 15px rgba(55, 81, 126, 0.3);
}

.stat-icon {
  width: 50px;
  height: 50px;
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 15px;
  box-shadow: 0 4px 12px rgba(55, 81, 126, 0.4);
  flex-shrink: 0;
}

.stat-icon i {
  color: #ffd700;
  font-size: 22px;
}

.stat-content {
  flex: 1;
}

.stat-label {
  color: rgba(255, 255, 255, 0.6);
  font-size: 11px;
  text-transform: uppercase;
  font-weight: 700;
  letter-spacing: 1.5px;
  margin-bottom: 4px;
}

.stat-value {
  color: #ffffff;
  font-size: 15px;
  font-weight: 600;
  word-break: break-word;
}

/* Profile Bio Modern */
.profile-bio-modern {
  background: linear-gradient(135deg, rgba(30, 58, 95, 0.3) 0%, rgba(45, 74, 111, 0.3) 100%);
  padding: 20px;
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.bio-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 12px;
  color: #ffd700;
  font-weight: 700;
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: 1.5px;
}

.bio-header i {
  font-size: 14px;
}

.bio-content {
  color: rgba(255, 255, 255, 0.85);
  font-size: 14px;
  line-height: 1.7;
  margin: 0;
  font-style: italic;
}

/* Form Card Modern */
.card-form-modern {
  background: linear-gradient(135deg, rgba(30, 58, 95, 0.4) 0%, rgba(45, 74, 111, 0.4) 100%);
  backdrop-filter: blur(20px);
  border-radius: 20px !important;
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.08);
  animation: fadeInUp 0.6s ease-out 0.1s backwards;
}

.card-header-modern {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
  border: none !important;
  padding: 25px 30px !important;
  border-radius: 20px 20px 0 0 !important;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-header-modern h4 {
  color: #ffffff !important;
  font-weight: 800;
  font-size: 20px;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 10px;
}

.card-header-modern h4 i {
  color: #ffd700;
  font-size: 22px;
}

.card-header-action .badge {
  background: rgba(255, 215, 0, 0.2);
  color: #ffd700;
  padding: 8px 15px;
  font-size: 12px;
  font-weight: 600;
  border: 1px solid rgba(255, 215, 0, 0.3);
}

.card-body-modern {
  padding: 30px;
}

/* Form Section Header */
.form-section-header {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 15px 20px;
  background: linear-gradient(135deg, rgba(55, 81, 126, 0.2) 0%, rgba(44, 64, 102, 0.2) 100%);
  border-radius: 12px;
  margin: 25px 0 20px 0;
  border-left: 4px solid #37517e;
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.form-section-header:first-child {
  margin-top: 0;
}

.form-section-header i {
  color: #ffd700;
  font-size: 20px;
}

.form-section-header span {
  color: #ffffff;
  font-weight: 700;
  font-size: 15px;
  text-transform: uppercase;
  letter-spacing: 1.2px;
}

/* Form Labels Modern */
.form-label-modern {
  color: rgba(255, 255, 255, 0.9) !important;
  font-weight: 600;
  font-size: 14px;
  margin-bottom: 8px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.form-label-modern i {
  color: #ffd700;
  font-size: 14px;
}

/* Form Controls Modern */
.form-control-modern {
  background: rgba(30, 58, 95, 0.3) !important;
  border: 1px solid rgba(255, 255, 255, 0.1) !important;
  color: #ffffff !important;
  padding: 12px 18px;
  border-radius: 10px;
  transition: all 0.3s ease;
}

.form-control-modern:focus {
  background: rgba(30, 58, 95, 0.4) !important;
  border-color: rgba(255, 215, 0, 0.5) !important;
  box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.15) !important;
  color: #ffffff !important;
}

.form-control-modern::placeholder {
  color: rgba(255, 255, 255, 0.4);
}

/* Custom File Modern */
.custom-file-modern .custom-file-label {
  background: rgba(30, 58, 95, 0.3) !important;
  border: 2px dashed rgba(255, 215, 0, 0.3) !important;
  color: rgba(255, 255, 255, 0.8) !important;
  padding: 15px 18px;
  border-radius: 10px;
  transition: all 0.3s ease;
  cursor: pointer;
}

.custom-file-modern .custom-file-label::after {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
  color: #ffd700 !important;
  border: none;
  padding: 10px 20px;
  height: auto;
  border-radius: 8px;
  font-weight: 600;
}

.custom-file-modern .custom-file-label:hover {
  background: rgba(30, 58, 95, 0.4) !important;
  border-color: rgba(255, 215, 0, 0.5) !important;
}

.custom-file-modern .custom-file-input:focus ~ .custom-file-label {
  border-color: rgba(255, 215, 0, 0.6) !important;
  box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.15) !important;
}

/* Card Footer Modern */
.card-footer-modern {
  background: rgba(30, 58, 95, 0.3) !important;
  border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
  padding: 25px 30px !important;
  border-radius: 0 0 20px 20px !important;
}

/* Buttons Modern */
.btn-modern {
  padding: 12px 30px;
  border-radius: 10px;
  font-weight: 600;
  font-size: 14px;
  letter-spacing: 0.5px;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.btn-modern:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.4);
}

.btn-modern i {
  font-size: 14px;
}

.btn-primary.btn-modern {
  background: linear-gradient(135deg, #37517e 0%, #2c4066 100%) !important;
  border: none;
}

.btn-primary.btn-modern:hover {
  background: linear-gradient(135deg, #2c4066 0%, #1e2f47 100%) !important;
}

.btn-secondary.btn-modern {
  background: linear-gradient(135deg, rgba(108, 117, 125, 0.8) 0%, rgba(73, 80, 87, 0.8) 100%) !important;
  border: none;
}

/* Animations */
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

/* Responsive */
@media (max-width: 768px) {
  .profile-name-modern {
    font-size: 22px;
  }
  
  .profile-image-modern {
    width: 120px;
    height: 120px;
  }
  
  .profile-stat-item {
    padding: 15px;
  }
  
  .stat-icon {
    width: 45px;
    height: 45px;
  }
  
  .card-header-modern {
    flex-direction: column;
    gap: 15px;
    text-align: center;
  }
}
</style>

<script>
// Preview image before upload
function previewImage(input) {
  if (input.files && input.files[0]) {
    // Update custom file label
    var fileName = input.files[0].name;
    $(input).next('.custom-file-label').html(fileName);
    
    // Check file size (max 2MB)
    if (input.files[0].size > 2048000) {
      alert('Ukuran file terlalu besar! Maksimal 2MB.');
      input.value = '';
      $(input).next('.custom-file-label').html('Pilih foto...');
      return;
    }
    
    // Preview image
    var reader = new FileReader();
    reader.onload = function(e) {
      $('#preview-foto').attr('src', e.target.result);
    }
    reader.readAsDataURL(input.files[0]);
  }
}

// Update custom file input label on change
$(document).ready(function() {
  $('.custom-file-input').on('change', function() {
    let fileName = $(this).val().split('\\').pop();
    $(this).next('.custom-file-label').addClass("selected").html(fileName);
  });
});
</script>

<?php $this->load->view('dist/_partials/footer');?>
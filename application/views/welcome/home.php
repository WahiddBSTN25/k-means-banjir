<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('dist/_partials/user/header_user');
?>

<style>
/* Hero Section */
#hero {
    background: linear-gradient(135deg, #37517e 0%, #2c4066 100%);
    position: relative;
    overflow: hidden;
}

#hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.05" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') bottom center no-repeat;
    background-size: cover;
    z-index: 1; /* ← TAMBAHKAN INI */
}

#hero .container {
    position: relative;
    z-index: 5; /* ← TAMBAHKAN INI */
}

#hero h1 {
    font-size: 3rem;
    font-weight: 800;
    color: white;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    animation: fadeInLeft 1s;
}

#hero h2 {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.8;
    animation: fadeInLeft 1.2s;
}

.btn-get-started {
    font-family: "Jost", sans-serif;
    font-weight: 600;
    font-size: 1.1rem;
    letter-spacing: 1px;
    display: inline-block;
    padding: 15px 40px;
    border-radius: 50px;
    transition: all 0.3s;
    background: #47b2e4;
    text-decoration: none;
    box-shadow: 0 8px 28px rgba(71, 178, 228, 0.45);
    animation: fadeInUp 1.4s;
    position: relative; /* ← TAMBAHKAN INI */
    z-index: 10; /* ← TAMBAHKAN INI */
    cursor: pointer; /* ← TAMBAHKAN INI */
}

.btn-get-started:hover {
    background: #209dd8;
    color: white !important; /* ← TAMBAHKAN !important */
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(71, 178, 228, 0.6);
    text-decoration: none; /* ← TAMBAHKAN INI */
}

.hero-img img {
    filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.3));
    animation: floating 3s ease-in-out infinite;
}

/* Animations */
@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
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

@keyframes floating {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-20px);
    }
}

/* Responsive */
@media (max-width: 768px) {
    #hero h1 {
        font-size: 2rem;
    }
    
    #hero h2 {
        font-size: 1rem;
    }
}
</style>

<section id="hero" class="d-flex align-items-center" style="min-height: 88vh;">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 d-flex flex-column justify-content-center pt-4 pt-lg-0 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="200">
                <h1>Selamat Datang <br> Di Website</h1>
                <h2>Sistem Informasi Geografis Pengelompokan Tingkat Rawan Banjir Di Kota Kendari Menggunakan Algoritma K-MEANS</h2>
                <div class="d-flex justify-content-center justify-content-lg-start mt-4">
                    <a href="<?php echo base_url()?>welcome/peta?tahun=" class="btn-get-started scrollto">
                        <i class="bi bi-map" style="margin-right: 8px;"></i>Lihat Peta Rawan Banjir
                    </a>
                </div>
            </div>
            <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-in" data-aos-delay="200">
                <img src="<?php echo base_url(); ?>assets/img/peta3.png" class="img-fluid animated" alt="" style="max-width: 85%; height: auto;">
            </div>
        </div>
    </div>
</section><!-- End Hero -->

<?php $this->load->view('dist/_partials/footer_user'); ?>
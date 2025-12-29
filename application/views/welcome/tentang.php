<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('dist/_partials/user/header_user');
?>

<style>
#about {
    min-height: 70vh;
    padding: 80px 0;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.section-title h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #37517e;
    position: relative;
    padding-bottom: 20px;
}

.section-title h2::after {
    content: '';
    position: absolute;
    display: block;
    width: 80px;
    height: 4px;
    background: #47b2e4;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
}

.about-content {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-top: 30px;
}

.about-content p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
    text-align: justify;
}

.feature-box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    text-align: center;
    transition: all 0.3s;
    height: 100%;
}

.feature-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(71, 178, 228, 0.3);
}

.feature-box i {
    font-size: 3rem;
    color: #47b2e4;
    margin-bottom: 20px;
}

.feature-box h4 {
    font-size: 1.3rem;
    font-weight: 600;
    color: #37517e;
    margin-bottom: 15px;
}

.feature-box p {
    font-size: 0.95rem;
    color: #666;
    line-height: 1.6;
}

.stats-section {
    background: #37517e;
    padding: 50px 0;
    margin-top: 50px;
    border-radius: 15px;
}

.stat-item {
    text-align: center;
    color: white;
}

.stat-item i {
    font-size: 2.5rem;
    color: #47b2e4;
    margin-bottom: 15px;
}

.stat-item h3 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.stat-item p {
    font-size: 1.1rem;
    opacity: 0.9;
}
</style>

<main id="main">

<section id="about" class="about">
    <div class="container" data-aos="fade-up">

        <div class="section-title">
            <h2>Tentang Sistem</h2>
        </div>

        <div class="about-content" data-aos="fade-up" data-aos-delay="100">
            <p>
                <strong>Sistem Informasi Geografis (SIG) Pengelompokan Rawan Banjir Kota Kendari</strong> dikembangkan sebagai bagian dari penelitian tugas akhir saya di Program Studi Ilmu Komputer. Sistem ini dibangun untuk menerapkan konsep SIG dalam pengolahan data wilayah administratif dan menganalisis tingkat kerawanan banjir menggunakan pendekatan komputasional.
            <p>
               Fokus utama sistem ini adalah membantu proses mitigasi bencana dengan mengelompokkan tingkat kerawanan banjir menggunakan algoritma K-Means. Melalui pendekatan ini, informasi mengenai wilayah rawan, cukup rawan, hingga tidak rawan dapat disajikan secara visual dan lebih mudah dipahami sebagai dasar pengambilan keputusan.
            </p>
        </div>

        <div class="row mt-5">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="feature-box">
                    <i class="bi bi-geo-alt"></i>
                    <h4>Pemetaan Wilayah</h4>
                    <p>Visualisasi geografis daerah rawan banjir di Kota Kendari secara interaktif dan real-time</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="feature-box">
                    <i class="bi bi-diagram-3"></i>
                    <h4>Algoritma K-Means</h4>
                    <p>Pengelompokan data menggunakan algoritma clustering untuk klasifikasi tingkat kerawanan banjir</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="feature-box">
                    <i class="bi bi-bar-chart"></i>
                    <h4>Analisis Data</h4>
                    <p>Analisis komprehensif berdasarkan kriteria banjir untuk mendukung pengambilan keputusan</p>
                </div>
            </div>
        </div>

        <div class="stats-section" data-aos="fade-up" data-aos-delay="100">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="stat-item">
                        <i class="bi bi-map"></i>
                        <h3>65</h3>
                        <p>Kelurahan Terpetakan</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="stat-item">
                        <i class="bi bi-layers"></i>
                        <h3>3</h3>
                        <p>Kategori Kerawanan</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="stat-item">
                        <i class="bi bi-clipboard-data"></i>
                        <h3>3</h3>
                        <p>Kriteria Penilaian</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
                <div class="about-content">
                    <h4 style="color: #37517e; margin-bottom: 20px;">Tujuan Pengembangan Sistem</h4>
                    <ul style="font-size: 1.05rem; line-height: 2; color: #555;">
                        <li>Menyajikan informasi geografis mengenai tingkat kerawanan banjir di wilayah Kota Kendari secara visual agar masyarakat maupun instansi terkait dapat memahami kondisi tiap wilayah dengan lebih mudah.</li>
                        <li>Mendukung pemerintah dalam merencanakan strategi mitigasi banjir, mulai dari identifikasi wilayah prioritas hingga penentuan langkah penanganan yang lebih efektif.</li>
                        <li>Menerapkan teknologi Sistem Informasi Geografis dan metode machine learning untuk menganalisis pola risiko banjir berdasarkan data wilayah administratif dan parameter terkait.</li>
                        <li>Memberikan landasan pendukung keputusan yang lebih akurat melalui pemanfaatan data spasial dan hasil pengelompokan tingkat kerawanan banjir.</li>
                        <li>Menyediakan platform yang dapat digunakan sebagai acuan awal dalam pengembangan sistem pemantauan banjir yang lebih komprehensif di masa mendatang.</li>
                        <li>Mempermudah proses pelaporan, pengawasan, dan pembaruan data kerawanan banjir agar informasi yang ditampilkan tetap relevan dan dapat digunakan dalam evaluasi kebijakan.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</section><!-- End About Section -->

</main>

<?php $this->load->view('dist/_partials/footer_user'); ?>
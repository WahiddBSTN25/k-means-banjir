<?php if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Cluster extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        header('Cache-Control: no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');

        $this->load->helper('url');
        $this->load->helper('vic_helper');
        $this->load->helper('my_helper');
        $this->load->helper('vic_convert_helper');
        $this->load->model('m_vic');
        $this->load->model('clustermodel');
        $this->load->model('model');

        date_default_timezone_set('Asia/Jakarta');
        $this->load->helper('url');
        $this->load->helper('vic_helper');
        $this->load->helper('my_helper');
        $this->load->helper('vic_convert_helper');
        $this->load->model('m_vic');
        if ($this->session->userdata('login') != 'login') {
            redirect('auth');
        }
    }

    public function iterasi_kmeans_hasil()
    {
        $tahun = $_GET['tahun'];
        if ($tahun == 1) {
            $t = '';
        } else {
            $t = 'where predikat.tahun=' . $tahun;
        }
        $data_hasil = $this->clustermodel->selectdata("predikat INNER JOIN alternatif on predikat.alternatif_id = alternatif.alternatif_id  $t");
        $ting = $this->clustermodel->selectdata("hasil where predikat='Sangat Rawan'");
        $sed = $this->clustermodel->selectdata("hasil where predikat='Tidak Rawan'");
        $ren = $this->clustermodel->selectdata("hasil where predikat='Rawan'");

        $data = array(
            'title' => 'iterasi Kmeans hasil',
            'data_hasil' => $data_hasil,
            'tin' => $ting,
            'sed' => $sed,
            'ren' => $ren,
            'user' => $this->m_vic->get_data('admin'),
            'predik' => $this->m_vic->get_data('predikat'),
            'tes' => $this->m_vic->get_data('tes'),
        );

        $data['q'] = $this->db->query('select * from centroid_temp group by iterasi');

        $this->load->view('cluster/iterasi_kmeans_hasil', $data);
    }

    public function hasil_clustering()
    {
        $tahun = $_GET['tahun'];
        if ($tahun == 1) {
            $t = '';
        } else {
            $t = 'where predikat.tahun=' . $tahun;
        }
        $data_hasil = $this->clustermodel->selectdata("predikat INNER JOIN alternatif on predikat.alternatif_id = alternatif.alternatif_id  $t ORDER BY alternatif.alternatif_kode ASC");
        
        // Count per category
        $count_sangat_rawan = 0;
        $count_rawan = 0;
        $count_tidak_rawan = 0;
        
        foreach ($data_hasil->result() as $h) {
            if ($h->hasil == 'Sangat Rawan') {
                $count_sangat_rawan++;
            } else if ($h->hasil == 'Rawan') {
                $count_rawan++;
            } else if ($h->hasil == 'Tidak Rawan') {
                $count_tidak_rawan++;
            }
        }

        $data = array(
            'title' => 'Hasil Clustering',
            'data_hasil' => $data_hasil,
            'count_sangat_rawan' => $count_sangat_rawan,
            'count_rawan' => $count_rawan,
            'count_tidak_rawan' => $count_tidak_rawan,
            'user' => $this->m_vic->get_data('admin'),
        );

        $this->load->view('cluster/hasil_clustering', $data);
    }

    public function index()
    {

        $sesinya = $this->session->userdata('login');


        

        $this->load->model('model');
        $data = array(
            'title' => '.:: Selamat Datang cluster ::. ',
            'nama' => $sesinya['nama'],
            'petunjuk' => $this->model->getPetunjuk(),
            'wewenang' => $this->model->getWewenang(),
            'titlesistem' => $this->model->getTitle(),
        );

        $this->load->view('cluster/header', $data);
    $this->load->view('cluster/dashboard'); 
    $this->load->view('cluster/footer');
}

    public function cluster()
    {
        // Ambil tahun yang dipilih dari parameter GET, jika tidak ada ambil tahun terbaru
        $tahun_dipilih = $this->input->get('tahun');
        
        $data_tahun = $this->m_vic->selecttahun('kriteria');
        
        // Jika tidak ada tahun yang dipilih, ambil tahun terbaru
        if (empty($tahun_dipilih)) {
            $tahun_terbaru = $this->db->query('SELECT tahun FROM kriteria GROUP BY tahun ORDER BY tahun DESC LIMIT 1');
            if ($tahun_terbaru->num_rows() > 0) {
                $tahun_dipilih = $tahun_terbaru->row()->tahun;
            }
        }
        
        $data['mam'] = $this->m_vic->SelectMAMAM('kriteria');
        $data['tes'] = $this->m_vic->get_data('tes');
        $data['user'] = $this->m_vic->get_data('admin');
        
        // Cek apakah ada data ternormalisasi untuk tahun yang dipilih
        $cek_normalisasi = $this->db->query("SELECT COUNT(*) as total FROM normalisasi WHERE tahun = $tahun_dipilih");
        $ada_normalisasi = $cek_normalisasi->row()->total > 0;
        
        // Filter alternatif berdasarkan tahun yang dipilih
        if (!empty($tahun_dipilih)) {
            if ($ada_normalisasi) {
                // Jika ada data ternormalisasi, tampilkan data ternormalisasi
                $data['alternatif'] = $this->db->query("SELECT alternatif.alternatif_kode, alternatif.alternatif_nama, normalisasi.banyak_kejadian_banjir, normalisasi.korban_jiwa_banjir, normalisasi.jumlah_bangunan_di_bantaran_sungai, normalisasi.tahun FROM alternatif INNER JOIN normalisasi ON alternatif.alternatif_id = normalisasi.alternatif_id WHERE normalisasi.tahun = $tahun_dipilih ORDER BY alternatif.alternatif_kode ASC");
                $data['is_normalized'] = true;
            } else {
                // Jika belum ada data ternormalisasi, tampilkan data asli
                $data['alternatif'] = $this->db->query("SELECT alternatif.alternatif_kode, alternatif.alternatif_nama, kriteria.banyak_kejadian_banjir, kriteria.korban_jiwa_banjir, kriteria.jumlah_bangunan_di_bantaran_sungai, kriteria.tahun FROM alternatif INNER JOIN kriteria ON alternatif.alternatif_id = kriteria.alternatif_id WHERE kriteria.tahun = $tahun_dipilih ORDER BY alternatif.alternatif_kode ASC");
                $data['is_normalized'] = false;
            }
        } else {
            $data['alternatif'] = $this->m_vic->selectbaru('alternatif');
            $data['is_normalized'] = false;
        }
        
        $data['alter'] = $this->m_vic->get_data('alternatif');
        $data['krit'] = $this->m_vic->get_data('kriteria');
        $data['title'] = "Cluster";
        $data['data_tahun'] = $data_tahun;
        $data['tahun_dipilih'] = $tahun_dipilih;

        $this->load->view('cluster/cluster', $data);

    }
    public function detail()
    {

        $data['user'] = $this->m_vic->get_data('admin');
        $data['title'] = "Detail";

        $this->load->view('cluster/detail', $data);

    }
    //proses Normalisasi
    public function normali()
    {
        $d_tahun = $this->input->post('n_tahun');
        $hapus = "DELETE from normalisasi where tahun=$d_tahun";
        $this->db->query($hapus);
        $data_tahun = $this->m_vic->selecttahun('kriteria');
        $mam = $this->db->query('SELECT alternatif_id,banyak_kejadian_banjir,korban_jiwa_banjir,jumlah_bangunan_di_bantaran_sungai,tahun,MAX(banyak_kejadian_banjir),MAX(korban_jiwa_banjir),MAX(jumlah_bangunan_di_bantaran_sungai),AVG(banyak_kejadian_banjir),AVG(korban_jiwa_banjir),AVG(jumlah_bangunan_di_bantaran_sungai),MIN(banyak_kejadian_banjir),MIN(korban_jiwa_banjir),MIN(jumlah_bangunan_di_bantaran_sungai) from kriteria where tahun=' . $d_tahun);
        $data['user'] = $this->m_vic->get_data('admin');
        $data['tes'] = $this->m_vic->get_data('tes');
        $table_kriteria = "SELECT * FROM kriteria where tahun=$d_tahun";
        $krit = $this->db->query($table_kriteria);

        $data['title'] = "Cluster";
        $data['data_tahun'] = $data_tahun;

        foreach ($mam->result_array() as $mx) {
            $al_id = $mx['alternatif_id'];
            $bobot = $mx['korban_jiwa_banjir'];
            $max = $mx['MAX(korban_jiwa_banjir)'];
            $min = $mx['MIN(korban_jiwa_banjir)'];
            

            $nor1 = ($mx['banyak_kejadian_banjir'] - $mx['MIN(banyak_kejadian_banjir)']) / ($mx['MAX(banyak_kejadian_banjir)'] - $mx['MIN(banyak_kejadian_banjir)']);
            $nor2 = ($mx['korban_jiwa_banjir'] - $mx['MIN(korban_jiwa_banjir)']) / ($mx['MAX(korban_jiwa_banjir)'] - $mx['MIN(korban_jiwa_banjir)']);
            $nor3 = ($mx['jumlah_bangunan_di_bantaran_sungai'] - $mx['MIN(jumlah_bangunan_di_bantaran_sungai)']) / ($mx['MAX(jumlah_bangunan_di_bantaran_sungai)'] - $mx['MIN(jumlah_bangunan_di_bantaran_sungai)']);
        }
        $total_normalized = 0;
        foreach ($krit->result_array() as $kr_1) {
            $al_tahun = $kr_1['tahun'];
            $bobot2 = $kr_1['korban_jiwa_banjir'];

            

            $al_id = $kr_1['alternatif_id'];
            $nor1 = ($kr_1['banyak_kejadian_banjir'] - $mx['MIN(banyak_kejadian_banjir)']) / ($mx['MAX(banyak_kejadian_banjir)'] - $mx['MIN(banyak_kejadian_banjir)']);
            $nor1hasil = number_format($nor1,9, '.', '');
            $nor2 = ($kr_1['korban_jiwa_banjir'] - $mx['MIN(korban_jiwa_banjir)']) / ($mx['MAX(korban_jiwa_banjir)'] - $mx['MIN(korban_jiwa_banjir)']);
            $nor2hasil = number_format($nor2,9, '.', '');           
            $nor3 = ($kr_1['jumlah_bangunan_di_bantaran_sungai'] - $mx['MIN(jumlah_bangunan_di_bantaran_sungai)']) / ($mx['MAX(jumlah_bangunan_di_bantaran_sungai)'] - $mx['MIN(jumlah_bangunan_di_bantaran_sungai)']);
            $nor3hasil = number_format($nor3,9, '.', '');
            $q = "insert into normalisasi(alternatif_id,banyak_kejadian_banjir,korban_jiwa_banjir,jumlah_bangunan_di_bantaran_sungai,tahun) values('" . $al_id . "','" . $nor1hasil . "','" . $nor2hasil . "','" . $nor3hasil . "','" . $al_tahun . "')";
            $this->db->query($q);
            $total_normalized++;
        }
        
        // Set flashdata untuk notifikasi sukses
        $this->session->set_flashdata('suces', 'Data berhasil dinormalisasi! Total ' . $total_normalized . ' data kelurahan tahun ' . $d_tahun . ' telah ternormalisasi.');
        
        // Redirect ke halaman cluster dengan notifikasi
        redirect('cluster/cluster?notif=suces');

    }

    public function iterasi_kmeans()
{
    $dat = $this->input->post('k_tahun');
    
    // Ambil centroid manual
    $x1 = $this->input->post('x1');
    $y1 = $this->input->post('y1');
    $z1 = $this->input->post('z1');

    $x2 = $this->input->post('x2');
    $y2 = $this->input->post('y2');
    $z2 = $this->input->post('z2');

    $x3 = $this->input->post('x3');
    $y3 = $this->input->post('y3');
    $z3 = $this->input->post('z3');

        if ($dat == 1) {
            $tahun = '';
        } else {
            $tahun = "where tahun=$dat";
        }
        $data['alternatif'] = $this->m_vic->selectya("$tahun");
        $data['user'] = $this->m_vic->get_data('admin');
        $data['tes'] = $this->m_vic->get_data('tes');
        $data['mam'] = $this->m_vic->SelectMAM('normalisasi where tahun=' . $dat);
        $data['tahun'] = $dat;
        $data['title'] = 'iterasi Kmeans';

        $data['x1'] = $x1;
        $data['x2'] = $x2;
        $data['x3'] = $x3;

        $data['y1'] = $y1;
        $data['y2'] = $y2;
        $data['y3'] = $y3;

        $data['z1'] = $z1;
        $data['z2'] = $z2;
        $data['z3'] = $z3;

        $this->load->view('cluster/iterasi_kmeans', $data);

    }

    public function iterasi_kmeans_lanjut()
    {
        $t = $_GET['tahun'];
        if ($t == 1) {
            $tahun = '';
        } else {
            $tahun = 'where tahun=' . $t;
        }

        if ($t == 1) {
            $ta = '1';
        } else {
            $ta = $t;
        }

        $data['alternatif'] = $this->m_vic->selectya("$tahun");
        $data['user'] = $this->m_vic->get_data('admin');
        $data['tes'] = $this->m_vic->get_data('tes');
        $hasil_cen = $this->m_vic->get_data('hasil_centroid');
        $data['predikat'] = $this->m_vic->get_data('predikat');
        $data['title'] = 'iterasi kmeans lanjut';


        
        
        

        

        //*$data['data_puskesmas'] = $this->db->get("data_puskesmas $tahun");
        $id = "";
        $id = $this->db->query('select max(nomor) as m from hasil_centroid');
        foreach ($id->result() as $i) {
            $id = $i->m;
        }
        $this->db->where('nomor', $id);
        $data['centroid'] = $this->db->get('hasil_centroid');
        $data['id'] = $id + 1;

        $it = "";
        $it = $this->db->query('select max(iterasi) as it from centroid_temp');
        foreach ($it->result() as $i) {
            $it = $i->it;
        }
$data['no_k'] = $it;
        $it_temp = $it - 1;
        $this->db->where('iterasi', $it_temp);
        $it_sebelum = $this->db->get('centroid_temp');
        $c1_sebelum = array();
        $c2_sebelum = array();
        $c2_sebelum = array();
        $no = 0;
        foreach ($it_sebelum->result() as $it_prev) {
            $c1_sebelum[$no] = $it_prev->c1;
            $c2_sebelum[$no] = $it_prev->c2;
            $c3_sebelum[$no] = $it_prev->c3;
            $no++;
        }

        $this->db->where('iterasi', $it);
        $it_sesesudah = $this->db->get('centroid_temp');
        $c1_sesesudah = array();
        $c2_sesesudah = array();
        $c2_sesesudah = array();
        $no = 0;
        foreach ($it_sesesudah->result() as $it_next) {
            $c1_sesesudah[$no] = $it_next->c1;
            $c2_sesesudah[$no] = $it_next->c2;
            $c3_sesesudah[$no] = $it_next->c3;
            $no++;
        }

       

        if ($c1_sebelum == $c1_sesesudah && $c2_sebelum && $c2_sesesudah && $c2_sebelum == $c2_sesesudah) {
            ?>
				<script>
					alert("Proses iterasi berakhir pada tahap ke-<?php echo $it; ?>");
				</script>
			<?php

            echo "<meta http-equiv='refresh' content='0; url=" . base_url() . "cluster/iterasi_kmeans_hasil?tahun=$ta'>";
        } else {
            $delete = "delete from predikat where tahun=$ta";
            $this->db->query($delete);
            $this->load->view('cluster/iterasi_kmeans_lanjut', $data);

        }
    }
}

function logout()
{
    $this->session->sess_destroy();
    redirect('');
}

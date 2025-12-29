<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_vic');
        $this->load->model('clustermodel');
    }

    public function stats() {
        try {
            $query = $this->db->query("
                SELECT 
                    COUNT(DISTINCT a.alternatif_id) as total_kelurahan,
                    SUM(CASE WHEN p.predikat = 'Sangat Rawan' THEN 1 ELSE 0 END) as sangat_rawan_total,
                    SUM(CASE WHEN p.predikat = 'Rawan' THEN 1 ELSE 0 END) as rawan_total,
                    SUM(CASE WHEN p.predikat = 'Tidak Rawan' THEN 1 ELSE 0 END) as tidak_rawan_total
                FROM alternatif a
                LEFT JOIN predikat p ON a.alternatif_id = p.alternatif_id
                WHERE p.tahun = (SELECT MAX(tahun) FROM predikat)
            ");

            $result = $query->row_array();
            
            if (!$result) {
                $result = [
                    'total_kelurahan' => 0,
                    'sangat_rawan_total' => 0,
                    'rawan_total' => 0,
                    'tidak_rawan_total' => 0
                ];
            }

            echo json_encode([
                'success' => true,
                'data' => $result
            ]);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}

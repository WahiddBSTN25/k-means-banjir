<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

class Statistics extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_vic');
        $this->load->model('clustermodel');
    }

    public function yearly() {
        try {
            $query = $this->db->query("
                SELECT 
                    p.tahun,
                    SUM(CASE WHEN p.predikat = 'Sangat Rawan' THEN 1 ELSE 0 END) as sangat_rawan,
                    SUM(CASE WHEN p.predikat = 'Rawan' THEN 1 ELSE 0 END) as rawan,
                    SUM(CASE WHEN p.predikat = 'Tidak Rawan' THEN 1 ELSE 0 END) as tidak_rawan
                FROM predikat p
                GROUP BY p.tahun
                ORDER BY p.tahun ASC
            ");

            $result = $query->result_array();

            foreach ($result as &$row) {
                $row['tahun'] = (int)$row['tahun'];
                $row['sangat_rawan'] = (int)$row['sangat_rawan'];
                $row['rawan'] = (int)$row['rawan'];
                $row['tidak_rawan'] = (int)$row['tidak_rawan'];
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

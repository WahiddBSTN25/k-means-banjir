<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

class Kelurahan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_vic');
        $this->load->model('clustermodel');
    }

    public function index() {
        try {
            $tahun = $this->input->get('tahun');
            
            $sql = "
                SELECT 
                    a.alternatif_id,
                    a.nama_kelurahan,
                    a.koordinat_lat,
                    a.koordinat_lng,
                    p.predikat as status
                FROM alternatif a
                LEFT JOIN predikat p ON a.alternatif_id = p.alternatif_id
            ";

            if ($tahun) {
                $sql .= " WHERE p.tahun = " . $this->db->escape($tahun);
            } else {
                $sql .= " WHERE p.tahun = (SELECT MAX(tahun) FROM predikat)";
            }

            $query = $this->db->query($sql);
            $result = $query->result_array();

            foreach ($result as &$row) {
                $row['alternatif_id'] = (int)$row['alternatif_id'];
                $row['koordinat_lat'] = (float)$row['koordinat_lat'];
                $row['koordinat_lng'] = (float)$row['koordinat_lng'];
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

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

class ClusterApi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_vic');
        $this->load->model('clustermodel');
    }

    public function results() {
        try {
            $tahun = $this->input->get('tahun');
            
            $sql = "
                SELECT 
                    p.alternatif_id,
                    a.nama_kelurahan,
                    p.predikat,
                    p.tahun,
                    p.iterasi
                FROM predikat p
                INNER JOIN alternatif a ON p.alternatif_id = a.alternatif_id
            ";

            if ($tahun) {
                $sql .= " WHERE p.tahun = " . $this->db->escape($tahun);
            }

            $sql .= " ORDER BY p.tahun DESC, p.predikat";

            $query = $this->db->query($sql);
            $result = $query->result_array();

            foreach ($result as &$row) {
                $row['alternatif_id'] = (int)$row['alternatif_id'];
                $row['tahun'] = (int)$row['tahun'];
                $row['iterasi'] = isset($row['iterasi']) ? (int)$row['iterasi'] : null;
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

    public function centroids() {
        try {
            $tahun = $this->input->get('tahun');
            
            $sql = "SELECT * FROM hasil_centroid";
            
            if ($tahun) {
                $sql .= " WHERE tahun = " . $this->db->escape($tahun);
            }

            $sql .= " ORDER BY nomor DESC LIMIT 3";

            $query = $this->db->query($sql);
            $result = $query->result_array();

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

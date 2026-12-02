<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Simulasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Datatable_Model');
        $this->simulasi_model = new GeneralModel("tb_simulasi");
    }
    var $column_order = [null, 'nama_pelaku_usaha', 'nama_prov', 'nama_kota', 'created_at'];
    var $column_search = ['nama_pelaku_usaha', 'nama_prov', 'nama_kota', 'created_at'];
    var $order = ['id_simulasi' => 'ASC'];
    public function index()
    {
        $data = [
            'title' => 'Simulasi PIRT',
            'breadcrumb' => breadcrumb('Simulasi PIRT', 'backend/simulasi')
        ];
        $this->template->load('template/backend', 'backend/simulasi', $data);
    }
    function getDataSimulasi()
    {
        if ($this->input->is_ajax_request()) {
            $query = [
                'table' => 'tb_simulasi',
                'select' => [
                    'tb_simulasi.*',
                    'tb_provinsi.nama_prov',
                    'tb_kota.nama_kota',
                ],
                'where' => ['deleted_at' => null],
                'join' => [
                    ['tb_provinsi', 'tb_provinsi.id_prov = tb_simulasi.id_prov', 'inner'],
					['tb_kota', 'tb_kota.id_kota = tb_simulasi.id_kota', 'inner']
                ]
            ];
            // var_dump($this->input->post('tipe'));
            $list_simulasi = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];
            foreach ($list_simulasi as $simulasi) {
                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $simulasi->nama_pelaku_usaha;
                $row[] = $simulasi->nama_prov;
                $row[] = $simulasi->nama_kota;
                $row[] = date('d-m-Y H-i-s', strtotime($simulasi->created_at));
                $row[] = '
			  	<div class="">
				  	<a href="#" type="button" id="btn-edit-' . $simulasi->id_simulasi . '" onclick="ButtonEdit(' . $simulasi->id_simulasi . ')" class="btn btn-info shadow btn-xs sharp mr-1"><i class="fa fa-eye"></i></a>
                </div>	
                ';
                $data[] = $row;
            }
            $output = [
                'draw' => @$_POST['draw'],
                'recordsTotal' => $this->Datatable_Model->countAll($query),
                'recordsFiltered' => $this->Datatable_Model->countFilters($query, $this->column_order, $this->column_search, $this->order),
                'data' => $data,
            ];
            echo json_encode($output);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    function getAllSimulasi()
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->simulasi_model->getAllData()->result_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    function getDataById($id_simulasi)
    {
        if ($this->input->is_ajax_request()) {
            $query = $this->simulasi_model->source();
            $query = $query->select([
                'tb_simulasi.*',
                'tb_provinsi.nama_prov',
                'tb_kota.nama_kota',
            ]);
            $query = $query->join('tb_provinsi', 'tb_provinsi.id_prov = tb_simulasi.id_prov', 'inner');
            $query = $query->join('tb_kota', 'tb_kota.id_kota = tb_simulasi.id_kota', 'inner');
            $query = $query->where(["tb_simulasi.id_simulasi" => $id_simulasi]);
            $query = $query->get();

            $response = [
                'sukses' => true,
                'data' => $query->row_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}

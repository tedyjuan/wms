<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_zona extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->model('Mglobal');
		$this->load->model('M_master');
		$this->username = $this->session->userdata('username');

	}

	public function index()
	{
		$data['judul']     = "Master Data Zona Gudang";
		$data['load_grid']  = 'master/C_zona';
		$data['url_hapus'] = base_url('master/C_zona/hapus');
		$data['grid']      = $this->M_master->grid_zona()->result();
		$this->load->view('v_zona/v_zona_index', $data);
	}
	function add()
	{
		$data['title']      = 'Form Tambah Zona';
		$data['load_grid']  = 'master/C_zona';
		$data['load_add']   = 'master/C_zona/add';
		$data['url_index']  = base_url('master/C_zona');
		$data['url_insert'] = base_url('master/C_zona/insert');
		$data['cabang']     = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId', ['szStatus' => 'ACTIVE'])->result();
		$this->load->view('v_zona/v_zona_add', $data);
	}

	function insert()
	{
		if ($this->input->post('token') != $this->session->csrf_token || !$this->input->post('token') ||  !$this->session->csrf_token) {
			$this->session->unset_userdata('csrf_token');
			$jsonmsg = array(
				"hasil" => 'false',
				"pesan" => "Token Tidak Sesuai",
			);
			echo json_encode($jsonmsg);
		} else {
			$this->form_validation->set_rules('name', ' nama zona', 'required|is_unique[wms_inv_zone.szName]');
			$this->form_validation->set_rules('code', ' kode Zona', 'required|is_unique[wms_inv_zone.szCombinationId]');
			// Custom pesan error
			$this->form_validation->set_message('required', ' {field} wajib diisi.');
			$this->form_validation->set_message('is_unique', ' {field} sudah digunakan');
			if ($this->form_validation->run() == FALSE) {
				$jsonmsg = [
					'hasil'     => 'false',
					'param'     => 'validasi',
					'err_name' => form_error('name'),
					'err_code' => form_error('code'),
				];
				echo json_encode($jsonmsg);
			} else {
				$name      = sanitize_input($this->input->post('name'));
				$code      = trim($this->input->post('code'));
				$cabang    = trim($this->input->post('cabang'));
				$gudang    = trim($this->input->post('gudang'));
				$zona      = trim($this->input->post('zona'));
				$luas      = trim($this->input->post('luas'));
				$kapasitas = trim($this->input->post('kapasitas'));
				$desc      = sanitize_input($this->input->post('desc'));
				$concate = $gudang . '-' . $code;
				$cek_id = $this->Mglobal->get_order_where("wms_inv_zone", 'szId', ['szId' => $code])->row();
				if ($cek_id == null) {
					$data = [
						'iId'             => $this->uuid->v4(),
						'szId'            => $code,
						'szCombinationId' => $concate,
						'szName'          => $name,
						'szWarehouseId'   => $zona,
						'szBranchId'      => $cabang,
						'szWarehouseId'   => $gudang,
						'szAreaSqM'       => $luas,
						'szCapacityKg'    => $kapasitas,
						'dtmCreated'      => date('Y-m-d H:i:s'),
						'szUserCreatedId' => $this->username,
						'szDescription'   => $desc,
					];
					$cekdb  = $this->Mglobal->insert($data, 'wms_inv_zone');
					$data_update = [
						'szUserUpdatedId' => $this->username,
						'dtmLastUpdated'  => date('Y-m-d H:i:s'),
						'szStatus'        => 'ACTIVE',
					];
					$update_gudang = $this->Mglobal->update($data_update, "wms_inv_warehouse", ['szId' => $gudang]);
					if ($cekdb == 'true' && $update_gudang == 'true') {
						$this->session->unset_userdata('csrf_token');
						$update_branch = [
							'szStatus'        => "ACTIVE",
							'dtmLastUpdated'  => date('Y-m-d H:i:s'),
							'szUserUpdatedId' => $this->username,
						];
						$this->Mglobal->update($update_branch, "wms_inv_warehouse", ['szId' => $zona]);
						$jsonmsg = [
							'hasil' => 'true',
							'param' => null,
							'pesan' => 'Data Berhasil tersimpan',
						];
						echo json_encode($jsonmsg);
					} else {
						$jsonmsg = [
							'hasil' => 'false',
							'param' => null,
							'pesan' => 'Data Gagal Disimpan',
						];
						echo json_encode($jsonmsg);
					}
				} else {
					$jsonmsg = [
						'hasil'     => 'false',
						'param'     => 'validasi',
						'pesan'     => 'Perikasa validasi unik',
						'err_name' => '',
						'err_code' => 'Code sudah digunakan, pastikan kode unik.',
					];
					echo json_encode($jsonmsg);
				}
			}
		}
	}
	function edit($uuid)
	{
		$cekdb  =  $this->M_master->grid_zona($uuid)->row();
		//  var_dump($cekdb); die; 
		if ($cekdb != null) {
			$branchId           = $cekdb->szBranchId;
			$status             = $cekdb->szStatus;
			$data['grid']       = $cekdb;
			$data['load_grid']  = 'master/C_zona';
			$data['load_edit']  = 'master/C_zona/edit/' . $uuid;
			$data['url_index']  = base_url('master/C_zona');
			$data['url_update'] = base_url('master/C_zona/update');
			$data['cabang']     = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId')->result();
			$data['warehouse']  = $this->Mglobal->getWhere("wms_inv_warehouse", ['szBranchId' => $branchId ])->result();
			if ($status == 'INACTIVE') {
				$data['title']      = 'Form Edit Zona Gudang';
				$this->load->view('v_zona/v_zona_edit', $data);
			} else {
				$data['title']      = 'Detail Zona Gudang';
				$this->load->view('v_zona/v_zona_detail', $data);
			}
		} else {
			errorform("404", "ID Tidak ditemukan Didatabase");
		}
	}
	

	function update()
	{
		// Cek CSRF Token
		if ($this->input->post('token') !== $this->session->csrf_token || !$this->input->post('token') || !$this->session->csrf_token) {
			$this->session->unset_userdata('csrf_token');
			echo json_encode(["hasil" => 'false', "pesan" => "Token Tidak Sesuai"]);
			return;
		}
		// Ambil data dari POST
		$uuid      = trim($this->input->post('uuid'));
		$gudang    = trim($this->input->post('gudang'));
		$name      = sanitize_input($this->input->post('name'));
		$code      = trim($this->input->post('code'));
		$cabang    = trim($this->input->post('cabang'));
		$zona      = trim($this->input->post('zona'));
		$luas      = trim($this->input->post('luas'));
		$kapasitas = trim($this->input->post('kapasitas'));
		$desc      = sanitize_input($this->input->post('desc'));
		$dataZona  = $this->Mglobal->getWhere("wms_inv_zone", ['iId' => $uuid])->row();
		if ($dataZona == null) {
			$jsonmsg = [
				'hasil' => 'false',
				'pesan' => 'ID Tidak ditemukan Didatabase',
			];
			echo json_encode($jsonmsg);
			return;
		} else {
			// Data lama dari database
			$code_lama   = $dataZona->szId;           // whs
			$name_lama   = $dataZona->szName;         //nama counter
			$gudang_lama = $dataZona->szWarehouseId;  //id gudang lama
			$concate     = $gudang . '-' . $code;
			// Cek apakah ada perubahan data
			$cek_kode      = ($code !== $code_lama) ? $this->Mglobal->getWhere("wms_inv_zone", ['szId' => $code])->row() : null;
			$cek_nama      = ($name !== $name_lama) ? $this->Mglobal->getWhere("wms_inv_zone", ['szName' => $name])->row() : null;

			// Cek apakah kode sudah digunakan
			if ($cek_kode != null) {
				$jsonmsg = [
					'hasil'    => 'false',
					'param'    => 'validasi',
					'err_code' => "Kode '$code' sudah digunakan.",
				];
				echo json_encode($jsonmsg);
				return;
			}

			// Cek apakah nama sudah digunakan
			if ($cek_nama != null) {
				$jsonmsg = [
					'hasil'    => 'false',
					'param'    => 'validasi',
					'err_name' => "Nama '$name' sudah digunakan.",
				];
				echo json_encode($jsonmsg);
				return;
			}
			
			$data = [
				'szId'            => $code,
				'szName'          => $name,
				'szCombinationId' => $concate,
				'szWarehouseId'   => $zona,
				'szBranchId'      => $cabang,
				'szWarehouseId'   => $gudang,
				'dtmLastUpdated'  => date('Y-m-d H:i:s'),
				'szUserUpdatedId' => $this->username,
				'szAreaSqM'       => $luas,
				'szCapacityKg'    => $kapasitas,
				'szDescription'   => $desc,
			];
			$update = $this->Mglobal->update($data, "wms_inv_zone", ['iId' => $uuid]);
			$data_update = [
				'szUserUpdatedId' => $this->username,
				'dtmLastUpdated'  => date('Y-m-d H:i:s'),
				'szStatus'        => 'ACTIVE',
			];
			$update_gudang = $this->Mglobal->update($data_update, "wms_inv_warehouse", ['szId' => $gudang]);
			if ($update == 'true' && $update_gudang == 'true') {
				$countGudang = $this->Mglobal->getWhere("wms_inv_zone", ['szWarehouseId' => $gudang_lama])->num_rows();
				if($countGudang == 0){
					$update_gudan_lama = [
						'szUserUpdatedId' => $this->username,
						'dtmLastUpdated'  => date('Y-m-d H:i:s'),
						'szStatus'        => 'INACTIVE',
					];
					$update = $this->Mglobal->update($update_gudan_lama, "wms_inv_warehouse", ['szId' => $gudang_lama]);
				}
				$this->session->unset_userdata('csrf_token');
				$jsonmsg = [
					'hasil' => 'true',
					'pesan' => 'Data Berhasil Diupdate',
				];
				echo json_encode($jsonmsg);
			} else {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data Gagal Diupdate',
				];
				echo json_encode($jsonmsg);
			}
		}
	}
	function hapus()
	{
		if ($this->input->post('token') != $this->session->csrf_token || !$this->input->post('token') ||  !$this->session->csrf_token) {
			$this->session->unset_userdata('csrf_token');
			$jsonmsg = array(
				"hasil" => 'false',
				"pesan" => "Token Tidak Sesuai",
			);
			echo json_encode($jsonmsg);
		} else {

			$where = ['iId' => $this->input->post('uuid')];
			$cekdata  = $this->Mglobal->getWhere("wms_inv_zone", $where)->row();
			if ($cekdata == null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data uuid Tidak di temukan',
				];
				echo json_encode($jsonmsg);
			} else {
				$cekdb  = $this->Mglobal->delete("wms_inv_zone", $where);
				if ($cekdb == 'TRUE') {
					$this->session->unset_userdata('csrf_token');
					$kode_gudang = $cekdata->szWarehouseId;
					$count_datalama = $this->Mglobal->getWhere("wms_inv_zone", ['szWarehouseId' => $kode_gudang])->num_rows();
					if ($count_datalama == 0) {
						$datalama_update = [
							'szUserUpdatedId' => $this->username,
							'dtmLastUpdated'  => date('Y-m-d H:i:s'),
							'szStatus'        => 'INACTIVE',
						];
						$this->Mglobal->update($datalama_update, "wms_inv_warehouse", ['szId' => $kode_gudang]);
					}
					$jsonmsg = [
						'hasil' => 'true',
						'pesan' => 'Data Berhasil Dihapus',
					];
					echo json_encode($jsonmsg);
				} else {
					$jsonmsg = [
						'hasil' => 'false',
						'pesan' => 'Data Gagal Dihapus',
					];
					echo json_encode($jsonmsg);
				}
			}
		}
	}
	public function getzonaByCabang()
	{
		$cabangId = $this->input->post('cabang'); // Ambil data dari AJAX
		$cekdata = $this->Mglobal->getWhere("wms_inv_warehouse", ['szBranchId' => $cabangId])->result();
		if(!empty($cekdata)){
			$jsonmsg = [
			'hasil'    => 'true',
			'pesan'    => 'success',
			'postdata' => $cekdata
			];
			echo json_encode($jsonmsg);
		}else{
			$jsonmsg = [
				'hasil' => 'false',
				'pesan' => 'data empty',
			];
			echo json_encode($jsonmsg);
		}
	}
}

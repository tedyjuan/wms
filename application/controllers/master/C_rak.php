<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_rak extends CI_Controller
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
		$data['judul']     = "Master Data Rak";
		$data['load_grid'] = 'master/C_rak';
		$data['url_hapus'] = base_url('master/C_rak/hapus');
		$data['grid']      = $this->M_master->grid_Rak()->result();
		$this->load->view('v_rak/v_rak_index', $data);
	}
	function add()
	{
		$data['title']      = 'Form Tambah Rak';
		$data['load_grid']  = 'master/C_rak';
		$data['load_add']   = 'master/C_rak/add';
		$data['url_index']  = base_url('master/C_rak');
		$data['url_insert'] = base_url('master/C_rak/insert');
		$data['cabang']     = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId', ['szStatus' => 'ACTIVE'])->result();
		$this->load->view('v_rak/v_rak_add', $data);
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
			$this->form_validation->set_rules('name', 'Nama Rak', 'required|is_unique[wms_sm_rack.szName]');
			$this->form_validation->set_rules('code', 'Kode', 'required');
			// Custom pesan error
			$this->form_validation->set_message('required', '{field} wajib diisi.');
			$this->form_validation->set_message('is_unique', '{field} sudah digunakan,harap gunakan yang lain.');
			if ($this->form_validation->run() == FALSE) {
				$jsonmsg = [
					'hasil'     => 'false',
					'param'     => 'validasi',
					'err_name' => form_error('name'),
				];
				echo json_encode($jsonmsg);
			} else {
				// Ambil data dari POST
				$cabang        = trim($this->input->post('cabang'));
				$gudang        = trim($this->input->post('gudang'));
				$code          = trim($this->input->post('code'));
				$name          = sanitize_input($this->input->post('name'));
				$luas          = trim($this->input->post('luas'));
				$tinggi        = trim($this->input->post('tinggi'));
				$lebar         = trim($this->input->post('lebar'));
				$zona          = trim($this->input->post('zona'));
				$kap_vol       = trim($this->input->post('kap_vol'));
				$kap_kg        = trim($this->input->post('kap_kg'));
				$kap_laci      = trim($this->input->post('kap_laci'));
				$kedalaman_rak = trim($this->input->post('kedalaman_rak'));
				$desc          = sanitize_input($this->input->post('desc'));
				$szCombinationId          = $gudang .'-'. $zona .'-'. $code;
				$cek_id = $this->Mglobal->get_order_where("wms_sm_rack", 'szId', ['szCombinationId' => $szCombinationId])->row();
				if ($cek_id == null) {
					$data = [
						'iId'             => $this->uuid->v4(),
						'szId'            => $code,
						'szCombinationId' => $szCombinationId,
						'szName'          => $name,
						'szWarehouseId'   => $gudang,
						'szZoneId'        => $zona,
						'szBranchId'      => $cabang,
						'szCapacityVol'   => $kap_vol,
						'szCapacityKg'    => $kap_kg,
						'szCapacityRow'   => $kap_laci,
						'szAreaSqM'       => $luas,
						'szHeight'        => $tinggi,
						'szWidth'         => $lebar,
						'szDepth'         => $kedalaman_rak,
						'szDescription'   => $desc,
						'szStatusFill'    => 'EMPTY',
						'szStatus'        => 'INACTIVE',
						'szUserCreatedId' => $this->username,
						'dtmCreated'      => date('Y-m-d H:i:s'),
					];
					$cekdb  = $this->Mglobal->insert($data, 'wms_sm_rack');
					$data_update = [
						'szUserUpdatedId' => $this->username,
						'dtmLastUpdated'  => date('Y-m-d H:i:s'),
						'szStatus'        => 'ACTIVE',
					];
					$update_gudang = $this->Mglobal->update($data_update, "wms_inv_zone", ['szId' => $zona]);
					if ($cekdb == 'true' && $update_gudang == 'true') {
						$this->session->unset_userdata('csrf_token');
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
						'err_code' => 'Code sudah digunakan,harap gunakan yang lain.',
					];
					echo json_encode($jsonmsg);
				}
			}
		}
	}
	function edit($uuid)
	{
		$cekdb  =  $this->M_master->grid_Rak($uuid)->row();
		if ($cekdb != null) {
			$branchId           = $cekdb->szBranchId;
			$status             = $cekdb->szStatus;
			$data['grid']       = $cekdb;
			$data['load_grid']  = 'master/C_rak';
			$data['load_edit']  = 'master/C_rak/edit/' . $uuid;
			$data['url_index']  = base_url('master/C_rak');
			$data['url_update'] = base_url('master/C_rak/update');
			$data['cabang']     = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId')->result();
			$data['warehouse']  = $this->Mglobal->getWhere("wms_inv_warehouse", ['szBranchId' => $branchId ])->result();
			if ($status == 'INACTIVE') {
				$data['title']      = 'Form Edit Rak';
				$this->load->view('v_rak/v_rak_edit', $data);
			} else {
				$data['title']      = 'Detail Rak';
				$this->load->view('v_rak/v_rak_detail', $data);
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
	
		$uuid            = trim($this->input->post('uuid'));
		$cabang          = trim($this->input->post('cabang'));
		$gudang          = trim($this->input->post('gudang'));
		$code            = trim($this->input->post('code'));
		$name            = sanitize_input($this->input->post('name'));
		$luas            = trim($this->input->post('luas'));
		$tinggi          = trim($this->input->post('tinggi'));
		$lebar           = trim($this->input->post('lebar'));
		$zona            = trim($this->input->post('zona'));
		$kap_vol         = trim($this->input->post('kap_vol'));
		$kap_kg          = trim($this->input->post('kap_kg'));
		$kap_laci        = trim($this->input->post('kap_laci'));
		$kedalaman_rak   = trim($this->input->post('kedalaman_rak'));
		$desc            = sanitize_input($this->input->post('desc'));
		$szCombinationId = $gudang . '-' . $zona . '-' . $code;
		$dataRak  = $this->Mglobal->getWhere("wms_sm_rack", ['iId' => $uuid])->row();
		if ($dataRak == null) {
			$jsonmsg = [
				'hasil' => 'false',
				'pesan' => 'ID Tidak ditemukan Didatabase',
			];
			echo json_encode($jsonmsg);
			return;
		} else {
			// Data lama dari database
			$code_lama   = $dataRak->szId;                                                                                            // whs
			$name_lama   = $dataRak->szName;                                                                                                         // whs320 320 dari cabang
			$cek_kode    = ($code !== $code_lama) ? $this->Mglobal->getWhere("wms_sm_rack", ['szId' => $code])->row() : null;
			$cek_nama    = ($name !== $name_lama) ? $this->Mglobal->getWhere("wms_sm_rack", ['szName' => $name])->row() : null;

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
				'szCombinationId' => $szCombinationId,
				'szName'          => $name,
				'szWarehouseId'   => $gudang,
				'szZoneId'        => $zona,
				'szBranchId'      => $cabang,
				'szCapacityVol'   => $kap_vol,
				'szCapacityKg'    => $kap_kg,
				'szCapacityRow'   => $kap_laci,
				'szAreaSqM'       => $luas,
				'szHeight'        => $tinggi,
				'szWidth'         => $lebar,
				'szDepth'         => $kedalaman_rak,
				'szDescription'   => $desc,
				'szUserUpdatedId' => $this->username,
				'dtmLastUpdated'  => date('Y-m-d H:i:s'),
			];
			$update = $this->Mglobal->update($data, "wms_sm_rack", ['iId' => $uuid]);
			$data_update = [
				'szUserUpdatedId' => $this->username,
				'dtmLastUpdated'  => date('Y-m-d H:i:s'),
				'szStatus'        => 'ACTIVE',
			];
			$update_zona = $this->Mglobal->update($data_update, "wms_inv_zone", ['szId' => $gudang]);
			if ($update == 'true' && $update_zona == 'true') {
				$countData = $this->Mglobal->getWhere("wms_inv_zone", ['szId' => $code_lama])->num_rows();
				if($countData == 0){
					$update_data_lama = [
						'szUserUpdatedId' => $this->username,
						'dtmLastUpdated'  => date('Y-m-d H:i:s'),
						'szStatus'        => 'INACTIVE',
					];
					$update = $this->Mglobal->update($update_data_lama, "wms_inv_zone", ['szId' => $code_lama]);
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
			$cekdata  = $this->Mglobal->getWhere("wms_sm_rack", $where)->row();
			if ($cekdata == null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data uuid Tidak di temukan',
				];
				echo json_encode($jsonmsg);
			} else {
				$cekdb  = $this->Mglobal->delete("wms_sm_rack", $where);
				if ($cekdb == 'TRUE') {
					$zona_id = $cekdata->szZoneId;
					$count_zona  = $this->Mglobal->getWhere("wms_sm_rack", ['szZoneId' => $zona_id])->num_rows();
					if($count_zona == 0){
						$datalama_update = [
							'szUserUpdatedId' => $this->username,
							'dtmLastUpdated'  => date('Y-m-d H:i:s'),
							'szStatus'        => 'INACTIVE',
						];
						$this->Mglobal->update($datalama_update, "wms_inv_zone", ['szId' => $zona_id]);
					}
					$this->session->unset_userdata('csrf_token');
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
	public function getRakByCabang()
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
	public function getZonaByGudang()
	{
		$gudang = $this->input->post('gudang'); // Ambil data dari AJAX
		$cekdata = $this->Mglobal->getWhere("wms_inv_zone", ['szWarehouseId' => $gudang])->result();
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

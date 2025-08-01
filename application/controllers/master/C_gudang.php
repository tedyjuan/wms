<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_gudang extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->model('Mglobal');
		$this->username = $this->session->userdata('username');

	}

	public function index()
	{
		$data['judul']     = "Master Data Gudang";
		$data['load_grid']  = 'master/C_gudang';
		$data['url_hapus'] = base_url('master/C_gudang/hapus');
		$data['grid']      = $this->Mglobal->get_order_where('wms_inv_warehouse', 'iInternalId')->result();
		$this->load->view('v_gudang/v_gudang_index', $data);
	}
	function add()
	{
		$data['title']      = 'Form Tambah Gudang';
		$data['load_grid']  = 'master/C_gudang';
		$data['load_add']   = 'master/C_gudang/add';
		$data['url_index']  = base_url('master/C_gudang');
		$data['url_insert'] = base_url('master/C_gudang/insert');
		$data['cabang']     = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId')->result();
		$this->load->view('v_gudang/v_gudang_add', $data);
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
			$this->form_validation->set_rules('name', 'Nama Gudang', 'required|is_unique[wms_inv_warehouse.szName]');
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
				$name      = sanitize_input($this->input->post('name'));
				$code      = trim($this->input->post('code'));
				$cabang    = trim($this->input->post('cabang'));
				$luas      = trim($this->input->post('luas'));
				$kapasitas = trim($this->input->post('kapasitas'));
				$desc      = sanitize_input($this->input->post('desc'));
				// **Cek Manual Keunikan di Database**
				$szId = $cabang . '-' . $code;
				$cek_id = $this->Mglobal->get_order_where("wms_inv_warehouse", 'szId', ['szId' => $szId])->row();
				if ($cek_id == null) {
					$data = [
						'iId'             => $this->uuid->v4(),
						'szId'            => $szId,
						'szName'          => $name,
						'szBranchId'      => $cabang,
						'dtmCreated'      => date('Y-m-d H:i:s'),
						'szUserCreatedId' => $this->username,
						'szDescription'   => $desc,
						'szAreaSqM'       => $luas,
						'szCapacityKg'    => $kapasitas,
					];
					$cekdb  = $this->Mglobal->insert($data, 'wms_inv_warehouse');
					if ($cekdb == 'TRUE') {
						$this->session->unset_userdata('csrf_token');
						$update_branch = [
							'szStatus'        => "ACTIVE",
							'dtmLastUpdated'  => date('Y-m-d H:i:s'),
							'szUserUpdatedId' => $this->username,
						];
						$this->Mglobal->update($update_branch, "wms_sm_branch", ['szId' => $cabang]);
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
		$param = ['iId' => $uuid];
		$cekdb  = $this->Mglobal->getWhere("wms_inv_warehouse", $param)->row();
		if ($cekdb != null) {
			$data['grid']       = $cekdb;
			$data['load_grid']  = 'master/C_gudang';
			$data['load_edit']  = 'master/C_gudang/edit/' . $uuid;
			$data['url_index']  = base_url('master/C_gudang');
			$data['url_update'] = base_url('master/C_gudang/update');
			$data['cabang']      = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId')->result();
			$data['title'] = 'Form Edit Gudang';
			$this->load->view('v_gudang/v_gudang_edit', $data);

		} else {
			errorform("404", "ID Tidak ditemukan Didatabase");
		}
	}
	function detail($uuid)
	{
		$param = ['iId' => $uuid];
		$cekdb  = $this->Mglobal->getWhere("wms_inv_warehouse", $param)->row();
		if ($cekdb != null) {
			$data['grid']       = $cekdb;
			$data['load_grid']  = 'master/C_gudang';
			$data['load_edit']  = 'master/C_gudang/edit/' . $uuid;
			$data['url_index']  = base_url('master/C_gudang');
			$data['cabang']      = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId')->result();
			$data['title'] = 'Form Detail Gudang';
			$this->load->view('v_gudang/v_gudang_detail', $data);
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
		$name      = sanitize_input($this->input->post('name'));
		$code      = trim($this->input->post('code'));
		$cabang    = trim($this->input->post('cabang'));
		$desc      = sanitize_input($this->input->post('desc'));
		$luas      = trim($this->input->post('luas'));
		$kapasitas = trim($this->input->post('kapasitas'));
		// Ambil data lama dari database berdasarkan UUID
		$dataGudang = $this->Mglobal->getWhere("wms_inv_warehouse", ['iId' => $uuid])->row();
		if ($dataGudang == null) {
			$jsonmsg = [
				'hasil' => 'false',
				'pesan' => 'ID Tidak ditemukan Didatabase',
			];
			echo json_encode($jsonmsg);
			return;
		} else {
			// Data lama dari database
			$status    = $dataGudang->szStatus;  // aktif / inactive
			$code_lama = $dataGudang->szId;      // whs
			$name_lama = $dataGudang->szName;    //nama counter
			$kode_gudang = $dataGudang->szBranchId;    //nama counter
			$concate   = $cabang . '-' . $code;
			// Cek apakah ada perubahan data
			$cek_kode = ($concate !== $code_lama) ? $this->Mglobal->getWhere("wms_inv_warehouse", ['szId' => $concate])->row() : null;
			$cek_nama = ($name !== $name_lama) ? $this->Mglobal->getWhere("wms_inv_warehouse", ['szName' => $name])->row() : null;

			// Cek apakah kode sudah digunakan
			if ($cek_kode != null) {
				$jsonmsg = [
					'hasil' => 'false',
					'param' => 'validasi',
					'err_code' => "Kode $concate sudah digunakan.",
				];
				echo json_encode($jsonmsg);
				return;
			}

			// Cek apakah nama sudah digunakan
			if ($cek_nama != null) {
				$jsonmsg = [
					'hasil' => 'false',
					'param' => 'validasi',
					'err_name' => "Nama $name sudah digunakan.",
				];
				echo json_encode($jsonmsg);
				return;
			}
			if($status == 'ACTIVE'){
				$data = [
					'szName'          => $name,
					'dtmLastUpdated'  => date('Y-m-d H:i:s'),
					'szUserUpdatedId' => $this->username,
					'szDescription'   => $desc,
					'szAreaSqM'       => $luas,
					'szCapacityKg'    => $kapasitas,
				];
			}else{
				$data = [
					'szId'            => $concate,
					'szName'          => $name,
					'szBranchId'      => $cabang,
					'dtmLastUpdated'  => date('Y-m-d H:i:s'),
					'szUserUpdatedId' => $this->username,
					'szDescription'   => $desc,
					'szAreaSqM'       => $luas,
					'szCapacityKg'    => $kapasitas,
				];
			}
			$update = $this->Mglobal->update($data, "wms_inv_warehouse", ['iId' => $uuid]);
			if($kode_gudang != $cabang){
				// update cabang aktif 
				$data_update = [
					'szUserUpdatedId' => $this->username,
					'dtmLastUpdated'  => date('Y-m-d H:i:s'),
					'szStatus'        => 'ACTIVE',
				];
				 $this->Mglobal->update($data_update, "wms_sm_branch", ['szId' => $cabang]);
			}
			if ($update == 'true') {
				$this->session->unset_userdata('csrf_token');
				$count_datalama = $this->Mglobal->getWhere("wms_inv_warehouse", ['szBranchId' => $kode_gudang])->num_rows();
				if($count_datalama == 0){
					$datalama_update = [
						'szUserUpdatedId' => $this->username,
						'dtmLastUpdated'  => date('Y-m-d H:i:s'),
						'szStatus'        => 'INACTIVE',
					];
					$this->Mglobal->update($datalama_update, "wms_sm_branch", ['szId' => $kode_gudang]);
				}
				$jsonmsg = [
					'hasil'          => 'true',
					'pesan'          => 'Data Berhasil Diupdate',
					'count_datalama' => $count_datalama,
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
			$cekdata  = $this->Mglobal->getWhere("wms_inv_warehouse", $where)->row();
			if ($cekdata == null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data uuid Tidak di temukan',
				];
				echo json_encode($jsonmsg);
			} else {
				$cek_status = $cekdata->szStatus;
				$kode_cabang = $cekdata->szBranchId;
				if($cek_status == 'ACTIVE'){
					$jsonmsg = [
						'hasil' => 'false',
						'pesan' => 'Data Gagal Dihapus, Gudang Masih dalam status Active',
					];
					echo json_encode($jsonmsg);
				}else{
					$deleteData  = $this->Mglobal->delete("wms_inv_warehouse", $where);
					if ($deleteData == 'TRUE') {
						$this->session->unset_userdata('csrf_token');
						$count_datalama = $this->Mglobal->getWhere("wms_inv_warehouse", ['szBranchId' => $kode_cabang])->num_rows();
						if ($count_datalama == 0) {
							$datalama_update = [
								'szUserUpdatedId' => $this->username,
								'dtmLastUpdated'  => date('Y-m-d H:i:s'),
								'szStatus'        => 'INACTIVE',
							];
							$this->Mglobal->update($datalama_update, "wms_sm_branch", ['szId' => $kode_cabang]);
						}
						$jsonmsg = [
							'hasil' => 'true',
							'pesan' => 'Data Berhasil Dihapus',
							'count_datalama' => $count_datalama,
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
	}
}

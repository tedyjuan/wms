<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_counter extends CI_Controller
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
		$data['judul']     = "Master Data Counter";
		$data['load_grid']  = 'master/C_counter';
		$data['url_hapus'] = base_url('master/C_counter/hapus');
		$data['grid']      = $this->M_master->grid_counter()->result();
		$this->load->view('v_counter/v_counter_index', $data);
	}
	function add()
	{
		$data['title']      = 'Form Tambah Counter';
		$data['load_grid']  = 'master/C_counter';
		$data['load_add']   = 'master/C_counter/add';
		$data['url_index']  = base_url('master/C_counter');
		$data['url_insert'] = base_url('master/C_counter/insert');
		$data['lastcounter']       = 0;
		$data['cabang']      = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId')->result();
		$this->load->view('v_counter/v_counter_add', $data);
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
			$this->form_validation->set_rules('name', 'Nama Cabang', 'required|is_unique[wms_sm_counter.szName]');
			$this->form_validation->set_rules('code', 'Kode', 'required');
			// Custom pesan error
			$this->form_validation->set_message('required', '{field} wajib diisi.');
			$this->form_validation->set_message('is_unique', '{field} sudah digunakan,harap gunakan yang lain.');
			if ($this->form_validation->run() == FALSE) {
				$jsonmsg = [
					'hasil'     => 'false',
					'param'     => 'validasi',
					'pesan'     => 'Perikasa validasi unik',
					'error_name' => form_error('name'),
				];
				echo json_encode($jsonmsg);
			} else {
				$code           = trim($this->input->post('code'));
				$cabang         = trim($this->input->post('cabang'));
				$name           = sanitize_input($this->input->post('name'));
				$desc           = sanitize_input($this->input->post('desc'));
				
				// **Cek Manual Keunikan di Database**
				$szId = $code . $cabang;
				$cek_id = $this->Mglobal->get_order_where("wms_sm_counter", 'szId', ['szId' => $szId])->row();
				if($cek_id == null){
					$data = [
						'iId'             => $this->uuid->v4(),
						'szId'            => $code . $cabang,
						'szName'          => $name,
						'szBranchId'      => $cabang,
						'intLastCounter'  => 0,
						'dtmCreated'      => date('Y-m-d H:i:s'),
						'szUserCreatedId' => $this->username,
						'szDescription'   => $desc,
					];
					$cekdb  = $this->Mglobal->insert($data, 'wms_sm_counter');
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
				}else{
					$jsonmsg = [
						'hasil'     => 'false',
						'param'     => 'validasi',
						'pesan'     => 'Perikasa validasi unik',
						'error_name' => '',
						'error_code' => 'Code sudah digunakan,harap gunakan yang lain.',
					];
					echo json_encode($jsonmsg);
				}
				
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
			$cekdata  = $this->Mglobal->getWhere("wms_sm_counter", $where)->row();
			if ($cekdata == null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data uuid Tidak di temukan',
				];
				echo json_encode($jsonmsg);
			} else {
				$cekdb  = $this->Mglobal->delete("wms_sm_counter", $where);
				if ($cekdb == 'TRUE') {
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
	function edit($uuid)
	{
		$param = ['iId' => $uuid];
		$cekdb  = $this->Mglobal->getWhere("wms_sm_counter", $param)->row();
		if ($cekdb != null) {
			$status             = $cekdb->szStatus;
			$data['grid']       = $cekdb;
			$data['load_grid']  = 'master/C_counter';
			$data['load_edit']  = 'master/C_counter/edit/' . $uuid;
			$data['url_index']  = base_url('master/C_counter');
			$data['url_update'] = base_url('master/C_counter/update');
			$data['cabang']      = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId')->result();
			if ($status == 'INACTIVE') {
				$data['title'] = 'Form Edit Counter';
				$this->load->view('v_counter/v_counter_edit', $data);
			} else {
				$data['title'] = 'Detail Counter';
				$this->load->view('v_counter/v_counter_detail', $data);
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
		$uuid   = trim($this->input->post('uuid'));
		$code   = trim($this->input->post('code'));
		$cabang = trim($this->input->post('cabang'));
		$name   = sanitize_input($this->input->post('name'));
		$desc   = sanitize_input($this->input->post('desc'));
		// Ambil data lama dari database berdasarkan UUID
		$dataCounter = $this->Mglobal->getWhere("wms_sm_counter", ['iId' => $uuid])->row();
		if ($dataCounter == null) {
			$jsonmsg = [
				'hasil' => 'false',
				'pesan' => 'ID Tidak ditemukan Didatabase',
			];
			echo json_encode($jsonmsg);
			return;
		} else {
			// Data lama dari database
			$code_lama = $dataCounter->szId;    // whs
			$name_lama = $dataCounter->szName;  //nama counter
			$concate   = $code . $cabang; // whs320 320 dari cabang
			// Cek apakah ada perubahan data
			$cek_kode = ($concate !== $code_lama) ? $this->Mglobal->getWhere("wms_sm_counter", ['szId' => $concate])->row() : null;
			$cek_nama = ($name !== $name_lama) ? $this->Mglobal->getWhere("wms_sm_counter", ['szName' => $name])->row() : null;

			// Cek apakah kode sudah digunakan
			if ($cek_kode != null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => "Kode '$concate' sudah digunakan.",
				];
				echo json_encode($jsonmsg);
				return;
			}

			// Cek apakah nama sudah digunakan
			if ($cek_nama != null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => "Nama '$name' sudah digunakan.",
				];
				echo json_encode($jsonmsg);
				return;
			}
			$data = [
				'szId'            => $code . $cabang,
				'szName'          => $name,
				'szBranchId'        => $cabang,
				'dtmLastUpdated'  => date('Y-m-d H:i:s'),
				'szUserUpdatedId' => $this->username,
				'szDescription'   => $desc,
			];
			$update = $this->Mglobal->update($data, "wms_sm_counter", ['iId' => $uuid]);
			if ($update == 'true') {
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

}

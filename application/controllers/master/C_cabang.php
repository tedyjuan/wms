<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_cabang extends CI_Controller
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
		$data['judul']     = "Master Data Cabang";
		$data['load_grid'] = 'master/C_cabang';
		$data['url_hapus'] = base_url('master/C_cabang/hapus');
		$data['grid']      = $this->Mglobal->get_order_where('wms_sm_branch', 'iInternalId')->result();
		$this->load->view('v_cabang/v_cabang_index', $data);
	}
	function add()
	{
		$data['title']      = 'Form Tambah Cabang';
		$data['load_grid']  = 'master/C_cabang';
		$data['load_add']   = 'master/C_cabang/add';
		$data['url_index']  = base_url('master/C_cabang');
		$data['url_insert'] = base_url('master/C_cabang/insert');
		$this->load->view('v_cabang/v_cabang_add', $data);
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
			$this->form_validation->set_rules('code', 'Kode', 'required|is_unique[wms_sm_branch.szId]');
			$this->form_validation->set_rules('name', 'Nama Cabang', 'required|is_unique[wms_sm_branch.szName]');
			$this->form_validation->set_rules('code_singkatan', 'Singkatan', 'required|is_unique[wms_sm_branch.szAbbreviation]');
			// Custom pesan error
			$this->form_validation->set_message('required', '{field} wajib diisi.');
			$this->form_validation->set_message('is_unique', '{field} sudah digunakan, gunakan yang lain.');
			if ($this->form_validation->run() == FALSE) {
				$jsonmsg = [
					'hasil'     => 'false',
					'param'     => 'validasi',
					'pesan'     => 'Perikasa validasi unik',   
					'erro_code' => form_error('code'),  
					'erro_name' => form_error('name'),   
					'erro_skt'  => form_error('code_singkatan'), 
				];
				echo json_encode($jsonmsg);
			}else{
				$code           = $this->input->post('code');
				$code_singkatan = $this->input->post('code_singkatan');
				$name           = $this->input->post('name');
				$Perusahaan     = $this->input->post('Perusahaan');
				$Provinsi       = $this->input->post('Provinsi');
				$Kota           = $this->input->post('Kota');
				$Kecamatan      = $this->input->post('Kecamatan');
				$Kelurahan      = $this->input->post('Kelurahan');
				$npwp           = $this->input->post('npwp');
				$desc           = $this->input->post('desc');
				$data = [
					'iId'             => $this->uuid->v4(),
					'szId'            => $code,
					'szName'          => $name,
					'szDescription'   => $desc,
					'szCompanyId'     => $Perusahaan,
					'szTaxEntityId'   => $npwp,
					'szProvince'      => $Provinsi,
					'szCity'          => $Kota,
					'szDistrict'      => $Kecamatan,
					'szSubDistrict'   => $Kelurahan,
					'szAbbreviation'  => $code_singkatan,
					'dtmCreated'      => date('Y-m-d H:i:s'),
					'szUserCreatedId' => $this->username,
				];
				$cekdb  = $this->Mglobal->insert($data, 'wms_sm_branch');
				if ($cekdb == 'TRUE') {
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
			
			$where = ['uuid' => $this->input->post('uuid')];
			$cekdata  = $this->Mglobal->getWhere("cabangs", $where)->row();
			if ($cekdata == null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data uuid Tidak di temukan',
				];
				echo json_encode($jsonmsg);
			} else {
				$wheremaster = ['cabang_code' => $cekdata->code];
				$cekdatajoin  = $this->Mglobal->getWhere("products", $wheremaster)->num_rows();
				if ($cekdatajoin == 0) {
					$cekdb  = $this->Mglobal->delete("cabangs", $where);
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
				} else {
					$jsonmsg = [
						'hasil' => 'false',
						'pesan' => 'Data Gagal Dihapus, Data Terintegrasi Pada Master Product',
					];
					echo json_encode($jsonmsg);
				}
				
			}
		}
	}
	function edit($uuid)
	{
		$param = ['iId' => $uuid];
		$cekdb  = $this->Mglobal->getWhere("wms_sm_branch", $param)->row();
		if ($cekdb != null) {
			$status = $cekdb->szStatus;
			$data['load_grid']  = 'master/C_cabang';
			$data['load_edit']  = 'master/C_cabang/edit/' . $uuid;
			$data['url_index']  = base_url('master/C_cabang');
			$data['url_update'] = base_url('master/C_cabang/update');
			$data['grid']       = $cekdb;
			if($status == 'INACTIVE'){
				$data['title']      = 'Form Edit Cabang';
				$this->load->view('v_cabang/v_cabang_edit', $data);
			}else{
				$data['title']      = 'Detail Cabang';
				$this->load->view('v_cabang/v_cabang_detail', $data);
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
		$uuid         = $this->input->post('uuid');
		$code         = $this->input->post('code');
		$abbreviation = $this->input->post('code_singkatan');
		$npwp         = $this->input->post('npwp');
		$name         = $this->input->post('name');
		$Perusahaan   = $this->input->post('Perusahaan');
		$Provinsi     = $this->input->post('Provinsi');
		$Kota         = $this->input->post('Kota');
		$Kecamatan    = $this->input->post('Kecamatan');
		$Kelurahan    = $this->input->post('Kelurahan');
		$desc         = $this->input->post('desc');

		// Ambil data lama dari database berdasarkan UUID
		$branch = $this->Mglobal->getWhere("wms_sm_branch", ['iId' => $uuid])->row();
		if ($branch == null) {
			$jsonmsg = [
				'hasil' => 'false',
				'pesan' => 'ID Tidak ditemukan Didatabase',
			];
			echo json_encode($jsonmsg);
			return;
		}else{
			// Data lama dari database
			$code_lama   = $branch->szId;
			$name_lama   = $branch->szName;
			$abbr_lama   = $branch->szAbbreviation;

			// Cek apakah ada perubahan data
			$cek_kode = ($code !== $code_lama) ? $this->Mglobal->getWhere("wms_sm_branch", ['szId' => $code])->row() : null;
			$cek_nama = ($name !== $name_lama) ? $this->Mglobal->getWhere("wms_sm_branch", ['szName' => $name])->row() : null;
			$cek_abbr = ($abbreviation !== $abbr_lama) ? $this->Mglobal->getWhere("wms_sm_branch", ['szAbbreviation' => $abbreviation])->row() : null;

			// Cek apakah kode sudah digunakan
			if ($cek_kode != null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => "Kode '$code' sudah digunakan.",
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

			  // Cek apakah singkatan sudah digunakan
			if ($cek_abbr != null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => "Singkatan '$abbreviation' sudah digunakan.",
				];
				echo json_encode($jsonmsg);
				return;
			}

			// Lanjutkan update jika tidak ada data yang bentrok
			$data = [
				'szId'            => $code,
				'szName'          => $name,
				'szDescription'   => $desc,
				'szCompanyId'     => $Perusahaan,
				'szTaxEntityId'   => $npwp,
				'szProvince'      => $Provinsi,
				'szCity'          => $Kota,
				'szDistrict'      => $Kecamatan,
				'szSubDistrict'   => $Kelurahan,
				'szAbbreviation'  => $abbreviation,
				'dtmLastUpdated'  => date('Y-m-d H:i:s'),
				'szUserUpdatedId' => $this->username,
			];
			$update = $this->Mglobal->update($data, "wms_sm_branch", ['iId' => $uuid]);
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

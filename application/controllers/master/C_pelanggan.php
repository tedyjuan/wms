<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_pelanggan extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->model('Mglobal');
	}

	public function index()
	{
		$data['judul']     = "Master Data Pelanggan";
		$data['load_grid']  = 'master/C_pelanggan';
		$data['url_hapus'] = base_url('master/C_pelanggan/hapus');
		$data['grid']      = $this->Mglobal->get_order_where('customers', 'id')->result();
		$this->load->view('v_pelanggan/index', $data);
	}
	function add()
	{
		$data['title']      = 'Form Tambah Pelanggan';
		$data['load_grid']  = 'master/C_pelanggan';
		$data['load_add']   = 'master/C_pelanggan/add';
		$data['url_index']  = base_url('master/C_pelanggan');
		$data['url_insert'] = base_url('master/C_pelanggan/insert');
		$data['code']       = $this->Mglobal->get_counter("CS", "customers", "code");
		$this->load->view('v_pelanggan/form_add', $data);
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
			$param   = ['name' => $this->input->post('name')];
			$cekdata = $this->Mglobal->getWhere("pelanggan", $param)->row();
			if ($cekdata == null) {
				$data = [
					'uuid'        => $this->uuid->v4(),
					'code'        => $this->Mglobal->get_counter("CS", "pelanggan", "code"),
					'name'        => $this->input->post('name')
				];
				$cekdb  = $this->Mglobal->insert($data, 'customers');
				if ($cekdb == 'TRUE') {
					$this->session->unset_userdata('csrf_token');
					$jsonmsg = [
						'hasil' => 'true',
						'pesan' => 'Data Berhasil tersimpan',
					];
					echo json_encode($jsonmsg);
				} else {
					$jsonmsg = [
						'hasil' => 'false',
						'pesan' => 'Data Gagal Disimpan',
					];
					echo json_encode($jsonmsg);
				}
			} else {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data Gagal Disimpan, Nama Sudah Tersedia',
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
			
			$where = ['uuid' => $this->input->post('uuid')];
			$cekdata  = $this->Mglobal->getWhere("pelanggan", $where)->row();
			if ($cekdata == null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data uuid Tidak di temukan',
				];
				echo json_encode($jsonmsg);
			} else {
				$wheremaster = ['pelanggan_code' => $cekdata->code];
				$cekdatajoin  = $this->Mglobal->getWhere("products", $wheremaster)->num_rows();
				if ($cekdatajoin == 0) {
					$cekdb  = $this->Mglobal->delete("pelanggan", $where);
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
		$param = ['uuid' => $uuid];
		$cekdb  = $this->Mglobal->getWhere("pelanggan", $param)->row();
		if ($cekdb != null) {
			$data['title']      = 'Form Edit pelanggan';
			$data['load_grid']  = 'master/C_pelanggan';
			$data['load_edit']  = 'master/C_pelanggan/edit/' . $uuid;
			$data['url_index']  = base_url('master/C_pelanggan');
			$data['url_update'] = base_url('master/C_pelanggan/update');
			$data['grid']       = $cekdb;
			$this->load->view('v_pelanggan/form_edit', $data);
		} else {
			errorform("404", "ID Tidak ditemukan Didatabase");
		}
	}
	function update()
	{
		if ($this->input->post('token') != $this->session->csrf_token || !$this->input->post('token') ||  !$this->session->csrf_token) {
			$this->session->unset_userdata('csrf_token');
			$jsonmsg = array(
				"hasil" => 'false',
				"pesan" => "Token Tidak Sesuai",
			);
			echo json_encode($jsonmsg);
		} else {
			$uuid     = $this->input->post('uuid');
			$code     = $this->input->post('code');
			$nama_old = $this->input->post('nama_old');
			$name     = $this->input->post('name');
			$contact  = $this->input->post('contact');
			$address  = $this->input->post('address');
			$where    = ['uuid' => $uuid, 'code' => $code];
			$cekdata  = $this->Mglobal->getWhere("pelanggan", $where)->row();
			if ($cekdata != null) {
				if ($nama_old == $name) {
					$param = 'lolos';
				} else {
					$ceknama  = $this->Mglobal->getWhere("pelanggan", ['name' => $name])->row();
					if ($ceknama == null) {
						$param = 'lolos';
					} else {
						$param = 'ready';
					}
				}
				if ($param == 'lolos') {
					$this->session->unset_userdata('csrf_token');
					$data = [
						'name'    => $name,
						'contact' => $contact,
						'address' => $address
					];
					$cekdb  = $this->Mglobal->update($data, "pelanggan", $where);
					if ($cekdb == 'TRUE') {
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
				} else {
					$jsonmsg = [
						'hasil' => 'false',
						'pesan' =>  'Data Gagal Diupdate, Nama Sudah Tersedia',
					];
					echo json_encode($jsonmsg);
				}
			} else {
				errorform("404", "ID Tidak ditemukan Didatabase");
			}
		}
	}

}

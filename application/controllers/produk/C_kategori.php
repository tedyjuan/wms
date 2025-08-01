<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_kategori extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('Mglobal');
	}

	public function index()
	{
		$data['judul']     = "Master Data Kategori";
		$data['load_grid']  = 'produk/C_kategori';
		$data['url_hapus'] = base_url('produk/C_kategori/hapus');
		$data['grid']      = $this->Mglobal->get_order_where('categories', 'id')->result();
		$this->load->view('v_kategori/index', $data);
	}
	function add()
	{
		$data['title']      = 'Form Tambah Kategori';
		$data['load_grid']  = 'produk/C_kategori';
		$data['load_add']   = 'produk/C_kategori/add';
		$data['url_index']  = base_url('produk/C_kategori');
		$data['url_insert'] = base_url('produk/C_kategori/insert');
		$data['code']       = $this->Mglobal->get_counter("KT", "categories", "code");
		$this->load->view('v_kategori/form_add', $data);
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
			$name = $this->input->post('name');
			$param   = ['name' => $name];
			$cekdata = $this->Mglobal->getWhere("categories", $param)->row();
			if ($cekdata == null) {
				$data = [
					'uuid'        => $this->uuid->v4(),
					'code'        => $this->Mglobal->get_counter("KT", "categories", "code"),
					'name'        => $name,
					'description' => $this->input->post('description'),
				];
				$cekdb  = $this->Mglobal->insert($data, 'categories');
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
			$cekdata  = $this->Mglobal->getWhere("categories", $where)->row();
			if ($cekdata == null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data uuid Tidak ditemukan',
				];
				echo json_encode($jsonmsg);
			} else {
				$whereproduk = ['categorie_code' => $cekdata->code];
				$cekdatajoin  = $this->Mglobal->getWhere("products", $whereproduk)->num_rows();
				if ($cekdatajoin == 0) {
					$cekdb  = $this->Mglobal->delete("categories", $where);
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
		$cekdb  = $this->Mglobal->getWhere("categories", $param)->row();
		if ($cekdb != null) {
			$data['title']      = 'Form Edit Kategori';
			$data['load_grid']  = 'produk/C_kategori';
			$data['load_edit']  = 'produk/C_kategori/edit/' . $uuid;
			$data['url_index']  = base_url('produk/C_kategori');
			$data['url_update'] = base_url('produk/C_kategori/update');
			$data['grid']       = $cekdb;
			$this->load->view('v_kategori/form_edit', $data);
		} else {
			errorform('404', 'ID Tidak ditemukan Didatabase');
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
			$uuid        = $this->input->post('uuid');
			$code        = $this->input->post('code');
			$nama_old    = $this->input->post('nama_old');
			$name        = $this->input->post('name');
			$description = $this->input->post('description');
			$where       = ['uuid' => $uuid, 'code' => $code];
			$cekdata     = $this->Mglobal->getWhere("categories", $where)->row();
			if ($cekdata != null) {
				if ($nama_old == $name) {
					$param = 'lolos';
				} else {
					$ceknama  = $this->Mglobal->getWhere("categories", ['name' => $name])->row();
					if ($ceknama == null) {
						$param = 'lolos';
					} else {
						$param = 'ready';
					}
				}
				if ($param == 'lolos') {
					$this->session->unset_userdata('csrf_token');
					$data = ['name' => $name, 'description' => $description];
					$cekdb  = $this->Mglobal->update($data, "categories", $where);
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
				errorform('404', 'ID Tidak ditemukan Didatabase');
			}
		}
	}
}

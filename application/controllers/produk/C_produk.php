<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_produk extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('Mglobal');
		$this->load->model('Mjoindata');
	}

	public function index()
	{
		$data['judul']     = "Master Data Produk";
		$data['load_grid']  = 'produk/C_produk';
		$data['url_hapus'] = base_url('produk/C_produk/hapus');
		$data['grid']      = $this->Mjoindata->grid_produk()->result();
		$this->load->view('v_produk/index', $data);
	}
	function add()
	{
		$data['title']        = 'Form Tambah Produk';
		$data['load_grid']    = 'produk/C_produk';
		$data['load_add']     = 'produk/C_produk/add';
		$data['url_kategori'] = base_url('produk/C_produk/grid_kategori');
		$data['url_uom']      = base_url('produk/C_produk/grid_uom');
		$data['url_index']    = base_url('produk/C_produk');
		$data['url_insert']   = base_url('produk/C_produk/insert');
		$data['code']         = $this->Mglobal->get_produk("SKU", "products", "code");
		$this->load->view('v_produk/form_add', $data);

	}
	public function grid_kategori()
	{
		$search  = $this->input->get('search');
		$search_clean = preg_replace('/[^a-zA-Z0-9\-]/', '', $search);
		$hasil = $this->Mglobal->get_data_select($search_clean, "categories", "code", "name");
		echo json_encode($hasil);
	}
	public function grid_uom()
	{
		$search  = $this->input->get('search');
		$search_clean = preg_replace('/[^a-zA-Z0-9\-]/', '', $search);
		$hasil = $this->Mglobal->get_data_select($search_clean, "uoms", "code", "name");
		echo json_encode($hasil);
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
			$cekdata = $this->Mglobal->getWhere("products", $param)->row();
			if ($cekdata == null) {
				$data = [
					'uuid'           => $this->uuid->v4(),
					'code'           => $this->Mglobal->get_produk("SKU", "products", "code"),
					'name'           => $name,
					'description'    => $this->input->post('description'),
					'uom_code'       => $this->input->post('satuan'),
					'categorie_code' => $this->input->post('kategori'),
				];
				$cekdb  = $this->Mglobal->insert($data, 'products');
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
			$cekdata  = $this->Mglobal->getWhere("products", $where)->row();
			if ($cekdata == null) {
				$jsonmsg = [
					'hasil' => 'false',
					'pesan' => 'Data uuid Tidak ditemukan',
				];
				echo json_encode($jsonmsg);
			} else {
				$cekdb  = $this->Mglobal->delete("products", $where);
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
		$param = preg_replace('/[^a-zA-Z0-9\-]/', '', $uuid);
		$cekdb    = $this->Mjoindata->grid_produk($param)->row();
		if ($cekdb != null) {
			$data['title']        = 'Form Edit produk';
			$data['load_grid']    = 'produk/C_produk';
			$data['load_edit']    = 'produk/C_produk/edit/' . $uuid;
			$data['url_kategori'] = base_url('produk/C_produk/grid_kategori');
			$data['url_uom']      = base_url('produk/C_produk/grid_uom');
			$data['url_index']    = base_url('produk/C_produk');
			$data['url_update']   = base_url('produk/C_produk/update');
			$data['grid']         = $cekdb;
			$this->load->view('v_produk/form_edit', $data);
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
			$cekdata     = $this->Mglobal->getWhere("products", $where)->row();
			if ($cekdata != null) {
				if ($nama_old == $name) {
					$param = 'lolos';
				} else {
					$ceknama  = $this->Mglobal->getWhere("products", ['name' => $name])->row();
					if ($ceknama == null) {
						$param = 'lolos';
					} else {
						$param = 'ready';
					}
				}
				if ($param == 'lolos') {
					$this->session->unset_userdata('csrf_token');
					$data = ['name' => $name, 'description' => $description];
					$cekdb  = $this->Mglobal->update($data, "products", $where);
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

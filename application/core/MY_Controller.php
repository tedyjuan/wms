<?php

defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{

	public $controller = null;
	public $modeldata = null;
	public $othermodel = null;
	public $view = null;
	public $title = null;
	public $data = array();
	public $prefix_id = null;
	public $prefix_id_detail = null;
	public $iddata = 0;

	function __construct()
	{
		parent::__construct();
		date_default_timezone_set("Asia/Jakarta");
		$this->curdatetime = date('Y-m-d H:i:s');
	}

	function is_logged()
	{
		if ($this->session->userdata('ses_statusadminlogin') != TRUE) {
			redirect('Login', 'refresh');
		}
	}

	public function index()
	{
		$this->data['title']            = $this->title;
		$this->data['url_index']        = base_url($this->controller);
		$this->data['url_index_detail'] = base_url($this->controller . '/index_detail');
		$this->data['url_grid']         = base_url($this->controller . '/grid');
		$this->data['url_add']          = base_url($this->controller . '/add');
		$this->data['url_edit']         = base_url($this->controller . '/edit');
		$this->data['url_delete']       = base_url($this->controller . '/postdata');
		$this->data['url_post']         = base_url($this->controller . '/postdata');
		$this->data['prefix_id']        = $this->prefix_id;
		$this->load->view($this->view . '/home', $this->data);
	}

	public function index_detail($idheader)
	{
		$this->data['titledetail']       = 'Detail Data ';
		$this->data['id_header']         = $idheader;
		$this->data['url_index']         = base_url($this->controller);
		$this->data['prefix_id_detail']  = $this->prefix_id_detail;
		$this->data['url_grid_detail']   = base_url($this->controller . '/grid_detail/' . $idheader);
		$this->data['url_add_detail']    = base_url($this->controller . '/add_detail/' . $idheader);
		$this->data['url_edit_detail']   = base_url($this->controller . '/edit_detail');
		$this->data['url_delete_detail'] = base_url($this->controller . '/postdata_detail');
		$this->load->view($this->view . '/home_detail', $this->data);
	}


	public function grid()
	{
		echo json_encode(array(
			"data" => $this->modeldata->getGridData()->result()
		));
	}
	public function grid_detail($idheader)
	{
		echo json_encode(array(
			"data" => $this->modeldata->getGridDatadetail($idheader)->result()
		));
	}


	public function add()
	{
		$this->data['title'] = 'Create - ' . $this->title;
		$this->data['id'] = $this->iddata;
		$this->data['prefix_id'] = $this->prefix_id;
		$this->data['url_post'] = base_url($this->controller . '/postdata');
		$this->data['url_index'] = base_url($this->controller . '/index');
		$this->load->view($this->view . '/form', $this->data);
	}


	public function editdata()
	{
		$this->data['title'] = 'Update - ' . $this->title;
		$this->data['id'] = $this->iddata;
		$this->data['prefix_id'] = $this->prefix_id;
		$this->data['url_post'] = base_url($this->controller . '/postdata');
		$this->data['url_index'] = base_url($this->controller . '/index');
		$this->load->view($this->view . '/form', $this->data);
	}
}

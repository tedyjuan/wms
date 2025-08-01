<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('Mglobal');
		
	}

	public function index()
	{
		$is_logged = $this->session->userdata('is_logged_in');
		if ($is_logged) {
			redirect('/');
		}
		$this->load->view('v_login/index');
	}


	function validasi_auth()
	{
		if ($this->input->post('token') != $this->session->csrf_token || !$this->input->post('token') ||  !$this->session->csrf_token) {
			$this->session->unset_userdata('csrf_token');
			$jsonmsg = array(
				"hasil" => 'false',
				"pesan" => "Token Tidak Sesuai",
			);
			echo json_encode($jsonmsg);
		} else {
			$this->form_validation->set_rules('username', 'username', 'required');
			$this->form_validation->set_rules('userPassword', 'Password', 'required');
			// Custom pesan error
			$this->form_validation->set_message('required', '{field} wajib diisi.');
			if ($this->form_validation->run() == FALSE) {
				$jsonmsg = [
					'hasil'            => 'false',
					'param'            => 'validasi',
					'err_username'     => form_error('username'),
					'err_userPassword' => form_error('userPassword'),
				];
				echo json_encode($jsonmsg);
			} else {
				$username     = sanitize_input($this->input->post('username'));
				$userPassword = $this->input->post('userPassword');
				$concate      = $username  . $userPassword;
				$data_user    = $this->Mglobal->getWhere("wms_sm_users", ['username' => $username])->row();
				if ($data_user == null) {
					$jsonmsg = [
						'hasil'     => 'false',
						'param'     => 'validasi',
						'err_username' => "Username Tidak Terdaftar",
					];
					echo json_encode($jsonmsg);
				} else {
					// $a = password_hash('teddy112233', PASSWORD_DEFAULT);
					if (password_verify($concate, $data_user->password)) {
						$data_session = [
							'user_id'      => $data_user->id,
							'username'     => $data_user->username,
							'role'         => $data_user->role,
							'is_logged_in' => TRUE
						];
						$this->session->set_userdata($data_session);
						$jsonmsg = [
							'hasil' => 'true',
							'pesan' => "Selamat Datang Kembali",
						];
						echo json_encode($jsonmsg);
					}else{
						$jsonmsg = [
							'hasil'     => 'false',
							'param'     => 'validasi',
							'err_userPassword' => "Password Tidak Valid",
						];
						echo json_encode($jsonmsg);
					}
				}
			}
		}
	}
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('/');
	}
}

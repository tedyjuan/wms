<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('is_logged_in')) {
	function is_logged_in()
	{
		$CI = &get_instance();
		$is_logged = $CI->session->userdata('is_logged_in');
		if(!$is_logged){
			redirect('Login');
			exit;
		}
	}
}

if (!function_exists('check_role')) {
	function check_role($allowed_roles = [])
	{
		$CI = &get_instance();
		$user_role = $CI->session->userdata('role');

		if (!$user_role || !in_array($user_role, $allowed_roles)) {
			redirect('auth/no_access');
			exit;
		}
	}
}

// membuat csrf token sendiri 
if (!function_exists("get_csrf_token")) {
	function get_csrf_token()
	{
		$ci = &get_instance();
		if (!$ci->session->csrf_token) {
			$ci->session->csrf_token = hash('sha1', "tedyzhu@gmail.com" . time());
		}
		return $ci->session->csrf_token;
	}
}

if (!function_exists("get_csrf_name")) {
	function get_csrf_name()
	{
		return "token";
	}
}
if (!function_exists("get_csrf_id")) {
	function get_csrf_id()
	{
		return "token";
	}
}
if (!function_exists('add_csrf')) {
	function add_csrf()
	{
		return "<input type='hidden' class='form-control' readonly name='" . get_csrf_name() . "' id='" . get_csrf_id() . "' value='" . get_csrf_token() . "' />";
	}
}
if (!function_exists('errorform')) {
	function errorform($code, $pesan)
	{
		$CI = &get_instance();
		$data['kode'] = $code;
		$data['pesan'] = $pesan;
		$CI->load->view('errorpages/404', $data);
	}
}

function sanitize_input($input)
{
	// Dapatkan instance CodeIgniter
	$CI = &get_instance();

	if (is_array($input)) {
		// Jika input adalah array, bersihkan semua elemen
		return array_map('sanitize_input', $input);
	} else {
		// Hilangkan spasi di awal dan akhir
		$input = trim($input);
		// Bersihkan dari karakter berbahaya (XSS)
		$input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
		// Bersihkan dari SQL Injection
		$input = $CI->db->escape_str($input);
		return $input;
	}
}

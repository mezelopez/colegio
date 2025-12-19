<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */

    public function __construct() {
        parent::__construct();
    }


	public function login(){

		$identity = $this->input->post('username');
		$password = $this->input->post('password');		
		$resp = $this->ion_auth->login($identity, $password);// true o false		
		if($resp){

			$user = $this->ion_auth->user()->row();
			
			$newdata = array(
			                   'user_id'   => $user->id,
			                   'username'  => $user->username,
			                   'farmacia'  => $user->farmacia,
			                   'first_name'  => $user->first_name,
			                   'last_name'  => $user->last_name,
			                   'email'     => $user->email,
			                   'logged_in' => TRUE
			               );

			$this->session->set_userdata($newdata);			
			redirect('inicio');			
		}
		else{
			$this->session->set_flashdata('error_message', 'Usuario o contraseña incorrecto, ingrese nuevamente sus datos.');
			redirect('welcome');			

		}			

	}

	public function restartpassword_out(){

		$usuario = $this->input->post('usuario');
		$email = $this->input->post('email');		
		$descripcion = $this->input->post('descripcion');		
		
		$this->load->model('general_md');		
		$resp = $this->general_md->altaSolicitudCambioPassword($usuario,$email,$descripcion);
		
		$this->session->set_flashdata('ok_message', 'La solicitud de nueva contraseña fue enviada. La respuesta será remitida al correo a la brevedad.');

		redirect('welcome');			

	}



}
?>
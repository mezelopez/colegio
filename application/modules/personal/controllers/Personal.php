<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Personal extends MY_Controller {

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
    	$this->load->model('personal_md');		
    	$this->load->model('general_md');		
    	$this->load->model('user_md');		
    	$this->load->model('ion_auth_model');		
    }    


	public function profesores()
	{
		$this->general_md->validarPermiso('personal/profesores');
				
		$datos['profesores'] = $this->personal_md->getAllProfesores();
		$data["plantilla"] = $this->load->view('profesores_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_profesores_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}


	public function licencias()
	{
		$this->general_md->validarPermiso('personal/licencias');
				

		$data["plantilla"] = '<center><h3>En desarrollo...</h3></center>';
		$this->load->view('panel_vw', $data );		
	}

	public function recibos()
	{
		$this->general_md->validarPermiso('personal/recibos');
				

		$data["plantilla"] = '<center><h3>En desarrollo...</h3></center>';
		$this->load->view('panel_vw', $data );		
	}

	public function nuevo_profesor(){

		$this->general_md->validarPermiso('personal/profesores');
		
		$data["plantilla"] = $this->load->view('nuevo_profesor_vw', null , true);
		$data["jscript"] = $this->load->view('js_profesores_vw', null, true);
		$this->load->view('panel_vw', $data );	

	}

	public function guardar_profesor()
	{				

		 $nombre = $this->input->post('nombre');
		 $apellido = $this->input->post('apellido');
		 $dni = $this->input->post('dni');
		 $fechanac = $this->input->post('fechanac');
		 $email = $this->input->post('email');
		 $telefono = $this->input->post('telefono');
		 $titulo = $this->input->post('titulo');
		 $genero = $this->input->post('genero');
		 $domicilio = $this->input->post('domicilio');
		
		$profesor_id = $this->personal_md->insertProfesor(	$nombre
															,$apellido
															,$dni
															,$fechanac
															,$email
															,$telefono
															,$titulo	
															,$genero
															,$domicilio
															);		

		if($profesor_id)
			$this->session->set_flashdata('ok_message', 'Profesor guardado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo guardar al profesor.');
		
		redirect('personal/profesores');	
	
	}

	public function editar_profesor($id)	{	

		$datos['profesor'] = $this->personal_md->getProfesorByID($id);

		$data["plantilla"] = $this->load->view('editprofesor_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_profesores_vw', null, true);
		$this->load->view('panel_vw', $data );	

	}


	public function actualizar_profesor()
	{		
		$profesor_id = $this->input->post('profesor_id');
		 $nombre = $this->input->post('nombre');
		 $apellido = $this->input->post('apellido');
		 $dni = $this->input->post('dni');
		 $fechanac = $this->input->post('fechanac');
		 $email = $this->input->post('email');
		 $telefono = $this->input->post('telefono');
		 $titulo = $this->input->post('titulo');
		 $genero = $this->input->post('genero');
		 $domicilio = $this->input->post('domicilio');	
		
		$resp = $this->personal_md->updateProfesor($profesor_id	
													,$nombre
													,$apellido
													,$dni
													,$fechanac
													,$email
													,$telefono
													,$titulo	
													,$genero
													,$domicilio	);		

		if($resp)
			$this->session->set_flashdata('ok_message', 'Profesor actualizado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo actualizar al profesor.');
		
		redirect('personal/profesores');			
		
	}

	public function borrar_profesor($id)
	{				
		$resp = $this->personal_md->bajaProfesor($id);
		if($resp)
			$this->session->set_flashdata('ok_message', 'Profesor eliminado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo eliminar al profesor.');
		
		redirect('personal/profesores');		
	}



}
?>
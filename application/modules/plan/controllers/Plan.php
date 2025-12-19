<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Plan extends MY_Controller {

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
    	$this->load->model('plan_md');		
    	$this->load->model('general_md');		
    	$this->load->model('user_md');		
    	$this->load->model('ion_auth_model');		
    }    


	public function asignaturas()
	{
		$this->general_md->validarPermiso('plan/asignaturas');
				
		$datos['asignaturas'] = $this->plan_md->getAll();
		$data["plantilla"] = $this->load->view('asignaturas_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_asignaturas_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function editar_asignatura($id){
		
		$datos['asignatura'] = $this->plan_md->getByID($id);
		$datos['profesores'] = $this->personal_md->getAllProfesores();
		$data["plantilla"] = $this->load->view('editar_asignatura_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_asignaturas_vw', null, true);
		$this->load->view('panel_vw', $data );	

	}

}
?>
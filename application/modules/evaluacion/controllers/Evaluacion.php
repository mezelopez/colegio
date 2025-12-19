<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluacion extends MY_Controller {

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
    	$this->load->model('evaluacion_md');		
    	$this->load->model('plan/plan_md');		
    	$this->load->model('alumno/alumno_md');		
    	$this->load->model('general_md');		
    	$this->load->model('user_md');		
    	$this->load->model('ion_auth_model');		
    }    


	public function resultado()
	{
		$this->general_md->validarPermiso('evaluacion/resultado');
				
		$datos['asignaturas'] = $this->plan_md->getAll();
		$data["plantilla"] = $this->load->view('carga_resultados_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_carga_resultados_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function examenes()
	{
		$this->general_md->validarPermiso('evaluacion/examenes');
				

		$data["plantilla"] = '<center><h3>En desarrollo...</h3></center>';
		$this->load->view('panel_vw', $data );		
	}

	public function ajax_getAlumnos()
	{
		$asignatura_id = $this->input->post('asignatura_id');
		$curso = $this->plan_md->getByID($asignatura_id)->curso;
		$datos['alumnos'] = $this->alumno_md->getByCurso($curso);
		echo $this->load->view('cb_alumnos_vw', $datos , true);
		
	}

	public function ajax_getViewCargaNotas()
	{
		$alumno_id = $this->input->post('alumno_id');
		$asignatura_id = $this->input->post('asignatura_id');
		$anio = 2025;
		$notas = $this->evaluacion_md->getNotasByAlumnoID($alumno_id,$asignatura_id,$anio);
		$datos = [];

		foreach ($notas as $nota) {
			
			switch ($nota->instancia_id) {
				case 1:
					$datos['nota_inst_1'] = $nota->valor;
					break;
				case 2:
					$datos['nota_inst_2'] = $nota->valor;
					break;
				case 3:
					$datos['nota_inst_3'] = $nota->valor;
					break;
				case 4:
					$datos['nota_inst_4'] = $nota->valor;
					break;
				case 5:
					$datos['nota_inst_5'] = $nota->valor;
					break;																			
				default:
					# code...
					break;
			}
		}
		
		echo $this->load->view('ajax_notas_vw', $datos , true);
		
	}


	public function guardar_nota()
	{
		
		$alumno_id = $this->input->post('alumno_id');
		$asignatura_id = $this->input->post('asignatura_id');
		$asignatura = $this->plan_md->getByID($asignatura_id)->nombre;
		$asignatura_desc = $asignatura->nombre;
		$profesor_id = $asignatura->profesor_id;
		$instancia_id = $this->input->post('instancia_id');
		$nota = $this->input->post('nota');
		$anio = date('Y');

		$nota_id = $this->evaluacion_md->insertNota(	$alumno_id
														,$profesor_id
														,$asignatura_id
														,$asignatura_desc
														,$instancia_id
														,$nota
														,$anio
													);	
		if($nota_id)
			echo $nota_id;												
		else
			echo false;
		
	}


}
?>
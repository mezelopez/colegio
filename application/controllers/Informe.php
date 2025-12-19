<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Informe extends MY_Controller {

    public function __construct() {
        parent::__construct();
    	//$this->load->model('computo_md');		
    	$this->load->model('general_md');

    } 

	public function mostrar()
	{
		
		$this->general_md->validarPermiso('informe/mostrar');
				

		$data["plantilla"] = '<center><h3>En desarrollo...</h3></center>';
		$this->load->view('panel_vw', $data );	

	}

}
?>
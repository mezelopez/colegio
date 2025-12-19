<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class filtros_lib
{
	
	private $CI;
	
	function __construct(){
		$this->CI = & get_instance();			
	}

	public function __get($var){
		return get_instance()->$var;
	}

	public function filtro_actividad($modulo_nombre,$filtro_agencia=FALSE){
		$user_id 	= $this->session->userdata('user_id');
		$group 		= $this->session->userdata('grupo');
		$query 		= $this->db;
		$config		= $this->config->item($modulo_nombre);
		$filtro_agencia = $config['filtro_agencia'];

		/*VALORES QUE PASO POR POST*/
		if($post_users_id = $this->input->post("user_id"))
			$query = $this->db->where_in('user_id', $post_users_id);
		
		if($this->input->post('fecha_desde') and $this->input->post('fecha_hasta'))
			$query = $this->db->where("Fecha_input BETWEEN '".to_db_date($this->input->post('fecha_desde'))."' AND '".to_db_date($this->input->post('fecha_hasta'))."'" );
		elseif($this->input->post('fecha_desde'))
			$query = $this->db->where("Fecha_input >= '".to_db_date($this->input->post('fecha_desde'))."'" );
		elseif($this->input->post('fecha_hasta'))
			$query = $this->db->where("Fecha_input <= '".to_db_date($this->input->post('fecha_hasta'))."'" );
		/*FIN VALORES QUE PASO POR POST*/

		if(!in_array($group->name, $config['grupos_reporte']))
			$query = $this->db->where('user_id', $user_id);

		if($filtro_agencia){

			if($group == "intaconsulta"){
				$agencias_inta=""	;
				foreach ($this->config->item("agencias_inta") as $key => $value)
					$agencias_inta.= ($key==0) ? $value : ",".$value;

				$query = $this->db->where('user_id IN (SELECT ext.users_id FROM pr_extensionista ext WHERE ext.agente_id IN (SELECT agente.id FROM pr_agente agente INNER JOIN pr_agencia agencia ON (agente.agencia_id = agencia.id) WHERE agencia.nombre IN ('.$agencias_inta.'))');
			}

			elseif($group=="agente_proyecto"){
				$query = $this->db
				->where('user_id IN (SELECT ext.users_id FROM pr_extensionista ext WHERE ext.agente_id IN (SELECT ag.id FROM pr_extensionista AS ext, pr_agente AS ag WHERE ext.users_id = '.$user_id.' AND ext.agente_id = ag.id))');
			}
		}

		return $query;
	}	
}
<?php 

/**
 * Clase Basicauth 
 * 
 * Esta clase contiene los métodos neecesarios para autentificación de usuarios 
 * y para generar el menú dinámico de la aplicación. 
 * Está configurada para que se autocargue cada ves que se inicia la aplicación,
 * por los  que los métodos de la misma pueden ser llamados desde cualquier controlador.
 * 
 * @package libraries
 * @author Johnny Guzmán
 * @version  1.0  
 */


if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Reportes_lib {
	
	private $CI;
	
	function __construct() 
	{
		$this->CI = & get_instance();			
	}

	public function __get($var)
	{
		return get_instance()->$var;
	}
	
	/**
	 * El método _required permite verificar si los índices de 
	 * uno de los arrays asociativos que ricibe existe en el otro array que recibe  
	 * 
	 *
	 * @param array  $required  índices a verificar
	 * @param array  $data  índices que tienen que estar en el arrat $required
	 * @return boolean true si los índices del array $data estan en el array %required
	 */
	function _required($required, $data)
	{
		foreach($required as $field)
			if(!isset($data[$field])) return false;

		return true;
	}
	
	
	
	function _default($defaults, $options)
	{
		return array_merge($defaults, $options);
	}


	/**
	 * Método de generación de menu de usuario
	 *
	 * El método generarMenu se encarga de construir el menu principal de la aplicación según el peril del usuario.
	 * 
	 * @return string data
	 */
	
	public function reporte_actividades($rubro,$modulo_nombre,$heads,$view_nombre="actividad_reporte_vw"){
		$this->load->model('actividades_md');
		$this->load->model($modulo_nombre.'/actividades_md','actividad_md');

		$datos_content["headers"] = $headers = $this->actividades_md->getByRubro($rubro);

		foreach ($headers as $header){
			$resultados[$header->numero]=$this->actividad_md->reporte($header->numero);

			foreach ($resultados[$header->numero] as $key => $result) {
				/*ASISTENTES*/
				if(isset($result->Asistente)){
					if(!is_null($result->Asistente) and $result->Asistente != " ")
						$asistentes[$header->numero][$result->ID][$result->asistente_id]=$result->Asistente;	
				}

				/*REFERENTES*/
				if(isset($result->Referente)){
					if(!is_null($result->Referente) and $result->Referente != " ")
						$referentes[$header->numero][$result->ID][$result->asistente_id]=$result->Referente;	
				}

				/*PRODUCTORES*/
				if(isset($result->Productor)){
					if(!is_null($result->Productor) and $result->Productor != " ")
						$productores[$header->numero][$result->ID][$result->asistente_id]=$result->Productor;	
				}

				/*creo un array sin las filas repetidas por el join left*/
				$resultados[$header->numero][$result->ID]=$result;
				unset($resultados[$header->numero][$key]);

			}
		}

		/*Rescato el nombre del grupo*/
		$group = $this->session->userdata('grupo');
		
		$datos_filtro['users'] = (in_array($group->name, $this->config->item('actividad_lote')['grupos_reporte'])) ? $this->ion_auth->users()->result() : null;
		$datos_content["filtro"] = $this->load->view('filtro_reportes', $datos_filtro, TRUE);
		
		$datos_content['heads']=$heads;
		$datos_content["datos"] = $resultados;
		$datos_content["asistentes"] = $asistentes;
		$datos_content["productores"] = $productores;
		$datos_content["referentes"] = $referentes;
		$datos_plantilla["container_id"] = $modulo_nombre."_reporte";
		$datos_plantilla["contenido_main"] = $this->load->view($view_nombre, $datos_content, true);
		
		$this->load->view('plantilla', $datos_plantilla);
	}
}
?>

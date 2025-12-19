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


class Myusers_lib {
	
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
	
	public function quit_user_exc($users){
		foreach ($users as $key => $user) {
			if(in_array($user->id, $this->config->item('usuarios_excluidos_id','reportes')))
				unset($users[$key]);
		}
		return $users;
	}
}
?>

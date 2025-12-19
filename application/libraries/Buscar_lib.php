<?php 

/**
 * @package libraries
 * @author Diego RF
 * @version  1.0  
 */


if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Buscar_lib {
	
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


	public function getForm(){
		$users = $this->ion_auth
		->order_by($by="users.last_name", $order='asc')
		->where("users.active",1)
		->users()
		->result('array');

		$users = $this->myusers_lib->quit_user_exc($users);

		require('buscar_lib/buscar_form.php');
		/*Usuarios que se van a mostrar en el select del filtro*/
	}
}
?>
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


class Menu_lib {
	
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

	public function getMenu($group){
		// $this->output->enable_profiler();
		// $group = $this->ion_auth->get_users_groups()->row();
		$this->load->model('permisos_md');
		$menues = $this->permisos_md->getMenus($group->id);

		$subsons = $parents = $sons = array();

		foreach ($menues as $menu) {
			if(empty($menu->m1_parent) and empty($menu->m2_parent))
				$parents[] = $menu;
			elseif(empty($menu->m2_parent) and !empty($menu->m1_parent))
				$sons[$menu->m1_parent][] = $menu;
			elseif(!empty($menu->m2_parent) and !empty($menu->m1_parent))
				$subsons[$menu->m1_parent][] = $menu;
		}

		$string="";
		foreach ($parents as $parent) {
			$lnk = strstr($parent->menu_link, "http") ? '' : base_url();
			//Si el item tiene hijos
			if(!empty($sons[$parent->menu_id])){
				$string.= "<li class='dropdown'><a href='".$lnk.$parent->menu_link."' class='dropdown-toggle' data-toggle='dropdown'>".$parent->menu_descripcion;
				$string.= " <b class='caret'></b></a><ul class='dropdown-menu'>";
				foreach ($sons[$parent->menu_id] as $son)
				{
					$lnk = strstr($son->menu_link, "http") ? '' : base_url();
					if(!empty($subsons[$son->menu_id]))
					{
						$string.="<li class='divider'></li>";
						$string.="<li class='dropdown-submenu'><a href='".$lnk.$son->menu_link."' tabindex='-1'>".$son->menu_descripcion."</a>";
						$string.= "<ul class='dropdown-menu'>";
						foreach ($subsons[$son->menu_id] as $key => $subson)
						{
							$lnk = strstr($subson->menu_link, "http") ? '' : base_url();
							$string.= "<li><a href='". $lnk.$subson->menu_link."'><span class='glyphicon ".$subson->menu_iconpath."'></span> ".$subson->menu_descripcion."</a></li>";
						}
						$string.="</ul>";
					}
					else{
						$string.= "<li><a href='". $lnk.$son->menu_link."'><span class='glyphicon ".$son->menu_iconpath."'></span> ".$son->menu_descripcion."</a></li>";
					}
				}
				$string .= "</ul>";
			}
			//Si no tiene hijos
			else{
				$lnk = strstr($parent->menu_link, "http") ? '' : base_url();
				$string.= "<li><a href='".$lnk.$parent->menu_link."'>".$parent->menu_descripcion."</a>";
			}
			$string.= "</li>";
		}
		// $string.= "</ul>";
		$is_admin = ($group->name == 'admin' or $group->name == 'adminconsulta' or $group->name == 'eeaocconsulta' or $group->name == 'intaconsulta'/* $this->ion_auth->in_group('admin') or $this->ion_auth->in_group('adminconsulta')*/) ? TRUE : FALSE;
		$string.="<li><button type=\"button\" class=\"btn btn-link navbar-btn\" data-toggle=\"modal\" data-target=\"#buscarModal\"><span class=\"fa fa-search\"></span></button></li>";
		
		$string.= '<li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="glyphicon glyphicon-user"></span> ';
		$string.= 'Ayuda';//$this->session->userdata('first_name')." ".$this->session->userdata('last_name');
		$string.= '<span class="caret"></span></a><ul class="dropdown-menu" role="menu">';
		$string.= '<li class="dropdown-header">'.$group->description.'<br>'.$this->session->userdata('first_name')." ".$this->session->userdata('last_name').'</li><li class="divider"></li>';
		$string.= '<li><a href="'.site_url("auth/change_password" ).'">Cambiar Contrase&ntilde;a</a></li>';
		if($is_admin)
			//$string.= '<li><a href="'.site_url("control/resumenEstado") .'"><span class="glyphicon glyphicon-signal"></span> Estado de los datos</a></li>';
			$string.= '<li><a href="'.site_url("contacto/contactoProicsa") .'"><span class="glyphicon glyphicon-envelope"></span> Mesa de Ayuda</a></li>';

		if($is_admin)
			$string.= '<li><a href="'.site_url("contacto/contactoExtensionista") .'"><span class="glyphicon glyphicon-envelope"></span> Contacto</a></li>';
		
		if($is_admin)
			$string.= '<li><a href="'.site_url("consola") .'"><span class="glyphicon glyphicon-exclamation-sign"></span> Estado de Datos</a></li>';

		$string.= '<li><a href="https://bitbucket.org/uct/proicsa-uct/wiki/Home" target="_blank"><span class="fa fa-question-circle"></span> Wiki - Ayuda</a></li>';

		$string.= '<li class="divider"></li><li><a href="'.site_url( "inicio/logout" ).'">Cerrar sesi&oacute;n</a></li></ul></li>';

		return $string;
	}

	function getDashboard($group){
		$this->load->model('permisos_md');
		$menues = $this->permisos_md->getMenus($group->id);

		$subsons = $parents = $sons = array();

		foreach ($menues as $menu) {
			if(empty($menu->m1_parent) and empty($menu->m2_parent))
				$parents[] = $menu;
			elseif(empty($menu->m2_parent) and !empty($menu->m1_parent))
				$sons[$menu->m1_parent][] = $menu;
			elseif(!empty($menu->m2_parent) and !empty($menu->m1_parent))
				$subsons[$menu->m1_parent][] = $menu;
		}

		$string ="";
		$i=0;
		foreach ($parents as $parent) {
			if($i==0)
				$string .= "<div class=\"row\">";
			

			//Si el item tiene hijos
			if(!empty($sons[$parent->menu_id])){
				$string.= "<div class='col-sm-6 col-md-4'><div class=\"panel panel-default\"><div class='panel-heading'><h4 class=\"panel-title\">
				<a data-toggle=\"collapse\" data-parent=\"#accordion\" href=\"#".$parent->menu_id."\" class=\"btn btn-default\" type=\"button\">".$parent->menu_descripcion."</a></h4></div>";
				$string.= "<div id=\"".$parent->menu_id."\" class=\"panel-collapse in\"><div class=\"panel-body\"><ul class=\"nav nav-pills nav-stacked\">";
				foreach ($sons[$parent->menu_id] as $son)
				{
					if(!empty($subsons[$son->menu_id]))
					{
						$string.="<li class=\"dropdown\"><a class=\"dropdown-toggle\" data-toggle=\"dropdown\" href=\"#\">".$son->menu_descripcion."<span class=\"caret\"></span></a><ul class=\"dropdown-menu\">";
						foreach ($subsons[$son->menu_id] as $key => $subson)
						{
							/*$string.= "<a href='". base_url().$subson->menu_link."'><span class='glyphicon ".$subson->menu_iconpath."'></span> ".$subson->menu_descripcion."</a>";*/
							$string.= "<li><a href=\"".site_url( $subson->menu_link )."\"><span class='glyphicon ".$subson->menu_iconpath."'></span>".$subson->menu_descripcion."</a></li>";
						}
						$string.="</ul></li>";
					}
					else{

						$string.= "<li><a href='". site_url( $son->menu_link )."'><span class='glyphicon ".$son->menu_iconpath."'></span> ".$son->menu_descripcion."</a></li>";
					}
				}
				$string .= "</ul>";
			}
			//Si no tiene hijos
			else
				$string.= "<div class='col-sm-6 col-md-4'><div class=\"panel panel-default\"><div class='panel-heading'><h4 class=\"panel-title\"><a href='".site_url( $parent->menu_link )."'>".$parent->menu_descripcion."</a>/h4></div>";
			$string.= "</div></div></div></div>";

			if($i==2){
				$string.="</div><!--close row-->";
				$i = 0;
			}
			else
				$i++;

		}

		return $string."</div>";
	}
}
?>
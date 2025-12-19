<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_md');
          
    }


	public function nuevo(){
		
		$datos["groups"] = $this->user_md->groups();
		$data["plantilla"] = $this->load->view('newuser_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_user_vw', null, true);
		$this->load->view('panel_vw', $data );	

	}


	public function editar($id)	{	

		$datos["groups"] = $this->user_md->groups();
		$datos['user'] = $this->user_md->getById($id);

		$datos['menus'] = $this->user_md->getMenusByGroup($datos['user']->group_id);
		$datos['menus_options'] = $this->user_md->getMenuOptionsByGroup($datos['user']->group_id);
		$datos['permisos_user'] = $this->user_md->getPermisosUser($id);
		$datos['permisos'] = $this->load->view('permisos_vw', $datos, true);

		$data["plantilla"] = $this->load->view('edituser_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_user_vw', null, true);
		$this->load->view('panel_vw', $data );	

	}


	public function guardar()
	{		
		
		$group_id = $this->input->post('group');
		$menus_options = $this->user_md->getMenuOptionsByGroup($group_id);
		$user_id = $this->user_md->alta();
	
		foreach ($menus_options as $mo) {
			if($this->input->post('menu_option_'.$mo->id))
				$this->user_md->alta_permiso($user_id,$mo->id);
		}
		$this->session->set_flashdata('exito', 'Usuario guardado correctamente!!');
		redirect('inicio/usuarios');		
	}


	public function actualizar()
	{		
		$user_id = $this->input->post('id');
		$group_id = $this->input->post('group');
		
		$data = $this->user_md->update($user_id);

		$this->user_md->delete_permisos($user_id);		
		$menus_options = $this->user_md->getMenuOptionsByGroup($group_id);
		foreach ($menus_options as $mo) {
			if($this->input->post('menu_option_'.$mo->id))
				$this->user_md->alta_permiso($user_id,$mo->id);
		}		
		//$data = $this->user_md->update($id);	
		$this->session->set_flashdata('exito', 'Usuario modificado correctamente!!');
		redirect('inicio/usuarios');		
	}


	public function guardar_profile()
	{		
		$id = $this->session->userdata('user_id');
		$base64 = $this->input->post('base64');
		if($base64){
			$data = $this->user_md->update_profile($id,$base64);	
			$this->session->set_flashdata('ok_message', 'Perfil modificado correctamente!');
			redirect('inicio');		
		}
		else{
			$this->session->set_flashdata('error_message', 'El perfil no pudo actualizarce.');
			redirect('inicio');						
		}

	}

	public function changepassword()
	{		
		$id = $this->input->post('id');
		$password = $this->input->post('password');
		$repeat_password = $this->input->post('repeat_password');
		if($password == $repeat_password){
			$data = $this->user_md->update_password($id,$password);	
			$this->session->set_flashdata('ok_message', 'Contraseña modificada correctamente!');
			redirect('inicio');		
		}
		else{
			$this->session->set_flashdata('error_message', 'Las contraseñas no coinciden.');
			redirect('inicio/changepassword');						
		}

	}


	public function borrar($id)
	{				
		$data = $this->user_md->delete_logico($id);	
		redirect('inicio/usuarios');		
	}


	public function ajax_get_permisos(){
		$group_id = $this->input->post('group_id');
		$datos['menus'] = $this->user_md->getMenusByGroup($group_id);
		$datos['menus_options'] = $this->user_md->getMenuOptionsByGroup($group_id);
		echo $this->load->view('permisos_vw', $datos, true);
		//frias silva, entre bascary y salta		
	}

}
?>
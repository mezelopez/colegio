<?php
class User_md extends CI_Model
{
	public static $TABLA = 'users';
		
	function __construct()
	{
        // Call the Model constructor
		parent::__construct();
	}
	

	public function alta(){
	
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$email = ($this->input->post('email')) ? $this->input->post('email') : '';



		$additional_data = array(
								'first_name' => strtoupper($this->input->post('nombre')),
								'last_name' => strtoupper($this->input->post('apellido')),			
								);

		$group = array($this->input->post('group')); 
		
		$data = $this->ion_auth->register($username, $password, $email, $additional_data, $group);

		return $data;
	}

	public function update($id = null){

		$data = array(
			'first_name' => strtoupper($this->input->post('nombre')),
			'last_name' => strtoupper($this->input->post('apellido')),
			'password' => $this->input->post('password'),
			'username' => $this->input->post('username'),
			//'email' => $this->input->post('email'),
			);
		
		$this->ion_auth->update($id, $data);
		
		return $data;
	}

	public function update_password($id,$password){
	
		$data = array(
			'password' => $password
			);
		
		$this->ion_auth->update($id, $data);
		
		return $data;
	}

	public function update_profile($id,$base64){
	
		$data = array(
			'profile_img' => $base64
			);
		
		$this->ion_auth->update($id, $data);
		
		return $data;
	}
	

	public function delete_logico($id = null){
	
		$baja = 0;
		$data = array(
			'active' => $baja,
			);
		
		$this->db->where('id',$id);
		$this->db->update('users', $data);		
		
		return $data;
	}		

	public function get_all($restriccion = null){
		$query = $this->db		
		->select('users.*, users_groups.group_id as group_id, groups.name as group_name')
		->join('users_groups','users_groups.user_id = users.id')		
		->join('groups','users_groups.group_id = groups.id')
		->where('users.active = 1');
	
		$query = $this->db->order_by('users.username')
		
		->get('users');
		return $query->result();
	}


	public function getById($id){
		$query = $this->db		
		->select('users.*, users_groups.group_id as group_id, groups.name as group_name')
		->join('users_groups','users_groups.user_id = users.id')		
		->join('groups','users_groups.group_id = groups.id')		
		->where('users.id',$id)
		->where('users.active = 1');
	
		$query = $this->db->get('users');
		return $query->row();
	}

	public function getByUsername($username){
		$query = $this->db		
		->select('users.*, users_groups.group_id as group_id, groups.name as group_name')
		->join('users_groups','users_groups.user_id = users.id')		
		->join('groups','users_groups.group_id = groups.id')		
		->where('users.username',$username)
		->where('users.active = 1');
	
		$query = $this->db->get('users');
		return $query->row();
	}	

	public function groups($restriccion = null){
		$query = $this->db		
		->select('*')		
		->get('groups');
		return $query->result();
	}

	public function getMenusByGroup($group_id){
		$query = $this->db		
		->select('w_menu.*')		
		->join('w_menu','w_menu.id = w_menu_groups.menu_id AND w_menu.baja = 0','inner')
		->where('w_menu_groups.group_id',$group_id)
		->where('w_menu_groups.baja',0)
		->order_by('w_menu.orden')
		->get('w_menu_groups');
		return $query->result();
	}

	public function getMenuOptionsByGroup($group_id){
		$query = $this->db		
		->select('w_menu_option.*')		
		->join('w_menu','w_menu.id = w_menu_groups.menu_id AND w_menu.baja = 0','inner')
		->join('w_menu_option','w_menu.id = w_menu_option.menu_id AND w_menu_option.baja = 0','inner')	
		->where('w_menu_groups.group_id',$group_id)
		->where('w_menu_groups.baja',0)
		->order_by('w_menu_option.orden')
		->get('w_menu_groups');
		return $query->result();
	}

	public function getMenuOptionsPermited($group_id,$user_id){
		$query = $this->db		
		->select('w_menu_option.*, w_permiso.id AS permitido')		
		->join('w_menu','w_menu.id = w_menu_groups.menu_id AND w_menu.baja = 0','inner')
		->join('w_menu_option','w_menu.id = w_menu_option.menu_id AND w_menu_option.baja = 0','inner')
		->join('w_permiso','w_menu_option.id = w_permiso.menu_option_id AND w_permiso.user_id = '.$user_id.' AND w_permiso.baja = 0','left')	
		->where('w_menu_groups.group_id',$group_id)
		->where('w_menu_groups.baja',0)
		->group_by('w_menu_option.id')
		->order_by('w_menu_option.orden')
		->get('w_menu_groups');
		return $query->result();
	}


	public function alta_permiso($user_id,$menu_option_id){
	
		$data = array(
			'user_id' => $user_id,
			'menu_option_id' => $menu_option_id
			);
		
		$resp = $this->db->insert('w_permiso', $data);		
		
		return $resp;
	}

	public function getPermisosUser($user_id){
		$query = $this->db		
		->select('*')
		->where('w_permiso.user_id',$user_id)		
		->where('w_permiso.baja',0)		
		->get('w_permiso');
		return $query->result();
	}

	public function delete_permisos($user_id){
	
		$data = array(
			'baja' => 1
			);
		
		$this->db->where('user_id',$user_id);
		$resp = $this->db->update('w_permiso', $data);		
		
		return $resp;
	}


}
?>
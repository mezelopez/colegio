<?php
class Personal_md extends CI_Model
{
	//public static $TABLA = 'alumnos';
		
	function __construct()
	{
        // Call the Model constructor
		parent::__construct();
	}
	
	/**
	 * @alta_joven
	 */

	public function getAllProfesores(){
		$query = $this->db		
		->select('c_profesor.*')		
		->where('c_profesor.baja', 0)
		->get('c_profesor');
		return $query->result();
	}

	public function getProfesorByID($id){
		$query = $this->db		
		->select('c_profesor.*')		
		->where('c_profesor.id', $id)
		->get('c_profesor');
		return $query->row();
	}


	
	
	public function insertProfesor(	$nombre
									,$apellido
									,$dni
									,$fechanac
									,$email
									,$telefono
									,$titulo	
									,$genero
									,$domicilio
									){
		
		$data = array(									
			'nombre' => strtoupper($nombre),
			'apellido' => strtoupper($apellido),
			'dni' => $dni,
			'fechanac' => $fechanac,
			'email' => $email,		
			'telefono' => $telefono,					
			'titulo' => $titulo,					
			'genero' => $genero,					
			'domicilio' => $domicilio,								
			'user_id' => $this->session->userdata('user_id')
			);
		
		$this->db->insert('c_profesor', $data );
		return $this->db->insert_id();			

	}	


	public function updateProfesor($profesor_id	
									,$nombre
									,$apellido
									,$dni
									,$fechanac
									,$email
									,$telefono
									,$titulo	
									,$genero
									,$domicilio	){

		$data = array(									
			'nombre' => $nombre,
			'apellido' => $apellido,
			'dni' => $dni,
			'fechanac' => $fechanac,
			'email' => $email,		
			'telefono' => $telefono,					
			'titulo' => $titulo,					
			'genero' => $genero,					
			'domicilio' => $domicilio,						
			'user_upd' => $this->session->userdata('user_id'),
			'tmstmp_upd' => date('Y-m-d H:i:s')
			);
		
		$this->db->where('id',$profesor_id);
		$resp = $this->db->update('c_profesor', $data);		
		
		return $resp;		
	}

	
	public function bajaProfesor($id){
		//actualizar fecha de uso
		$data = array(
			'baja' => 1,
			'user_upd' => $this->session->userdata('user_id')
			);
		
		$this->db->where('c_profesor.id',$id);
		$resp = $this->db->update('c_profesor', $data);		

		return $resp;		
	}
	


}
?>
<?php
class Alumno_md extends CI_Model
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

	public function getAll(){
		$query = $this->db		
		->select('c_alumno.*')		
		->where('c_alumno.baja', 0)
		->get('c_alumno');
		return $query->result();
	}

	public function getByID($id){
		$query = $this->db		
		->select('c_alumno.*')		
		->where('c_alumno.id', $id)
		->get('c_alumno');
		return $query->row();
	}

	public function getByCurso($curso){
		$query = $this->db		
		->select('c_alumno.*')		
		->where('c_alumno.curso', $curso)
		->where('c_alumno.baja', 0)
		->order_by('apellido,nombre')
		->get('c_alumno');
		return $query->result();
	}


	public function getAlumnoByCode($code){
		
		$query = $this->db		
		->select('c_alumno.*')		
		->where('CONCAT(c_alumno.code,c_alumno.id)', $code)
		->get('c_alumno');
		return $query->row();
	}


	public function insertAlumno($code
								,$nombre
								,$apellido
								,$dni
								,$fechanac
								,$curso
								,$fechaing
								,$email
								,$telefono
								,$grupo_sanguineo
								,$genero
								,$domicilio
								,$observaciones_salud
								,$t1_apeynom
								,$t1_parentesco
								,$t1_email
								,$t1_telefono
								,$t1_domicilio
								,$t2_apeynom
								,$t2_parentesco
								,$t2_email
								,$t2_telefono
								,$t2_domicilio	){
		
		$data = array(									

			'code' => $code,
			'nombre' => strtoupper($nombre),
			'apellido' => strtoupper($apellido),
			'dni' => $dni,
			'fechanac' => $fechanac,
			'curso' => $curso,
			'fechaing' => $fechaing,
			'email' => $email,
			'telefono' => $telefono,
			'grupo_sanguineo' => $grupo_sanguineo,
			'genero' => $genero,
			'domicilio' => $domicilio,
			'observaciones_salud' => $observaciones_salud,
			't1_apeynom' => strtoupper($t1_apeynom),
			't1_parentesco' => $t1_parentesco,
			't1_email' => $t1_email,
			't1_telefono' => $t1_telefono,
			't1_domicilio' => $t1_domicilio,
			't2_apeynom' => strtoupper($t2_apeynom),
			't2_parentesco' => $t2_parentesco,
			't2_email' => $t2_email,
			't2_telefono' => $t2_telefono,
			't2_domicilio' => $t2_domicilio,
			'user_id' => $this->session->userdata('user_id')
			);
		
		$this->db->insert('c_alumno', $data );
		return $this->db->insert_id();			

	}


	public function updateAlumno(    $alumno_id	
									,$nombre
									,$apellido
									,$dni
									,$fechanac
									,$curso
									,$fechaing
									,$email
									,$telefono
									,$grupo_sanguineo
									,$genero
									,$domicilio
									,$observaciones_salud
									,$t1_apeynom
									,$t1_parentesco
									,$t1_email
									,$t1_telefono
									,$t1_domicilio
									,$t2_apeynom
									,$t2_parentesco
									,$t2_email
									,$t2_telefono
									,$t2_domicilio	){

		$data = array(									
			'nombre' => strtoupper($nombre),
			'apellido' => strtoupper($apellido),
			'dni' => $dni,
			'fechanac' => $fechanac,
			'curso' => $curso,
			'fechaing' => $fechaing,
			'email' => $email,
			'telefono' => $telefono,
			'grupo_sanguineo' => $grupo_sanguineo,
			'genero' => $genero,
			'domicilio' => $domicilio,
			'observaciones_salud' => $observaciones_salud,
			't1_apeynom' => strtoupper($t1_apeynom),
			't1_parentesco' => $t1_parentesco,
			't1_email' => $t1_email,
			't1_telefono' => $t1_telefono,
			't1_domicilio' => $t1_domicilio,
			't2_apeynom' => strtoupper($t2_apeynom),
			't2_parentesco' => $t2_parentesco,
			't2_email' => $t2_email,
			't2_telefono' => $t2_telefono,
			't2_domicilio' => $t2_domicilio,						
			'user_upd' => $this->session->userdata('user_id'),
			'tmstmp_upd' => date('Y-m-d H:i:s')
			);
		
		$this->db->where('id',$alumno_id);
		$resp = $this->db->update('c_alumno', $data);		
		
		return $resp;		
	}


	public function bajaAlumno($id){
		
		$data = array(
			'baja' => 1,
			'user_upd' => $this->session->userdata('user_id')
			);
		
		$this->db->where('c_alumno.id',$id);
		$resp = $this->db->update('c_alumno', $data);		

		return $resp;		
	}

	public function updateCode($id,$code){
		
		$data = array(
			'code' => $code,
			);
		
		$this->db->where('c_alumno.id',$id);
		$resp = $this->db->update('c_alumno', $data);		

		return $resp;		
	}
}
?>
<?php
class Evaluacion_md extends CI_Model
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
		->select('c_asignatura.*')		
		->where('c_asignatura.baja', 0)
		->order_by('curso,id')
		->get('c_asignatura');
		return $query->result();
	}

	public function getNotasByAlumnoID($alumno_id,$asignatura_id,$anio){
		$query = $this->db		
		->select('c_nota.*')		
		->where('c_nota.baja', 0)
		->where('c_nota.asignatura_id', $asignatura_id)
		->where('c_nota.alumno_id', $alumno_id)
		->where('c_nota.anio', $anio)
		->order_by('instancia_id')
		->get('c_nota');
		return $query->result();
	}


	public function getNota($alumno_id,$asignatura_id,$anio,$instancia_id){
		$query = $this->db		
		->select('c_nota.*')		
		->where('c_nota.baja', 0)
		->where('c_nota.asignatura_id', $asignatura_id)
		->where('c_nota.alumno_id', $alumno_id)
		->where('c_nota.anio', $anio)
		->where('c_nota.instancia_id', $instancia_id)
		->order_by('id DESC')
		->group_by('instancia_id')
		->get('c_nota');
		return $query->row();
	}


	public function insertNota(	$alumno_id, $profesor_id, $asignatura_id, $asignatura_desc, $instancia_id, $valor, $anio ){
		
		$data = array(									
			'alumno_id' => $alumno_id,
			'profesor_id' => $profesor_id,
			'asignatura_id' => $asignatura_id,
			'asignatura_desc' => $asignatura_desc,
			'instancia_id' => $instancia_id,
			'valor' => $valor,
			'anio' => $anio,
			'user_id' => $this->session->userdata('user_id')
			);
		
		$this->db->insert('c_nota', $data );
		return $this->db->insert_id();	
	}


}
?>
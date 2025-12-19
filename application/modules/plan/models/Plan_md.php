<?php
class Plan_md extends CI_Model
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
	
	public function getByID($id){
		$query = $this->db		
		->select('c_asignatura.*')		
		->where('c_asignatura.id', $id)
		->get('c_asignatura');
		return $query->row();
	}

	public function getByCurso($curso){
		$query = $this->db		
		->select('c_asignatura.*')		
		->where('c_asignatura.baja', 0)
		->where('c_asignatura.curso', $curso)
		->order_by('curso,id')
		->get('c_asignatura');
		return $query->result();
	}
}
?>
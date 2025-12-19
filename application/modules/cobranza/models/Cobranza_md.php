<?php
class Cobranza_md extends CI_Model
{
	//public static $TABLA = 'c_pagos';
		
	function __construct()
	{
        // Call the Model constructor
		parent::__construct();
	}
	

	public function getAllObligaciones($alumno_id,$periodo){
		
		$sql = 'SELECT o.*, p.id AS pago_id, p.montoabonado, p.valor AS valor_pago, p.tipopago 
				FROM c_obligacion o 
				LEFT JOIN c_pago p ON  (p.alumno_id = '.$alumno_id.' AND p.periodo = '.$periodo.' AND p.numcuota = o.nro AND p.baja = 0)
				GROUP BY o.id';
		return $this->db->query($sql)->result();
	}


	public function getObligacionByNro($numcuota){
		$query = $this->db		
		->select('c_obligacion.*')		
		->where('c_obligacion.nro', $numcuota)
		->get('c_obligacion');
		return $query->row();
	}


	public function getPagos($alumno_id,$periodo){
		$query = $this->db		
		->select('c_pago.*')		
		->where('c_pago.alumno_id', $alumno_id)
		->where('c_pago.periodo', $periodo)
		->get('c_pago');
		return $query->result();
	}

	public function getPagoById($id){
		$query = $this->db		
		->select('c_pago.*')		
		->where('c_pago.id', $id)
		->get('c_pago');
		return $query->row();
	}	
	
	public function insertPago(  $alumno_id
								,$periodo
								,$numcuota
								,$descripcion
								,$valor
								,$tipopago
								,$montoabonado ){
		
		$data = array(									
			'fecha' => date('Y-m-d'),
			'alumno_id' => $alumno_id,
			'periodo' => $periodo,
			'numcuota' => $numcuota,		
			'descripcion' => $descripcion,		
			'valor' => $valor,					
			'tipopago' => $tipopago,					
			'montoabonado' => $montoabonado,					
			'user_id' => $this->session->userdata('user_id')
			);
		
		$this->db->insert('c_pago', $data );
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
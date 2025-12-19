<?php
class Memoclub_md extends CI_Model
{
	function __construct()
	{
        // Call the Model constructor
		parent::__construct();
	}

	public function insertMemoclub(    $clave,
									 $dni,
									 $apeynom,
									 //$domicilio,
									 //$codpostal,
									 $telefono,
									 $email,
									 $celular	){
		
		$data = array(									
			'CLAVE' => $clave,
			'DNI' => $dni,
			'APEYNOM' => substr($apeynom,0,30),
			'FECHA' => date('Y-m-d'),
			'HORA' => intval(date('H')) * 3600 + intval(date('i')) * 60 + intval(date('s')),
			//'DOMICILIO' => substr($domicilio,0,40),
			//'COD_POST' => $codpostal,
			'TELE_FIJO' => $telefono,
			'TELE_CELU' => $celular,
			'EMAIL' => $email,
			);
		
		$this->db->insert('w_memoclub', $data );
		return $this->db->insert_id();			

	}	
	
	public function getTitularByDNI($NRO_DOC){
		$sql = "SELECT maestro.*,SUBSTRING(TRIM(maestro.CLAVE),1,CHAR_LENGTH(TRIM(maestro.CLAVE)) - 2 ) AS NRO_DOC, c.EMAIL,c.TELEFONO 
				FROM maestro 
				LEFT JOIN club_sanber.contacto c ON c.DNI = SUBSTRING(TRIM(maestro.CLAVE),1,CHAR_LENGTH(TRIM(maestro.CLAVE)) - 2 )
				WHERE SUBSTRING(TRIM(maestro.CLAVE),1,CHAR_LENGTH(TRIM(maestro.CLAVE)) - 2 ) = TRIM('".$NRO_DOC."')";

		return $this->db->query($sql)->row();
	}
	public function getAdherenteByDNI($NRO_DOC){
		$sql = "SELECT a.*, m.NRO_SOCIO, m.CLAVE, a.NRODOC AS NRO_DOC, c.EMAIL,c.TELEFONO 
				FROM adherent a
				JOIN maestro m ON a.CLAVE = m.CLAVE
				LEFT JOIN club_sanber.contacto c ON c.DNI = TRIM(a.NRODOC)
				WHERE TRIM(a.NRODOC) = TRIM('".$NRO_DOC."') AND a.BAJA = '0000-00-00'";

		return $this->db->query($sql)->row();
	}

	public function getTitularByClave($CLAVE){
		$sql = "SELECT *,SUBSTRING(TRIM(CLAVE),1,CHAR_LENGTH(TRIM(CLAVE)) - 2 ) AS NRO_DOC 
				FROM maestro 
				WHERE CLAVE = '".$CLAVE."'";

		return $this->db->query($sql)->row();
	}	

	public function getMemoclubByDNI($NRO_DOC){
		
		$sql = "SELECT *
				FROM w_memoclub 
				WHERE DNI = TRIM('".$NRO_DOC."')";

		return $this->db->query($sql)->row();
	}	


	public function getParticipantesByFecha($desde,$hasta){

		$desde = str_replace('_','-',$desde);
		$hasta = str_replace('_','-',$hasta);
		
		$sql = "SELECT *
				FROM w_memoclub 
				WHERE DATE_FORMAT(tmstmp,'%Y-%m-%d') >= '".$desde."' AND DATE_FORMAT(tmstmp,'%Y-%m-%d') <= '".$hasta."'";

		return $this->db->query($sql)->result();
	}	

	
}
?>
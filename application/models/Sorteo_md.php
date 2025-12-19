<?php
class Sorteo_md extends CI_Model
{
	function __construct()
	{
        // Call the Model constructor
		parent::__construct();
	}

	public function insertSorteo(    $clave,
									 $dni,
									 $apeynom,
									 $domicilio,
									 $codpostal,
									 $telefono,
									 $email,
									 $celular,
									 $impreso,
									 $operador	){
		
		$data = array(									
			'CLAVE' => $clave,
			'DNI' => $dni,
			'APEYNOM' => substr($apeynom,0,30),
			'FECHA' => date('Y-m-d'),
			'HORA' => intval(date('H')) * 3600 + intval(date('i')) * 60 + intval(date('s')),
			'ORIGEN' => 'WEB',
			'OPERADOR' => $operador,
			'DOMICILIO' => substr($domicilio,0,40),
			'TELE_FIJO' => $telefono,
			'COD_POST' => $codpostal,
			'TELE_CELU' => $celular,
			'EMAIL' => $email,
			'IMPRESO' => $impreso,
			);
		
		$this->db->insert('sorteo', $data );
		return $this->db->insert_id();			

	}	


	public function insertRechazo($CLAVE,$APEYNOM,$MOTIVO){
		
		$data = array(									
			'CLAVE' => $CLAVE,
			'APEYNOM' => $APEYNOM,			
			'MOTIVO' => $MOTIVO,			
			);
		
		$this->db->insert('sorteo_rechaza_pago', $data );
		return $this->db->insert_id();			

	}	


	public function updateValeDoble($ID){
		
		$data = array(									
			'VALE_DOBLE' => 1
			);
		
		$this->db->where('ID', $ID );
		$resp = $this->db->update('sorteo', $data );
		return $resp;			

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

	public function getSorteoByDNI($NRO_DOC){
		
		$sql = "SELECT *
				FROM sorteo 
				WHERE DNI = TRIM('".$NRO_DOC."')";

		return $this->db->query($sql)->row();
	}	


	public function getSorteoById($id){
		
		$sql = "SELECT *
				FROM sorteo 
				WHERE ID = ".$id;

		return $this->db->query($sql)->row();
	}	

	public function getSorteoByClave($clave){
		
		$sql = "SELECT *
				FROM sorteo 
				WHERE CLAVE = '".$clave."' AND CLAVE != 0 AND CLAVE != ''";

		return $this->db->query($sql)->row();
	}	

	public function getAll(){
		
		$sql = "SELECT sorteo.*, COALESCE(sucursales.ABREVIADO,'Capital' ) AS SUCURSAL
				FROM sorteo
				LEFT JOIN maestro ON maestro.CLAVE = sorteo.CLAVE
			    LEFT JOIN sucursales ON maestro.SUCURSAL = sucursales.CODIGO
			    GROUP BY sorteo.ID";

		return $this->db->query($sql)->result();
	}

	public function getInfoSorteo(){
		
		$sql = "SELECT 
				a.SUCURSAL
				,'' AS ENERO	
				,SUM(IF(a.MES = '2024-02',1,0)) AS FEBRERO	
				,SUM(IF(a.MES = '2024-03',1,0)) AS MARZO	
				,SUM(IF(a.MES = '2024-04',1,0)) AS ABRIL	
				,SUM(IF(a.MES = '2024-05',1,0)) AS MAYO	
				,SUM(IF(a.MES = '2024-06',1,0)) AS JUNIO	
				,SUM(IF(a.MES = '2024-07',1,0)) AS JULIO	
				,SUM(IF(a.MES = '2024-08',1,0)) AS AGOSTO	
				,SUM(IF(a.MES = '2024-09',1,0)) AS SEPTIEMBRE	
				,SUM(IF(a.MES = '2024-10',1,0)) AS OCTUBRE	
				,SUM(IF(a.MES = '2024-11',1,0)) AS NOVIEMBRE	
				,SUM(IF(a.MES = '2024-12',1,0)) AS DICIEMBRE	
				, COUNT(*) AS TOTAL  
				FROM (
					(	
						SELECT  COALESCE(sucursales.ABREVIADO,'Capital' ) AS SUCURSAL
							, DATE_FORMAT(sorteo.FECHA,'%Y-%m') AS MES
							,sorteo.ID
						FROM sorteo
						LEFT JOIN maestro ON maestro.CLAVE = sorteo.CLAVE
						LEFT JOIN sucursales ON maestro.SUCURSAL = sucursales.CODIGO AND sucursales.CODIGO NOT IN (8,9,11,12,14)
						GROUP BY sorteo.ID
					)
					UNION ALL
					(	
						SELECT  COALESCE(sucursales.ABREVIADO,'Capital' ) AS SUCURSAL
							, DATE_FORMAT(sorteo_2024_Febrero.FECHA,'%Y-%m') AS MES
							,sorteo_2024_Febrero.ID
						FROM sorteo_2024_Febrero
						LEFT JOIN maestro ON maestro.CLAVE = sorteo_2024_Febrero.CLAVE
						LEFT JOIN sucursales ON maestro.SUCURSAL = sucursales.CODIGO AND sucursales.CODIGO NOT IN (8,9,11,12,14)
						GROUP BY sorteo_2024_Febrero.ID
					)
					UNION ALL
					(	
						SELECT  COALESCE(sucursales.ABREVIADO,'Capital' ) AS SUCURSAL
							, DATE_FORMAT(sorteo_2024_Abril.FECHA,'%Y-%m') AS MES
							,sorteo_2024_Abril.ID
						FROM sorteo_2024_Abril
						LEFT JOIN maestro ON maestro.CLAVE = sorteo_2024_Abril.CLAVE
						LEFT JOIN sucursales ON maestro.SUCURSAL = sucursales.CODIGO AND sucursales.CODIGO NOT IN (8,9,11,12,14)
						GROUP BY sorteo_2024_Abril.ID
					)		
					
				) a 
				GROUP BY a.SUCURSAL";

		return $this->db->query($sql)->result();
	}


	public function getSucursales(){
		
		$sql = "SELECT COALESCE(sucursales.ABREVIADO,'Capital') AS SUCURSAL
				FROM sorteo
				LEFT JOIN maestro ON maestro.CLAVE = sorteo.CLAVE
			    LEFT JOIN sucursales ON maestro.SUCURSAL = sucursales.CODIGO
			    GROUP BY COALESCE(sucursales.ABREVIADO,'Capital')";

		return $this->db->query($sql)->result();
	}


	public function getRegistrosByMesSucursal($mes,$sucursal){
		
		$sql = "SELECT  DATE_FORMAT(sorteo.FECHA,'%Y-%m') AS MES, COUNT(DISTINCT sorteo.ID) AS CANTIDAD 
				FROM sorteo
				LEFT JOIN maestro ON maestro.CLAVE = sorteo.CLAVE
			    LEFT JOIN sucursales ON maestro.SUCURSAL = sucursales.CODIGO
			    WHERE DATE_FORMAT(sorteo.FECHA,'%Y-%m') = '".$mes."'
			    	AND COALESCE(sucursales.ABREVIADO,'Capital' ) = '".$sucursal."'
			    GROUP BY MES";

		return $this->db->query($sql)->row();
	}

	public function getAdherentesByClave($CLAVE){
		$sql = "SELECT a.*, m.NRO_SOCIO, m.CLAVE 
				FROM adherent a
				JOIN maestro m ON a.CLAVE = m.CLAVE
				WHERE a.CLAVE = '".$CLAVE."' AND a.BAJA = '0000-00-00'
				GROUP BY a.ID
				ORDER BY a.ORDEN";

		return $this->db->query($sql)->result();
	}


	public function getAfilNuevByDNI($NRO_DOC){
		
		$mod_date = strtotime(date('Y-m-d')." - 15 days");
		$validez = date("Y-m-d",$mod_date);

		$sql = "SELECT ' ' AS CLAVE, DOCTITU AS NRO_DOC, APE AS APELLIDOS, NOM AS NOMBRES
				FROM afilnuev 
				WHERE ALTA > '".$validez."' AND DOCTITU = ".$NRO_DOC;

		return $this->db->query($sql)->row();
	}
	
}
?>
<?php
class General_md extends CI_Model
{
	function __construct()
	{
        // Call the Model constructor
		parent::__construct();
	}
	
	public function validarPermiso($url){

		$user_id = $this->session->userdata('user_id');

		$sql = "SELECT p.*, mo.url 
				FROM w_permiso p
				JOIN w_menu_option mo ON mo.id = p.menu_option_id
				WHERE p.user_id = ".$user_id." AND p.baja = 0 AND url = '".$url."'";
	
		$query = $this->db->query($sql)->result();

		if(count($query) > 0)
			return true;
		else{
			$this->session->set_flashdata('error_message', 'Usted no tiene permiso de acceso al sitio ingresado');
			redirect('inicio');	
		}
	}

	public function altaMenu($nombre,$icon,$orden){
		
		$data = array(									
							'nombre' => $nombre,
							'icon' => $icon,
							'orden' => $orden,
			);
		
		$this->db->insert('w_menu', $data);
		$menu_id = $this->db->insert_id();

		return $menu_id;		
	}

	public function getMenuByID($id){
		
		$query = $this->db		
		->select('w_menu.*')
		->where('w_menu.id',$id);
	
		$query = $this->db->get('w_menu');
		return $query->row();		
	}

	public function updateMenu($id,$nombre,$icon,$orden){
		
		$data = array(
			'nombre' => $nombre,
			'icon' => $icon,
			'orden' => $orden,
			);
		
		$this->db->where('id',$id);
		$resp = $this->db->update('w_menu', $data);		
		
		return $resp;
	}

	public function bajaMenu($id){
		
		$data = array(
			'baja' => 1
			);
		
		$this->db->where('id',$id);
		$resp = $this->db->update('w_menu', $data);		
		
		return $resp;
	}


	public function getAllMenu(){
		$query = $this->db		
		->select('*')		
		->where('w_menu.baja',0)
		->get('w_menu');
		return $query->result();
	}	

	public function	getMenuGroup($group_id){
		$query = $this->db		
		->select('w_menu_groups.*,w_menu.nombre AS nombre_grupo')		
		->join('w_menu','w_menu.id = w_menu_groups.menu_id','inner')
		->where('w_menu_groups.group_id',$group_id)
		->where('w_menu_groups.baja',0)
		->get('w_menu_groups');
		return $query->result();
	}	

	public function getAllMenuOption(){
		$query = $this->db		
		->select('w_menu_option.*,COALESCE(w_menu.nombre,"") AS menu_padre')	
		->join('w_menu','w_menu.id = w_menu_option.menu_id','left')	
		->where('w_menu_option.baja',0)
		->get('w_menu_option');
		return $query->result();
	}	


	public function altaMenuOption($menu_id,$nombre,$descripcion,$url,$orden){
		
		$data = array(									
							'menu_id' => $menu_id,
							'nombre' => $nombre,
							'descripcion' => $descripcion,
							'url' => $url,
							'orden' => $orden
			);
		
		$this->db->insert('w_menu_option', $data);
		$menu_id_option = $this->db->insert_id();

		return $menu_id_option;		
	}

	public function getMenuOptionByID($id){
		$query = $this->db		
		->select('w_menu_option.*,COALESCE(w_menu.nombre,"") AS menu_padre')	
		->join('w_menu','w_menu.id = w_menu_option.menu_id','left')	
		->where('w_menu_option.baja',0)
		->where('w_menu_option.id',$id)
		->get('w_menu_option');
		return $query->row();
	}

	public function updateMenuOption($id,$nombre,$descripcion,$url,$orden){
		
		$data = array(
			'nombre' => $nombre,
			'descripcion' => $descripcion,
			'url' => $url,
			'orden' => $orden,
			);
		
		$this->db->where('id',$id);
		$resp = $this->db->update('w_menu_option', $data);		
		
		return $resp;
	}

	public function bajaMenuOption($id){
		
		$data = array(
			'baja' => 1
			);
		
		$this->db->where('id',$id);
		$resp = $this->db->update('w_menu_option', $data);		
		
		return $resp;
	}

	public function deleteMenuAsignados($group_id){
		
		$this->db->where('group_id',$group_id);
		$resp = $this->db->delete('w_menu_groups');		
		
		return $resp;
	}

	public function altaMenugroup($group_id,$menu_id){
		
		$data = array(									
				'menu_id' => $menu_id,
				'group_id' => $group_id,
			);
		
		$this->db->insert('w_menu_groups', $data);
		$menu_groups_id = $this->db->insert_id();

		return $menu_groups_id;		
	}

	public function getAllAlerts(){
		$query = $this->db		
		->select('w_alerta.*
				, CONCAT(users.first_name," ",users.last_name) AS EMISOR
				, groups.description AS RECEPTORES')		
		->join('users','users.id = w_alerta.EMISOR_USER_ID','left')
		->join('groups','groups.id = w_alerta.RECEPTORES_GROUP_ID','left')
		->where('w_alerta.baja',0)
		->get('w_alerta');
		return $query->result();
	}	

	public function altaAlert($receptores_group_id,$emisor_user_id,$alerta){
		
		$data = array(									
				'RECEPTORES_GROUP_ID'  => $receptores_group_id,
				'EMISOR_USER_ID' => $emisor_user_id,
				'ALERTA' => $alerta,
				'user_id'  => $this->session->userdata('user_id')
			);
		
		$this->db->insert('w_alerta', $data);
		return $this->db->insert_id();		
	}

	public function bajaAlert($id){
		
		$data = array(
			'baja' => 1,
			'user_upd'  => $this->session->userdata('user_id'),
			'tmstmp_upd'  => date('Y-m-d'),
			);
		
		$this->db->where('ID',$id);
		$resp = $this->db->update('w_alerta', $data);		
		
		return $resp;
	}

	public function getAlertByID($id){
		
		$sql = "SELECT  g.name AS GRUPO_RECEPTOR
					, SUBSTRING(CONCAT(u.first_name,' ',u.last_name), 1, 15) AS EMISOR
					, u.profile_img AS EMISOR_IMG
					, DATE_FORMAT(a.tmstmp,'%d/%m/%Y %H:%i hs') AS FECHA	
					, SUBSTRING(a.ALERTA, 1, 35) AS SHORT_ALERT				
					, a.* 
				FROM w_alerta a
				JOIN groups g ON a.RECEPTORES_GROUP_ID = g.id 
				JOIN users u ON a.EMISOR_USER_ID = u.id 
				WHERE a.ID = ".$id." AND a.baja = 0";
	
		$query = $this->db->query($sql)->row();
		return $query;		
	}

	public function updateAlert($id,$receptores_group_id,$alerta){
		
		$data = array(
			'RECEPTORES_GROUP_ID'  => $receptores_group_id,
			'ALERTA' => $alerta,
			'user_upd'  => $this->session->userdata('user_id'),
			'tmstmp_upd'  => date('Y-m-d'),
			);
		
		$this->db->where('ID',$id);
		$resp = $this->db->update('w_alerta', $data);		
		
		return $resp;
	}

	public function getAlertsByUser($user_id){

		$sql = "SELECT  g.name AS GRUPO_RECEPTOR
					, SUBSTRING(CONCAT(u.first_name,' ',u.last_name), 1, 15) AS EMISOR
					, u.profile_img AS EMISOR_IMG
					, DATE_FORMAT(a.tmstmp,'%d/%m/%Y %H:%i hs') AS FECHA	
					, SUBSTRING(a.ALERTA, 1, 35) AS SHORT_ALERT				
					, a.* 
				FROM w_alerta a
				JOIN groups g ON a.RECEPTORES_GROUP_ID = g.id 
				JOIN users u ON a.EMISOR_USER_ID = u.id 
				WHERE a.RECEPTORES_GROUP_ID IN (SELECT group_id FROM users_groups WHERE user_id = ".$user_id.")
				AND a.baja = 0
				ORDER BY a.ID DESC";
	
		$query = $this->db->query($sql)->result();
		return $query;

	}

	public function updateAlertVisto($id){
		
		$sql = "UPDATE w_alerta SET VISTOS = CONCAT(COALESCE(VISTOS,''),'|',".$this->session->userdata('user_id').") WHERE ID = ".$id;
	
		$query = $this->db->query($sql);
		return $query;
	}

	public function altaSolicitudCambioPassword($usuario,$email,$descripcion){
		
		$data = array(									
							'usuario' => $usuario,
							'email' => $email,
							'descripcion' => $descripcion,
			);
		
		$this->db->insert('w_restart_password', $data);
		$id = $this->db->insert_id();

		return $id;		
	}

	public function getResetsPasswords(){
		$query = $this->db		
		->select('*')		
		->where('w_restart_password.baja',0)
		->get('w_restart_password');
		return $query->result();
	}	
	
	public function getTitularByDNI($NRO_DOC){
		$sql = "SELECT maestro.*
					,DATE_FORMAT(maestro.FECHA_AFIL,'%d/%m/%Y') AS FECHA_AFIL_DMA
					,SUBSTRING(TRIM(maestro.CLAVE),1,CHAR_LENGTH(TRIM(maestro.CLAVE)) - 2 ) AS NRO_DOC
					, COALESCE((IF(maestro.EMAIL = '',NULL,maestro.EMAIL)),c.EMAIL) AS EMAIL
					,c.TELEFONO 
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

	public function getAdherentesByClave($CLAVE){
		$sql = "SELECT a.*, m.NRO_SOCIO, m.CLAVE 
				FROM adherent a
				JOIN maestro m ON a.CLAVE = m.CLAVE
				WHERE a.CLAVE = '".$CLAVE."' AND a.BAJA = '0000-00-00'
				GROUP BY a.ID
				ORDER BY a.ORDEN";

		return $this->db->query($sql)->result();
	}

	public function getConvenioByShortCod($COD){
		$sql = "SELECT * FROM convenio WHERE COD_2 = '".$COD."'";

		return $this->db->query($sql)->row();
	}	

	public function getCartillaMedica(){

		$DB2 = $this->load->database('novati', TRUE);
		$query = $DB2		
		->select('*')		
		->where('ACTIVO',1)		
		->get('prestadores_web');
		return $query->result();	
	}

	public function getCartilla($especialidad,$sucursal){

		if($especialidad == 'TODAS' and $sucursal == 'TODAS')
			$condicion = '1 = 1';
		elseif($especialidad != 'TODAS' and $sucursal != 'TODAS')
			$condicion = 'ESPECIALID = "'.$especialidad.'" AND SUCURSAL = "'.$sucursal.'"';
		elseif($especialidad != 'TODAS' and $sucursal == 'TODAS')
			$condicion = 'ESPECIALID = "'.$especialidad.'"';
		elseif($especialidad == 'TODAS' and $sucursal != 'TODAS')
			$condicion = 'SUCURSAL = "'.$sucursal.'"';
		else
			$condicion = '1 = 1';
		

		$DB2 = $this->load->database('novati', TRUE);
		$query = $DB2		
		->select('*')		
		->where('ACTIVO',1)
		->where($condicion)		
		->get('prestadores_web');
		return $query->result();	
	}



	public function getCartillaPsicologia(){

		$DB2 = $this->load->database('novati', TRUE);
		$query = $DB2		
		->select('*')		
		->where('ACTIVO',1)	
		->where('ESPECIALID','PSICOLOGIA')		
		->get('prestadores_web');
		return $query->result();	
	}

	public function getEspecialidadesCartilla(){

		$DB2 = $this->load->database('novati', TRUE);
		$query = $DB2		
		->select('ESPECIALID AS ESPECIALIDAD')		
		->where('ACTIVO',1)		
		->group_by('ESPECIALID')
		->get('prestadores_web');
		return $query->result();	
	}


	public function getSucursalesCartilla(){

		$DB2 = $this->load->database('novati', TRUE);
		$query = $DB2		
		->select('SUCURSAL')		
		->where('ACTIVO',1)		
		->group_by('SUCURSAL')
		->get('prestadores_web');
		return $query->result();	
	}


	public function getVademecum(){
		$sql = "SELECT vademecu.*, TRIM(TRAILING '0' FROM a.LABORATO) AS LABORATORIO
				FROM vademecu
				left JOIN articulo a ON a.REGISTRO = vademecu.REGISTRO
				GROUP BY vademecu.ID";

		return $this->db->query($sql)->result();
	}


	public function getFarmacias(){

		$DB2 = $this->load->database('novati', TRUE);
		$query = $DB2		
		->select('*')	
		->where('activo',false)	
		->get('farmacias_web');
		return $query->result();	
	}

	public function getObligacionesCierre($CLAVE){
		
		$sql = "SELECT cie.ID
					,IF(cie.MES < 10,CONCAT('0',cie.MES),cie.MES) AS MES
					, cie.ANO
					, cie.CUOTA
					, cie.CLAVE
					, CONCAT(mae.APELLIDOS,' ',mae.NOMBRES) AS TITULAR
				FROM cierres cie
				JOIN maestro mae ON mae.CLAVE = cie.CLAVE
				WHERE cie.CLAVE = '".$CLAVE."' 
					AND cie.ANO >= DATE_FORMAT(CURRENT_TIMESTAMP,'%Y') - 1
					AND CONCAT(cie.ANO,'-',IF(cie.MES < 10,CONCAT('0',cie.MES),cie.MES)) >= DATE_FORMAT(IF(mae.ALTA > mae.FECHA_AFIL,mae.ALTA,mae.FECHA_AFIL),'%Y-%m')
					AND CONCAT(cie.ANO,'-',IF(cie.MES < 10,CONCAT('0',cie.MES),cie.MES)) <= DATE_FORMAT(CURRENT_TIMESTAMP,'%Y-%m')
				GROUP BY cie.ANO,cie.MES
				ORDER BY cie.ANO DESC, cie.MES DESC
				LIMIT 12";

		return $this->db->query($sql)->result();
	}

	public function getPagoPeriordo($CLAVE,$ANO,$MES){
		
		$sql = "SELECT ID, CLAVE, MES, ANO, IMPORTE, CBTE_CODIG, CONDICION 
				FROM ctasindi
				WHERE CONDICION = 'P' 
				    AND CBTE_CODIG IN (SELECT CODIGO FROM cbte_validos WHERE CUOTA = 1)
				    AND CLAVE = '".$CLAVE."'    
				    AND RECEP_FECH IS NOT NULL 
				    AND RECEP_FECH != ''
				    AND ANO = '".$ANO."'
				    AND IF(MES < 10,CONCAT('0',MES),MES) = '".$MES."'
				GROUP BY ID
				ORDER BY ANO DESC, MES DESC";

		return $this->db->query($sql)->row();
	}


	public function getTurnosAsignados($fecha){
		
		$sql = "SELECT 
					td.ID_TURNO  
					, IF(td.ORDEN > 0,td.ORDEN,NULL) AS ORDEN	
					, c.FECHA	
					, CONCAT(TRUNCATE(td.HORA / 3600,0) ,':', REPLACE( SUBSTR( (((td.HORA / 3600) - TRUNCATE(td.HORA / 3600,0)) ) * 60 , 1 , 2) ,'0.','00')) AS HORA
					, esp.DESCRIP AS ESPECIALIDAD	
					, prestado.PROFESION
					, prestado.DESCRIP AS PRESTADOR	
					, cm.DESCRIP AS SUCURSAL
					, td.APE_Y_NOM AS PACIENTE	
					, td.EDAD
					, td.SEXO		
					, TRIM(td.TELEFONO) AS TELEFONO	

				FROM turnos_deta td
				JOIN turnos_cabe c ON c.`ID` = td.`ID_CABE`
				LEFT JOIN especialidades esp ON esp.CODIGO = c.COD_ESPE 
				JOIN prestado ON prestado.CODIGO = c.COD_PRES
				JOIN cm ON cm.CODIGO = c.CM
				WHERE   c.FECHA = '".$fecha."'
					AND td.ID > 0
					AND ( SUBSTR(TRIM(td.TELEFONO),1,3) IN ('381','385') OR  SUBSTR(TRIM(td.TELEFONO),1,4) IN ('0381','0385'))
				GROUP BY td.id";

		return $this->db->query($sql)->result();
	}



	public function insert_pago(    $DNI
                                    ,$CLAVE
                                    ,$MES
                                    ,$ANO
                                    ,$MONTO
                                    ,$FECHA_PAGO
                                    ,$CUENTA
                                    ,$CBU
                                    ,$NRO_OPERACION
                                    ,$ORIGEN   ){
		
		$data = array(									
				'DNI' => $DNI,
				'CLAVE' => $CLAVE,
				'MES' => $MES,
				'ANO' => $ANO,
				'MONTO' => $MONTO,
				'FECHA_PAGO' => $FECHA_PAGO,
				'CUENTA' => $CUENTA,
				'CBU' => $CBU,
				'NRO_OPERACION' => $NRO_OPERACION,
				'ORIGEN' => $ORIGEN

			);
		
		$this->db->insert('TeleTurnos.pagos', $data);
		$id = $this->db->insert_id();

		return $id;		
	}


	public function getGrupoFamiliarByClave($clave){
		
		$sql = "(
					SELECT SUBSTRING(TRIM(CLAVE),1,CHAR_LENGTH(TRIM(m.CLAVE)) - 2 ) AS DNI, CONCAT(m.APELLIDOS,' ',m.NOMBRES) AS NOMBRE, m.EDAD
					FROM maestro m
					WHERE m.CLAVE = '".$clave."'
				)
				UNION ALL
				(
					SELECT a.NRODOC AS DNI, CONCAT(a.APELLIDOS,' ',a.NOMBRES) AS NOMBRE, a.EDAD
					FROM adherent a
					JOIN maestro b ON a.CLAVE = b.CLAVE
					WHERE a.CLAVE = '".$clave."' AND a.BAJA = '0000-00-00'
					GROUP BY a.ID
					ORDER BY a.ORDEN
				)";

		return $this->db->query($sql)->result();
	}												


	public function getEspecialidadesDisponibles(){

		$hoy = date('Y-m-d');
		
		$sql = "SELECT cabe.COD_ESPE, esp.DESCRIP,cabe.CM AS COD_CM, cm.NOMBRE AS DESCRIP_CM
				FROM turnos_cabe cabe
				JOIN turnos_deta deta ON cabe.ID = deta.ID_CABE
				JOIN prestado ON prestado.CODIGO = cabe.COD_PRES
				JOIN cm ON cm.CODIGO = cabe.CM
				JOIN especialidades esp ON esp.CODIGO = cabe.COD_ESPE
				WHERE   deta.CLAVE IS NULL 
					AND (cabe.FECHA > '".$hoy."' AND deta.HORA >= 32400)
					AND prestado.CODIGO NOT IN (SELECT CODIGO FROM w_prestador_NO_WEB) 
					AND prestado.WEB = 1 
					AND (deta.BLOQUEO = 0 OR deta.BLOQUEO IS NULL) 
					AND cabe.FECHA NOT IN (SELECT FECHA FROM feriados)
					AND IF((cabe.FECHA >= prestado.INAC_INI AND cabe.FECHA <= prestado.INAC_FIN),FALSE,TRUE)
					AND (prestado.baja = '0000-00-00' OR prestado.baja IS NULL) 
					AND cabe.COD_ESPE IS NOT NULL
					AND cabe.COD_ESPE != ''
					AND cabe.CM IS NOT NULL
					AND cabe.CM != ''
					AND esp.WEB = 1
				GROUP BY cabe.COD_ESPE,cabe.CM
				ORDER BY esp.DESCRIP,cm.DESCRIP";

		return $this->db->query($sql)->result();
	}												

	public function getTurnosLibres($ESPECIALIDAD,$CM){

		$timestampActual = time();

		// Obtener el timestamp de medianoche de hoy
		$inicioDelDia = strtotime(date('Y-m-d'));

		// Calcular la cantidad de segundos transcurridos desde medianoche
		$segundosAhora = $timestampActual - $inicioDelDia;

		$sql = "SELECT 
				 deta.ID_TURNO 
				 ,prestado.DESCRIP AS PRESTADOR
				 ,DATE_FORMAT(cabe.FECHA,'%d-%m-%Y') AS FECHA_DMA	
				 ,CONCAT(TRUNCATE(deta.HORA / 3600,0) ,':', REPLACE( SUBSTR( (((deta.HORA / 3600) - TRUNCATE(deta.HORA / 3600,0)) ) * 60 , 1 , 2) ,'0.','00')) AS HORA_MIN
				 ,cabe.COD_ESPE

				FROM turnos_cabe cabe
				JOIN turnos_deta deta ON cabe.ID = deta.ID_CABE
				JOIN prestado ON prestado.CODIGO = cabe.COD_PRES
				WHERE cabe.CM = '".$CM."' AND deta.CLAVE IS NULL 
					AND (
							(cabe.FECHA > '".date('Y-m-d')."' AND deta.HORA >= 32400)
							OR
							(cabe.FECHA = '".date('Y-m-d')."' AND deta.HORA > ".$segundosAhora.")
						)
					AND cabe.COD_ESPE = '".$ESPECIALIDAD."' 
					
					AND prestado.CODIGO NOT IN (SELECT CODIGO FROM w_prestador_NO_WEB) 
					AND prestado.WEB = 1 
					AND (deta.BLOQUEO = 0 OR deta.BLOQUEO IS NULL) 
					AND cabe.FECHA NOT IN (select FECHA from feriados)
					AND cabe.FECHA != '2024-12-31'
					AND IF((cabe.FECHA >= prestado.INAC_INI AND cabe.FECHA <= prestado.INAC_FIN),FALSE,TRUE)
					AND (prestado.baja = '0000-00-00' OR prestado.baja IS NULL) 
				GROUP BY prestado.DESCRIP,FLOOR( RAND() * (4-1) + 1)
				ORDER BY cabe.FECHA,deta.HORA
				LIMIT 10";

		return $this->db->query($sql)->result();
	}

	public function getTurnoByID($ID_TURNO){
		$sql = "SELECT 
				 prestado.DESCRIP AS PRESTADOR
				 ,deta.* 
				 ,cabe.FECHA	
				 ,DATE_FORMAT(cabe.FECHA,'%d/%m/%Y') AS FECHA_DMA
				 ,CONCAT(TRUNCATE(deta.HORA / 3600,0) ,':', REPLACE( SUBSTR( (((deta.HORA / 3600) - TRUNCATE(deta.HORA / 3600,0)) ) * 60 , 1 , 2) ,'0.','00')) AS HORA_MIN
				 ,esp.DESCRIP AS ESPECIALIDAD
				FROM turnos_cabe cabe
				JOIN turnos_deta deta ON cabe.ID = deta.ID_CABE
				JOIN prestado ON prestado.CODIGO = cabe.COD_PRES
				LEFT JOIN especialidades esp ON esp.CODIGO = cabe.COD_ESPE 
				WHERE deta.ID_TURNO = ".$ID_TURNO."
				GROUP BY deta.ID_TURNO 
				ORDER BY deta.HORA";

		return $this->db->query($sql)->row();
	}

	public function getReservasTurnoByCLAVE($CLAVE){
		$sql = "SELECT 
				  deta.ID_TURNO 
				 ,prestado.DESCRIP AS PRESTADOR
				 ,prestado.PROFESION 				 
				 ,cabe.FECHA	
				 ,DATE_FORMAT(cabe.FECHA,'%d/%m/%Y') AS FECHA_DMA
				 ,CONCAT(TRUNCATE(deta.HORA / 3600,0) ,':', REPLACE( SUBSTR( (((deta.HORA / 3600) - TRUNCATE(deta.HORA / 3600,0)) ) * 60 , 1 , 2) ,'0.','00')) AS HORA_MIN
				 ,deta.APE_Y_NOM AS PACIENTE
				 ,deta.ID AS DNI
				FROM turnos_cabe cabe
				JOIN turnos_deta deta ON cabe.ID = deta.ID_CABE
				JOIN prestado ON prestado.CODIGO = cabe.COD_PRES
				WHERE deta.CLAVE = '".$CLAVE."'
					AND cabe.FECHA >= '".date('Y-m-d')."' 
				GROUP BY deta.ID_TURNO 
				ORDER BY cabe.FECHA,deta.HORA";

		return $this->db->query($sql)->result();
	}	

	public function updateTurnosDetalle( $ID_TURNO
										 ,$CLAVE
										 ,$CONVENIO
										 ,$ADHERENTE
										 ,$TIPO_ID
										 ,$ID
										 ,$NACIMIENTO
										 ,$EDAD
										 ,$SEXO
										 ,$APE_Y_NOM
										 ,$APELLIDOS
										 ,$NOMBRES
										 ,$TELEFONO
										 ,$ORIGEN
										 ,$FECH_ASIG
										 ,$HORA_ASIG ){

		$data = array(									
			'CLAVE' => $CLAVE,
			'CONVENIO' => $CONVENIO,
			'ADHERENTE' => $ADHERENTE,
			'TIPO_ID' => $TIPO_ID,
			'ID' => $ID,
			'NACIMIENTO' => $NACIMIENTO,
			'EDAD' => $EDAD,
			'SEXO' => $SEXO,
			'APE_Y_NOM' => substr($APE_Y_NOM, 0, 30),
			'APELLIDOS' => substr($APELLIDOS, 0, 15),
			'NOMBRES' => substr($NOMBRES, 0, 20),
			'TELEFONO' => $TELEFONO,
			'ORIGEN' => $ORIGEN,
			'FECH_ASIG' => $FECH_ASIG,
			'HORA_ASIG' => $HORA_ASIG,
			'TIPO' => 'W',
			);
		
		$this->db->where('ID_TURNO',$ID_TURNO);		
		$resp = $this->db->update('turnos_deta', array_filter($data));		
		
		return $resp;		
	}

	public function bajaTurnosDetalle( $ID_TURNO ){

		$data = array(									
			'CLAVE' => null,
			'ORDEN' => null,
			'DIG_VERIF' => null,
			'CONVENIO' => null,
			'ADHERENTE' => null,
			'TIPO_ID' => null,
			'ID' => null,
			'NACIMIENTO' => null,
			'EDAD' => null,
			'SEXO' => null,
			'APE_Y_NOM' => null,
			'TELEFONO' => null,
			'TIPO' => 'I',
			'ORIGEN' => '',
			);
		
		$this->db->where('ID_TURNO',$ID_TURNO);		
		$resp = $this->db->update('turnos_deta', $data);		
		
		return $resp;		
	}

	public function bajaTurnoReserva( $ID_TURNO ){

		$data = array(									
			'baja' => 1,
			'tmstmp_upd'  => date('Y-m-d')
			);
		
		$this->db->where('ID_TURNO',$ID_TURNO);		
		$resp = $this->db->update('w_turno_reserva', $data);		
		
		return $resp;		
	}

	public function insertTurnoReserva($DNI,$PACIENTE,$ID_TURNO,$CLAVE,$ORIGEN){
		
		$data = array(									
			'DNI' => $DNI,
			'PACIENTE' => $PACIENTE,
			'ID_TURNO' => $ID_TURNO,
			'CLAVE' => $CLAVE,
			'ORIGEN' => $ORIGEN
			);
		
		$this->db->insert('w_turno_reserva', array_filter($data) );
		return $this->db->insert_id();			

	}	




	public function getEspecialidadesNOWeb(){

		$sql = "SELECT esp.CODIGO, esp.DESCRIP AS ESPECIALIDAD, WEB_MSG AS MENSAJE
				FROM sanber.especialidades esp 
				WHERE esp.WEB != 1";

		return $this->db->query($sql)->result();
	}
	
}
?>
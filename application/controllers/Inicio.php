<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inicio extends MY_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */

    public function __construct() {
        parent::__construct();
    	$this->load->model('general_md');	        
    	$this->load->model('user_md');	        	        
    }


	public function index()
	{

		if( $this->session->userdata('username') == 'ANINA' OR $this->session->userdata('username') == 'YFERREIRA' OR $this->session->userdata('username') == 'ALEARYE' )
			redirect('club/abm_socio');

		if( $this->session->userdata('username') == 'ssantucho' OR $this->session->userdata('username') == 'firiarte' )
			redirect('informe/mostrar');		
		//$data["plantilla"] = $this->load->view('panel_vw', null , true);		
		$data["resets_passwords"] = $this->general_md->getResetsPasswords();
		$data["jscript"] = $this->load->view('js_panel_vw', null, true);
		$this->load->view('panel_vw', $data );
	}

	public function logout()
	{
		$this->ion_auth->logout();
		redirect('welcome');
	}

	public function editprofile()
	{
		//$this->load->view('editprofile_vw');
		$datos['user_id'] = $this->session->userdata('user_id');
		$data["plantilla"] = $this->load->view('editprofile_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_editprofile_vw', null, true);
		$this->load->view('panel_vw', $data );			
	}

	public function changepassword(){	

		$datos['user_id'] = $this->session->userdata('user_id');
		$data["plantilla"] = $this->load->view('changepassword_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_changepassword_vw', null, true);
		$this->load->view('panel_vw', $data );	

	}

	public function usuarios()
	{
		$this->general_md->validarPermiso('inicio/usuarios');
				
		$datos['users'] = $this->user_md->get_all();
		$data["plantilla"] = $this->load->view('user_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_user_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function adm_menu()
	{
		$this->general_md->validarPermiso('inicio/adm_menu');
			
		$datos['menus'] = $this->general_md->getAllMenu();

		$data["plantilla"] = $this->load->view('menu_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_menu_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function nuevo_menu()
	{
		//$datos["icons"] = $this->general_md->getIcons();
		$data["plantilla"] = $this->load->view('new_menu_vw', null , true);
		$data["jscript"] = $this->load->view('js_menu_vw', null, true);
		$this->load->view('panel_vw', $data );	
	}			

	public function guardar_menu()
	{
		$nombre = $this->input->post('nombre');
		$icon = $this->input->post('icon');
		$orden = $this->input->post('orden');

		$menu_id = $this->general_md->altaMenu($nombre,$icon,$orden);
		if($menu_id > 0)
			$this->session->set_flashdata('ok_message', 'Menú guardado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo guardar el menú.');
		
		redirect('inicio/adm_menu');	
	}

	public function editar_menu($id)
	{
		$datos["menu"] = $this->general_md->getMenuByID($id);
		$data["plantilla"] = $this->load->view('edit_menu_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_menu_vw', null, true);
		$this->load->view('panel_vw', $data );	
	}

	public function actualizar_menu()
	{
		$id = $this->input->post('hd_menu_id');
		$nombre = $this->input->post('nombre');
		$icon = $this->input->post('icon');
		$orden = $this->input->post('orden');

		$resp = $this->general_md->updateMenu($id,$nombre,$icon,$orden);
		if($resp)
			$this->session->set_flashdata('ok_message', 'Menú modificado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo modificar el menú.');
		
		redirect('inicio/adm_menu');	
	}

	public function borrar_menu($id)
	{
		$resp = $this->general_md->bajaMenu($id);
		if($resp)
			$this->session->set_flashdata('ok_message', 'Menú eliminado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo eliminar el menú.');
		
		redirect('inicio/adm_menu');	
	}


	public function adm_menu_option()
	{
		$this->general_md->validarPermiso('inicio/adm_menu_option');
			
		$datos["groups"] = $this->user_md->groups();
		$datos['menus_option'] = $this->general_md->getAllMenuOption();

		$data["plantilla"] = $this->load->view('menu_option_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_menu_option_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function nuevo_menu_option()
	{
		$datos['menus'] = $this->general_md->getAllMenu();
		$data["plantilla"] = $this->load->view('new_menu_option_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_menu_option_vw', null, true);
		$this->load->view( 'panel_vw', $data );	
	}			

	public function guardar_menu_option()
	{
		$menu_id = $this->input->post('menu_id');
		$nombre = $this->input->post('nombre');
		$descripcion = $this->input->post('descripcion');
		$url = $this->input->post('url');
		$orden = $this->input->post('orden');

		$menu_id = $this->general_md->altaMenuOption($menu_id,$nombre,$descripcion,$url,$orden);
		if($menu_id > 0)
			$this->session->set_flashdata('ok_message', 'Opción guardada correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo guardar la opción menú.');
		
		redirect('inicio/adm_menu_option');	
	}

	public function editar_menu_option($id)
	{
		$datos['menus'] = $this->general_md->getAllMenu();
		$datos["menu_option"] = $this->general_md->getMenuOptionByID($id);		
		$data["plantilla"] = $this->load->view('edit_menu_option_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_menu_option_vw', null, true);
		$this->load->view( 'panel_vw', $data );		
	}

	public function actualizar_menu_option()
	{
		$id = $this->input->post('hd_menu_option_id');
		$nombre = $this->input->post('nombre');
		$descripcion = $this->input->post('descripcion');
		$url = $this->input->post('url');
		$orden = $this->input->post('orden');

		$resp = $this->general_md->updateMenuOption($id,$nombre,$descripcion,$url,$orden);
		if($resp)
			$this->session->set_flashdata('ok_message', 'Opción de Menú modificada correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo modificar la opción menú.');
		
		redirect('inicio/adm_menu_option');	
	}

	public function borrar_menu_option($id)
	{
		$resp = $this->general_md->bajaMenuOption($id);
		if($resp)
			$this->session->set_flashdata('ok_message', 'Opción de Menú eliminada correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo eliminar la opción menú.');
		
		redirect('inicio/adm_menu_option');	
	}

	public function menu_groups()
	{
		$this->general_md->validarPermiso('inicio/menu_groups');
		
		$datos["groups"] = $this->user_md->groups();

		$data["plantilla"] = $this->load->view('menu_group_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_menu_group_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function ajax_get_menu_group()
	{	
		$group_id = $this->input->post('group_id');
		$datos['menus'] = $this->general_md->getAllMenu();
		$datos['menus_asignados'] = $this->general_md->getMenuGroup($group_id);

		echo $this->load->view('menu_group_ajax_vw', $datos , true);

	}

	public function guardar_menu_group()
	{	
		$group_id = $this->input->post('group');
		$this->general_md->deleteMenuAsignados($group_id);
		$menus = $this->input->post('menu_group[]');
		if($menus){
			for ($i=0; $i < count($menus) ; $i++) { 
				$this->general_md->altaMenugroup($group_id,$menus[$i]);
			}
		}

		$this->session->set_flashdata('ok_message', 'Las asignaciones se realizaron correctamente!');
		redirect('inicio/menu_groups');	
	}

	public function alerts()
	{
		$this->general_md->validarPermiso('inicio/alerts');
			
		$datos['alerts'] = $this->general_md->getAllAlerts();

		$data["plantilla"] = $this->load->view('alerts_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_alerts_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function nuevo_alert()
	{
		$datos["groups"] = $this->user_md->groups();
		$data["plantilla"] = $this->load->view('new_alert_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_alerts_vw', null, true);
		$this->load->view('panel_vw', $data );	
	}			

	public function guardar_alert()
	{
		$receptores_group_id = $this->input->post('group');
		$emisor_user_id = $this->session->userdata('user_id');
		$alerta = $this->input->post('mensaje');

		$alert_id = $this->general_md->altaAlert($receptores_group_id,$emisor_user_id,$alerta);
		if($alert_id > 0)
			$this->session->set_flashdata('ok_message', 'Alerta emitida correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo emitir la alerta.');
		
		redirect('inicio/alerts');	
	}

	public function editar_alert($id)
	{
		$datos["groups"] = $this->user_md->groups();
		$datos["alert"] = $this->general_md->getAlertByID($id);
		$data["plantilla"] = $this->load->view('edit_alert_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_alerts_vw', null, true);
		$this->load->view('panel_vw', $data );	
	}

	public function actualizar_alert()
	{
		$id = $this->input->post('hd_alert_id');
		$receptores_group_id = $this->input->post('group');
		$alerta = $this->input->post('mensaje');

		$resp = $this->general_md->updateAlert($id,$receptores_group_id,$alerta);
		if($resp)
			$this->session->set_flashdata('ok_message', 'Alerta modificada correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo modificar la Alerta.');
		
		redirect('inicio/alerts');	
	}

	public function borrar_alert($id)
	{
		$resp = $this->general_md->bajaAlert($id);
		if($resp)
			$this->session->set_flashdata('ok_message', 'Alerta eliminada correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo eliminar la alerta.');
		
		redirect('inicio/alerts');	
	}

	public function message()
	{
		$id = $this->input->post('hd_alert_id');
		$this->general_md->updateAlertVisto($id);
		$datos["alert"] = $this->general_md->getAlertByID($id);
		$data["plantilla"] = $this->load->view('read_alert_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_alerts_vw', null, true);
		$this->load->view('panel_vw', $data );	
	}

	public function allmessages()
	{
		$datos["alerts"] = $this->general_md->getAlertsByUser($this->session->userdata('user_id'));
		$data["plantilla"] = $this->load->view('read_all_alerts_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_alerts_vw', null, true);
		$this->load->view('panel_vw', $data );	
	}



  function mail(){
//  	echo base_url();
  //	die();
        // Load PHPMailer library
        $this->load->library('my_phpmailer');
        
		$asunto = "ASUNTO TEST";

		$message = "<br><br>No conteste este mail, ante cualquier duda póngase en contacto con la Dirección de Ganadería.<br><br>Saludos atte.<br><br><b>Dirección de Ganadería</b><br>Córdoba 1039 - Planta Baja<br>Tel.: 54 (0381) 4210736<br>E-mail: ganaderia@producciontucuman.gob.ar";

		$mail = new PHPMailer;
		$mail->SMTPDebug  = 1;
		$mail->isSMTP();										// Set mailer to use SMTP
		$mail->Host = 'smtp.gmail.com';					// Specify main and backup server
		$mail->SMTPAuth = true;									// Enable SMTP authentication
		$mail->SMTPSecure = "tsl";
		$mail->Port = 587;	
		$mail->Username = 'lopezmiguelezequiel@gmail.com';			// SMTP username
		$mail->Password = 'Bcd34186217';					// SMTP password

		$mail->From = "lopezmiguelezequiel@gmail.com";
		$mail->FromName = "test";
		
		$mail->AddAddress("lopezmiguelezequiel@gmail.com");				// Add a recipient To

		$mail->WordWrap = 50;									// Set word wrap to 50 characters
		$mail->isHTML(true);									// Set email format to HTML
		$mail->CharSet = 'UTF-8';

		$fecha = new DateTime();
		$fecha_string = $fecha->format('d/m/Y H:i:s');

		$mail->Subject = $asunto.' -Test Fecha - '.$fecha_string;
		$mail->Body = $message;
		$mail->AltBody = $message;

		$estadoEnvio = $mail->Send();
		var_dump($estadoEnvio);
    }
		
    public function test(){
		//$this->load->view('test_vw');
		//echo date('H:i');
		//require_once ('vendor/autoload.php'); // if you use Composer
		require_once('application/third_party/ultramsg.php'); // if you download ultramsg.class.php
/*
		$ultramsg_token="g78av5ram4qh9q00"; // Ultramsg.com token
		$instance_id="instance40828"; // Ultramsg.com instance id
		$client = new UltraMsg\WhatsAppApi($ultramsg_token,$instance_id);

		$to="+543815449544"; 
		$body="Hello world"; 
		$api=$client->sendChatMessage($to,$body);
		var_dump($api);
	*/	

		$params=array(
		'token' => 'g78av5ram4qh9q00',
		'to' => '+543816258245',
		'body' => 'Hola'
		);
		$curl = curl_init();
		curl_setopt_array($curl, array(
		  CURLOPT_URL => "https://api.ultramsg.com/instance40828/messages/chat",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_SSL_VERIFYHOST => 0,
		  CURLOPT_SSL_VERIFYPEER => 0,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "POST",
		  CURLOPT_POSTFIELDS => http_build_query($params),
		  CURLOPT_HTTPHEADER => array(
		    "content-type: application/x-www-form-urlencoded"
		  ),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}	
		
    }


	public function test_excel(){

		$this->load->library('Excel');
		$objReader = PHPExcel_IOFactory::createReader('Excel2007');
		//Cargamos el template
		$objPHPExcel = $objReader->load("application/modules/farmacia/templates/template_rendicion.xlsx");

		$title = 'TEST';
		
		$estilo_celda =     array(
        	'fill' => array(
	            'type' => PHPExcel_Style_Fill::FILL_SOLID,
	            'color' => array('rgb' => 'FFFFFF'),
        	),
            'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN,
	              ),
            ),        	
    	);

		$estilo_celda_negra = array(
        	'fill' => array(
	            'type' => PHPExcel_Style_Fill::FILL_SOLID,
	            'color' => array('rgb' => '000000'),
        	),	
            'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN,
	              ),
            ),        			
		    'font'  => array(
		        'bold'  => true,
		        'color' => array('rgb' => 'FFFFFF'),
		        'size'  => 10,
		        'name'  => 'Verdana'
	    ));

		$estilo_celda_gris = array(
        	'fill' => array(
	            'type' => PHPExcel_Style_Fill::FILL_SOLID,
	            'color' => array('rgb' => 'cccccc'),
        	),	
            'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN,
	              ),
            ),        			
		    'font'  => array(
		        'bold'  => true,
		        'color' => array('rgb' => '000000'),
		        'size'  => 9,
		        'name'  => 'Verdana'
	    ));

		/* 1ra SOLAPA */
		$objPHPExcel->setActiveSheetIndex(0);		


		$objPHPExcel->getActiveSheet()->setCellValue('A4', 'Generado el día '.date("d-m-Y").' a las '.date("H:i").' hs');
		$objPHPExcel->getActiveSheet()->setCellValue('A5', 'Cantidad de Items: ');
		$objPHPExcel->getActiveSheet()->setCellValue('A6', 'REPORTE DE MEDICAMENTOS ABSORBIDOS');



					

		$objPHPExcel->setActiveSheetIndex(0);
		// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.		
		
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="01simple.xlsx"');
		header('Cache-Control: max-age=0');
		//header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		
		
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');

	}

	public function info(){
		$this->load->library('Excel');
		$objPHPExcel = new PHPExcel();

		// Set document properties
		$objPHPExcel->getProperties()->setCreator("Maarten Balliauw")
									 ->setLastModifiedBy("Maarten Balliauw")
									 ->setTitle("Office 2007 XLSX Test Document")
									 ->setSubject("Office 2007 XLSX Test Document")
									 ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
									 ->setKeywords("office 2007 openxml php")
									 ->setCategory("Test result file");


		// Add some data
		$objPHPExcel->setActiveSheetIndex(0)
		            ->setCellValue('A1', 'Hello')
		            ->setCellValue('B2', 'world!')
		            ->setCellValue('C1', 'Hello')
		            ->setCellValue('D2', 'world!');

		// Miscellaneous glyphs, UTF-8
		$objPHPExcel->setActiveSheetIndex(0)
		            ->setCellValue('A4', 'Miscellaneous glyphs')
		            ->setCellValue('A5', 'éàèùâêîôûëïüÿäöüç');

		// Rename worksheet
		$objPHPExcel->getActiveSheet()->setTitle('Simple');


		// Set active sheet index to the first sheet, so Excel opens this as the first sheet
		$objPHPExcel->setActiveSheetIndex(0);


		// Redirect output to a client’s web browser (Excel5)
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="01simple.xls"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');

		// If you're serving to IE over SSL, then the following may be needed
		header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
		header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header ('Pragma: public'); // HTTP/1.0

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$objWriter->save('php://output');

	}
}
?>
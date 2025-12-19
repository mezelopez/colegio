<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumno extends MY_Controller {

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
    	$this->load->model('alumno_md');		
    	$this->load->model('plan/plan_md');		
    	$this->load->model('evaluacion/evaluacion_md');		
    	$this->load->model('general_md');		
    	$this->load->model('user_md');		
    	$this->load->model('ion_auth_model');		
    }    


	public function legajos()
	{
		$this->general_md->validarPermiso('alumno/legajos');
				
		$datos['alumnos'] = $this->alumno_md->getAll();
		$data["plantilla"] = $this->load->view('legajos_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_legajos_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}
	
	public function boletin()
	{
		$this->general_md->validarPermiso('alumno/boletin');
				
		$datos['alumnos'] = $this->alumno_md->getAll();
		$data["plantilla"] = $this->load->view('boletin_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_boletin_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function novedades()
	{
		$this->general_md->validarPermiso('alumno/novedades');
				

		$data["plantilla"] = '<center><h3>En desarrollo...</h3></center>';
		$this->load->view('panel_vw', $data );		
	}

	public function titulos()
	{
		$this->general_md->validarPermiso('alumno/titulos');
				

		$data["plantilla"] = '<center><h3>En desarrollo...</h3></center>';
		$this->load->view('panel_vw', $data );		
	}

	public function asistencia()
	{
		$this->general_md->validarPermiso('alumno/asistencia');
				

		$data["plantilla"] = '<center><h3>En desarrollo...</h3></center>';
		$this->load->view('panel_vw', $data );		
	}

	public function nuevo_alumno(){

		$this->general_md->validarPermiso('alumno/legajos');
		
		$data["plantilla"] = $this->load->view('nuevo_alumno_vw', null , true);
		$data["jscript"] = $this->load->view('js_legajos_vw', null, true);
		$this->load->view('panel_vw', $data );	

	}


	public function guardar_alumno()
	{				
		$code = $this->createRandomCode();
		$nombre = $this->input->post('nombre');
		$apellido = $this->input->post('apellido');
		$dni = $this->input->post('dni');
		$fechanac = $this->input->post('fechanac');
		$curso = $this->input->post('curso');
		$fechaing = $this->input->post('fechaing');
		$email = $this->input->post('email');
		$telefono = $this->input->post('telefono');
		$grupo_sanguineo = $this->input->post('grupo_sanguineo');
		$genero = $this->input->post('genero');
		$domicilio = $this->input->post('domicilio');
		$observaciones_salud = $this->input->post('observaciones_salud');
		$t1_apeynom = $this->input->post('t1_apeynom');
		$t1_parentesco = $this->input->post('t1_parentesco');
		$t1_email = $this->input->post('t1_email');
		$t1_telefono = $this->input->post('t1_telefono');
		$t1_domicilio = $this->input->post('t1_domicilio');
		$t2_apeynom = $this->input->post('t2_apeynom');
		$t2_parentesco = $this->input->post('t2_parentesco');
		$t2_email = $this->input->post('t2_email');
		$t2_telefono = $this->input->post('t2_telefono');
		$t2_domicilio = $this->input->post('t2_domicilio');
		
		$alumno_id = $this->alumno_md->insertAlumno( $code 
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
													,$t2_domicilio	);		

		if($alumno_id)
			$this->session->set_flashdata('ok_message', 'Alumno guardado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo guardar el alumno.');
		
		redirect('alumno/legajos');	
	
	}

	public function editar_alumno($id)	{	

		$datos['alumno'] = $this->alumno_md->getByID($id);

		$data["plantilla"] = $this->load->view('editalumno_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_legajos_vw', null, true);
		$this->load->view('panel_vw', $data );	

	}

	public function actualizar_alumno()
	{		
		$alumno_id = $this->input->post('alumno_id');
		$nombre = $this->input->post('nombre');
		$apellido = $this->input->post('apellido');
		$dni = $this->input->post('dni');
		$fechanac = $this->input->post('fechanac');
		$curso = $this->input->post('curso');
		$fechaing = $this->input->post('fechaing');
		$email = $this->input->post('email');
		$telefono = $this->input->post('telefono');
		$grupo_sanguineo = $this->input->post('grupo_sanguineo');
		$genero = $this->input->post('genero');
		$domicilio = $this->input->post('domicilio');
		$observaciones_salud = $this->input->post('observaciones_salud');
		$t1_apeynom = $this->input->post('t1_apeynom');
		$t1_parentesco = $this->input->post('t1_parentesco');
		$t1_email = $this->input->post('t1_email');
		$t1_telefono = $this->input->post('t1_telefono');
		$t1_domicilio = $this->input->post('t1_domicilio');
		$t2_apeynom = $this->input->post('t2_apeynom');
		$t2_parentesco = $this->input->post('t2_parentesco');
		$t2_email = $this->input->post('t2_email');
		$t2_telefono = $this->input->post('t2_telefono');
		$t2_domicilio = $this->input->post('t2_domicilio');	
		
		$resp = $this->alumno_md->updateAlumno(  $alumno_id	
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
												,$t2_domicilio	);		

		if($resp)
			$this->session->set_flashdata('ok_message', 'Alumno actualizado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo actualizar al alumno.');
		
		redirect('alumno/legajos');			
		
	}

	public function borrar_alumno($id)
	{				
		$resp = $this->alumno_md->bajaAlumno($id);
		if($resp)
			$this->session->set_flashdata('ok_message', 'Alumno eliminado correctamente!');
		else	
			$this->session->set_flashdata('error_message', 'No se pudo eliminar al alumno.');
		
		redirect('alumno/legajos');		
	}

	public function PDF_Boletin($id){
        // Se carga la libreria fpdf
        $this->load->library('pdf');              
        // Creacion del PDF
        $this->pdf = new Pdf();
        // Agregamos una página
        
        $this->pdf->AddPage('A', array(210, 210));
        // Define el alias para el número de página que se imprimirá en el pie
        $this->pdf->AliasNbPages();

        /* Se define el titulo, márgenes izquierdo, derecho y
         * el color de relleno predeterminado
         */
        $this->pdf->SetTitle(utf8_decode('Boletín de Calificaciones'));
        $this->pdf->SetLeftMargin(10);        
        $this->pdf->SetRightMargin(10);   
        $this->pdf->SetAutoPageBreak(true);     
        $this->pdf->SetFillColor(200,200,200);  

		$this->pdf->Line(8,7,203,7);
		$this->pdf->Image('img/logos/logoCSIL_Transparent.png',10,8,40);

		$alumno = $this->alumno_md->getByID($id);
		$anio = date('Y');

		$this->pdf->SetFont('Arial','B',6);
		
		$this->pdf->Cell(190,5,utf8_decode('FECHA de CONSULTA: '.date('d-m-Y')),'',0,'R',0);    			
		$this->pdf->Ln(5); 		
		$this->pdf->SetFont('Arial','B',18);			
		$this->pdf->Cell(45,5,utf8_decode(''),'',0,'C',0);    			
		$this->pdf->Cell(145,5,utf8_decode('Boletín de Calificaciones'),'',0,'L',0);    			
		$this->pdf->Line(55,22,200,22);


		if($alumno){
			$this->pdf->Ln(10); 		
			$this->pdf->SetFont('Arial','B',12);		
			$this->pdf->Cell(45,6,utf8_decode(''),'',0,'C',0);    			
			$this->pdf->SetTextColor(150,150,150);  
			$this->pdf->Cell(27,6,utf8_decode('ALUMNO/A: '),'',0,'R',0);    			
			$this->pdf->SetTextColor(0,0,0);  
			$this->pdf->Cell(118,6,utf8_decode($alumno->apellido.', '.$alumno->nombre),'',0,'L',0);    				   
			$this->pdf->Ln(6); 		
			$this->pdf->Cell(45,6,utf8_decode(''),'',0,'C',0);    			
			$this->pdf->SetTextColor(150,150,150);  
			$this->pdf->Cell(27,6,utf8_decode('N° DNI: '),'',0,'R',0);    			
			$this->pdf->SetTextColor(0,0,0);  
			$this->pdf->Cell(40,6,utf8_decode($alumno->dni),'',0,'L',0);    					
			$this->pdf->Cell(48,6,utf8_decode(''),'',0,'C',0);    			
			$this->pdf->SetFont('Arial','',8);		
			$this->pdf->Cell(30,6,utf8_decode('PERIODO LECTIVO'),'TLR',0,'C',1);    			
			
			$this->pdf->SetFont('Arial','B',12);		
			$this->pdf->Ln(6); 		
			$this->pdf->Cell(45,6,utf8_decode(''),'',0,'C',0);    			
			$this->pdf->SetTextColor(150,150,150);  
			$this->pdf->Cell(27,6,utf8_decode('CURSO: '),'',0,'R',0);    			
			$this->pdf->SetTextColor(0,0,0);  
			$this->pdf->Cell(88,6,utf8_decode($alumno->curso.'° AÑO'),'',0,'L',0);    					
			$this->pdf->SetFont('Arial','B',12);		
			$this->pdf->Cell(30,6,utf8_decode($anio),'BLR',0,'C',0);    						

			$this->pdf->Line(8,50,203,50);
			$this->pdf->Ln(18); 		
			$this->pdf->SetFont('Arial','B',8);		
			$this->pdf->Cell(55,6,utf8_decode(' ASIGNATURAS'),'TBLR',0,'L',1);    	
			$this->pdf->Cell(25,6,utf8_decode('1° Trimestre'),'TBLR',0,'C',1);    	
			$this->pdf->Cell(25,6,utf8_decode('2° Trimestre'),'TBLR',0,'C',1);    	
			$this->pdf->Cell(25,6,utf8_decode('3° Trimestre'),'TBLR',0,'C',1);    	
			$this->pdf->Cell(30,6 ,utf8_decode('Nota FINAL ANUAL'),'TBLR',0,'C',1); 
			$this->pdf->Cell(30,6,utf8_decode('DICIEMBRE'),'TBLR',0,'C',1);    	   	
			
			$this->pdf->Ln(6); 		
			
			$asignaturas = $this->plan_md->getByCurso($alumno->curso);

			foreach ($asignaturas as $key) {


				$nota = $this->evaluacion_md->getNota($id,$key->id,$anio,1);

				$this->pdf->SetFont('Arial','',10);		
				$this->pdf->Cell(55,6,utf8_decode($key->nombre),'B',0,'L',0);
				$this->pdf->SetFont('Arial','B',10);		
				
				// 1° TRIMESTRE ---------------------------------------------------
				$nota = $this->evaluacion_md->getNota($id,$key->id,$anio,1);
				if($nota)
					$this->pdf->Cell(25,6,utf8_decode($nota->valor),'BL',0,'C',0);    			
				else
					$this->pdf->Cell(25,6,utf8_decode(''),'BL',0,'C',0);    			

				// 2° TRIMESTRE ---------------------------------------------------
				$nota = $this->evaluacion_md->getNota($id,$key->id,$anio,2);
				if($nota)
					$this->pdf->Cell(25,6,utf8_decode($nota->valor),'BL',0,'C',0);    			
				else
					$this->pdf->Cell(25,6,utf8_decode(''),'BL',0,'C',0);    			
   			
				// 3° TRIMESTRE ---------------------------------------------------
				$nota = $this->evaluacion_md->getNota($id,$key->id,$anio,3);
				if($nota)
					$this->pdf->Cell(25,6,utf8_decode($nota->valor),'BL',0,'C',0);    			
				else
					$this->pdf->Cell(25,6,utf8_decode(''),'BL',0,'C',0);   


				// FINAL ANUAL ---------------------------------------------------
				$nota = $this->evaluacion_md->getNota($id,$key->id,$anio,4);
				if($nota)
					$this->pdf->Cell(30,6,utf8_decode($nota->valor),'BL',0,'C',0);    			
				else
					$this->pdf->Cell(30,6,utf8_decode(''),'BL',0,'C',0);  


				// DICIEMBRE ---------------------------------------------------
				$nota = $this->evaluacion_md->getNota($id,$key->id,$anio,5);
				if($nota)
					$this->pdf->Cell(30,6,utf8_decode($nota->valor),'BL',0,'L',0);    			
				else
					$this->pdf->Cell(30,6,utf8_decode(''),'BL',0,'L',0);  
				
				$this->pdf->Ln(6); 		
			}

			$this->pdf->Ln(3); 		
			
			$this->pdf->SetFont('Arial','',8);		
			$this->pdf->Cell(80,6,utf8_decode('Materias pendientes de aprobación: '),'',0,'C',1);    	
			$this->pdf->Cell(30,6,utf8_decode('Inasistencias: '),'',0,'C',1);    	
			$this->pdf->Cell(25,6,utf8_decode(''),'TBLR',0,'C',0);    	
			$this->pdf->Cell(30,6,utf8_decode('Sanciones: '),'',0,'C',1);    	
			$this->pdf->Cell(25,6,utf8_decode(''),'TBLR',0,'C',0);    	

			$this->pdf->Line(8 , $this->pdf->GetY() + 40 , 203 , $this->pdf->GetY() + 40);
			$this->pdf->Line(8 , 7 , 8 , $this->pdf->GetY() + 40);
			$this->pdf->Line(203 , 7 , 203 , $this->pdf->GetY() + 40);
			
			$this->pdf->Image('img/logos/Sello_Colegio.png',110,$this->pdf->GetY() + 8,30);			
			$this->pdf->Image('img/logos/Firma_Eliana.png',155,$this->pdf->GetY() + 10,35);	

			$this->pdf->Ln(8); 		
			$this->pdf->Cell(80,6,utf8_decode(''),'B',0,'C',0);    	
			$this->pdf->Ln(6); 		
			$this->pdf->Cell(80,6,utf8_decode(''),'B',0,'C',0);    	
			$this->pdf->Ln(6); 		
			$this->pdf->Cell(80,6,utf8_decode(''),'B',0,'C',0);    	
		
   					
		}
		else{
			$this->pdf->SetFont('Arial','B',20);		
			$this->pdf->SetTextColor(200,200,200);		
			$this->pdf->Cell(280,5,utf8_decode('NO SE REGISTRAN DATOS'),'',0,'C',0);    			
		}


        $this->pdf->Output("Calificaciones.pdf", 'I');	

    }

    public function test(){
		
		$alumnos = $this->alumno_md->getAll();
		
		foreach ($alumnos as $key) {
			$code = $this->createRandomCode();
			$this->alumno_md->updateCode($key->id,$code);
		}
    	    	
    }

	function createRandomCode() { 

	    $chars = strtoupper("abcdefghijkmnopqrstuvwxyz023456789"); 
	    srand((double)microtime()*1000000); 
	    $i = 0; 
	    $code = '' ; 

	    while ($i <= 9) { 
	        $num = rand() % 33; 
	        $tmp = substr($chars, $num, 1); 
	        $code = $code . $tmp; 
	        $i++; 
	    } 

	    return $code; 
	} 

	public function QR_acceso($id){
        // Se carga la libreria fpdf
        $this->load->library('pdf');              
        // Creacion del PDF
        $this->pdf = new Pdf();
        // Agregamos una página
        
        $this->pdf->AddPage('P', array(150, 100));
        // Define el alias para el número de página que se imprimirá en el pie
        $this->pdf->AliasNbPages();

        /* Se define el titulo, márgenes izquierdo, derecho y
         * el color de relleno predeterminado
         */
        $this->pdf->SetTitle(utf8_decode('Acceso Personal'));
        $this->pdf->SetLeftMargin(10);        
        $this->pdf->SetRightMargin(10);   
        $this->pdf->SetAutoPageBreak(true);     
        $this->pdf->SetFillColor(200,200,200);  
		
		$this->pdf->Image('img/logos/logoCSIL_Transparent.png',35,5,30);
		$this->pdf->Line(10,40,90,40);

		$alumno = $this->alumno_md->getByID($id);
		
		if($alumno){			
			
			$this->pdf->Ln(32);
			$this->pdf->SetFont('Arial','B',12);		
			$this->pdf->SetTextColor(20,80,20);		
			$this->pdf->Cell(80,5,utf8_decode($alumno->apellido.' '.$alumno->nombre),'',0,'C',0);    		
			$this->pdf->Ln(8);	
			$this->pdf->SetFont('Arial','',8);		
			$this->pdf->MultiCell(80,4,utf8_decode('Para acceder al panel de novedades del alumno, debe escanear el siguiente código QR que contiene el enlace al sitio web. Recuerde que este sitio es de uso personal y privado de cada alumno, por favor no comparta este código con otras personas.'),'','C');    		

			$this->load->library('ciqrcode');
			$params['data'] = base_url().'novedades/alumno/'.$alumno->code.$alumno->id;
			$params['size'] = 10;
			$params['savename'] = 'uploads/QR/'.$alumno->id.'QR.png';
			$this->ciqrcode->generate($params);		
			$this->pdf->Image($params['savename'],15,70,70);
   			
   			$this->pdf->Ln(67);	
   			$this->pdf->SetFont('Arial','',7);		
   			$this->pdf->SetTextColor(0,0,0);		
   			$this->pdf->Cell(80,5,utf8_decode(base_url().'novedades/alumno/'.$alumno->code.$alumno->id),'',0,'C',0);    			

   			$this->pdf->Output($alumno->apellido.' '.$alumno->nombre.".pdf", 'I');			
		}
		else{
			$this->pdf->SetFont('Arial','B',20);		
			$this->pdf->SetTextColor(200,200,200);		
			$this->pdf->Cell(280,5,utf8_decode('NO SE REGISTRAN DATOS'),'',0,'C',0);    			
			$this->pdf->Output("error.pdf", 'I');	
		}


        

    }


}
?>
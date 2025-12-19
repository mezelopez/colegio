<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Novedades extends CI_Controller {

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
    	$this->load->model('alumno/alumno_md');				
    	$this->load->model('plan/plan_md');		
    	$this->load->model('evaluacion/evaluacion_md');		
    	$this->load->model('general_md');    	

    }    


	public function alumno($code)
	{
				
		$data['alumno'] = $this->alumno_md->getAlumnoByCode($code);
		$data["plantilla"] = $this->load->view('alumno/novedades_vw', $data , true);
		$data["jscript"] = $this->load->view('alumno/js_legajos_vw', null, true);
		$this->load->view('panel_alumno_vw', $data );		
	}		

	public function PDF_Boletin($code){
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

		$alumno = $this->alumno_md->getAlumnoByCode($code);
		$id = $alumno->id;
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

}
?>
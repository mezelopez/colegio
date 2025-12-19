<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cobranza extends MY_Controller {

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
    	$this->load->model('cobranza_md');		
    	$this->load->model('general_md');		
    	$this->load->model('alumno/alumno_md');		
    	$this->load->model('user_md');		
    	$this->load->model('ion_auth_model');		
    }    


	public function registro()
	{
		$this->general_md->validarPermiso('cobranza/registro');
				
		$datos['alumnos'] = $this->alumno_md->getAll();
		$data["plantilla"] = $this->load->view('registro_vw', $datos , true);
		$data["jscript"] = $this->load->view('js_registro_vw', null, true);
		$this->load->view('panel_vw', $data );		
	}

	public function gastos_extra()
	{
		$this->general_md->validarPermiso('cobranza/gastos_extra');
				

		$data["plantilla"] = '<center><h3>En desarrollo...</h3></center>';
		$this->load->view('panel_vw', $data );		
	}

	public function ajax_getObligaciones()
	{
		$alumno_id = $this->input->post('alumno_id');
		$periodo = $this->input->post('periodo');		

		$datos['obligaciones'] = $this->cobranza_md->getAllObligaciones($alumno_id,$periodo);
		$datos['pagos'] = $this->cobranza_md->getPagos($alumno_id,$periodo);
		echo $this->load->view('ajax_obligaciones_vw', $datos , true);	
	}

	public function ajax_registrarPago()
	{
		$alumno_id = $this->input->post('alumno_id');
		$periodo = $this->input->post('periodo');
		$numcuota = $this->input->post('numcuota');
		$valor = $this->input->post('valor');
		$tipopago = $this->input->post('tipopago');
		$montoabonado = $this->input->post('montoabonado');

		$reg = $this->cobranza_md->getObligacionByNro($numcuota);
		if($reg)
			$descripcion = $reg->obligacion;
		else
			$descripcion = null;

		$pago_id = $this->cobranza_md->insertPago(  $alumno_id
													,$periodo
													,$numcuota
													,$descripcion
													,$valor
													,$tipopago
													,$montoabonado );
		if($pago_id)
			echo '<center><a href="'.base_url().'cobranza/PDF_recibo/'.$pago_id.'" target="_blank"><span class="glyphicon glyphicon-print"></span> Imprimir Recibo</a></center>';	
		else
			echo 'ERROR';
	}


	public function PDF_recibo($id){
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
        $this->pdf->SetTitle(utf8_decode('Recibo de Pago'));
        $this->pdf->SetLeftMargin(10);        
        $this->pdf->SetRightMargin(10);   
        $this->pdf->SetAutoPageBreak(true);     
        $this->pdf->SetFillColor(200,200,200);  

		$this->pdf->Line(8,7,203,7);
		$this->pdf->Image('img/logos/logoCSIL_Transparent.png',10,8,40);

		$pago = $this->cobranza_md->getPagoById($id);
		$alumno = $this->alumno_md->getByID($pago->alumno_id);
		$anio = date('Y');

		$this->pdf->SetFont('Arial','B',6);
		
		$this->pdf->Cell(190,5,utf8_decode('FECHA de PAGO: '.$pago->fecha),'',0,'R',0);    			
		$this->pdf->Ln(5); 		
		$this->pdf->SetFont('Arial','B',18);			
		$this->pdf->Cell(45,5,utf8_decode(''),'',0,'C',0);    			
		$this->pdf->Cell(145,5,utf8_decode('Recibo de Pago'),'',0,'L',0);    			
		$this->pdf->Line(55,22,200,22);


		if($alumno){
			$this->pdf->Ln(10); 		
			$this->pdf->SetFont('Arial','B',10);		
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
			$this->pdf->Cell(38,6,utf8_decode(''),'',0,'C',0);    			
			$this->pdf->SetFont('Arial','',8);					    			
			
			$this->pdf->SetFont('Arial','B',10);		
			$this->pdf->Ln(6); 		
			$this->pdf->Cell(45,6,utf8_decode(''),'',0,'C',0);    			
			$this->pdf->SetTextColor(150,150,150);  
			$this->pdf->Cell(27,6,utf8_decode('CURSO: '),'',0,'R',0);    			
			$this->pdf->SetTextColor(0,0,0);  
			$this->pdf->Cell(78,6,utf8_decode($alumno->curso.'° AÑO'),'',0,'L',0);    								   						

			$this->pdf->Line(8,50,203,50);
  	   				
			$this->pdf->Ln(15); 		
			
			$this->pdf->SetFont('Arial','B',8);		
			$this->pdf->Cell(150,6,utf8_decode('Concepto que se abona: '),'TBLR',0,'L',1);    	
			$this->pdf->Cell(40,6,utf8_decode('N° de COMPROBANTE '),'TBLR',0,'C',1);
			$this->pdf->Ln(6); 		
			$this->pdf->SetFont('Arial','',8);					
			$this->pdf->Cell(20,6,utf8_decode('PERIODO'),'TBLR',0,'C',0);    	
			$this->pdf->Cell(20,6,utf8_decode('N° CUOTA'),'TBLR',0,'C',0);    	
			$this->pdf->Cell(80,6,utf8_decode('DETALLE'),'TBLR',0,'C',0); 
			$this->pdf->Cell(30,6,utf8_decode('MONTO ABONADO'),'TBLR',0,'C',0);    	
			$this->pdf->SetFont('Arial','B',20);	
			$this->pdf->SetTextColor(150,150,150);  				
			$this->pdf->Cell(40,12,utf8_decode('0000'.$id),'BLR',0,'C',0); 
			$this->pdf->SetTextColor(0,0,0);  
			$this->pdf->Ln(6); 		
			$this->pdf->SetFont('Arial','B',8);					
			$this->pdf->Cell(20,6,utf8_decode($pago->periodo),'TBLR',0,'C',0);    	
			$this->pdf->Cell(20,6,utf8_decode($pago->numcuota),'TBLR',0,'C',0);    	
			$this->pdf->Cell(80,6,utf8_decode($pago->descripcion),'TBLR',0,'C',0); 	
			$this->pdf->Cell(30,6,utf8_decode('$'.number_format($pago->montoabonado, 2, ",", ".")),'TBLR',0,'C',0);    			   				
			
			$this->pdf->Line(8 , $this->pdf->GetY() + 40 , 203 , $this->pdf->GetY() + 40);
			$this->pdf->Line(8 , 7 , 8 , $this->pdf->GetY() + 40);
			$this->pdf->Line(203 , 7 , 203 , $this->pdf->GetY() + 40);
			
			$this->pdf->Image('img/logos/Sello_Colegio.png',110,$this->pdf->GetY() + 8,30);			
			$this->pdf->Image('img/logos/Firma_Eliana.png',155,$this->pdf->GetY() + 10,35);	

			$code = '100'.$pago->id.'000'.$pago->alumno_id.'000'.$pago->periodo.$pago->numcuota.'000';
	   		//load library
			$this->load->library('zend');
			//load in folder Zend
			$this->zend->load('Zend/Barcode');
			//generate barcode
			$file = Zend_Barcode::draw('code25interleaved', 'image', array('text'=>$code), array());
		    //header('Content-Type: image/png');
		    /* CODIGO DE BARRAS */
		    $barcodeRealPath = 'uploads/'.$code.'.png';
		    $store_image = imagepng($file,$barcodeRealPath);
		    $this->pdf->Image('uploads/'.$code.'.png',15,$this->pdf->getY() + 10,80);	

			
			$this->pdf->Image('img/logos/Sello_Colegio.png',110,$this->pdf->GetY() + 8,30);			
			$this->pdf->Image('img/logos/Firma_Eliana.png',155,$this->pdf->GetY() + 10,35);	    	
		
   					
		}
		else{
			$this->pdf->SetFont('Arial','B',20);		
			$this->pdf->SetTextColor(200,200,200);		
			$this->pdf->Cell(280,5,utf8_decode('NO SE REGISTRAN DATOS'),'',0,'C',0);    			
		}


        $this->pdf->Output("Recibo.pdf", 'I');	

    }

}
?>
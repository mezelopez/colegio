<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
    // Incluimos el archivo fpdf
    require_once APPPATH."/third_party/fpdf/fpdf.php";
 
    //Extendemos la clase Pdf de la clase fpdf para que herede todas sus variables y funciones
    class Pdf extends FPDF {
        public function __construct() {
            parent::__construct();
        }
        // El encabezado del PDF
        public function Header(){

       }
       
       // El pie del pdf

       public function Footer(){
           $this->SetY(-15);
           $this->SetFont('Arial','I',8);
           //$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
           //$this->Cell(0,10,utf8_decode('¡Gracias por confiar en nuestra empresa!'),0,0,'C');
      }

    function SetDash($black=false, $white=false)
    {
        if($black and $white)
            $s=sprintf('[%.3f %.3f] 0 d', $black*$this->k, $white*$this->k);
        else
            $s='[] 0 d';
        $this->_out($s);
    }


    }
?>
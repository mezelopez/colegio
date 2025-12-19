<?php

defined('BASEPATH') OR exit('No direct script access allowed');

// This can be removed if you use __autoload() in config.php OR use Modular Extensions
/** @noinspection PhpIncludeInspection */
require APPPATH . 'libraries/REST_Controller.php';

/**
 * This is an example of a few basic user interaction methods you could use
 * all done with a hardcoded array
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 * @author          Phil Sturgeon, Chris Kacerguis
 * @license         MIT
 * @link            https://github.com/chriskacerguis/codeigniter-restserver
 */
class WSClub extends REST_Controller {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['validar_get']['limit'] = 500; // 500 requests per hour per user/key
        $this->methods['set_pago_post']['limit'] = 100; // 100 requests per hour per user/key
        $this->load->model('club/club_md');
        $this->load->model('turno/turno_md');      
        $this->load->model('general_md');      
    }


    public function validar_get(){

        $id = $this->get('NroTarjeta');
        $dni = $this->get('DNI');
        $Club = $this->club_md->getClubByNroTar($id,$dni);    
        
        if(!$Club){
            
            $resp = array('Status'=>'Error','Data'=>'SOCIO INEXISTENTE O NO POSEE TARJETA');
            $this->set_response($resp, REST_Controller::HTTP_OK);                            
            return;
        }
        else{
            if($Club->ESTADO == 'Activo'){
                
                $resp = array('Status'=>'OK','Data'=>'AFILIADO VALIDADO CORRECTAMENTE');
                $this->set_response($resp, REST_Controller::HTTP_OK);                
            }            
            else{
                $Status = "Error";
                $Data = "TARJETA INACTIVA";
                $this->set_response(array('Status'=>$Status,'Data'=>$Data), REST_Controller::HTTP_OK);
            }

        }

    }


    public function validar_socio_get(){

        $dni = $this->get('DNI');
        $socio = $this->club_md->getTitularByDNI($dni);    

        if($socio){

            switch (substr($socio->CLAVE, -2)) {
                        case '/S':
                            $empresa = 'SAN BERNARDO SERVICIOS SOCIALES S.R.L.';
                            break;
                        case '/M':
                            $empresa = 'ASOCIACION MUTUAL SAN VALENTIN';
                            break;
                        case '/E':
                            $empresa = 'SAN BERNARDO SEPELIO S.R.L.';
                            break;
                        case '/I':
                            $empresa = 'ASOCIACION MUTUAL SAN NICOLAS';
                            break;                                                                                
                        default:
                            $empresa = '';
                            break;
                    }     

                $cuota = $socio->CUOTA;     
                
            $resp = array('Status'=>'OK','Data'=>$socio->APELLIDOS.' '.$socio->NOMBRES,'Empresa'=>$empresa);
            //,'ValorCuota'=>$cuota Se quita este dato el 17/03/2025 a pedido de Miguel Gonzalez
            $this->set_response($resp, REST_Controller::HTTP_OK);             
        }
        else{
            $socio = $this->club_md->getAdherenteByDNI($dni);    

            if($socio){

                switch (substr($socio->CLAVE, -2)) {
                            case '/S':
                                $empresa = 'SAN BERNARDO SERVICIOS SOCIALES S.R.L.';
                                break;
                            case '/M':
                                $empresa = 'ASOCIACION MUTUAL SAN VALENTIN';
                                break;
                            case '/E':
                                $empresa = 'SAN BERNARDO SEPELIO S.R.L.';
                                break;
                            case '/I':
                                $empresa = 'ASOCIACION MUTUAL SAN NICOLAS';
                                break;                                                                                
                            default:
                                $empresa = '';
                                break;
                        } 

                $cuota = null;
                $titular = $this->general_md->getTitularByClave($socio->CLAVE);      
                if($titular)
                    $cuota = $titular->CUOTA;     

                $resp = array('Status'=>'OK','Data'=>$socio->APELLIDOS.' '.$socio->NOMBRES,'Empresa'=>$empresa);
                //,'ValorCuota'=>$cuota Se quita este dato el 17/03/2025 a pedido de Miguel Gonzalez
                $this->set_response($resp, REST_Controller::HTTP_OK);                
            }
            else{
                $resp = array('Status'=>'Error','Data'=>'SOCIO INEXISTENTE');
                $this->set_response($resp, REST_Controller::HTTP_OK);                 
            }

        }

    }

    public function validar_pagos_get(){

        $dni = $this->get('DNI');        

/*
SELECT ID, MES, ANO, CLAVE, CUOTA, ALTA, FECHA_AFIL  
FROM cierres
WHERE CLAVE = '35504342/S' 
    AND ANO >= DATE_FORMAT(CURRENT_TIMESTAMP,'%Y') - 1
    AND 
ORDER BY ANO DESC, MES DESC
LIMIT 12;


SELECT ID, CLAVE, MES, ANO, IMPORTE, CBTE_CODIG, CONDICION 
FROM ctasindi
WHERE CONDICION = 'P' 
    AND CBTE_CODIG IN (SELECT CODIGO FROM cbte_validos WHERE CUOTA = 1)
    AND CLAVE = '35504342/S'    
    AND RECEP_FECH IS NOT NULL 
    AND RECEP_FECH != ''
GROUP BY ID
ORDER BY ANO DESC, MES DESC;


*/
        $socio = $this->club_md->getTitularByDNI($dni);    

        if($socio){

            $CLAVE = $socio->CLAVE;

            switch (substr($socio->CLAVE, -2)) {
                        case '/S':
                            $empresa = 'SAN BERNARDO SERVICIOS SOCIALES S.R.L.';
                            break;
                        case '/M':
                            $empresa = 'ASOCIACION MUTUAL SAN VALENTIN';
                            break;
                        case '/E':
                            $empresa = 'SAN BERNARDO SEPELIO S.R.L.';
                            break;
                        case '/I':
                            $empresa = 'ASOCIACION MUTUAL SAN NICOLAS';
                            break;                                                                                
                        default:
                            $empresa = '';
                            break;
                    } 

            $obligaciones = $this->general_md->getObligacionesCierre($CLAVE);
            
            $cuotas = '';
            $importe = 0;
            foreach ($obligaciones as $obl) {
                $pago = $this->general_md->getPagoPeriordo($CLAVE,$obl->ANO,$obl->MES);
                if(!$pago){
                    $cuotas .= $obl->MES.'-'.$obl->ANO.' $'.$obl->CUOTA.'|';
                    $importe = $importe +  $obl->CUOTA;
                }  
                    
            }

            if($cuotas)
                $cuotas = substr($cuotas, 0, -1);

            $importe = number_format($importe, 2, ',', '.');

            $cuota = $socio->CUOTA;


            $resp = array('Status'=>'OK','Data'=>'Titular: '.$socio->APELLIDOS.' '.$socio->NOMBRES,'Empresa'=>$empresa,'DeudaCuotas'=>$cuotas,'DeudaImporte'=>'$'.$importe);
            //,'ValorCuota'=>$cuota Se quita este dato el 17/03/2025 a pedido de Miguel Gonzalez
            $this->set_response($resp, REST_Controller::HTTP_OK);             
        }
        else{
            $socio = $this->club_md->getAdherenteByDNI($dni);    

            if($socio){
                
                $CLAVE = $socio->CLAVE;

                switch (substr($socio->CLAVE, -2)) {
                            case '/S':
                                $empresa = 'SAN BERNARDO SERVICIOS SOCIALES S.R.L.';
                                break;
                            case '/M':
                                $empresa = 'ASOCIACION MUTUAL SAN VALENTIN';
                                break;
                            case '/E':
                                $empresa = 'SAN BERNARDO SEPELIO S.R.L.';
                                break;
                            case '/I':
                                $empresa = 'ASOCIACION MUTUAL SAN NICOLAS';
                                break;                                                                                
                            default:
                                $empresa = '';
                                break;
                        } 

                $obligaciones = $this->general_md->getObligacionesCierre($CLAVE);
                
                $cuotas = '';
                $importe = 0;
                foreach ($obligaciones as $obl) {
                    $pago = $this->general_md->getPagoPeriordo($CLAVE,$obl->ANO,$obl->MES);
                    if(!$pago){
                        $cuotas .= $obl->MES.'-'.$obl->ANO.'|';
                        $importe = $importe +  $obl->CUOTA;
                    }  
                        
                }

                if($cuotas)
                    $cuotas = substr($cuotas, 0, -1);

                $importe = number_format($importe, 2, ',', '.');

                $cuota = null;
                $titular = $this->general_md->getTitularByClave($socio->CLAVE);      
                if($titular)
                    $cuota = $titular->CUOTA;

                $resp = array('Status'=>'OK','Data'=>'Titular: '.$socio->APELLIDOS.' '.$socio->NOMBRES,'Empresa'=>$empresa,'DeudaCuotas'=>$cuotas,'DeudaImporte'=>'$'.$importe);
                //,'ValorCuota'=>$cuota Se quita este dato el 17/03/2025 a pedido de Miguel Gonzalez
                $this->set_response($resp, REST_Controller::HTTP_OK);               
            }
            else{
                $resp = array('Status'=>'Error','Data'=>'SOCIO INEXISTENTE');
                $this->set_response($resp, REST_Controller::HTTP_OK);                 
            }

        }

    }

    public function set_pago_post()
    {
               
        $DNI = $this->post('DNI');
        $MES = $this->post('MES');
        $ANO = $this->post('ANO');
        $MONTO = $this->post('MONTO');
        $FECHA_PAGO = $this->post('FECHA_PAGO');
        $CUENTA = $this->post('CUENTA');
        $CBU = $this->post('CBU');
        $NRO_OPERACION = $this->post('NRO_OPERACION');
        $ORIGEN = $this->post('ORIGEN');
/*
        $DNI = 34186217;
        $MES = 11;
        $ANO = 2024;
        $MONTO = 5900.60;
        $FECHA_PAGO = '2024-11-27';
        $CUENTA = 'Sociales';
        $CBU = '01105900006566550066556503';
*/

        $socio = $this->club_md->getTitularByDNI($DNI);    

        if($socio){

            $CLAVE = $socio->CLAVE;
        }
        else{
            $socio = $this->club_md->getAdherenteByDNI($DNI);    

            if($socio){
                
                $CLAVE = $socio->CLAVE;
            }
            else{
                $resp = array('Status'=>'Error','Data'=>'SOCIO INEXISTENTE');
                $this->set_response($resp, REST_Controller::HTTP_OK);   
                return;              
            }
        }        

        $id = $this->general_md->insert_pago(    $DNI
                                                ,$CLAVE
                                                ,$MES
                                                ,$ANO
                                                ,$MONTO
                                                ,$FECHA_PAGO
                                                ,$CUENTA
                                                ,$CBU
                                                ,$NRO_OPERACION
                                                ,$ORIGEN   );

        $message = [
            'NroPago' => $id, // Automatically generated by the model
            'message' => 'El pago ha sido registrado correctamente'
        ];

        $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP response code
    }

    public function turnos_asignados_get(){

        $fecha = $this->get('fecha');

        if($fecha >= date('Y-m-d')){
    
            $turnos = $this->general_md->getTurnosAsignados($fecha);    
            
            if(!$turnos){
                
                $resp = array('Status'=>'Error','Data'=>'SIN RESULTADOS');
                $this->set_response($resp, REST_Controller::HTTP_OK);                            
                return;
            }
            else{

                $Status = "Ok";
                $Data = json_encode($turnos);
                $this->set_response($Data, REST_Controller::HTTP_OK);

            }
        }
        else{
            $resp = array('Status'=>'Error','Data'=>'FECHA NO ES VALIDA');
            $this->set_response($resp, REST_Controller::HTTP_OK);                            
            return;                    
        }



    }

    private function _calcularedad($fechanacimiento){
      list($ano,$mes,$dia) = explode("-",$fechanacimiento);
      $ano_diferencia  = date("Y") - $ano;
      $mes_diferencia = date("m") - $mes;
      $dia_diferencia   = date("d") - $dia;
      if ($mes_diferencia < 0 or ($dia_diferencia < 0 and $mes_diferencia == 0))
        $ano_diferencia--;
      return $ano_diferencia;
    }


    public function grupo_familiar_get(){

        $dni = $this->get('DNI');
        $socio = $this->general_md->getTitularByDNI($dni);    

        if($socio){

            $grupo = $this->general_md->getGrupoFamiliarByClave($socio->CLAVE);
                
            $Status = "Ok";
            $Data = json_encode($grupo);
            $resp = array('Status'=>$Status,'Data'=>$Data);
            $this->set_response($resp, REST_Controller::HTTP_OK);                            
        }
        else{
            $socio = $this->general_md->getAdherenteByDNI($dni);    

            if($socio){

                $grupo = $this->general_md->getGrupoFamiliarByClave($socio->CLAVE);
                    
                $Status = "Ok";
                $Data = json_encode($grupo);
                $resp = array('Status'=>$Status,'Data'=>$Data);
                $this->set_response($resp, REST_Controller::HTTP_OK);                            
            }
            else{
                $resp = array('Status'=>'Error','Data'=>'SOCIO INEXISTENTE');
                $this->set_response($resp, REST_Controller::HTTP_OK);                 
            }

        }

    }

    public function especialidades_get(){

        $especialidades = $this->general_md->getEspecialidadesDisponibles();    

        if($especialidades){
                
            $Status = "Ok";
            $Data = json_encode($especialidades, JSON_UNESCAPED_UNICODE);
            $resp = array('Status'=>$Status,'Data'=>$Data);
            $this->set_response($resp, REST_Controller::HTTP_OK);                            
        }
        else{
            $resp = array('Status'=>'Error','Data'=>'NO HAY ESPECIALIDADES DISPONIBLES');
            $this->set_response($resp, REST_Controller::HTTP_OK); 

        }

    }

    public function turnos_libres_get(){

        $ESPECIALIDAD = $this->get('COD_ESPE');
        $CM = $this->get('COD_CM');

        $turnos = $this->general_md->getTurnosLibres($ESPECIALIDAD,$CM);    

        if($turnos){
                
            $Status = "Ok";
            $Data = json_encode($turnos);
            $resp = array('Status'=>$Status,'Data'=>$Data);
            $this->set_response($resp, REST_Controller::HTTP_OK);                            
        }
        else{
            $resp = array('Status'=>'Error','Data'=>'NO HAY ESPECIALIDADES DISPONIBLES');
            $this->set_response($resp, REST_Controller::HTTP_OK); 

        }

    }


    public function grabar_turno_post()
    {
        $dni = $this->post('DNI');
        $TELEFONO = $this->post('TELEFONO');        
        $turno = $this->post('ID_TURNO');

        
        if( !( is_numeric($dni) and is_numeric($turno) ) ){

            $resp = array('Status'=>'Error','Data'=>'PARAMETROS INVALIDOS');
            $this->set_response($resp, REST_Controller::HTTP_OK);   
            return;                 
        }

        $registro = $this->general_md->getTurnoByID($turno);
        if($registro->CLAVE or $registro->BLOQUEO == 1){

            $resp = array('Status'=>'Error','Data'=>'No se pudo realizar la reserva, el turno ya fue usado por otra persona.');
            $this->set_response($resp, REST_Controller::HTTP_OK);   
            return;   
        }       


        $titular = $this->general_md->getTitularByDNI($dni);
        if($titular){
            $CLAVE = $titular->CLAVE;
            if(count($this->general_md->getReservasTurnoByCLAVE($CLAVE)) >= 6){
                
                $resp = array('Status'=>'Error','Data'=>'Momentaneamente no podrá gestionar un turno. Se ha alcanzado el cupo máximo de 6 reservas por grupo familiar.');
                $this->set_response($resp, REST_Controller::HTTP_OK);   
                return;        
            }           

            $paciente = $titular->APELLIDOS.' '.$titular->NOMBRES;  
            $APELLIDOS = $titular->APELLIDOS;       
            $NOMBRES = $titular->NOMBRES;                
            $ADHERENTE = 0;
            $NACIMIENTO = $titular->NACIMIENTO;
            $EDAD = $this->_calcularedad($titular->NACIMIENTO);
            $SEXO = $titular->SEXO;
        }
        else{
            $adherente = $this->general_md->getAdherenteByDNI($dni);
            if($adherente){
                $CLAVE = $adherente->CLAVE;
                if(count($this->general_md->getReservasTurnoByCLAVE($CLAVE)) >= 6){
    
                    $resp = array('Status'=>'Error','Data'=>'Momentaneamente no podrá gestionar un turno. Se ha alcanzado el cupo máximo de 6 reservas por grupo familiar.');
                    $this->set_response($resp, REST_Controller::HTTP_OK);   
                    return;        
                }

                $paciente = $adherente->APELLIDOS.' '.$adherente->NOMBRES; 
                $APELLIDOS = $adherente->APELLIDOS;       
                $NOMBRES = $adherente->NOMBRES;                 
                $ADHERENTE = $adherente->ORDEN;
                $NACIMIENTO = $adherente->NACIMIENTO;
                $EDAD = $this->_calcularedad($adherente->NACIMIENTO);
                $SEXO = $adherente->SEXO;
            }
            else{
                $resp = array('Status'=>'Error','Data'=>'DNI no corresponde a afiliado del Centro Médico.');
                $this->set_response($resp, REST_Controller::HTTP_OK);   
                return;                 
            }
        }
        
        $conv = $this->general_md->getConvenioByShortCod(substr($CLAVE, -2));
        if($conv)
            $CONVENIO = $conv->COD;
        else
            $CONVENIO = '';

        if(strlen($dni) == 5)
            $ID = '   '.$dni;   
        elseif(strlen($dni) == 6)
            $ID = '  '.$dni;        
        elseif(strlen($dni) == 7)
            $ID = ' '.$dni; 
        else
            $ID = $dni; 

        $TIPO_ID = 'DNI';
        $APE_Y_NOM = $paciente;
        $ID_TURNO = $turno;
        $ORIGEN = 'BOT';

        $HORA_ASIG  = intval(date('H')) * 3600 + intval(date('i')) * 60 + intval(date('s'));
        $FECH_ASIG = date('Y-m-d');

        $this->general_md->updateTurnosDetalle( $ID_TURNO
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
                                                 ,$HORA_ASIG);


        $id = $this->general_md->insertTurnoReserva($dni,$paciente,$turno,$CLAVE,'BOT');

        $message = [
            'NroTurno' => $id, // Automatically generated by the model
            'message' => 'Usted ha reservado un turno correctamente!'
        ];

        $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP response code
    }


    public function turnos_reservados_get()
    {
        //$data["plantilla"] = $this->load->view('activar_socio_vw', $datos , true);
        $dni = $this->get('DNI');

        if( !( is_numeric($dni) ) ){
            $resp = array('Status'=>'Error','Data'=>'DNI NO VALIDO.');
            $this->set_response($resp, REST_Controller::HTTP_OK);
            return;
        }            

        $titular = $this->general_md->getTitularByDNI($dni);        
        
        if($titular){

            $turnos = $this->general_md->getReservasTurnoByCLAVE($titular->CLAVE);

            if($turnos){
                    
                $Status = "Ok";
                $Data = json_encode($turnos);
                $resp = array('Status'=>$Status,'Data'=>$Data);
                $this->set_response($resp, REST_Controller::HTTP_OK);   
                return;                         
            }
            else{
                $resp = array('Status'=>'Error','Data'=>'NO HAY TURNOS RESERVADOS');
                $this->set_response($resp, REST_Controller::HTTP_OK); 
                return;
            }            
        }
        else{
            
            $adherente = $this->general_md->getAdherenteByDNI($dni);
            if($adherente){

                $turnos = $this->general_md->getReservasTurnoByCLAVE($adherente->CLAVE);

                if($turnos){
                        
                    $Status = "Ok";
                    $Data = json_encode($turnos);
                    $resp = array('Status'=>$Status,'Data'=>$Data);
                    $this->set_response($resp, REST_Controller::HTTP_OK);   
                    return;                         
                }
                else{
                    $resp = array('Status'=>'Error','Data'=>'NO HAY TURNOS RESERVADOS');
                    $this->set_response($resp, REST_Controller::HTTP_OK); 
                    return;
                }                
            }
            else{
                $resp = array('Status'=>'Error','Data'=>'DNI no corresponde a afiliado del Centro Médico.');
                $this->set_response($resp, REST_Controller::HTTP_OK); 
            }
        }            
    }


    public function cancelar_turno_post()
    {
        $ID_TURNO = $this->post('ID_TURNO');
        
        $this->general_md->bajaTurnosDetalle( $ID_TURNO );
        $this->general_md->bajaTurnoReserva( $ID_TURNO );
        $turno = $this->general_md->getTurnoByID($ID_TURNO);
        
        if($turno){

            $HORA  = intval(date('H')) * 3600 + intval(date('i')) * 60 + intval(date('s'));

            $this->turno_md->insertLiberado(   $turno->FECHA
                                              ,$turno->CONTROL
                                              ,$turno->TURNO
                                              ,$turno->NUMERO
                                              ,$turno->HORA
                                              ,$turno->CLAVE
                                              ,$turno->ADHERENTE
                                              ,$turno->TIPO_ID
                                              ,$turno->ID
                                              ,NULL
                                              ,$turno->FECH_ASIG
                                              ,$turno->HORA_ASIG
                                              ,'WEB'
                                              ,date('Y-m-d')
                                              ,$HORA
                                              ,'WEB'
                                              ,$turno->ID_TURNO
                                              ,$turno->CONF_ASIG
                                              ,$turno->CONFIRMO
                                              ,$turno->CONF_OPER
                                              ,$turno->CONF_FECHA
                                              ,$turno->CONF_HORA
                                              ,$turno->CONF_OBSERV
                                              ,$turno->LIBERADO );

        }
        $resp = array('Status'=>'Ok','Data'=>'Turno cancelado correctamente.');
        $this->set_response($resp, REST_Controller::HTTP_OK);   
        return; 
    }

    public function get_otras_especialidades_get(){

        $especialidades = $this->general_md->getEspecialidadesNOWeb();    

        if($especialidades){
                
            $Status = "Ok";
            $Data = json_encode($especialidades, JSON_UNESCAPED_UNICODE);
            $resp = array('Status'=>$Status,'Data'=>json_decode($Data));
            $this->set_response($resp, REST_Controller::HTTP_OK);                            
        }
        else{
            $resp = array('Status'=>'Error','Data'=>'NO HAY ESPECIALIDADES DISPONIBLES');
            $this->set_response($resp, REST_Controller::HTTP_OK); 

        }

    }


}

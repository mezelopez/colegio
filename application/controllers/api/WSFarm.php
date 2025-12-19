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
class WSFarm extends REST_Controller {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['users_get']['limit'] = 500; // 500 requests per hour per user/key
        $this->methods['users_post']['limit'] = 100; // 100 requests per hour per user/key
        $this->methods['users_delete']['limit'] = 50; // 50 requests per hour per user/key
        $this->load->model('farmacia/farmacia_md');      
    }

    public function users_geta()
    {
        // Users from a data store e.g. database
        $users = [
            ['id' => 1, 'name' => 'John', 'email' => 'john@example.com', 'fact' => 'Loves coding'],
            ['id' => 2, 'name' => 'Jim', 'email' => 'jim@example.com', 'fact' => 'Developed on CodeIgniter'],
            ['id' => 3, 'name' => 'Jane', 'email' => 'jane@example.com', 'fact' => 'Lives in the USA', ['hobbies' => ['guitar', 'cycling']]],
        ];

        $id = $this->get('id');
        $dni = $this->get('dni');
        $matricula = $this->get('matricula');
        $os = $this->get('os');
        $porcos = $this->get('porcos');
        $troq = $this->get('troq');
        $pcio = $this->get('pcio');
        // If the id parameter doesn't exist return all the users

        if ($id === NULL)
        {
            // Check if the users data store contains users (in case the database result returns NULL)
            if ($users)
            {
                // Set the response and exit
                $resp = ['receta' => [
                            'pusuario' => 'Ezequiel',
                            'pclave' => '123456',
                            'item1' => [
                                'nroitem' => 1,
                                'troquel' => 674841,
                                ],
                            'item2' => [
                                'nroitem' => 2,
                                'troquel' => 849455,
                                ],
                            'item3' => [
                                'nroitem' => 3,
                                'troquel' => 'A49455',
                                ]                                                                  
                            ]
                        ];
                $this->response($resp, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code


                        /*
<receta xsi:type="ws:receta">
<pusuario xsi:type="xsd:string">?</pusuario>
<pclave xsi:type="xsd:string">?</pclave>
<pclaveid xsi:type="xsd:string">?</pclaveid>
<pnrorecetario xsi:type="xsd:string">?</pnrorecetario>
<pconvenio xsi:type="xsd:int">?</pconvenio>
<pdocafiliado xsi:type="xsd:string">?</pdocafiliado>
<pnroafiliado xsi:type="xsd:string">?</pnroafiliado>
<ptipomatricula xsi:type="xsd:string">?</ptipomatricula>
<pnromatricula xsi:type="xsd:int">?</pnromatricula>
<pnombremedico xsi:type="xsd:string">?</pnombremedico>
<pnrofactura xsi:type="xsd:string">?</pnrofactura>
<pfechareceta xsi:type="xsd:string">?</pfechareceta>
<!--1 or more repetitions:-->
<items xsi:type="ws:Items">

<nroitem xsi:type="xsd:int">?</nroitem>
<codbarras xsi:type="xsd:string">?</codbarras>
<troquel xsi:type="xsd:int">?</troquel>
<codigoab xsi:type="xsd:int">?</codigoab>
<cantidad xsi:type="xsd:int">?</cantidad>
<porccober xsi:type="xsd:int">?</porccober>

</items>
</receta>
*/


            }
            else
            {
                // Set the response and exit
                $this->response([
                    'status' => FALSE,
                    'message' => 'No users were found'
                ], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
            }
        }

        // Find and return a single record for a particular user.

        $id = (int) $id;

        // Validate the id.
        if ($id <= 0)
        {
            // Invalid id, set the response and exit.
            $this->response(NULL, REST_Controller::HTTP_BAD_REQUEST); // BAD_REQUEST (400) being the HTTP response code
        }

        // Get the user from the array, using the id as key for retrieval.
        // Usually a model is to be used for this.

        $user = NULL;

        if (!empty($users))
        {
            foreach ($users as $key => $value)
            {
                if (isset($value['id']) && $value['id'] === $id)
                {
                    $user = $value;
                }
            }
        }

        if (!empty($user))
        {
            $this->set_response($user, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        else
        {
            $this->set_response([
                'status' => FALSE,
                'message' => 'User could not be found'
            ], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
        }
    }

    public function autorizar_get()
    {

        $pUsuario = $this->get('pUsuario');
        $pClave = $this->get('pClave');      
        $pDocAfiliado = $this->get('pDocAfiliado');
        $pNombreMedico = $this->get('pNombreMedico');
        $pNroMatricula = $this->get('pNroMatricula');
        $pFechaReceta = $this->get('pFechaReceta');
        $pModalidad = $this->get('pModalidad');
        $pObraSoc = $this->get('pObraSoc');        

        $i1troquel = $this->get('i1troquel');        
        $i1precio = $this->get('i1precio');
        $i1PorcObraSoc = $this->get('i1PorcObraSoc'); 
        
        $i2troquel = $this->get('i2troquel'); 
        $i2precio = $this->get('i2precio');
        $i2PorcObraSoc = $this->get('i2PorcObraSoc'); 
        
        $i3troquel = $this->get('i3troquel'); 
        $i3precio = $this->get('i3precio');
        $i3PorcObraSoc = $this->get('i3PorcObraSoc'); 

        /* Chequeamos el loguin del solicitante ******************************************** */
        $logueo = $this->ion_auth->login($pUsuario, $pClave);// true o false  
        
        if(!$logueo){

            $Status = "Error";
            $Data = "USUARIO O CLAVE INCORRECTOS" ;
            $this->set_response(['Status'=>$Status,'Data'=>$Data], REST_Controller::HTTP_OK);    
            return;        
        }      
        /* ********************************************************************************* */

        $validacion = $this->validarAfiliado($pDocAfiliado);

        if($validacion > 0){                    

            $Status = "OK";
            $Data = "";           

            //Validaciones 1º item de la receta -----------------------------------------------
            $i1Status = "";
            $i1Nombre = "";
            $i1Presentacion = "";
            $i1Laboratorio = "";
            $i1Troquel = "";
            $i1CodBarras = "";
            $i1PrecioUnit = "";
            $i1PorcCobertura = "";
            $i1ImpCobertura = "";
            $i1CargoAfiliado = "";
            $i1ErrorItem = "";                        

            if($i1troquel){
            
                $articulo = $this->farmacia_md->getArticuloByTroquel($i1troquel);
            
                if($articulo){
            
                    if($articulo->vademecun > 0){//Chequeamos existencia en vademecum

                        if($i1precio < $articulo->PRECIO * 1.1){// Chequeamos sobreprecio --------
                        
                            $i1Status = "OK";
                            $i1Nombre = $articulo->NOMBRE;
                            $i1Presentacion = $articulo->PRESENTA;
                            $i1Laboratorio = $articulo->LABORATO;
                            $i1Troquel = $articulo->TROQUEL;
                            $i1CodBarras = $articulo->BARRA;
                            $i1PrecioUnit = $i1precio;                            
                            $i1PorcCobertura = $validacion;
                            
                            if($pModalidad == 'SIN_OS'){
                                $i1ImpCobertura = $i1precio * $validacion / 100;
                                $i1CargoAfiliado = $i1precio - $i1ImpCobertura;
                            }
                            else{
                                $i1impObraSoc = $i1precio * $i1PorcObraSoc / 100;
                                $i1ImpCobertura = ($i1precio - $i1impObraSoc) * $validacion / 100;
                                $i1CargoAfiliado = $i1precio - $i1impObraSoc - $i1ImpCobertura; 
                            }
                            
                        }
                        else{
                            $i1Status = "Error";
                            $i1ErrorItem = "Excede precio de manual farmaceutico";                                  
                        }
                    }
                    else{
                        $i1Status = "Error";
                        $i1ErrorItem = "Troquel fuera de vademecum";                        
                    }
                }
                else{
                    $i1Status = "Error";
                    $i1ErrorItem = "Troquel inexistente";                    
                }
            }
            else{
                $i1Status = "Error";
                $i1ErrorItem = "No se reciben parametros para este item";                
            }
                        
            //Validaciones 2º item de la receta -----------------------------------------------
            $i2Status = "";
            $i2Nombre = "";
            $i2Presentacion = "";
            $i2Laboratorio = "";
            $i2Troquel = "";
            $i2CodBarras = "";
            $i2PrecioUnit = "";
            $i2PorcCobertura = "";
            $i2ImpCobertura = "";
            $i2CargoAfiliado = "";
            $i2ErrorItem = "";                        

            if($i2troquel){
            
                $articulo = $this->farmacia_md->getArticuloByTroquel($i2troquel);
            
                if($articulo){
            
                    if($articulo->vademecun > 0){

                        if($i2precio < $articulo->PRECIO * 1.1){// Chequeamos sobreprecio --------
                            $i2Status = "OK";
                            $i2Nombre = $articulo->NOMBRE;
                            $i2Presentacion = $articulo->PRESENTA;
                            $i2Laboratorio = $articulo->LABORATO;
                            $i2Troquel = $articulo->TROQUEL;
                            $i2CodBarras = $articulo->BARRA;
                            $i2PrecioUnit = $i2precio;
                            $i2PorcCobertura = $validacion;

                            if($pModalidad == 'SIN_OS'){
                                $i2ImpCobertura = $i2precio * $validacion / 100;
                                $i2CargoAfiliado = $i2precio - $i2ImpCobertura;
                            }
                            else{
                                $i2impObraSoc = $i2precio * $i2PorcObraSoc / 100;
                                $i2ImpCobertura = ($i2precio - $i2impObraSoc) * $validacion / 100;
                                $i2CargoAfiliado = $i2precio - $i2impObraSoc - $i2ImpCobertura; 
                            }                            
                        }
                        else{
                            $i2Status = "Error";
                            $i2ErrorItem = "Excede precio de manual farmaceutico";                                  
                        }            
                    }
                    else{
                        $i2Status = "Error";
                        $i2ErrorItem = "Troquel fuera de vademecum";                        
                    }
                }
                else{
                    $i2Status = "Error";
                    $i2ErrorItem = "Troquel inexistente";                    
                }
            }
            else{
                $i2Status = "Error";
                $i2ErrorItem = "No se reciben parámetros para este item";                
            }
            
            //Validaciones 3º item de la receta -----------------------------------------------
            $i3Status = "";
            $i3Nombre = "";
            $i3Presentacion = "";
            $i3Laboratorio = "";
            $i3Troquel = "";
            $i3CodBarras = "";
            $i3PrecioUnit = "";
            $i3PorcCobertura = "";
            $i3ImpCobertura = "";
            $i3CargoAfiliado = "";
            $i3ErrorItem = "";                        

            if($i3troquel){
            
                $articulo = $this->farmacia_md->getArticuloByTroquel($i3troquel);
            
                if($articulo){
            
                    if($articulo->vademecun > 0){

                        if($i3precio < $articulo->PRECIO * 1.1){// Chequeamos sobreprecio --------
                            
                            $i3Status = "OK";
                            $i3Nombre = $articulo->NOMBRE;
                            $i3Presentacion = $articulo->PRESENTA;
                            $i3Laboratorio = $articulo->LABORATO;
                            $i3Troquel = $articulo->TROQUEL;
                            $i3CodBarras = $articulo->BARRA;
                            $i3PrecioUnit = $i3precio;
                            $i3PorcCobertura = $validacion;
                            
                            if($pModalidad == 'SIN_OS'){
                                $i3ImpCobertura = $i3precio * $validacion / 100;
                                $i3CargoAfiliado = $i3precio - $i3ImpCobertura;
                            }
                            else{
                                $i3impObraSoc = $i3precio * $i3PorcObraSoc / 100;
                                $i3ImpCobertura = ($i3precio - $i3impObraSoc) * $validacion / 100;
                                $i3CargoAfiliado = $i3precio - $i3impObraSoc - $i3ImpCobertura; 
                            }                            
                        }
                        else{
                            $i3Status = "Error";
                            $i3ErrorItem = "Excede precio de manual farmaceutico";                                  
                        }            
                    }
                    else{
                        $i3Status = "Error";
                        $i3ErrorItem = "Troquel fuera de vademecum";                        
                    }
                }
                else{
                    $i3Status = "Error";
                    $i3ErrorItem = "Troquel inexistente";                    
                }
            }
            else{
                $i3Status = "Error";
                $i3ErrorItem = "No se reciben parámetros para este item";                
            }
            
            /* Aqui registramos temporalmente la autorización ********************************* */
            $CodValidacion = $this->farmacia_md->insertAutorizacionWS(  $pUsuario,
                                                                        $pDocAfiliado,
                                                                        $pNombreMedico,
                                                                        $pNroMatricula,
                                                                        $pFechaReceta,
                                                                        $pModalidad,
                                                                        $pObraSoc,
                                                                        $Status,
                                                                        $Data,
                                                                        $i1Status, 
                                                                        $i1Nombre, 
                                                                        $i1Presentacion, 
                                                                        $i1Laboratorio, 
                                                                        $i1Troquel, 
                                                                        $i1CodBarras, 
                                                                        $i1PrecioUnit, 
                                                                        $i1PorcObraSoc,
                                                                        $i1PorcCobertura, 
                                                                        $i1ImpCobertura, 
                                                                        $i1CargoAfiliado, 
                                                                        $i1ErrorItem,                   
                                                                        $i2Status,
                                                                        $i2Nombre,
                                                                        $i2Presentacion,
                                                                        $i2Laboratorio,
                                                                        $i2Troquel,
                                                                        $i2CodBarras,
                                                                        $i2PrecioUnit,
                                                                        $i2PorcObraSoc,
                                                                        $i2PorcCobertura,
                                                                        $i2ImpCobertura,
                                                                        $i2CargoAfiliado,
                                                                        $i2ErrorItem,                  
                                                                        $i3Status,
                                                                        $i3Nombre,
                                                                        $i3Presentacion,
                                                                        $i3Laboratorio,
                                                                        $i3Troquel,
                                                                        $i3CodBarras,
                                                                        $i3PrecioUnit,
                                                                        $i3PorcObraSoc,
                                                                        $i3PorcCobertura,
                                                                        $i3ImpCobertura,
                                                                        $i3CargoAfiliado,
                                                                        $i3ErrorItem );
            /* ******************************************************************************** */

            $resp = [
                        'Status'=> $Status,
                        'Data'=> $Data,
                        'CodValidacion'=> $CodValidacion,

                        'i1Status' => $i1Status, 
                        'i1Nombre' => $i1Nombre, 
                        'i1Presentacion' => $i1Presentacion, 
                        'i1Laboratorio' => $i1Laboratorio, 
                        'i1Troquel' => $i1Troquel, 
                        'i1CodBarras' => $i1CodBarras, 
                        'i1PrecioUnit' => $i1PrecioUnit, 
                        'i1PorcCobertura' => $i1PorcCobertura, 
                        'i1ImpCobertura' => $i1ImpCobertura, 
                        'i1CargoAfiliado' => $i1CargoAfiliado, 
                        'i1ErrorItem' => $i1ErrorItem, 
                        
                        'i2Status' => $i2Status,
                        'i2Nombre' => $i2Nombre,
                        'i2Presentacion' => $i2Presentacion,
                        'i2Laboratorio' => $i2Laboratorio,
                        'i2Troquel' => $i2Troquel,
                        'i2CodBarras' => $i2CodBarras,
                        'i2PrecioUnit' => $i2PrecioUnit,
                        'i2PorcCobertura' => $i2PorcCobertura,
                        'i2ImpCobertura' => $i2ImpCobertura,
                        'i2CargoAfiliado' => $i2CargoAfiliado,
                        'i2ErrorItem' => $i2ErrorItem,
                        
                        'i3Status' => $i3Status,
                        'i3Nombre' => $i3Nombre,
                        'i3Presentacion' => $i3Presentacion,
                        'i3Laboratorio' => $i3Laboratorio,
                        'i3Troquel' => $i3Troquel,
                        'i3CodBarras' => $i3CodBarras,
                        'i3PrecioUnit' => $i3PrecioUnit,
                        'i3PorcCobertura' => $i3PorcCobertura,
                        'i3ImpCobertura' => $i3ImpCobertura,
                        'i3CargoAfiliado' => $i3CargoAfiliado,
                        'i3ErrorItem' => $i3ErrorItem,

                    ];

            $this->set_response($resp, REST_Controller::HTTP_OK);

        }else{
            $Status = "Error";
            $Data = $validacion;
            $CodValidacion = "0";//Si es error va 0
            $this->set_response(['Status'=>$Status,'Data'=>$Data,'CodValidacion'=>$CodValidacion], REST_Controller::HTTP_OK);
        }
            
    }    

    public function validarAfiliado($dni){

        $titular = $this->farmacia_md->getTitularByDNI($dni);
        if($titular){
            if($this->_validarPagos($titular->CLAVE)){              
                $descto = $this->_validarDescuento($titular->CLAVE);
                if($descto > 0){
                    return $descto;  
                }
                else 
                    return 'NO_DISPONE_ORDEN_DESCTO';
            }   
            else
                return 'NO_REGISTRA_PAGOS';                   
        }
        else{
            $fichas = $this->farmacia_md->getFichasAdherenteByDNI($dni);
            if(count($fichas) > 1){
                return 30;
            }
            else{

                $adherente = $this->farmacia_md->getAdherenteByDNI($dni);
                if($adherente){
                    if($this->_validarPagos($adherente->CLAVE)){                
                        $descto = $this->_validarDescuento($adherente->CLAVE);
                        if($descto > 0){                    
                            return $descto;  
                        }
                        else 
                            return 'NO_DISPONE_ORDEN_DESCTO'; 
                    }   
                    else
                        return 'NO_REGISTRA_PAGOS';                                               
                }
                else
                    return 'NO_EXISTE_AFILIADO';
            }
        }        
    }

    public function users_post()
    {
        // $this->some_model->update_user( ... );
        $message = [
            'id' => 100, // Automatically generated by the model
            'name' => $this->post('name'),
            'email' => $this->post('email'),
            'message' => 'Added a resource'
        ];

        $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP response code
    }

    public function confirmar_get(){

        $CodValidacion = $this->get('CodValidacion');
        $autorizacion = $this->farmacia_md->getAutorizacionByCod($CodValidacion);
        
        
        if(!$autorizacion){
            
            $Status = "Error";
            $Data = "CODIGO DE AUTORIZACION INVALIDO";
            $this->set_response(['Status'=>$Status,'Data'=>$Data], REST_Controller::HTTP_OK);            
            return;
        }
        else{

            if($autorizacion->registrado == 1 ){
                $Status = "Error";
                $Data = "CODIGO DE AUTORIZACION YA FUE UTILIZADO";
                $this->set_response(['Status'=>$Status,'Data'=>$Data], REST_Controller::HTTP_OK);            
                return;                
            }

            if($autorizacion->baja == 1 ){
                $Status = "Error";
                $Data = "CODIGO DE AUTORIZACION ANULADO";
                $this->set_response(['Status'=>$Status,'Data'=>$Data], REST_Controller::HTTP_OK);            
                return;                
            }            
        }
        // ****** BUSCAMOS EL AFILIADO *******************************************************
        $dni = $autorizacion->pDocAfiliado;
        $titular = $this->farmacia_md->getTitularByDNI($dni);
        if($titular){// Verificamos si existe el titular

            $nro_adherente = 0;
            
            $clave = $titular->CLAVE;
            $AFILIADO_NOMBRE = $titular->APELLIDOS.' '.$titular->NOMBRES;
            $descto = $this->_validarDescuento($titular->CLAVE);                    

            if($descto > 0){
                $PORC_DESC_SANBER = $descto;
                $estado = 'OK';
            }
            else 
                $estado = 'NO_DISPONE_ORDEN_DESCTO';
        }
        else{
            $adherente = $this->farmacia_md->getAdherenteByDNIandClave($dni,$clave);
            if($adherente){// Verificamos si existe el adherente
                if(true){//($adherente->CLAVE == $clave) Hacemos doble validacion
                    $nro_adherente = $adherente->ORDEN;
                    
                    $clave = $adherente->CLAVE;
                    $AFILIADO_NOMBRE = $adherente->APELLIDOS.' '.$adherente->NOMBRES;
                    $descto = $this->_validarDescuento($adherente->CLAVE);                  


                    if($descto > 0){
                        $PORC_DESC_SANBER = $descto;
                        $estado = 'OK';
                    }
                    else 
                        $estado = 'NO_DISPONE_ORDEN_DESCTO';
                }
                else
                    $estado = 'NO_CORRESPONDE_DNI_Y_CLAVE';
            }
            else{
                $beneficiario = $this->farmacia_md->getBeneficiarioByDNI($dni);
                if($beneficiario){
                    $nro_adherente = 0;
                    $clave = $beneficiario->DOCBENE;
                    $AFILIADO_NOMBRE = $adherente->APE.' '.$adherente->NOM;
                    $descto = 40;
                    $PORC_DESC_SANBER = $descto;
                    $estado = 'OK';                 
                }
                else{
                    $estado = 'NO_EXISTE_AFILIADO';
                }               
            }
        }
        // ****** FIN BUSCAMOS EL AFILIADO *******************************************************                  
        if($estado == 'OK'){
        
            // ****** FARMACIA_DESC*************************************
            $CLAVE = $clave;
            
            $USOS_ID = 0;
            $ORDEN = 0;            
            
            $MATRICULA_PRESC_MED = $autorizacion->pNroMatricula;

            if($autorizacion->pModalidad == 'CON_OS'){
                $OBRA_SOC = $autorizacion->pObraSoc;
                $PORC_DESC_OBRA_SOC = -1;
                $modalidad = 1;//Con obra social    
        
            }
            elseif($this->input->post('modalidad') == 'PAMI'){
                $OBRA_SOC = 'PAMI';
                $PORC_DESC_OBRA_SOC = -1;
                $modalidad = 1;//Con obra social                                       
            }           
            else{
                $OBRA_SOC = '';
                $PORC_DESC_OBRA_SOC = 0;                
                $modalidad = 2;//Solo San Bernardo
            }

            $DESC_PAMI = 0;
            $SUBTOTAL = 0;
            $TOTAL = 0; 

            $art = [];
            $precio_farm = [];
            $porcentaje_pami = [];
            
            if($autorizacion->i1Troquel){
                $articulo_linea_1 = $this->farmacia_md->getArticuloByTroquel($autorizacion->i1Troquel);         
                if($articulo_linea_1){                  
                    array_push($art, $articulo_linea_1);
                    array_push($precio_farm, floatval($autorizacion->i1PrecioUnit) );
                    $SUBTOTAL = $SUBTOTAL + floatval($autorizacion->i1PrecioUnit);

                    if($autorizacion->pModalidad == 'PAMI' or $autorizacion->pModalidad == 'CON_OS'){
                        $porc_desc_pami_1 = floatval($autorizacion->i1PorcObraSoc);           
                        $DESC_PAMI = $DESC_PAMI + (floatval($autorizacion->i1PrecioUnit) * $porc_desc_pami_1 / 100);  
                        array_push($porcentaje_pami, floatval($autorizacion->i1PorcObraSoc) );
                    }
                    else{
                        array_push($porcentaje_pami, 0 );   
                    }   
                }
            }    

            if($autorizacion->i2Troquel){
                $articulo_linea_2 = $this->farmacia_md->getArticuloByTroquel($autorizacion->i2Troquel);         
                if($articulo_linea_2){                  
                    array_push($art, $articulo_linea_2);
                    array_push($precio_farm, floatval($autorizacion->i2PrecioUnit) );
                    $SUBTOTAL = $SUBTOTAL + floatval($autorizacion->i2PrecioUnit);

                    if($autorizacion->pModalidad == 'PAMI' or $autorizacion->pModalidad == 'CON_OS'){
                        $porc_desc_pami_2 = floatval($autorizacion->i2PorcObraSoc);           
                        $DESC_PAMI = $DESC_PAMI + (floatval($autorizacion->i2PrecioUnit) * $porc_desc_pami_2 / 100);  
                        array_push($porcentaje_pami, floatval($autorizacion->i2PorcObraSoc) );
                    }
                    else{
                        array_push($porcentaje_pami, 0 );   
                    }   
                }
            }

            if($autorizacion->i3Troquel){                
                $articulo_linea_3 = $this->farmacia_md->getArticuloByTroquel($autorizacion->i3Troquel);
                
                if($articulo_linea_3){
                    array_push($art, $articulo_linea_3);
                    array_push($precio_farm, floatval($autorizacion->i3PrecioUnit) );
                    $SUBTOTAL = $SUBTOTAL + floatval($autorizacion->i3PrecioUnit);

                    if($autorizacion->pModalidad == 'PAMI' or $autorizacion->pModalidad == 'CON_OS'){
                        $porc_desc_pami_3 = floatval($autorizacion->i3PorcObraSoc);           
                        $DESC_PAMI = $DESC_PAMI + (floatval($autorizacion->i3PrecioUnit) * $porc_desc_pami_3 / 100);  
                        array_push($porcentaje_pami, floatval($autorizacion->i3PorcObraSoc) );
                    }
                    else{
                        array_push($porcentaje_pami, 0 );   
                    }  
                }   
            }

            if($this->input->post('modalidad') == 'PAMI' or $autorizacion->pModalidad == 'CON_OS'){
                $DESC_OBRA_SOC = $DESC_PAMI;
            }
            else{
                $DESC_OBRA_SOC = $SUBTOTAL * $PORC_DESC_OBRA_SOC / 100; 
            }
            
            $TOTAL = $SUBTOTAL - $DESC_OBRA_SOC;
            $DESC_SANBER = $TOTAL * $PORC_DESC_SANBER / 100;
            $TOTAL = $TOTAL - $DESC_SANBER; 
            
            $AFILIADO_DNI = $autorizacion->pDocAfiliado;
            

            switch ($PORC_DESC_SANBER) {
                case 10:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_10;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_10_OS;
                break;
                case 15:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_15;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_15_OS;
                break;
                case 20:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_20;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_20_OS;
                break;
                case 25:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_25;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_25_OS;
                break;
                case 30:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_30;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_30_OS;
                break;
                case 35:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_35;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_35_OS;
                break;
                case 40:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_40;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_40_OS;
                break;
                case 45:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_45;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_45_OS;
                break;
                case 50:
                if($PORC_DESC_OBRA_SOC == 0) // Solo San Bernardo
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_50;
                else //Con Obra Social
                    $ABSORBE_FARM = $this->farmacia_md->getFarmaciaSucursalByCOD($autorizacion->pUsuario)->ABSORBE_50_OS;
                break;
                default:
                    $ABSORBE_FARM = 0;
                    break;
            }

            $FARMACIA = $autorizacion->pUsuario ;
            $TELEFONO = '' ;
            $FARMACIA_DESC_ID = $this->farmacia_md->insertFarmaciaDesc( $CLAVE
                                                                       ,$FARMACIA
                                                                       ,$AFILIADO_DNI
                                                                       ,$AFILIADO_NOMBRE
                                                                       ,$USOS_ID
                                                                       ,$ORDEN
                                                                       ,$OBRA_SOC
                                                                       ,$PORC_DESC_OBRA_SOC
                                                                       ,$PORC_DESC_SANBER
                                                                       ,$MATRICULA_PRESC_MED
                                                                       ,$SUBTOTAL
                                                                       ,$TOTAL
                                                                       ,$ABSORBE_FARM
                                                                       ,$TELEFONO);
            // ****** FARMACIA_DESC DETALLE ***************************************************
            for ($i=0; $i < count($art); $i++) { 
                $this->farmacia_md->insertFarmaciaDescDetalle( $FARMACIA_DESC_ID
                                                               ,$art[$i]->TROQUEL
                                                               ,$art[$i]->REGISTRO
                                                               ,$art[$i]->NOMBRE
                                                               ,$art[$i]->PRESENTA
                                                               ,$art[$i]->PRECIO
                                                               ,$precio_farm[$i]
                                                               ,$porcentaje_pami[$i] );
            }
            // ****** Insert tabla USOS ********************************************************            
            //if($nro_orden > 0){//Si entra por Nº de Orden, solo actualiza la orden generada por un cajero.              
            if(FALSE){//Si entra por Nº de Orden, solo actualiza la orden generada por un 
                $this->farmacia_md->updateUsoOrden($nro_orden,$uso->PRESTADOR,$FARMACIA); 
                $this->farmacia_md->updateBarcode($FARMACIA_DESC_ID,$USOS_ID);
                
            }
            else{// Sino crea un registro de Orden en la tabla USOS
                $maestro = $this->farmacia_md->getMaestro($CLAVE);
                $ORDEN = $FARMACIA_DESC_ID;
                $DIG_VERIF = ($ORDEN * 719) % 9 + 1;
                $CLAVE = str_replace("/S", "", $maestro->CLAVE);
                $CLAVE = str_replace("/M", "", $CLAVE);
                $CLAVE = str_replace("/E", "", $CLAVE);
                $CLAVE = str_replace("/V", "", $CLAVE);
                $CLAVE_2 = $maestro->CLAVE;
                $ADHEREN = $nro_adherente;
                
                $tipo_convenio = substr($maestro->CLAVE, -2); 
                switch ($tipo_convenio) {
                    case '/S':
                    $CONVENIO = 'SS';//De donde obtengo el convenio?
                        break;
                    case '/M':
                    $CONVENIO = 'MU';//De donde obtengo el convenio?
                        break;      
                    case '/E':
                    $CONVENIO = 'SE';//De donde obtengo el convenio?
                        break;  
                    case '/V':
                    $CONVENIO = 'VI';//De donde obtengo el convenio?
                        break;                                                          
                    default:
                    $CONVENIO = '';//De donde obtengo el convenio?
                        break;
                }
                

                $ID = $dni;
                $PLAN = $maestro->PLAN; 
                $EDAD  = ($nro_adherente > 0) ? $this->_calcularedad($adherente->NACIMIENTO) : $this->_calcularedad($titular->NACIMIENTO);
                $SEXO  = ($nro_adherente > 0) ? $adherente->SEXO : $titular->SEXO;
                $FECHA  = date('Y-m-d');
                $HORA  = intval(date('H')) * 3600 + intval(date('i')) * 60 + intval(date('s'));
                $SERVICIO = '0307000000';
                $CBTE = 'FA';
                $MODALIDAD = $modalidad;
                $VALOR = $PORC_DESC_SANBER;
                $IMPORTE = 0;
                $FEC_CAJA = date('Y-m-d');
                $PRESTADOR = $autorizacion->pUsuario;
                $ESPECIALID = 'FAR';
                $GRU_ESPE = 'FAR';
                $BASE = false;              
                $OPERADOR = substr($autorizacion->pUsuario, 0, 3);
                $ANULADO = false;
                $MATRI_FARM = $MATRICULA_PRESC_MED;
                $FECHA_USO = date('Y-m-d');
                $COMODIN = count($art).' Medicam';

                $USOS_ID = $this->farmacia_md->registrarOrdenUsos( $ORDEN
                                                                    ,$DIG_VERIF
                                                                    ,$CLAVE
                                                                    ,$CLAVE_2
                                                                    ,$ADHEREN
                                                                    ,$CONVENIO
                                                                    ,$ID
                                                                    ,$PLAN
                                                                    ,$EDAD
                                                                    ,$SEXO
                                                                    ,$FECHA
                                                                    ,$HORA
                                                                    ,$SERVICIO
                                                                    ,$CBTE
                                                                    ,$MODALIDAD
                                                                    ,$VALOR
                                                                    ,$IMPORTE
                                                                    ,$FEC_CAJA
                                                                    ,$PRESTADOR
                                                                    ,$ESPECIALID
                                                                    ,$GRU_ESPE
                                                                    ,$BASE
                                                                    ,$ANULADO
                                                                    ,$OPERADOR
                                                                    ,$MATRI_FARM
                                                                    ,$FECHA_USO
                                                                    ,$COMODIN );    

                $this->farmacia_md->updateOrdenFarmaciaDesc($FARMACIA_DESC_ID,$USOS_ID,$ORDEN);
                $this->farmacia_md->updateRegistroAutorizacionWS($CodValidacion,$FARMACIA_DESC_ID);

            }


            $resp = ['Status'=>'OK','Data'=>''];
            $this->set_response($resp, REST_Controller::HTTP_OK);

        }
        else{
            
            $Status = "Error";
            $Data = $estado;
            $this->set_response(['Status'=>$Status,'Data'=>$Data], REST_Controller::HTTP_OK);
        }
                        
    }


    public function anular_get(){

        $CodValidacion = $this->get('CodValidacion');
        $autorizacion = $this->farmacia_md->getAutorizacionByCod($CodValidacion);        
        
        if(!$autorizacion){
            
            $Status = "Error";
            $Data = "CODIGO DE AUTORIZACION INVALIDO";
            $this->set_response(['Status'=>$Status,'Data'=>$Data], REST_Controller::HTTP_OK);            
            return;
        }
        else{
            if($autorizacion->FARMACIA_DESC_ID and $autorizacion->baja == 0){
                $id = $autorizacion->FARMACIA_DESC_ID;
                $fardesc = $this->farmacia_md->getFarmaciaDesc($id);
                $USOS_ID = $fardesc->USOS_ID;
                $ORDEN = $fardesc->ORDEN;
                if($ORDEN > $id)
                    $this->farmacia_md->anular_orden_usos($id, $USOS_ID);
                else
                    $this->farmacia_md->anular_orden($id, $USOS_ID);
            }

            if($autorizacion->baja == 0){
                
                $this->farmacia_md->anular_autorizacion($CodValidacion);
                
                $resp = ['Status'=>'OK','Data'=>''];
                $this->set_response($resp, REST_Controller::HTTP_OK);                
            }            
            else{
                $Status = "Error";
                $Data = "CODIGO DE AUTORIZACION YA FUE ANULADO ANTERIORMENTE";
                $this->set_response(['Status'=>$Status,'Data'=>$Data], REST_Controller::HTTP_OK);
            }

        }

    }


    public function users_delete()
    {
        $id = (int) $this->get('id');

        // Validate the id.
        if ($id <= 0)
        {
            // Set the response and exit
            $this->response(NULL, REST_Controller::HTTP_BAD_REQUEST); // BAD_REQUEST (400) being the HTTP response code
        }

        // $this->some_model->delete_something($id);
        $message = [
            'id' => $id,
            'message' => 'Deleted the resource'
        ];

        $this->set_response($message, REST_Controller::HTTP_NO_CONTENT); // NO_CONTENT (204) being the HTTP response code
    }

    private function _validarPagos($CLAVE){

        $autorizado = false;
        $maestro = $this->farmacia_md->getMaestro($CLAVE);
        $fecha_afil = date("Y-m-d",strtotime($maestro->FECHA_AFIL."+ 30 days"));

        if($maestro->PLAN == '3' or $maestro->PLAN == 'U'){// Planes anticipados de sepelio estàn exluidos de servicios
            $autorizado = false;
        }
        elseif($maestro->ZONA == 999){
            $autorizado = true;
        }       
        elseif( $maestro->GRUPO != 1000 and $maestro->GRUPO != 3000.9 and ($fecha_afil > date('Y-m-d')) ){
            $autorizado = true;
        }//Estos casos son los nuevos afiliados cuyos pagos son con tarjeta o banco y no impactan los pagos al instante     
        else{
            $dias_validez = 45;
            $fecha_actual = date("d-m-Y");
            $fecha_validez = date("Y-m-d",strtotime($fecha_actual."- ".$dias_validez." days"));
            
            $mes_1 = intval(date("n",strtotime($fecha_validez)));
            $anio_1 = intval(date("Y",strtotime($fecha_validez)));      

            $mes_2 = $mes_1 + 1;
            $anio_2 = $anio_1;
            if($mes_2 == 13){
                $mes_2 = 1;
                $anio_2 = $anio_2 + 1;          
            }

            $mes_3 = $mes_2 + 1;
            $anio_3 = $anio_2;
            if($mes_3 == 13){
                $mes_3 = 1;
                $anio_3 = $anio_3 + 1;          
            }

            $mes_4 = $mes_3 + 1;
            $anio_4 = $anio_3;
            if($mes_4 == 13){
                $mes_4 = 1;
                $anio_4 = $anio_4 + 1;          
            }

            $cuotas = $this->farmacia_md->getPagos($CLAVE);

            if($cuotas){
                foreach ($cuotas as $cuota) {
                    if( ($cuota->MES == $mes_1 and $cuota->ANO == $anio_1) or ($cuota->MES == $mes_2 and $cuota->ANO == $anio_2) or ($cuota->MES == $mes_3 and $cuota->ANO == $anio_3) or ($cuota->MES == $mes_4 and $cuota->ANO == $anio_4) ){
                        $autorizado = true;
                        break;
                    }
                }       
            }
        }

        return   $autorizado;
    }

    private function _validarDescuento($CLAVE){
        
        $descto = 0;
        $ordenes = count( $this->farmacia_md->getOrdenesFarm($CLAVE) );
        $reglas = $this->farmacia_md->getReglasFarm();
        
        for ($i=0; $i < count($reglas) ; $i++) { 
            if($i == $ordenes){
                $maestro = $this->farmacia_md->getMaestro($CLAVE);
                if($maestro->PLAN == 'N'){//si es el plan N cualquier orden es al 40%
                    $descto = 40;
                }               
                else
                    $descto = $reglas[$i]->VALOR;

            }
        }


        return $descto;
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


}

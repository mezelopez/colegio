<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>

<html lang="en">
<head>
  <title>San Isidro</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

<!--===============================================================================================-->  
  <link rel="icon" type="image/png" href="<?php echo base_url()?>img/logos/logoCSIL_Transparent.png"/>
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/vendor/animate/animate.css">
<!--===============================================================================================-->  
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/vendor/select2/select2.min.css">
<!--===============================================================================================-->  
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/css/util.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/login/css/main.css">
<!--===============================================================================================-->
<style type="text/css">

.login100-form-title {
    padding: 70px 15px 74px 15px !important;
}  

.login100-form-title::before {
    background-color: rgba(243, 243, 243, 0.5);

}  
.login100-form-btn {
  background-color: #5abf95;
  color
}
.login100-form-btn:hover {
  background-color: #28bba9;
}
</style>
</head>
<body>
  
  <div class="limiter">
    <div class="container-login100">
      <div class="wrap-login100">
        <div class="login100-form-title" style="background-image: url(<?php echo base_url()?>img/logos/logoCSIL_Horizontal_Login.png); background-color: rgb(245, 245, 214, 0.7); !important;">
          <span class="login100-form-title-1">
            
          </span>
        </div>
        <?php if($this->session->flashdata('error_message')){ ?>
          <div class="alert alert-warning alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <b>¡Atención!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('error_message'); ?></span>
          </div>          
        <?php } ?>
        <?php if($this->session->flashdata('ok_message')){ ?>
          <div class="alert alert-success alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <b>¡Atención!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('ok_message'); ?></span>
          </div>          
        <?php } ?>        
        <form class="login100-form validate-form" method="post" action="<?php echo base_url()?>login/login">
          <div class="wrap-input100 validate-input m-b-26" data-validate="Usuario requerido">
            <span class="label-input100">Usuario</span>
            <input class="input100" type="text" name="username" placeholder="Ingrese su nombre de usuario" autofocus>
            <span class="focus-input100"></span>
          </div>

          <div class="wrap-input100 validate-input m-b-18" data-validate = "Contraseña requerida">
            <span class="label-input100">Contraseña</span>
            <input class="input100" type="password" name="password" placeholder="Ingrese la contraseña">
            <span class="focus-input100"></span>
          </div>

          <div class="flex-sb-m w-full p-b-30">
            <div class="contact100-form-checkbox">
              <!--
              <input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
              <label class="label-checkbox100" for="ckb1">
                Recordarme
              </label>

              <a href="" class="txt1" data-toggle="modal" data-target="#myModal">
                ¿Olvidó la contraseña?
              </a> 
               -->            
            </div>

            <div>
              <a href="#" class="txt1">
                <!-- Crear mi cuenta -->
              </a>               
            </div>
          </div>

          <div class="container-login100-form-btn">
            <button class="login100-form-btn" type="submit">
              Acceder
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>


<div class="modal fade" tabindex="-1" role="dialog" id="myModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">        
        <h4 class="modal-title">
          Olvidó su contraseña          
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <form method="post" action="<?php echo base_url()?>login/restartpassword">
        <div class="modal-body" style="background-color: #e8e8e8;">        
          <div class="form-group">
            <label for="usuario"><b>Usuario:</b></label>
            <input class="form-control" type="text" name="usuario" placeholder="Ingrese el nombre de usuario" required>
          </div>
          <div class="form-group">
            <label for="email"><b>E-mail:</b></label>
            <input class="form-control" type="email" name="email" placeholder="Ingrese un correo" required>
            <span>En esta dirección usted recibirá la nueva contraseña.</span>
          </div>
          <hr>
          <div class="form-group">
            <textarea class="form-control" name="descripcion" placeholder="Ingrese un comentario si lo requiere..."></textarea>
          </div>        
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="login100-form-btn">Enviar</button>
        </div>
      </form>  
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!--===============================================================================================-->
  <script src="<?php echo base_url()?>assets/login/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
  <script src="<?php echo base_url()?>assets/login/vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
  <script src="<?php echo base_url()?>assets/login/vendor/bootstrap/js/popper.js"></script>
  <script src="<?php echo base_url()?>assets/login/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
  <script src="<?php echo base_url()?>assets/login/vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
  <script src="<?php echo base_url()?>assets/login/vendor/daterangepicker/moment.min.js"></script>
  <script src="<?php echo base_url()?>assets/login/vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
  <script src="<?php echo base_url()?>assets/login/vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
  <script src="<?php echo base_url()?>assets/login/js/main.js"></script>

</body>
</html>
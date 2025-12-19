<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>CrediSYS</title>
  <link href="<?php echo base_url()?>assets/jquery-ui/jquery-ui.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo base_url()?>assets/bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo base_url()?>assets/chosen/chosen.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo base_url()?>assets/DataTables/media/css/dataTables.bootstrap.css" rel="stylesheet" type="text/css">
  <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
  <link href="<?php echo base_url()?>assets/css/summernote.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo base_url()?>assets/css/sticky-footer-navbar.css" rel="stylesheet" media="screen"> 

</head>
<body>
<nav class="navbar navbar-default navbar-inverse">
  <div class="container">
    <div class="navbar-header">
      <a class="navbar-brand" href="#">

      </a>
    </div>
  </div>
</nav>
<br>
<div id="row">
  <center><img alt="MacroNET" src="<?php echo base_url()?>img/logo.png"></center>
</div>
<br><br><br>
<div id="row">	
  <div class="col-md-4"></div>
  <div class="container col-md-4">
    <div class="alert alert-danger text-center">
      <h3>¡Error!</h3> Datos de ingreso incorrectos   
    </div>
  <form class="form-horizontal" method="post" action="../login/login">
    <div class="form-group">
      <label for="inputEmail3" class="col-sm-2 control-label">Usuario</label>
      <div class="col-sm-10">
        <input  required type="text" class="form-control" id="username" name="username" placeholder="Ingrese su nombre de usuario" autofocus>
      </div>
    </div>
    <div class="form-group">
      <label for="inputPassword3" class="col-sm-2 control-label">Contraseña</label>
      <div class="col-sm-10">
        <input required type="password" class="form-control" id="password" name="password" placeholder="Ingrese la contraseña">
      </div>
    </div>
<br>
    <div class="form-group">
      <div class="col-sm-offset-2 col-sm-10">
        <button type="submit" class="btn btn-primary form-control">Ingresar</button>
      </div>
    </div>
  </form>  
  </div>
  <div class="col-md-4"></div>
</div>

</body>
</html>
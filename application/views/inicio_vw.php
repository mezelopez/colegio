<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>CQ</title>
  <link rel="shortcut icon" href="<?php echo base_url()?>img/icono.png" type="image/x-icon" />
  <!-- Custom screen and print-->
  <link href="<?php echo base_url()?>assets/css/screen.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo base_url()?>assets/css/print.css" rel="stylesheet" type="text/css" media="print" />
  
  <!-- Plugins css -->
  <link href="<?php echo base_url()?>assets/jquery-ui/jquery-ui.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo base_url()?>assets/bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo base_url()?>assets/chosen/chosen.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo base_url()?>assets/DataTables/media/css/dataTables.bootstrap.css" rel="stylesheet" type="text/css" >
  <!-- link href="<?php echo base_url()?>assets/extension/jquery.dataTables.min.css" rel="stylesheet" type="text/css" -->  
  <!-- link href="//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" -->
  <link href="<?php echo base_url()?>assets/css/summernote.css" rel="stylesheet" type="text/css"/>
  <link rel="stylesheet" href="<?php echo base_url()?>assets/zebra-dialog/css/default/zebra_dialog.css" type="text/css">
  <!-- jQuery -->
  <script type="text/javascript" src="<?php echo base_url()?>assets/jquery/jquery-1.8.2.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url()?>assets/jquery-ui/jquery-ui.min.js"></script>

  <!-- highcharts 
  <script src="http://code.highcharts.com/highcharts.js"></script>
  <script src="http://code.highcharts.com/modules/exporting.js"></script>
  -->
  <!-- Zebra dialog-->
  <script type="text/javascript" src="<?php echo base_url()?>assets/zebra-dialog/javascript/zebra_dialog.js"></script>
  <script type="text/javascript">

    $(function() {

     window.location.hash="no-back-button";
   
     window.location.hash="Again-No-back-button" //chrome

     window.onhashchange=function(){window.location.hash="no-back-button";}      

      jQuery.fn.preventDoubleSubmission = function() {
        $(this).on('submit',function(e){
          var $form = $(this);

          if ($form.data('submitted') === true) {
            // Previously submitted - don't submit again
            e.preventDefault();
          } else {
            // Mark it so that the next submit can be ignored
            $form.data('submitted', true);
          }
        });

        // Keep chainability
        return this;
      };

      $('form').preventDoubleSubmission();



    });  


    //Funcion para llamar mensajes de alerta
    function alertaError(titulo,  mensaje){
      $.Zebra_Dialog('<strong>'+mensaje+'</strong>', {
            'type':     'error',
            'title':    titulo
        });
    }

    function alertaExito(titulo,  mensaje){
      $.Zebra_Dialog('<strong>'+mensaje+'</strong>', {
            'type':     'confirmation',
            'title':    titulo
        });
    }

    function alertaPregunta(titulo, mensaje, redireccion){
        $.Zebra_Dialog('<strong>'+mensaje+'</strong>', {
            'type':     'question',
            'title':    titulo,
            'buttons': [
              {caption: 'Si', callback: function() { location.href = "<?php echo site_url()?>"+redireccion; }},
              {caption: 'No', callback: function() { }}
              ]
        });
    }


  function loading(element){
    var imagen = "<img src='<?php echo site_url()?>assets/images/loading.gif' />";
    element.html(imagen);
  }


  </script>
  
  <?php 
  if(isset($jscript))
    echo $jscript; 
  ?>
</head>

<body>
<nav class="navbar navbar-default navbar-inverse">
  <div class="container">

    <div class="navbar-header">
      <a class="navbar-brand pull-rigth" href="<?php echo base_url()?>inicio/inicio">
        <img alt="Colegio San Isidro Labrador" src="<?php echo base_url()?>img/logoCSIL_Transparent.png">
      </a>
    </div>

    <div class="collapse navbar-collapse navbar-ex1-collapse">
   
      <a class="pull-right" style="padding-top:15px; color:white !important" href="<?php echo base_url()?>inicio/logout"><span class="glyphicon glyphicon-off"></span> Cerrar Sesion</a>
      <p class="pull-right" style="padding-top:15px; color:#01DF3A !important"><span class="glyphicon glyphicon-user"></span> <b><?php echo $this->session->userdata('username') ?></b>&nbsp;&nbsp;&nbsp;</p>          
    </div>

  </div>
</nav>

  <!-- Bootstrap -->
  <script type="text/javascript" src="<?php echo base_url()?>assets/bootstrap/js/bootstrap.js"></script>

  <!-- Validate -->
  <script type="text/javascript" src="<?php echo base_url()?>assets/jquery-validate/jquery.validate.js"></script>

  <!-- Cookies JQuery -->
  <script type="text/javascript" src="<?php echo base_url()?>assets/jquery-cookie/jquery.cookie.js"></script>

  <!-- Chosen -->
  <script type="text/javascript" src="<?php echo base_url()?>assets/chosen/chosen.jquery.js"></script>

  <!-- Data Tables -->
  <!-- Data Tables -->
<?php if(!isset($datatable)): ?>
  <script type="text/javascript" src="<?php echo base_url() ?>assets/DataTables/media/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url() ?>assets/DataTables/media/js/dataTables.bootstrap.js" language="javascript"></script>
<?php else: ?>
  <script type="text/javascript" src="<?php echo base_url() ?>assets/extension/jquery.dataTables.min.js" language="javascript"></script>  
<?php endif; ?>
  <!-- jQuery UI Sortable -->
  <script type="text/javascript" src="<?php echo base_url() ?>assets/jquery-ui/ui/minified/jquery.ui.core.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url() ?>assets/jquery-ui/ui/minified/jquery.ui.widget.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url() ?>assets/jquery-ui/ui/minified//jquery.ui.mouse.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url() ?>assets/jquery-ui/ui/minified/jquery.ui.sortable.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url() ?>assets/jquery-ui/ui/minified/jquery.ui.widget.min.js"></script>

  <!-- jQuery UI Draggable & droppable -->
  <script type="text/javascript" src="<?php echo base_url() ?>assets/jquery-ui/ui/minified/jquery.ui.draggable.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url() ?>assets/jquery-ui/ui/minified/jquery.ui.droppable.min.js"></script>

<div class="container">	
<?php 
// $this->load->view($plantilla); 
if($this->session->flashdata('mensaje')){
  echo '<div class="container">
          <div class="col-md-4"></div>
          <div class="col-md-4">
            <div class="alert alert-success" role="alert"><b>'.$this->session->flashdata('mensaje').'</b></div>
          </div>
          <div class="col-md-4"></div>
        </div>';  
}

echo $plantilla;
?>
</div>

</body>
</html>
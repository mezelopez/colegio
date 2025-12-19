<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="icon" type="image/png" href="<?php echo base_url()?>img/logos/logoCSIL_Transparent.png"/>

    <title>San Isidro</title>

    <!-- Bootstrap -->
    <link href="<?php echo base_url()?>assets/plantilla/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="<?php echo base_url()?>assets/plantilla/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?php echo base_url()?>assets/plantilla/vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="<?php echo base_url()?>assets/plantilla/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
  
    <!-- bootstrap-progressbar -->
    <link href="<?php echo base_url()?>assets/plantilla/vendors/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
    <!-- JQVMap -->
    <link href="<?php echo base_url()?>assets/plantilla/vendors/jqvmap/dist/jqvmap.min.css" rel="stylesheet"/>
    <!-- bootstrap-daterangepicker -->
    <link href="<?php echo base_url()?>assets/plantilla/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <!-- Custom Theme Style -->
    <link href="<?php echo base_url()?>assets/plantilla/build/css/custom.min.css" rel="stylesheet">
    <!-- DataTables Style -->
    <link href="<?php echo base_url()?>assets/DataTables/media/css/dataTables.bootstrap.css" rel="stylesheet" type="text/css" >
    <!-- Alerts and Confirm plugin -->   
    <link href="<?php echo base_url()?>assets/plantilla/vendors/confirm/jquery-confirm.min.css" rel="stylesheet" type="text/css" >  
    <!-- Croppr RECORT IMAGE -->  
    <link href="<?php echo base_url()?>assets/css/croppr.min.css" rel="stylesheet"/>
    <!-- SELECT2 -->  
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />

    <style type="text/css">
      .error{
        color:#b30000;
      }
      input[class~="error"]{
          color: #b30000;
          border: 1px solid #b30000;
      } 
      select[class~="error"]{
          color: #b30000;
          border: 1px solid #b30000;
      }   
      .no_visto{
        border: 2px solid #4ea0a3 !important;        
      } 
      
      .nav_title {
          background: #166655 !important;
      } 
      
    </style>
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">
        <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div id="nav_title" class="navbar nav_title" style="border: 0;">
              <a href="<?php echo base_url()?>inicio" class="site_title">

<?php
echo '<center><img src="'.base_url().'img/logos/logoCSIL_blanco.png" alt="SAN ISIDRO LABRADOR" width="65%"  ></center>';
?>              
                
              
              </a>
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->
            <div class="profile clearfix">
              <div class="profile_pic">

              </div>
              <div class="profile_info">
                <span>Bienvenido/a</span>
                <h3><?php echo $alumno->apellido.' '.$alumno->nombre ?></h3>
                <hr>
                <h4 class="text-default"><b><?php echo $alumno->curso.'° AÑO' ?></b></h4>
              </div>
            </div>
            <!-- /menu profile quick info -->
            <br />
            <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <h3>Panel de Novedades</h3>
                <ul class="nav side-menu">
                  <!--
                  <li><a><i class="fa fa-plus-square" aria-hidden="true"></i> Farmacias <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url()?>farmacia/registrar_descuento">Registrar Descuento</a></li>
                      <li><a href="index2.html">Opción 1</a></li>
                      <li><a href="index3.html">Opción 2</a></li>
                      <li><a href="index3.html">Opción 3</a></li>
                    </ul>
                  </li>                                      
                 
                  <li><a><i class="fa fa-plus-square" aria-hidden="true"></i> Farmacias <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url()?>farmacia/registrar_descuento">Registrar Descuento</a></li>
                      <li><a href="index2.html">Opción 1</a></li>
                      <li><a href="index3.html">Opción 2</a></li>
                      <li><a href="index3.html">Opción 3</a></li>
                    </ul>
                  </li>                    
                  <li><a><i class="fa fa-user-md"></i> Consulta Médica <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="index2.html">Opción 1</a></li>
                      <li><a href="index3.html">Opción 2</a></li>
                      <li><a href="index3.html">Opción 3</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-desktop"></i> Teleconsultas <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="index2.html">Opción 1</a></li>
                      <li><a href="index3.html">Opción 2</a></li>
                      <li><a href="index3.html">Opción 3</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-table"></i> Recetarios <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="index2.html">Opción 1</a></li>
                      <li><a href="index3.html">Opción 2</a></li>
                      <li><a href="index3.html">Opción 3</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-bar-chart-o"></i> Datos y Estadísticas <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="index2.html">Opción 1</a></li>
                      <li><a href="index3.html">Opción 2</a></li>
                      <li><a href="index3.html">Opción 3</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-users"></i>Afiliados <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="index2.html">Opción 1</a></li>
                      <li><a href="index3.html">Opción 2</a></li>
                      <li><a href="index3.html">Opción 3</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-unlock-alt"></i> Administrar <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url()?>inicio/usuarios">Usuarios</a></li>
                    </ul>
                  </li>  
                  -->                
                </ul>
              </div>
            </div>
            <!-- /sidebar menu -->

            <!-- /menu footer buttons -->
            <div class="sidebar-footer hidden-small">

            </div>
            <!-- /menu footer buttons -->
          </div>
        </div>

        <!-- top navigation -->
        <div class="top_nav">
          <div class="nav_menu">
              <div class="nav toggle">
                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              </div>
              <nav class="nav navbar-nav">

              </nav>
          </div>
        </div>
        <!-- /top navigation -->

        <!-- page content -->
        <div class="right_col" role="main">
          <!-- top tiles -->
          <?php if(isset($plantilla)){
            echo $plantilla;
          }else{ ?>
          <!--
          <div>            
            <div class="tile_count">
              <div class="col-md-2 col-sm-4  tile_stats_count">
                <span class="count_top"><i class="fa fa-user"></i> Total Afiliados</span>
                <div class="count green">25.504</div>
                <span class="count_bottom"><i class="green">4% </i> El último mes</span>
              </div>
              <div class="col-md-2 col-sm-4  tile_stats_count">
                <span class="count_top"><i class="fa fa-user"></i> Total Varones</span>
                <div class="count">13.500</div>
                <span class="count_bottom"><i class="green"><i class="fa fa-sort-asc"></i>34% </i> El último mes</span>
              </div>
              <div class="col-md-2 col-sm-4  tile_stats_count">
                <span class="count_top"><i class="fa fa-user"></i> Total Mujeres</span>
                <div class="count">12.004</div>
                <span class="count_bottom"><i class="red"><i class="fa fa-sort-desc"></i>12% </i> El último mes</span>
              </div>
              <div class="col-md-2 col-sm-4  tile_stats_count">
                <span class="count_top"><i class="fa fa-user"></i> Ordenes Mensual</span>
                <div class="count">2.315</div>
                <span class="count_bottom"><i class="green"><i class="fa fa-sort-asc"></i>34% </i> El último mes</span>
              </div>
              <div class="col-md-2 col-sm-4  tile_stats_count">
                <span class="count_top"><i class="fa fa-user"></i> Total Sepelios</span>
                <div class="count">732</div>
                <span class="count_bottom"><i class="green"><i class="fa fa-sort-asc"></i>34% </i> El último mes</span>
              </div>
              <div class="col-md-2 col-sm-4  tile_stats_count">
                <span class="count_top"><i class="fa fa-clock-o"></i> Average Time</span>
                <div class="count">123.50</div>
                <span class="count_bottom"><i class="green"><i class="fa fa-sort-asc"></i>3% </i> El último mes</span>
              </div>              
            </div>
          </div>
           /top tiles -->                           
          <div class="x_content">
            <center>


              
            

            </center>              

             

          </div>
        <?php } ?>
        </div>
        <!-- /page content -->

        <!-- hiddens forms -->
        <form id="form-message" method="post" action="<?php echo base_url() ?>inicio/message">          
          <input type="hidden" name="hd_alert_id" id="hd_alert_id">
        </form>
        <!-- /hiddens forms -->

        <!-- footer content -->
        <footer>
          <div class="pull-right">
            Desarrollado por <b>Ing. Ezequiel López</b>
          </div>
          <div class="clearfix"></div>
        </footer>
        <!-- /footer content -->
      </div>
    </div>

    <!-- jQuery -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/jquery/dist/jquery.min.js"></script>

    <script src="<?php echo base_url()?>assets/plantilla/vendors/jquery/dist/jquery.validate.js"></script>
    <!-- Bootstrap -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <!-- FastClick -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/nprogress/nprogress.js"></script>
    <!-- Chart.js -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/Chart.js/dist/Chart.min.js"></script>
    <!-- gauge.js -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/gauge.js/dist/gauge.min.js"></script>
    <!-- bootstrap-progressbar -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
    <!-- iCheck -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/iCheck/icheck.min.js"></script>
    <!-- Skycons -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/skycons/skycons.js"></script>
    <!-- Flot -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/Flot/jquery.flot.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/Flot/jquery.flot.pie.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/Flot/jquery.flot.time.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/Flot/jquery.flot.stack.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/Flot/jquery.flot.resize.js"></script>
    <!-- Flot plugins -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/flot.orderbars/js/jquery.flot.orderBars.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/flot-spline/js/jquery.flot.spline.min.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/flot.curvedlines/curvedLines.js"></script>
    <!-- DateJS -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/DateJS/build/date.js"></script>
    <!-- JQVMap -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/jqvmap/dist/jquery.vmap.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/moment/min/moment.min.js"></script>
    <script src="<?php echo base_url()?>assets/plantilla/vendors/bootstrap-daterangepicker/daterangepicker.js"></script>

    <!-- Custom Theme Scripts -->
    <script src="<?php echo base_url()?>assets/plantilla/build/js/custom.min.js"></script>
    <!-- DataTables Scripts -->
    <script type="text/javascript" src="<?php echo base_url() ?>assets/DataTables/media/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>assets/DataTables/media/js/dataTables.bootstrap.js" language="javascript"></script>
    <!-- Alerts and Confirm Scripts -->
    <script src="<?php echo base_url()?>assets/plantilla/vendors/confirm/jquery-confirm.min.js"></script>    
    <!-- Croppr RECORT IMAGE -->
    <script src="<?php echo base_url()?>assets/jquery/croppr.min.js"></script>
    <!-- SELECT2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>


    
    <script type="text/javascript">
    $(function() {
      $('#menu_toggle').click(function(){
        if($('body').attr('class') == 'nav-md'){
          $('#nav_title').html('<a href="<?php echo base_url()?>inicio" class="site_title"><img src="<?php echo base_url()?>img/logos/logoCSIL_blanco.png" alt="..." width="200"></a>');
        }
        else{
          $('#nav_title').html('<a href="<?php echo base_url()?>inicio" class="site_title"><img src="<?php echo base_url()?>img/logos/logoCSIL.png" alt="..." width="45"></a>');      
        }

      });   
      
      $('.nav_menu').attr('style','height:'+$('#nav_title').height()+'px' );

    });

    function readMessage(id){
      
      $('#hd_alert_id').val(id);
      $('#form-message').submit();

    }
    </script>
    <?php echo $jscript; ?>
  </body>
</html>

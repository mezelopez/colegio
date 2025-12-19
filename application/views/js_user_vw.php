<script type="text/javascript">
$(function() {

  $("#form_edit_user").validate({});
  
  $('.bootstrap-datatable').dataTable({
    "sPaginationType": "bootstrap",
    "oLanguage": {
      "sProcessing":     "Procesando...",
      "sLengthMenu":     "Mostrar _MENU_ registros",
      "sZeroRecords":    "No se encontraron resultados",
      "sEmptyTable":     "Ningún dato disponible en esta tabla",
      "sInfo":           "",
      "sInfoEmpty":      "No hay Registros",
      "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
      "sInfoPostFix":    "",
      "sSearch":         "Buscar:",
      "sUrl":            "",
      "sInfoThousands":  ",",
      "sLoadingRecords": "Cargando...",
      "oPaginate": {
        "sFirst":    "Primero",
        "sLast":     "Último",
        "sNext":     "Siguiente",
        "sPrevious": "Anterior"
      },
      "oAria": {
        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
      }
    },
    "bFilter": true,
    "aLengthMenu": [[5, 10, 15, 25, 50, 100 , -1], [5, 10, 15, 25, 50, 100, "Todos"]],
    "iDisplayLength" : 10
  });

  $('.col-xs-6').addClass('col-md-6').removeClass('col-xs-6');
  $('#tablausuarios_wrapper').removeClass('form-inline');


	$('#btnnewuser').click(function(){
		window.location.href = "<?php echo base_url()?>user/nuevo";
	});

	$('#btncancelar').click(function(){
		window.location.href = "<?php echo base_url()?>inicio/usuarios";
	});	

	$('#tablausuarios').dataTable();

  $('#group').change(function(){
    
    if( $('#group').val() == '2' ){//Grupo Farmacia
      $('#div_farmacia').css('display','block');  
      $('#farmacia').prop('required',true);  
      $('.select2').select2();
      $('#div_nombre').html('-'); //Salto de linea         
      $('#productor').prop('required',false);  
      $('#div_productor').css('display','none');                 
    }
    else if( $('#group').val() == '6' ){//Grupo Ventas
      $('#div_productor').css('display','block');  
      $('#productor').prop('required',true);  
      $('.select2').select2();
      $('#div_nombre').html('-'); //Salto de linea         
      $('#farmacia').prop('required',false);  
      $('#div_farmacia').css('display','none');                
    }
    else{
      $('#farmacia').prop('required',false);  
      $('#div_farmacia').css('display','none');          
      $('#productor').prop('required',false);  
      $('#div_productor').css('display','none');                 
    }

    if($('#group').val()==''){
      $('#permisos').html('');          
    }else{
      $('#permisos').html('<center><img src="<?php echo base_url()?>img/cargando.gif" alt="Cargando..." ></center>');        
      var group_id = $('#group').val();
      $.post(
          "<?php echo site_url('user/ajax_get_permisos')?>",
          { group_id : group_id}, 
          function(data){
            $('#permisos').html(data);
          });              
    }
  });  

  $('#change_password').click(function(){
    
    if( $("#change_password").is(':checked') ){
      $('#password').css('display','block');          
    }else{
        $('#password').css('display','none');          
    }

  }); 


});

function eliminar_user(id,nombre){

  $.confirm({
      title:'<p style="color:#26b99a !important;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alerta</p>',
      content:'¿Esta seguro de que desea eliminar el usuario? USUARIO: '+nombre,
      theme: 'dark',
      buttons: {
          confirm: {
            text: 'Confirmar',
            action: function () {
              window.location.href = "<?php echo base_url()?>user/borrar/"+id;
              //$.alert('Confirmed!');
            }
          },
          cancel: {
            text: 'Cancelar',
            action: function () {
              return;
            }
          }
      }
  }); 

}

</script>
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
  $('#tablaalumnos_wrapper').removeClass('form-inline');


	$('#btnnew').click(function(){
		window.location.href = "<?php echo base_url()?>alumno/nuevo_alumno";
	});

	$('#btncancelar').click(function(){
		window.location.href = "<?php echo base_url()?>alumno/legajos";
	});	

	$('#tablaalumnos').dataTable();

/*  GRABAR ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||| */
  $('#btn_grabar').click(function(){

    if( $("#form_guardar_alumno").valid() ){

      $('#btn_grabar').attr("disabled", true);
      $("#form_guardar_alumno").submit();       

    }
    else
      return; 

  });

  $('#btn_actualizar').click(function(){

    if( $("#form_actualizar_alumno").valid() ){

      $('#btn_actualizar').attr("disabled", true);
      $("#form_actualizar_alumno").submit();       

    }
    else
      return; 

  });
  
/*  |||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||| */ 

});

function eliminar_alumno(id,nombre){

  $.confirm({
      title:'<p style="color:#26b99a !important;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alerta</p>',
      content:'¿Esta seguro de que desea eliminar el alumno? ALUMNO: '+nombre,
      theme: 'dark',
      buttons: {
          confirm: {
            text: 'Confirmar',
            action: function () {
              window.location.href = "<?php echo base_url()?>alumno/borrar_alumno/"+id;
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

function pdf_boletin(code){
  window.open('<?php echo base_url()?>novedades/PDF_Boletin/'+code, '_blank');
}
</script>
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
  $('#tablamenus_wrapper').removeClass('form-inline');
  $('#tablaoptions_wrapper').removeClass('form-inline');


	$('#btn_new').click(function(){
		window.location.href = "<?php echo base_url()?>inicio/nuevo_menu";
	});

	$('#btncancelar').click(function(){
		window.location.href = "<?php echo base_url()?>inicio/adm_menu";
	});	

	$('#tablamenus').dataTable();

});

function eliminar_menu(id,nombre){

  $.confirm({
      title:'<p style="color:#26b99a !important;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alerta</p>',
      content:'¿Esta seguro de que desea eliminar el menú? MENÚ: '+nombre,
      theme: 'dark',
      buttons: {
          confirm: {
            text: 'Confirmar',
            action: function () {
              window.location.href = "<?php echo base_url()?>inicio/borrar_menu/"+id;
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
<script type="text/javascript">
$(function() {

  $("form").validate({});
  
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
  $('#tablamenus_option_wrapper').removeClass('form-inline');
  $('#tablamenus_option_wrapper').removeClass('form-inline');


	$('#btn_new').click(function(){
		window.location.href = "<?php echo base_url()?>inicio/nuevo_menu_option";
	});

	$('#btncancelar').click(function(){
		window.location.href = "<?php echo base_url()?>inicio/adm_menu_option";
	});	

	$('#tablamenus_option').dataTable();

});

function eliminar_menu_option(id,nombre){

  $.confirm({
      title:'<p style="color:#26b99a !important;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alerta</p>',
      content:'¿Esta seguro de que desea eliminar la opción menú? OPCIÓN: '+nombre,
      theme: 'dark',
      buttons: {
          confirm: {
            text: 'Confirmar',
            action: function () {
              window.location.href = "<?php echo base_url()?>inicio/borrar_menu_option/"+id;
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
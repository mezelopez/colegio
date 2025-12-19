<script type="text/javascript">
$(function() {

 
  $('.col-xs-6').addClass('col-md-6').removeClass('col-xs-6');
  $('#tablaprofesores_wrapper').removeClass('form-inline');


	$('.select2').select2();
  $('#tablaprofesores').dataTable();


  $('#alumno_id').change(function(){

    let alumno_id = $('#alumno_id').val();
    let periodo = $('#periodo').val();

    if(alumno_id){
      
      $.post(
          "<?php echo site_url('cobranza/ajax_getObligaciones')?>",
          { alumno_id : alumno_id, periodo : periodo
          }, function(data)
          {
            $('#div_obligaciones').html(data);
          });
    }    
    else
      $('#div_obligaciones').html('');
  });


});


function tipo_pago(nro){
  
  let tipo_pago = $('#tipopago_'+nro).val();
  
  if(tipo_pago == 'CONVENIO'){

    $('#monto_abonado_'+nro).val('');
    $('#monto_abonado_'+nro).prop('readonly',false);
    $('#monto_abonado_'+nro).focus();

  }
  else{
    
    $('#monto_abonado_'+nro).prop('readonly',true);
      let valor = $('#valor_'+nro).val();
      $('#monto_abonado_'+nro).val(valor);
  }
  


}

function registrar_pago(numcuota){

  let alumno_id = $('#alumno_id').val();
  let periodo = $('#periodo').val();
  let valor = $('#valor_'+numcuota).val();
  let tipopago = $('#tipopago_'+numcuota).val();
  let montoabonado = $('#monto_abonado_'+numcuota).val();

  $.post(
      "<?php echo site_url('cobranza/ajax_registrarPago')?>",
      { alumno_id : alumno_id,
        periodo : periodo,
        numcuota : numcuota,
        valor : valor,
        tipopago : tipopago,
        montoabonado : montoabonado
      }, function(data)
      {
        if(data != 'ERROR'){
          $('#monto_abonado_'+numcuota).prop('readonly',true);
          $('#div_'+numcuota).html(data);
          $('#div_tipo_pago_'+numcuota).html('<center><span class="text-success">PAGADO</span></center>');
        }
        else
          alert('ERROR: No se pudo registrar el pago.');
      });
}


function eliminar_profesor(id,nombre){

  $.confirm({
      title:'<p style="color:#26b99a !important;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alerta</p>',
      content:'¿Esta seguro de que desea eliminar? PROFESOR/A: '+nombre,
      theme: 'dark',
      buttons: {
          confirm: {
            text: 'Confirmar',
            action: function () {
              window.location.href = "<?php echo base_url()?>personal/borrar_profesor/"+id;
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
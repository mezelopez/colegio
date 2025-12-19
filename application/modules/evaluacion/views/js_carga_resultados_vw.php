<script type="text/javascript">
$(function() {

  $("#form_edit_user").validate({});
  

  $('.col-xs-6').addClass('col-md-6').removeClass('col-xs-6');


	$('#btncancelar').click(function(){
		window.location.href = "<?php echo base_url()?>plan/asignaturas";
	});	

  $('#asignatura_id').select2(); 
  $('#alumno_id').select2(); 

  $('#asignatura_id').change(function(){

    $('#div_alumnos').html('');
    $('#div_notas').html('');
  
    var asignatura_id = $('#asignatura_id').val();
    if(asignatura_id){
      
      $.post(
          "<?php echo site_url('evaluacion/ajax_getAlumnos')?>",
          { asignatura_id : asignatura_id
          }, function(data)
          {
            $('#div_alumnos').html(data);
            $('.select2').select2();         
          });
    }
  }); 

});

function cargar_notas(){

  $('#div_notas').html('');
  let alumno_id = $('#alumno_id').val();
  let asignatura_id = $('#asignatura_id').val();
  if(alumno_id){
  
    $.post(
        "<?php echo site_url('evaluacion/ajax_getViewCargaNotas')?>",
        { alumno_id : alumno_id, asignatura_id : asignatura_id
        }, function(data)
        {
          $('#div_notas').html(data);
          $('.select2').select2();         
        });  
  }  
}

function guardar_nota(instancia_id){


  let nota = parseInt($('#nota_instancia_'+instancia_id).val());
  let alumno_id = parseInt($('#alumno_id').val());
  let asignatura_id = parseInt($('#asignatura_id').val());

  if($('#nota_instancia_'+instancia_id).valid()){
  
    if(nota >= 0 && alumno_id > 0 && asignatura_id > 0){
  
      $.post(
          "<?php echo site_url('evaluacion/guardar_nota')?>",
          { alumno_id : alumno_id, asignatura_id : asignatura_id, instancia_id : instancia_id, nota : nota
          }, function(data)
          {
            if(data){
              $('#nota_instancia_'+instancia_id).prop('disabled',true);
              $('#btn-guardar-nota_inst_'+instancia_id).replaceWith('<span class="glyphicon glyphicon-ok text-info"><b> CALIFICADO</b></span>');
            }  

          });  
    }  
  }  
}

</script>
<script type="text/javascript">
$(function() {

  $('#group').change(function(){
    
    if($('#group').val()==''){
      $('#div_menu_group').html('');          
    }else{
      $('#div_menu_group').html('<center><img src="<?php echo base_url()?>img/cargando.gif" alt="Cargando..." ></center>');        
      var group_id = $('#group').val();
      $.post(
          "<?php echo site_url('inicio/ajax_get_menu_group')?>",
          { group_id : group_id}, 
          function(data){
            $('#div_menu_group').html(data);
            $('#btncancelar').click(function(){
              window.location.href = "<?php echo base_url()?>inicio/menu_groups";
            });  
            $('#btn_asignar').click(function(){
              if($('#menu').val()){
                var opciones = $('#menu').val();
                for (var i = 0; i < opciones.length ; i++) {
                  var text = $("#menu option[value='"+opciones[i]+"']").text();
                  $("#menu_group").append(new Option( text , opciones[i] ));
                  $("#menu option[value='"+opciones[i]+"']").remove();
                }                                
              }
            }); 

            $('#btn_quitar').click(function(){
              if($('#menu_group').val()){
                var opciones = $('#menu_group').val();
                for (var i = 0; i < opciones.length ; i++) {
                  var text = $("#menu_group option[value='"+opciones[i]+"']").text();
                  $("#menu").append(new Option( text , opciones[i] ));
                  $("#menu_group option[value='"+opciones[i]+"']").remove();
                }                                
              }
            }); 

            $('#btn_guardar').click(function(){
              $('#menu_group option').prop('selected', true);
              $('#form_menu_group').submit();
            }); 
            
          });              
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
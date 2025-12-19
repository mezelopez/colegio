<script type="text/javascript">
$(function() {

  $("form").validate({
    rules: {
      password: {
        required: true,
        normalizer: function(value) {
          return $.trim(value);
        }
      },
      repeat_password: {
        required: true
      }
    },
    messages: {
        password: {
          required: "Ingrese la nueva contraseña.",            
        },
        repeat_password: {
          required: "Repita la nueva contraseña.",            
        }                   
    }
  });
  
	$('#btncancelar').click(function(){
		window.location.href = "<?php echo base_url()?>inicio";
	});	

});



</script>
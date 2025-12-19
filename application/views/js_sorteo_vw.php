<script>
$(function() {
	$('.select2').select2();  

	$("#form_guardar_sorteo").validate({
		rules: {
			documento: {
				required: true
			},
			nombre: {
				required: true
			}												
		},
		messages: {
		    documento: {
		      required: "Este dato es obligatorio.",			      
		    },
		    nombre: {
		      required: "Este dato es obligatorio.",			      
		    }				    				
		}
	});

	$('#btn_grabar').click(function(){

		  if($("#form_guardar_sorteo").valid()){
		  	$('#btn_grabar').attr("disabled", true);
		  	
			$('#form_guardar_sorteo').submit();

		  }
		  else
		    return false;
	});

 
	$('#btn_validar').click(function(){

		  if($("#form_validar_socio").valid()){

    		$('#documento').val('');
    		$('#nombre').val('');
			$('#domicilio').val('');
			$('#codpostal').val('');
			$('#email').val('');
			$('#telefono').val('');
			$('#celular').val('');
			
			$('#div_mensaje').html('<center><img src="<?php echo base_url()?>img/cargando.gif" alt="Cargando..." ></center>');

		  	//$('#btn_validar').attr("disabled", true);
		  	var dni = $('#dni_validar').val();
		    $.post(
		        "<?php echo site_url('sorteo/ajax_getSocioByDni')?>",
		        {  dni : dni 
		        }, function(data)
		        {						

		        	if(data == 'NO_EXISTE'){
						
		        		$('#documento').val('');
		        		$('#nombre').val('');
						$('#div_ficha').hide();
						var alert = '<div class="alert alert-warning alert-dismissible" role="alert">				            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>				            <b>¡Atención!</b> <span style="font-size: 15px !important;">El DNI ingresado no corresponde a un afiliado de San Bernardo.</span></div>';
	        			$('#div_mensaje').html(alert);

		        	}
		        	else if(data == 'NO_PARTICIPA'){
						
		        		$('#documento').val('');
		        		$('#nombre').val('');
						$('#div_ficha').hide();
						var alert = '<div class="alert alert-warning alert-dismissible" role="alert">				            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>				            <b>¡Atención!</b> <span style="font-size: 15px !important;">El DNI ingresado corresponde a una ficha que no está habilitada para participar del sorteo.</span></div>';
	        			$('#div_mensaje').html(alert);

		        	}		        			        	
		        	else if(data == 'DEBE_CUOTA'){
						
		        		$('#documento').val('');
		        		$('#nombre').val('');
						$('#div_ficha').hide();
						var alert = '<div class="alert alert-warning alert-dismissible" role="alert">				            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>				            <b>¡Atención!</b> <span style="font-size: 15px !important;">No es posible participar del sorteo, para mayor información y/o verificar el estado de cuenta comuníquese con el siguiente número telefónico <b>(381) 4-505-571</b>.</span></div>';
	        			$('#div_mensaje').html(alert);

		        	}
		        	else if(data == 'NO_POSEE_TARJETA'){
						
		        		$('#documento').val('');
		        		$('#nombre').val('');
						$('#div_ficha').hide();
						var alert = '<div class="alert alert-warning alert-dismissible" role="alert">				            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>				            <b>¡Atención!</b> <span style="font-size: 15px !important;">No es posible participar del sorteo, para hacerlo debe contar con Tarjeta Club San Bernardo. Solicite su tarjeta enviando un WhatsApp al siguiente número: <b>381 508-8884</b> o solicítela en cualquiera de nuestras sucursales.</span> </div>';
	        			$('#div_mensaje').html(alert);

		        	}		        			        	
		        	else if(data > 0){
						
		        		$('#documento').val('');
		        		$('#nombre').val('');
						$('#div_ficha').hide();
						var alert = '<div class="alert alert-success alert-dismissible" role="alert">				            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><h5><b>¡Atención!</b> El DNI ingresado ya se encuentra participando del sorteo. El Nº de cupón asignado es: <b>'+data+'</b></h5></div>';
	        			$('#div_mensaje').html(alert);

		        	}		        	
		        	else{
		        		$('#div_mensaje').html('');

		        		var afiliado = JSON.parse(data);
		        		$('#clave').val(afiliado.CLAVE);
		        		$('#documento').val(afiliado.NRO_DOC);
		        		$('#nombre').val(afiliado.APELLIDOS+' '+afiliado.NOMBRES);

		        		$('#div_ficha').show();

		        	}

						
		        });
		  }
		  else
		    return false;
	});

	$('#btn_cancelar').click(function(){
		window.location.href = "<?php echo base_url()?>club/email";
	});		


});	

function runScript(e) {
    //See notes about 'which' and 'key'
    if (e.keyCode == 13) {
		$('#btn_validar').click();
		return false;
    }
}

function validarSocio(dni) {
    // Validamos afiliado
    $.post(
        "<?php echo site_url('club/ajax_validarSocioByDni')?>",
        {  dni : dni 
        }, function(data)
        {	
			return data;
        });

}

</script>
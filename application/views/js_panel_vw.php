<script type="text/javascript">
$(function() {

		
});
function imprimir_comprobante(id){
	window.open('<?php echo base_url()?>farmacia/imprimir_comprobante/'+id, '_blank');
}

function imprimir_comprobante_prestacion(id){
	window.open('<?php echo base_url()?>prestador/imprimir_comprobante/'+id, '_blank');
}

</script>
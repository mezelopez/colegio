
<table class="table table-sm table-hover table-condensed table-bordered">
	<thead class="btn-dark">
	<tr>
		<th>Tipo de Obligación</th>
		<th width="15%">Valor</th>
		<th>Tipo de Pago</th>
		<th width="20%">
			Abona Importe
		</th>
		<th></th>
	</tr>
	</thead>
	<tbody>

<?php 

foreach ($obligaciones as $key) { 
	# code...
	if(isset($key->montoabonado)){

		echo '<tr>';
		echo '<td>'.$key->obligacion.'</td>';	
		echo '<td><input readonly type="text" name="valor_'.$key->nro.'" id="valor_'.$key->nro.'" class="form-control form-control-sm" value="'.$key->valor_pago.'" style="font-weight:bold;"></td>';	
		echo '<td><center><span class="text-success">PAGADO</span></center></td>';	
		echo '<td><input readonly type="text" name="monto_abonado_'.$key->nro.'" id="monto_abonado_'.$key->nro.'" class="form-control form-control-sm" value="'.$key->montoabonado.'"></td>';		
		echo '<td>
				<div id="div_'.$key->nro.'">
				<center><a href="'.base_url().'cobranza/PDF_recibo/'.$key->pago_id.'" target="_blank"><span class="glyphicon glyphicon-print"></span> Imprimir Recibo</a></center>
				</div>
			  </td>';		
		echo '</tr>';	
	}
	else{
		echo '<tr>';
		echo '<td>'.$key->obligacion.'</td>';	
		echo '<td><input readonly type="text" name="valor_'.$key->nro.'" id="valor_'.$key->nro.'" class="form-control form-control-sm" value="'.$key->valor.'" style="font-weight:bold;"></td>';	
		echo '<td>';	
		echo '<div id="div_tipo_pago_'.$key->nro.'">
		   	  <select class="form-control form-control-sm" name="tipopago_'.$key->nro.'" id="tipopago_'.$key->nro.'" onchange="tipo_pago('.$key->nro.')">';		
		echo '<option selected value="REGULAR">REGULAR</option>';			
		echo '<option value="CONVENIO">CONVENIO</option>';			
		echo '</select>
			  </div>';		
		echo '</td>';	
		echo '<td><input readonly type="text" name="monto_abonado_'.$key->nro.'" id="monto_abonado_'.$key->nro.'" class="form-control form-control-sm" value="'.$key->valor.'"></td>';		
		echo '<td>
				<div id="div_'.$key->nro.'">
				<center><button type="button" onclick="registrar_pago('.$key->nro.')" class="btn btn-sm btn-info">Registrar Pago</button></center>
				</div>
			  </td>';		
		echo '</tr>';			
	}

}
?>

			
	</tbody>	
</table>
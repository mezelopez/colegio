<style>
.btn-xs{
    padding: 0.3rem 0.5rem !important;
    font-size: 0.675rem !important;
    line-height: 1.5 !important;		
}
</style>
<legend>Administación de Boletines de Calificaciones</legend>
<hr>
<?php if($this->session->flashdata('ok_message')){ ?>
<div class="alert alert-success alert-dismissible" role="alert">
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <b>¡Operación Exitosa!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('ok_message'); ?></span>
</div>          
<?php } ?> 
<?php if($this->session->flashdata('error_message')){ ?>
<div class="alert alert-warning alert-dismissible" role="alert">
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <b>¡Atención!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('error_message'); ?></span>
</div>          
<?php } ?> 



<table class="table table-sm table-hover table-condensed table-bordered bootstrap-datatable" id="tablaalumnos">
	<thead class="btn-dark">
	<tr>
		<th>AÑO</th>
		<th>DNI</th>
		<th>ALUMNO</th>
		<th>E-MAIL</th>
		<th width="15%">BOLETIN</th>
    <?php
    /* 
    	if($this->ion_auth->is_admin()) { ?>
		<th width="6%">Editar</th>
		<th width="6%">Borrar</th>
		<!-- <th width="10%">Permisos</th> -->
    <?php } */ ?>   
	</tr>
	</thead>
	<tbody>
	
	<?php 
	foreach ($alumnos as $a) {
		echo '<tr>';
		echo '<td>'.$a->curso.'</td>';
		echo '<td>'.$a->dni.'</td>';
		echo '<td>'.$a->apellido.', '.$a->nombre.'</td>';
		echo '<td>'.$a->email.'</td>';

		echo '<td><button onclick="imprimir_boletin('.$a->id.')" class="btn-xs btn-default form-control"><span class="glyphicon glyphicon-list-alt"></span> Calificaciones</button></td>';     
		echo '</tr>';
	}
	?>		
	</tbody>	
</table>
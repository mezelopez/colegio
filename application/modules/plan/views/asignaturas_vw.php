<style>
.btn-xs{
    padding: 0.3rem 0.5rem !important;
    font-size: 0.675rem !important;
    line-height: 1.5 !important;		
}
</style>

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
<?php if($this->ion_auth->is_admin()) { ?>
<div class="row">
	<div class="col-md-6">
		<legend>Administación de Asignaturas</legend>
	</div>
	<div class="col-md-6">
		<button type="button" class="btn btn-sm btn-success pull-right" name="btnnew" id="btnnew" accesskey="n"> <span class="glyphicon glyphicon-plus"></span> <b>Nueva Asignatura</b> (alt + N)</button>	
		<button type="button" class="btn btn-sm btn-info pull-right" name="btnprintplan" id="btnprintplan" > <span class="glyphicon glyphicon-print"></span> <b>Imprimir Plan de Estudio</b></button>			
	</div>
</div>
<?php } ?>   

<br>
<table class="table table-sm table-hover table-condensed table-bordered bootstrap-datatable" id="tablaasignaturas">
	<thead class="btn-dark">
	<tr>
		<th>CURSO</th>
		<th>NOMBRE MATERIA</th>
		<th>PROFESOR A CARGO</th>
		<th>TIPO</th>
    <?php if($this->ion_auth->is_admin()) { ?>
		<th width="8%">Editar</th>
		<th width="8%">Borrar</th>
		<!-- <th width="10%">Permisos</th> -->
    <?php } ?>   
	</tr>
	</thead>
	<tbody>
	
	<?php 
	foreach ($asignaturas as $a) {
		echo '<tr>';
		echo '<td>'.$a->curso.'° AÑO</td>';
		echo '<td>'.$a->nombre.'</td>';
		echo '<td>'.$a->profesor_id.'</td>';
		echo '<td>'.$a->trimestral.'</td>';

     if($this->ion_auth->is_admin()) { 
		echo '<td><a href="editar_asignatura/'.$a->id.'"><span class="glyphicon glyphicon-pencil"></span></a></td>';
		$nombre = "'".$a->nombre."'";
		echo '<td><a href="javascript: eliminar_asignatura('.$a->id.','.$nombre.')" ><span class="glyphicon glyphicon-remove"></span></a></td>';	
     } 
		//echo '<td><button onclick="ver_permisos('.$p->id.')" class="btn-xs btn-default form-control"><span class="glyphicon glyphicon-list"></span> Ver</button></td>';     
		echo '</tr>';
	}
	?>		
	</tbody>	
</table>
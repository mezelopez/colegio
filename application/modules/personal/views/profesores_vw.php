<style>
.btn-xs{
    padding: 0.3rem 0.5rem !important;
    font-size: 0.675rem !important;
    line-height: 1.5 !important;		
}
</style>
<legend>
	Administación de Profesores
	<?php if($this->ion_auth->is_admin()) { ?>
	<button type="button" class="btn btn-sm btn-success pull-right" name="btnnew" id="btnnew" accesskey="n"> <span class="glyphicon glyphicon-plus"></span> <b>Nuevo Profesor</b> (alt + N)</button>	
	<?php } ?>   	
</legend>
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


<table class="table table-sm table-hover table-condensed table-bordered bootstrap-datatable" id="tablaprofesores">
	<thead class="btn-dark">
	<tr>
		<th>DNI</th>
		<th>NOMBRE</th>
		<th>TITULO</th>
		<th>EMAIL</th>
		<th>TELEFONO</th>
    <?php if($this->ion_auth->is_admin()) { ?>
		<th width="8%">Editar</th>
		<th width="8%">Borrar</th>
		<!-- <th width="10%">Permisos</th> -->
    <?php } ?>   
	</tr>
	</thead>
	<tbody>
	
	<?php 
	foreach ($profesores as $p) {
		echo '<tr>';
		echo '<td>'.$p->dni.'</td>';
		echo '<td>'.$p->apellido.' '.$p->nombre.'</td>';
		echo '<td>'.$p->titulo.'</td>';
		echo '<td>'.$p->email.'</td>';
		echo '<td>'.$p->telefono.'</td>';	

     if($this->ion_auth->is_admin()) { 
		echo '<td><a href="editar_profesor/'.$p->id.'"><span class="glyphicon glyphicon-pencil"></span></a></td>';
		$nombre = "'".$p->apellido." ".$p->nombre."'";
		echo '<td><a href="javascript: eliminar_profesor('.$p->id.','.$nombre.')" ><span class="glyphicon glyphicon-remove"></span></a></td>';	
     } 

		echo '</tr>';
	}
	?>		
	</tbody>	
</table>
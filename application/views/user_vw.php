<style>
.btn-xs{
    padding: 0.3rem 0.5rem !important;
    font-size: 0.675rem !important;
    line-height: 1.5 !important;		
}
</style>
<legend>Usuarios</legend>
<hr>
<?php 
	$exito = $this->session->flashdata('exito');
	if($exito){ ?>
	<div class="alert alert-success alert-dismissible" role="alert">
	  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	  <strong>Operación Exitosa! &nbsp;</strong><?php echo $exito ?>
	</div>
<?php } ?>
<?php if($this->ion_auth->is_admin()) { ?>
<div>
<button type="button" class="btn btn-sm btn-success pull-left" name="btnnewuser" id="btnnewuser" accesskey="n"> <span class="glyphicon glyphicon-plus"></span> <b>Nuevo Usuario</b> (alt + N)</button>	
</div>
<?php } ?>   

<br><br>
<table class="table table-sm table-hover table-condensed table-bordered bootstrap-datatable" id="tablausuarios">
	<thead class="btn-dark">
	<tr>
		<th>Usuario</th>
		<th>Perfil</th>
		<th>Nombre</th>
		<th>Apellido</th>
    <?php if($this->ion_auth->is_admin()) { ?>
		<th width="6%">Editar</th>
		<th width="6%">Borrar</th>
		<!-- <th width="10%">Permisos</th> -->
    <?php } ?>   
	</tr>
	</thead>
	<tbody>
	
	<?php 
	foreach ($users as $u) {
		echo '<tr>';
		echo '<td>'.$u->username.'</td>';
		echo '<td>'.$u->group_name.'</td>';
		echo '<td>'.$u->first_name.'</td>';
		echo '<td>'.$u->last_name.'</td>';	

     if($this->ion_auth->is_admin()) { 
		echo '<td><a href="../user/editar/'.$u->id.'"><span class="glyphicon glyphicon-pencil"></span></a></td>';
		$nombre = "'".$u->username."'";
		echo '<td><a href="javascript: eliminar_user('.$u->id.','.$nombre.')" ><span class="glyphicon glyphicon-remove"></span></a></td>';	
     } 
		//echo '<td><button onclick="ver_permisos('.$u->id.')" class="btn-xs btn-default form-control"><span class="glyphicon glyphicon-list"></span> Ver</button></td>';     
		echo '</tr>';
	}
	?>		
	</tbody>	
</table>
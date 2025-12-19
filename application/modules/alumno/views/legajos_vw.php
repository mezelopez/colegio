<style>
.btn-xs{
    padding: 0.3rem 0.5rem !important;
    font-size: 0.675rem !important;
    line-height: 1.5 !important;		
}
</style>
<legend>
	Administación de Alumnos

<?php if($this->ion_auth->is_admin()) { ?>
	<button type="button" class="btn btn-sm btn-success pull-right" name="btnnew" id="btnnew" accesskey="n"> <span class="glyphicon glyphicon-plus"></span> <b>Nuevo Alumno</b></button>	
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

<table class="table table-sm table-hover table-condensed table-bordered bootstrap-datatable" id="tablaalumnos">
	<thead class="btn-dark">
	<tr>
		<th>AÑO</th>
		<th>APELLIDO y NOMBRE</th>
		<th>DNI</th>
		<th>EMAIL</th>
		<th>TELEFONO</th>
    <?php if($this->ion_auth->is_admin()) { ?>
		<th width="25%">Opciones</th>
		<!-- <th width="10%">Permisos</th> -->
    <?php } ?>   
	</tr>
	</thead>
	<tbody>
	
	<?php 
	foreach ($alumnos as $a) {
		echo '<tr>';
		echo '<td>'.$a->curso.'°</td>';
		echo '<td>'.$a->apellido.' '.$a->nombre.'</td>';
		echo '<td>'.$a->dni.'</td>';
		echo '<td>'.$a->email.'</td>';	
		echo '<td>'.$a->telefono.'</td>';	

     if($this->ion_auth->is_admin()) { 
		echo '<td>';
		echo '<a href="editar_alumno/'.$a->id.'"><span class="glyphicon glyphicon-pencil"></span></a>';
		$nombre = "'".$a->nombre."'";
		echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		echo '<a href="javascript: eliminar_alumno('.$a->id.','.$nombre.')" ><span class="glyphicon glyphicon-remove"></span></a>';
		echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		echo '<a href="'.base_url().'novedades/alumno/'.$a->code.$a->id.'" target="_blank"><span class="glyphicon glyphicon-log-in"></span> Link Panel</a>';
		echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		echo '<a href="'.base_url().'alumno/QR_acceso/'.$a->id.'" target="_blank"><span class="glyphicon glyphicon-qrcode"></span> Código</a>';		
		echo '</td>';	
     } 
		//echo '<td><button onclick="ver_permisos('.$p->id.')" class="btn-xs btn-default form-control"><span class="glyphicon glyphicon-list"></span> Ver</button></td>';     
		echo '</tr>';
	}
	?>		
	</tbody>	
</table>
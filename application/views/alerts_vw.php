<style>
.btn-xs{
    padding: 0.3rem 0.5rem !important;
    font-size: 0.675rem !important;
    line-height: 1.5 !important;		
}
</style>
<div class="x_panel">
	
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


	<legend>Alertas</legend>
	<hr>
	<?php if($this->ion_auth->is_admin()) { ?>
	<div>
	<button type="button" class="btn btn-sm btn-success pull-left" name="btn_new" id="btn_new" accesskey="n"> <span class="glyphicon glyphicon-plus"></span> <b>Nueva</b></button>	
	</div>
	<?php } ?>   
	<br><br><br>
	<table class="table table-sm table-hover table-condensed table-bordered bootstrap-datatable" id="tablaalerts">
		<thead class="btn-dark">
		<tr>
			<th width="5%"># ID</th>
			<th width="15%">RECEPTORES</th>
			<th width="15%">EMISOR</th>
			<th>ALERTA</th>		
	    <?php if($this->ion_auth->is_admin()) { ?>
			<th width="5%">Edit</th>
			<th width="5%"><span class="glyphicon glyphicon-trash"></th>
			<!-- <th width="10%">Permisos</th> -->
	    <?php } ?>   
		</tr>
		</thead>
		<tbody>
		
		<?php 
		foreach ($alerts as $a) {
			echo '<tr>';
			echo '<td>'.$a->ID.'</td>';
			echo '<td>'.$a->RECEPTORES.'</td>';
			echo '<td>'.$a->EMISOR.'</td>';
			echo '<td>'.$a->ALERTA.'</td>';

	     if($this->ion_auth->is_admin()) { 
			echo '<td><a href="../inicio/editar_alert/'.$a->ID.'"><span class="glyphicon glyphicon-pencil"></span></a></td>';
			echo '<td><a href="javascript: eliminar_alert('.$a->ID.','.$a->ID.')" ><span class="glyphicon glyphicon-remove"></span></a></td>';	
	     } 
			//echo '<td><button onclick="ver_permisos('.$u->id.')" class="btn-xs btn-default form-control"><span class="glyphicon glyphicon-list"></span> Ver</button></td>';     
			echo '</tr>';
		}
		?>		
		</tbody>	
	</table>
</div>

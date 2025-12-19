<div class="row">
	<?php if($this->session->flashdata('ok_message')){ ?>
	<div class="alert alert-success alert-dismissible" role="alert" style="width: 100%;">
	  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	  <b>¡Operación Exitosa!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('ok_message'); ?></span>
	</div>          
	<?php } ?> 
	<?php if($this->session->flashdata('error_message')){ ?>
	<div class="alert alert-warning alert-dismissible" role="alert" style="width: 100%;">
	  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	  <b>¡Atención!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('error_message'); ?></span>
	</div>          
	<?php } ?> 
</div>
<legend>Asignaciones de Menú</legend>
<hr>
<form action="<?php echo base_url()?>inicio/guardar_menu_group" method="post" class="noWait" id="form_menu_group">
<div class="row">
	<div class="col-md-12">		
		<div class="form-group">			
			<label class="control-label" for="group">Seleccione el Perfil</label>
			<div>
				<select required name="group" id="group" class="input-sm form-control">
					<option value="">Elija una opción...</option>
					<?php  foreach ($groups as $g) {
						echo '<option value="'.$g->id.'">'.$g->name.'</option>';
					}					
					?>				
				</select>
			</div>		
		</div>		
	</div>		
</div>
<br>
<div id="div_menu_group">

</div>

</form>	

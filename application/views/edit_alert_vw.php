<form action="<?php echo base_url()?>inicio/actualizar_alert" method="post" class="noWait">
<input type="hidden" name="hd_alert_id" id="hd_alert_id" value="<?php echo $alert->ID ?>" />
<div class="x_panel" style="height: 100%">
<legend>Editar Alerta</legend>
<hr>
	<div class="form-group">
		<label class="control-label col-sm-2" for="nombre">RECEPTORES</label>
		<div class="col-sm-10">
			<select required name="group" id="group" class="input-sm form-control">
				<option value="">Elija una opción...</option>
				<?php  foreach ($groups as $g) {
						if($g->id == $alert->RECEPTORES_GROUP_ID)
							echo '<option selected value="'.$g->id.'">'.$g->description.'</option>';
						else
							echo '<option value="'.$g->id.'">'.$g->description.'</option>';
				}					
				?>				
			</select>
		</div>		
	</div>	
	<br><br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="icon">MENSAJE</label>
		<div class="col-sm-10">
			<textarea required id="mensaje" name="mensaje" class="form-control"><?php echo $alert->ALERTA; ?></textarea>
		</div>		
	</div>	
</div>

<div class="row">

		<div class="col-md-6">
			<button type="button" name="btncancelar" id="btncancelar" class="btn btn-sm btn-dark form-control" accesskey="s">(alt + S) <b>Salir</b> </button>						
		</div>
		<div class="col-md-6">
			<button type="submit" name="guardar" id="guardar" class="btn btn-sm btn-success form-control" accesskey="g">(alt + G) <b>Guardar</b> </button>									
		</div>			

</div>
<br>

</form>	

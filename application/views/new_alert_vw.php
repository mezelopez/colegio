<form action="<?php echo base_url()?>inicio/guardar_alert" method="post" class="noWait">

	<div class="x_panel" style="height: 100%">
		<legend>Nueva Alerta</legend>
		<hr>
		<div class="form-group">
			<label class="control-label col-sm-2" for="nombre">RECEPTORES</label>
			<div class="col-sm-10">
				<select required name="group" id="group" class="input-sm form-control">
					<option value="">Elija una opción...</option>
					<?php  foreach ($groups as $g) {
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
				<textarea required id="mensaje" name="mensaje" class="form-control"></textarea>
			</div>		
		</div>	
	</div>
<br>
<div class="row">

		<div class="col-md-6">
			<button type="button" name="btncancelar" id="btncancelar" class="btn btn-sm btn-dark form-control" accesskey="s">(alt + S) <b>Salir</b> </button>						
		</div>
		<div class="col-md-6">
			<button type="submit" name="guardar" id="guardar" class="btn btn-sm btn-success form-control" accesskey="g">(alt + G) <b>Guardar</b> </button>									
		</div>			

</div>
</form>	

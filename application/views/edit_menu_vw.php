<form action="<?php echo base_url()?>inicio/actualizar_menu" method="post" class="noWait">
<input type="hidden" name="hd_menu_id" id="hd_menu_id" value="<?php echo $menu->id ?>" />
<div class="x_panel" style="height: 100%">
<legend>Editar Menú</legend>
<hr>
	<div class="form-group">
		<label class="control-label col-sm-2" for="nombre">Nombre</label>
		<div class="col-sm-10">
			<input type="text" required name="nombre" placeholder="" id="nombre" class="input-sm form-control" autofocus value="<?php echo $menu->nombre ?>" />
		</div>		
	</div>	
	<br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="icon">Icon</label>
		<div class="col-sm-10">
			<input type="text" required name="icon" placeholder="" id="icon" class="input-sm form-control" value='<?php echo $menu->icon ?>' />
		</div>		
	</div>	
	<br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="orden">Orden</label>
		<div class="col-sm-10">
			<input type="number" required name="orden" placeholder="" id="orden" class="input-sm form-control" value="<?php echo $menu->orden ?>" />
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

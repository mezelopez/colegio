<form action="<?php echo base_url()?>inicio/actualizar_menu_option" method="post" class="noWait">
<input type="hidden" name="hd_menu_option_id" id="hd_menu_option_id" value="<?php echo $menu_option->id ?>" />
<div class="x_panel" style="height: 100%">
<legend>Editar Opción de Menú</legend>
<hr>
	<div class="form-group">
		<label class="control-label col-sm-2" for="menu_id">Menú Padre</label>
		<div class="col-sm-10">
		<select required id="menu_id" name="menu_id" class="form-control">
			<option value="">Seleccione...</option>
			<?php foreach ($menus as $m) {
				if($m->id == $menu_option->menu_id)
					echo '<option selected value="'.$m->id.'">'.$m->nombre.'</option>';
				else
					echo '<option value="'.$m->id.'">'.$m->nombre.'</option>';
			} ?>
		</select>
		</div>		
	</div>
	<br><br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="nombre">Nombre</label>
		<div class="col-sm-10">
			<input type="text" required name="nombre" placeholder="" id="nombre" class="input-sm form-control" autofocus value="<?php echo $menu_option->nombre ?>" />
		</div>		
	</div>	
	<br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="descripcion">Descripción</label>
		<div class="col-sm-10">
			<input type="text" required name="descripcion" id="descripcion" class="input-sm form-control" value="<?php echo $menu_option->descripcion ?>"/>
		</div>		
	</div>	
	<br><br>	
	<div class="form-group">
		<label class="control-label col-sm-2" for="url">URL</label>
		<div class="col-sm-10">
			<input type="text" required name="url" placeholder="" id="url" class="input-sm form-control" value='<?php echo $menu_option->url ?>' />
		</div>		
	</div>	
	<br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="orden">Orden</label>
		<div class="col-sm-10">
			<input type="number" required name="orden" placeholder="" id="orden" class="input-sm form-control" value="<?php echo $menu_option->orden ?>" />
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

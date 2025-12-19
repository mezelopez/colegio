<legend>Nuevo Usuario</legend>
<hr>
<form action="<?php echo base_url()?>user/guardar" method="post" class="noWait">

<div class="row">
	<div class="col-md-6">
		<div class="x_panel" style="height: 100%">
			<div class="form-group">
				<label class="control-label col-sm-2" for="username">Usuario</label>
				<div class="col-sm-10">
					<input type="text" required name="username" placeholder="" id="username" class="input-sm form-control" autofocus />
				</div>		
			</div>	
			<br><br>
			<div class="form-group">
				<label class="control-label col-sm-2" for="group">Grupo</label>
				<div class="col-sm-10">
					<select required name="group" id="group" class="input-sm form-control">
						<option value="">Seleccione el perfil...</option>
						<?php  foreach ($groups as $g) {
							echo '<option value="'.$g->id.'">'.$g->name.'</option>';
						}					
						?>				
					</select>
				</div>		
			</div>		
			<br><br>
							
			<div class="form-group">
				<label class="control-label col-sm-2" for="nombre">Nombre</label>
				<div class="col-sm-10">
					<input required type="text" name="nombre" placeholder="" id="nombre" class="input-sm form-control" />
				</div>						
			</div>
			<div id="div_nombre" style="color:white;">
				<br><br>
			</div>
			<div class="form-group">
				<label class="control-label col-sm-2" for="apellido">Apellido</label>
				<div class="col-sm-10">
					<input required type="text" name="apellido" placeholder="" id="apellido" class="input-sm form-control" />
				</div>		
			</div>		
			<br><br>
			<div class="form-group">
				<label class="control-label col-sm-2" for="email">Email</label>
				<div class="col-sm-10">
					<input required type="email" name="email" placeholder="" id="email" class="input-sm form-control" />
				</div>		
			</div>		
			<br><br>		
			<div class="form-group">
				<label class="control-label col-sm-2" for="password">Password</label>
				<div class="col-sm-10">
					<input required type="text" name="password" placeholder="" id="password" class="input-sm form-control" />
				</div>		
			</div>
			<br><br>
		</div>
	</div>	
	<div class="col-md-6">	
		<div class="x_panel" style="height: 100%">
			<div class="x_title">
				<h2>Permisos <small>administrador</small></h2>
				<div class="clearfix"></div>				
			</div>
			<div class="x_content" id="permisos">

			</div>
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

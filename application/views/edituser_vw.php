<legend>Actualizar Usuario</legend>
<hr>
<form action="<?php echo base_url()?>user/actualizar" method="post" class="noWait" id="form_edit_user">
<input type="hidden" name="id" id="id" value="<?php echo $user->id ?>" />
<input type="hidden" name="group" id="group" value="<?php echo $user->group_id ?>" />

<div class="row">
	<div class="col-md-6">
		<div class="x_panel" style="height: 100%">
			<div class="form-group">
				<label class="control-label col-sm-2" for="username">Usuario</label>
				<div class="col-sm-10">
					<input type="text" required name="username" placeholder="" id="username" class="input-sm form-control" autofocus value="<?php echo $user->username ?>" />
				</div>		
			</div>	
			<br><br>
			<div class="form-group">
				<label class="control-label col-sm-2" for="perfil">Grupo</label>
				<div class="col-sm-10">
					<select disabled name="perfil" id="perfil" class="input-sm form-control">
						<option value="">Seleccione el perfil...</option>
						<?php  foreach ($groups as $g) {
							if($g->id == $user->group_id )
								echo '<option selected value="'.$g->id.'">'.$g->name.'</option>';
							else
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
					<input required type="text" name="nombre" placeholder="" id="nombre" class="input-sm form-control" value="<?php echo $user->first_name ?>"/>
				</div>		
			</div>		
			<br><br>
			<div class="form-group">
				<label class="control-label col-sm-2" for="apellido">Apellido</label>
				<div class="col-sm-10">
					<input required type="text" name="apellido" placeholder="" id="apellido" class="input-sm form-control" value="<?php echo $user->last_name ?>"/>
				</div>		
			</div>		
			<br><br>
			<div class="form-group">
				<label class="control-label col-sm-2" for="email">Email</label>
				<div class="col-sm-10">
					<input required type="email" name="email" placeholder="" id="email" class="input-sm form-control" value="<?php echo $user->email ?>"/>
				</div>		
			</div>		
			<br><br>		
			<div class="form-group">
				<label class="control-label col-sm-2" for="password">Password</label>
				<div class="col-sm-10">
					<label for="change_password">
						<input type="checkbox" name="change_password" id="change_password" />
						Cambiar
					</label>	

					<input required type="text" name="password" placeholder="" id="password" class="input-sm form-control" style="display:none"/>							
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
				<?php if($permisos) echo $permisos; ?>	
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
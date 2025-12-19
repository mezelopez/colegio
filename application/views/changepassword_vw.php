<legend>Actualizar Contraseña</legend>
<hr>
<div class="container well" id="contenedor">
<?php if($this->session->flashdata('error_message')){ ?>
  <div class="alert alert-warning alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    <b>¡Atención!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('error_message'); ?></span>
  </div>          
<?php } ?>	
<form action="<?php echo base_url()?>user/changepassword" method="post" class="noWait">
	<input type="hidden" name="id" id="id" value="<?php echo $user_id ?>" />
	<div class="form-group">
		<label class="control-label col-sm-2" for="username">Usuario</label>
		<div class="col-sm-10">
			<input type="text" readonly name="username" placeholder="" id="username" class="form-control"  value="<?php echo $this->session->userdata('username') ?>"/>
		</div>		
	</div>	
	<br><br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="nombre">Nombre</label>
		<div class="col-sm-10">
			<input readonly type="text" name="nombre" placeholder="" id="nombre" class="form-control" value="<?php echo $this->session->userdata('first_name').' '.$this->session->userdata('last_name'); ?>"/>
		</div>		
	</div>		
	<br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="password">Nueva Contraseña</label>
		<div class="col-sm-10">
			<input required type="password" name="password" placeholder="" id="password" class="form-control"  />
		</div>		
	</div>
	<br><br>
	<div class="form-group">
		<label class="control-label col-sm-2" for="repeat_password">Repita Contraseña</label>
		<div class="col-sm-10">
			<input required type="password" name="repeat_password" placeholder="" id="repeat_password" class="form-control"  />
		</div>		
	</div>
	<br><br>

	<div class="form-group">	
		<label class="control-label col-sm-2" for="cancelar"></label>	
		<div class="col-sm-5">
			<button type="button" name="btncancelar" id="btncancelar" class="btn btn-sm btn-dark form-control" accesskey="s"><span class="glyphicon glyphicon-remove"></span> <b>Cancelar</b> </button>						
		</div>
		<div class="col-sm-5">
			<button type="submit" name="guardar" id="guardar" class="btn btn-sm btn-success form-control" accesskey="g"><span class="glyphicon glyphicon-floppy-disk"></span> <b>Guardar</b> </button>									
		</div>		
	</div>		
	
</form>	
</div>
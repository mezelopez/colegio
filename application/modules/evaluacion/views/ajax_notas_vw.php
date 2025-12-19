<div class="row">
	
		<div class="col-md-3">
			<label for="nota_instancia_1">Nota <b>1° Trimestre</b></label>
		</div>
		<div class="col-md-6">
	<?php if(isset($nota_inst_1)){ ?>
			<input min="0" max="10" disabled type="number" name="nota_instancia_1" id="nota_instancia_1" class="form-control" value="<?php echo $nota_inst_1 ?>">
		</div>
		<div class="col-md-3">			
			<span class="glyphicon glyphicon-ok text-info"><b> CALIFICADO</b></span>
		</div>
	<?php }else{ ?>
			<input min="0" max="10" required type="number" name="nota_instancia_1" id="nota_instancia_1" class="form-control">	
		</div>
		<div class="col-md-3">
			
			<button type="button" name="btn-guardar-nota_inst_1" id="btn-guardar-nota_inst_1" class="form-control btn btn-sm btn-success" onclick="guardar_nota(1)">Guardar</button>
		</div>						
	<?php } ?>

	
</div>
<div class="row">
	
		<div class="col-sm-3">
			<label for="nota_instancia_2">Nota <b>2° Trimestre</b></label>
		</div>
		<div class="col-sm-6">
	<?php if(isset($nota_inst_2)){ ?>
			<input min="0" max="10" disabled type="number" name="nota_instancia_2" id="nota_instancia_2" class="form-control" value="<?php echo $nota_inst_2 ?>">
		</div>
		<div class="col-md-3">			
			<span class="glyphicon glyphicon-ok text-info"><b> CALIFICADO</b></span>
		</div>
	<?php }else{ ?>
			<input min="0" max="10" required type="number" name="nota_instancia_2" id="nota_instancia_2" class="form-control">				
		</div>
		<div class="col-sm-3">
			<button type="button" name="btn-guardar-nota_inst_2" id="btn-guardar-nota_inst_2" class="form-control btn btn-sm btn-success" onclick="guardar_nota(2)">Guardar</button>
		</div>
	<?php } ?>
	
	
</div>	
<div class="row">
	<div class="col-md-3">
		<label for="nota_instancia_3">Nota <b>3° Trimestre</b></label>
	</div>
	<div class="col-md-6">
	<?php if(isset($nota_inst_3)){ ?>
			<input min="0" max="10" disabled type="number" name="nota_instancia_3" id="nota_instancia_3" class="form-control" value="<?php echo $nota_inst_3 ?>">
		</div>
		<div class="col-md-3">			
			<span class="glyphicon glyphicon-ok text-info"><b> CALIFICADO</b></span>
		</div>	
	<?php }else{ ?>
			<input min="0" max="10" required type="number" name="nota_instancia_3" id="nota_instancia_3" class="form-control">				
	</div>
	<div class="col-md-3">
		<button type="button" name="btn-guardar-nota_inst_3" id="btn-guardar-nota_inst_3" class="form-control btn btn-sm btn-success" onclick="guardar_nota(3)">Guardar</button>
	</div>
	<?php } ?>
	
</div>
<div class="row">
	<div class="col-md-3">
		<label for="nota_instancia_4">Nota <b>Final ANUAL</b></label>
	</div>
	<div class="col-md-6">
	<?php if(isset($nota_inst_4)){ ?>
			<input min="0" max="10" disabled type="number" name="nota_instancia_4" id="nota_instancia_4" class="form-control" value="<?php echo $nota_inst_4 ?>">
		</div>
		<div class="col-md-3">			
			<span class="glyphicon glyphicon-ok text-info"><b> CALIFICADO</b></span>
		</div>	
	<?php }else{ ?>
			<input min="0" max="10" required type="number" name="nota_instancia_4" id="nota_instancia_4" class="form-control">				
	</div>
	<div class="col-md-3">
		<button type="button" name="btn-guardar-nota_inst_4" id="btn-guardar-nota_inst_4" class="form-control btn btn-sm btn-success" onclick="guardar_nota(4)">Guardar</button>
	</div>
	<?php } ?>
	
</div>
<div class="row">
	<div class="col-md-3">
		<label for="nota_instancia_5">Nota <b>Diciembre</b></label>
	</div>
	<div class="col-md-6">
	<?php if(isset($nota_inst_5)){ ?>
			<input min="0" max="10" disabled type="number" name="nota_instancia_5" id="nota_instancia_5" class="form-control" value="<?php echo $nota_inst_5 ?>">
		</div>
		<div class="col-md-3">			
			<span class="glyphicon glyphicon-ok text-info"><b> CALIFICADO</b></span>
		</div>	
	<?php }else{ ?>
			<input min="0" max="10" required type="number" name="nota_instancia_5" id="nota_instancia_5" class="form-control">				
	</div>
	<div class="col-md-3">
		<button type="button" name="btn-guardar-nota_inst_5" id="btn-guardar-nota_inst_5" class="form-control btn btn-sm btn-success" onclick="guardar_nota(5)">Guardar</button>
	</div>
	<?php } ?>
	
</div>
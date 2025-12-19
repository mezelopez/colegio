<?php 
$rubro_post=($this->input->post('rubro')) ? $this->input->post('rubro') : array();
$users_post=($this->input->post('buscarUsers')) ? $this->input->post('buscarUsers') : array();
?>
<!-- MODAL SEARCH -->
<div class="modal fade" id="buscarModal" tabindex="-1" role="dialog" aria-labelledby="BuscarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="BuscarModalLabel">Buscar</h4>
      </div>
      <div class="modal-body">
        <form action="<?php echo site_url("buscador/buscar") ?>" method="POST" class="form-horizontal" role="form" id="buscarForm">
          <div class="form-group">
            <label for="input-id" class="sr-only">Palabaras Claves</label>
            <div class="col-sm-12">
              <input type="text" name="palabra_clave" id="palabra_clave" class="form-control" placeholder="Ingrese una o más palabras clave" title="Plabras clave" value="<?php echo $this->input->post('palabra_clave') ?>">
            </div>
          </div>

          <div class="form-group">
            <label for="input-id" class="sr-only">Usuarios</label>
            <div class="col-sm-12">
              <select name="buscarUsers[]" id="input" multiple class="form-control to-chosen" data-placeholder="Seleccione ">
                <?php foreach ($users as $user) { ?>
                <option value="<?php echo $user->id ?>" <?php if(in_array($user->id, $users_post)) echo "selected=\"selected\"" ?>><?php echo $user->last_name.", ".$user->first_name ?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="sr-only" for="fecha_desde">Fecha desde</label>
            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-addon">Desde</span>
                <input type="date" class="form-control datepicker" id="fecha_desde" placeholder="dd/mm/aaaa" name="buscarFecha_desde" value="<?php echo $this->input->post('buscarFecha_desde') ?>">
              </div>
            </div>

            <label class="sr-only" for="fecha_hasta">Fecha hasta</label>
            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-addon">Hasta</span>
                <input type="date" class="form-control datepicker" id="fecha_hasta" placeholder="dd/mm/aaaa" name="buscarFecha_hasta" value="<?php echo $this->input->post('buscarFecha_hasta') ?>">
              </div>
            </div>

          </div>

          <div class="form-group">
            <div class="col-sm-12">
              <p class="help-block">Buscar en: </p>
              <label class="checkbox-inline">
                <input name="rubro[]" type="checkbox" value="productores" <?php if(in_array('productores', $rubro_post) or count($rubro_post)==0) echo "checked=\"checked\""; ?>> Productores
              </label>
              <label class="checkbox-inline">
                <input name="rubro[]" type="checkbox" value="parcelas" <?php if(in_array('parcelas', $rubro_post) or count($rubro_post)==0) echo "checked=\"checked\""; ?>> Parcelas
              </label>
              <label class="checkbox-inline">
                <input name="rubro[]" type="checkbox" value="actividades" <?php if(in_array('actividades', $rubro_post) or count($rubro_post)==0) echo "checked=\"checked\""; ?>> Actividades
              </label>
              <label class="checkbox-inline">
                <input name="rubro[]" type="checkbox" value="lotes" <?php if(in_array('lotes', $rubro_post) or count($rubro_post)==0) echo "checked=\"checked\""; ?>> Lotes
              </label>
            </div>
          </div>

          <div class="form-group">
            <div class="col-sm-12">
              <button type="submit" class="btn btn-primary btn-block">Enviar</button>
            </div>
          </div>
        </form>

      </div>
      <div class="modal-footer">
        <div class="alert alert-warning">
          Seleccione por lo menos un rubro (productores, parcelas, lotes, actividades)
        </div>

      </div>
    </div>
  </div>
</div>
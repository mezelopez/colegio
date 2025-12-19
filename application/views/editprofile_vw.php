<legend>Edita tu Perfil </legend>
<hr>
<form action="<?php echo base_url()?>user/guardar_profile" method="post" class="noWait" id="form_profile">
<div class="row" style="color: white">
  <div class="col-md-5 offset-1" style="border: 2px solid grey; border-radius: 10px; background-color: #2a3f54;padding-bottom: 20px;">
        <h2 style="color: #4fa0a2"><b>1</b> Introduce tu imagen de perfíl</h2>
        <!-- Input file donde se adjunta la imagen -->
        <input type="file" id="image" name="image" required>

        <h2 style="color: #4fa0a2"><b>2</b> Recorta</h2>
        <!-- Editor donde se recortará la imagen con la ayuda de croppr.js -->
        <center><div id="editor" style="width: 50%"></div></center>          
  </div>        
  <div  class="col-md-5" style="border: 2px solid grey; border-radius: 10px; background-color: #2a3f54;">
        <div class="row">
                <center>
                <h2 style="color: #4fa0a2"><b>3</b> Previsualiza el resultado</h2>
                <!-- Previa del recorte -->
                <canvas id="preview" style="width: 50%" class="img-circle"></canvas>

                <!-- Muestra de la imagen recortada en Base64 -->
                <input type="hidden" id="base64" name="base64"></input>          
                </center>
        </div>
        <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                        <button type="button" id="btn_cancelar" class="btn btn-sm btn-dark form-control"><span class="glyphicon glyphicon-remove"></span> Cancelar</button>
                  </div>                        
                </div>                  
                <div class="col-sm-6">
                  <div class="form-group">
                        <button type="button" id="btn_guardar" class="btn btn-sm btn-success form-control"><span class="glyphicon glyphicon-floppy-disk"></span> Guardar Perfil</button>
                  </div>                        
                </div>                                          
        </div>        
  </div>        
  <div class="col-md-1">
  </div>
</div>
</form>


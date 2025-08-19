
<div class='form-group'>
  <div class="alert alert-info col-md-12">
  </div>
</div>

<div class='form-group col-md-12' id="foli4" >
  <div class="col-md-12">
    <label class="control-label" id="lbl_asunto" for="campo_asunto">
      Asunto <font color="#FF0000">*</font>
    </label>
    <div>
      <input id="campo_asunto" name="asunto" type="text" size="80%"
        class="form-control" value="<?=$asunto?>" minlength="20" maxlength="255" tabindex="18"
        required data-error="Se requiere un Asunto. Minimo 20 caracteres." pattern=".{20,}"/>
        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
        <div class="help-block with-errors" ></div>
    </div>
  </div>
</div>

<div class='form-group col-md-12' id="foli111">
  <div class="col-md-12">
    <label class="control-label" id="lbl_comentario" for="campo_comentario">
      Contenido de la solicitud <font color="#FF0000">*</font>
    </label>
    <div>
      <textarea id="campo_comentario" name="comentario" class="form-control" rows="10" cols="100" tabindex="19"
        required data-error="Se requiere un Texto de la comunicación. Minimo 50 caracteres." minlength="50" pattern=".{50,}">
        <?=trim($comentario)?>
      </textarea>
        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
        <div class="help-block with-errors" ></div>
    </div>
  </div>
  <div align="right" id="charNum"></div>
</div>

<ul class="pager">
  <!-- <li class="previous disabled"><a href="#">&larr; Anterior</a></li> -->
  <li class="next btnNext"><a href="#">Siguiente &rarr;</a></li>
</ul>

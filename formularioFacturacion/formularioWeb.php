<?php
/**
 * Desarrollo para ArgoPhp V1.
 * Modulo de Formularios Web para atencion a Ciudadanos.
 * @autor JAIRO LOSADA @correlibre, CNSC
 * @fecha 2019/08
 *
 */
?>

<fieldset>
  <div class='form-group'>
    <div class="alert alert-info col-md-12">
      <label class="control-label" id="title_tipoDocumento"
        for="tipoDocumento">Información personal
      </label>
    </div>
  </div>
  <div  class="form-group div_infAnonimo" style="display:none">
    <div class="col-md-12">
      <div class="alert alert-warning" role="alert">
        Su solicitud sera anónima.  Si usted opta por presentar su comunicación en forma anónima,
        no será posible que reciba de manera directa respuesta por parte de <?=$entidad?>.
        Si desea podr&aacute; indicar un correo electr&oacute;nico para enviar respuesta.
      </div>
    </div>
  </div>

  <div class='form-group  div_infPersonal' id="div_infPersonal" >
    <div class="col-md-6">
      <div>
        <label class="control-label" id="title_tipoDocumento"
          for="tipoDocumento">Tipo de identificaci&oacute;n <font color="#FF0000">*</font>
        </label>
      </div>

      <select id="tipoDocumento" name="tipoDocumento" data-error="Debe seleccionar un tipo de identificación."
        class="form-control field select maximun"  style="width: 250px;" tabindex="3" required>

        <?php if(!$tipoDocumento ) $datoss= "selected"; else $datoss= "";?>
        <option value="0"  <?=$datoss?> >Seleccione</option>
        <?php if($tipoDocumento==1 ) $datoss= "selected"; else $datoss= "";?>
        <option value="1"  <?=$datoss?> >C&eacute;dula de ciudadan&iacute;a</option>
        <?php  //No cambiar el valor 5 de NIT porque se valida  formulariotx.php para guardarlo en empresa ?>
        <?php if($tipoDocumento==5 ) $datoss= "selected"; else $datoss= "";?>
        <option value="5"  <?=$datoss?> >NIT</option>
        <?php if($tipoDocumento==3 ) $datoss= "selected"; else $datoss= "";?>
        <option value="3"  <?=$datoss?> >C&eacute;dula extranjer&iacute;a</option>
        <?php if($tipoDocumento==6 ) $datoss= "selected"; else $datoss= "";?>
        <option value="6"  <?=$datoss?> >NUIP</option>
        <?php if($tipoDocumento==4 ) $datoss= "selected"; else $datoss= "";?>
        <option value="4"  <?=$datoss?> >Pasaporte</option>
      </select>

      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
    </div>
  </div>

  <div class='form-group div_infPersonal' id="div_infPersonal">
    <div class="col-md-6">
      <div>
        <label class="control-label" id="lbl_numid"
          for="campo_numid" required>N&uacute;mero de identificaci&oacute;n <font color="#FF0000">*</font>
        </label>
      </div>

      <input id="campo_numid" name="numid" type="number" class="form-control" style="width: 250px; float: left;"
        value="<?=$numid?>" min="1" max="9999999999" tabindex="4"
        required data-error="Documento es Requerido, La longitud maxima es de 10 caracteres" />
      <button class="btn btn-primary" id="search" title="Buscar y cargar información del proveedor"><i class="fa fa-search"></i></button>
      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
                
    </div>
  </div>

  <div class='form-group  div_infPersonal' id="div_infPersonal">
    <div class="col-md-6">
      <div>
        <label class="control-label" id="title_Nombre" for="valNombreRemitente">
          Nombres <font color="#FF0000">*</font>
        </label>
      </div>

      <input id="nombre_remitente" name="nombre_remitente" type="text"
        class="form-control" style="width: 250px;" tabindex="5" value="<?=$nombre_remitente?>" required />

      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
    </div>
  </div>

	<div class='form-group  div_infPersonal div_apellidos' id="div_infPersonal">
		<div class="col-md-6">
			<label for="campo_apellido" class="control-label">
        Apellidos <font color="#FF0000">*</font>
			</label>

			<div>
				<input id="apellidos_remitente" name="apellidos_remitente" type="text"
		      class="form-control" value="<?=$apellidos_remitente?>" size="30" tabindex="6" style="width: 250px;" required/>

        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
        <div class="help-block with-errors" ></div>
			</div>
		</div>
	</div>

  <div class='form-group div_infEmail'>
    <div class="col-md-6">
      <label class="control-label" id="lbl_email" for="campo_email">
        E-mail <font color="#FF0000">*</font>
      </label>

      <div>
        <input id="campo_email" name="email" type="email" placeholder="usuario@empresa"
          class="form-control"  style="width: 250px;" maxlength="50" tabindex="7" value="<?=$email?>"
          data-error="Email es Invalido." data-success="long success that results in various lines" class="active" require>

        <div class="help-block with-errors" ></div>
      </div>
    </div>
  </div>

  <div class='form-group div_infEmailVerifica'>
    <div class="col-md-6">
      <label class="control-label" id="lbl_email_verifica" for="campo_email_verifica">
      Confirme E-mail  <font color="#FF0000">*</font>
      </label>

      <div>
      <input id="campo_email_verifica" name="email_verifica" type="email" placeholder="usuario@empresa"
        class="form-control"  style="width: 250px;" maxlength="50" tabindex="8" value="<?=$email?>"
        data-match-error="Email no es el mismo." data-match="#campo_email"
        data-success="long success that results in various lines" class="active" require>

      <div class="help-block with-errors" ></div>
      </div>
    </div>
  </div>

  <div class='form-group  div_infPersonal div_infDireccion' id="div_infPersonal">
    <div class="col-md-6">
      <label class="control-label" id="lbl_direccion" for="campo_direccion">
        Direcci&oacute;n
      </label>

      <div>
        <input id="campo_direccion" name="direccion" type="text" style="width: 250px;"
        class="form-control" value="<?=$direccion?>" maxlength="150" tabindex="9" />
      </div>
      <div class="help-block with-errors" ></div>
    </div>
  </div>

  <div class='form-group  div_infPersonal' id="div_infPersonal">
    <div class="col-md-6">
      <label class="control-label" id="lbl_telefono" for="campo_telefono">
        Tel&eacute;fono fijo
      </label>

      <div>
        <input id="campo_telefono" name="telefono" type="number"  class="form-control"
        value="<?=$telefono?>" maxlength="50" tabindex="10" style="width: 250px;"   />
      </div>
    </div>
  </div>

  <div class='form-group  div_infPersonal' id="div_infPersonal">
    <div class="col-md-12">
      <label class="control-label" id="lbl_telefono_movil" for="campo_telefono_movil">
        Tel&eacute;fono m&oacute;vil
      </label>

      <div>
        <input id="campo_telefono_movil" name="telefono_movil" type="number"  class="form-control"
          value="<?=$telefono_movil?>" maxlength="50" tabindex="11" style="width: 250px;" />
      </div>
      <div class="help-block with-errors" ></div>
    </div>
  </div>

  <?php
    if(empty($idPais)) $idPais=170;
    if(empty($idDpto)) $idDpto=11;
	  if(empty($idMuni)) $idMuni=1;

	  if (!isset($esExtranjero)) {
		    $busqueda_cod_pais = "  where id_pais=170 ";
	  } else {
		    $busqueda_cod_pais = " ";
	  }

    $iSqlPais = "select nombre_pais, id_pais from sgd_def_paises $busqueda_cod_pais order by nombre_pais";
    $rsPais = $db->conn->query($iSqlPais);
    $htmlPaisSelect = $rsPais->getMenu2("idPais",$idPais,false,false,false
                                ,"class='form-control field select maximun' id='selectPais' name='idPais' tabindex='11' style=\"width: 250px;  \" onChange='' tabindex='13' " );

    $iSqlDpto = "select dpto_nomb, dpto_codi from departamento WHERE id_pais=$idPais  order by dpto_nomb";
    $rsDpto = $db->conn->query($iSqlDpto);
    $htmlDptoSelect = $rsDpto->getMenu2("idDpto",$idDpto,false,false,false
                                ,"class='form-control field select maximun'
                                 id=\"selectDpto\" tabindex='12' style=\"width: 250px; \" tabindex='14' " );
    //$db->conn->debug = true;
    $iSqlMuni = "select muni_nomb, muni_codi from municipio where dpto_codi=$idDpto  and id_pais=$idPais order by muni_nomb";
    $rsMuni = $db->conn->query($iSqlMuni);
    $htmlMuniSelect = $rsMuni->getMenu2("idMuni",$idMuni,false,false,false
                                ,"class='form-control field select maximun'
                                 id=\"selectMuni\" tabindex='13' style=\"width: 250px; \" tabindex='15' " );
  ?>

  <div class="form-group div_infDivipola  div_infPersonal"   id="folPais" >
    <div class="col-md-6">
      <label class="control-label" id="lbl_pais" for="label">
        Pais <font color="#FF0000">*</font>
      </label>

      <div>
        <?=$htmlPaisSelect ?>
        &nbsp;<font color="#FF0000"></font>
        <input type="hidden" id="idCont" name="idCont" value="1">
        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
        <div class="help-block with-errors" ></div>
      </div>
    </div>
  </div>

  <div class="form-group div_infDivipola div_infPersonal" id="div_infPersonal" >
    <div class="col-md-6">
      <label class="control-label" id="lbl_deptop" for="label">
        Departamento <font color="#FF0000">*</font>
      </label>

      <?=$htmlDptoSelect?>
      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
      <font color="#FF0000"></font>
    </div>
  </div>

  <div class='form-group div_infDivipola div_infPersonal' id="foli112"  >
    <div class="col-md-12">
      <label class="control-label" id="lbl_municipio" for="label2">
        Municipio <font color="#FF0000">*</font>
      </label>

      <?=$htmlMuniSelect?>
      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
    </div>
  </div>




  <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response">
  <input type="hidden" id="captcha_valido" name="captcha_valido">
</fieldset>

<ul class="pager">
  <!-- <li class="previous disabled"><a href="#">&larr; Anterior</a></li> -->
  <li class="next btnNext"><a href="#">Siguiente &rarr;</a></li>
</ul>

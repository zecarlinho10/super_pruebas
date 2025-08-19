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
          for="tipoDocumento">Información personal, Tratamiento de datos personales ......
      </label>

    </div>

  </div>
 
  <div  class="form-group">
      <div class="col-md-6">
      <label class="control-label" id="title_Anonimo" for="anonimo">¿Desea que su petición sea anónima?
			</label>

        <select id="chkAnonimo" name="anonimo" tabindex="2"
				class="form-control field select maximun" style="width: 250px;" >
			  <option value=0 selected="selected">No</option>
			  <option value=1>Sí</option>
		   </select>

     </div>
	</div>

	<div class='form-group div_infPersonal' id="div_infPersonal">
		<div class="col-md-6">
			<div><label class="control-label" id="lbl_numid"
        for="campo_numid" required>N&uacute;mero de identificaci&oacute;n
        <font color="#FF0000">*</font></label>
      </div>
	     <input id="campo_numid" name="numid" type="number" class="form-control" style="width: 250px;"
              value="" maxlength="11" tabindex="3"
              required data-error="Documento es Requerido"  />
        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
        <div class="help-block with-errors" ></div>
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
  <script>
     $("#chkAnonimo").change(function() {
        if($("#chkAnonimo").val()==1){
          //alert('Si usted opta por presentar su comunicación en forma anónima, no será posible que reciba de manera directa respuesta por parte de <?=$entidad?>.')
          //$("#div_infPersonal").hide();
          $('.div_infPersonal').hide();
          $('.div_infPersonal').prop("disabled", true);
          $('.div_infAnonimo').show();
        }else{
          $('.div_infPersonal').show();
          $('.div_infPersonal').prop("disabled", false);
          $('.div_infAnonimo').hide();
        };
      });

  </script>

	<div class='form-group  div_infPersonal' id="div_infPersonal" >
		<div class="col-md-6">
			<label class="control-label" id="title_tipoDocumento"
					for="tipoDocumento">Tipo de identificaci&oacute;n <font color="#FF0000">*</font>
			</label>
		  <select id="tipoDocumento" name="tipoDocumento"
			class="form-control field select maximun"  style="width: 250px;" tabindex="2">
			<option value="0" selected="selected">Seleccione</option>
			<option value="1">C&eacute;dula de ciudadan&iacute;a</option>
			<?php  //No cambiar el valor 5 de NIT porque se valida  formulariotx.php para guardarlo en empresa ?>
			<option value="5">NIT</option>
			<option value="3">C&eacute;dula extranjer&iacute;a</option>
			<option value="2">Tarjeta de identidad</option>
			<option value="6">NUIP</option>
			<option value="4">Pasaporte</option>
		</select>
		</div>
	</div>

  <div class='form-group '>
    <div class="col-md-6"><label class="control-label" id="lbl_email" for="campo_email">
        E-mail <font color="#FF0000">*</font></label>
    <div>
          <input id="campo_email" name="email" type="email" placeholder="usuario@empresa"
  			      class="form-control"  style="width: 250px;" maxlength="50" tabindex="4"
               data-error="eMail es Invalido."  data-success="long success that results in various lines" class="active"
               required>
          <div class="help-block with-errors"></div>

        </div>
  		</div>
  </div>
	<div class='form-group  div_infPersonal' id="div_infPersonal">
    <div class="col-md-6">
			<div><label class="control-label" id="title_Nombre" for="valNombreRemitente">
         Nombres
         <font color="#FF0000">*</font> </label>
       </div>
			<input id="nombre_remitente" name="nombre_remitente" type="text"
			class="form-control" style="width: 250px;" tabindex="5" required />
      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
		</div>
  </div>

	<div class='form-group  div_infPersonal div_apellidos' id="div_infPersonal">
		<div class="col-md-6">
			<label for="campo_apellido" class="control-label">Apellidos
				<font color="#FF0000">*</font>
			</label>
			<div>
				<input id="apellidos_remitente" name="apellidos_remitente" type="text"
				class="form-control" value="" size="30" tabindex="6" style="width: 250px;" required/>
        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
        <div class="help-block with-errors" ></div>
			</div>

		</div>
	</div>

	<div class='form-group  div_infPersonal' id="div_infPersonal">
				<div class="col-md-6"><label class="control-label" id="lbl_direccion" for="campo_direccion">Direcci&oacute;n
				</label>
					<div>
						<input id="campo_direccion" name="direccion" type="text" style="width: 250px;"
						class="form-control" value="" maxlength="150" tabindex="7" required	/>
					</div>
          <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
          <div class="help-block with-errors" ></div>
				</div>
		</div>

		<div class='form-group  div_infPersonal' id="div_infPersonal">
			<div class="col-md-6">
				<label class="control-label" id="lbl_telefono" for="campo_telefono">Tel&eacute;fono fijo
					</label>
			  <div>
					<input id="campo_telefono" name="telefono" type="number"  class="form-control"
           value="" maxlength="50" tabindex="8" style="width: 250px;"   />
			  </div>
		  </div>
		</div>

		<div class='form-group  div_infPersonal' id="div_infPersonal">
			<div class="col-md-6">
				<label class="control-label" id="lbl_telefono_movil" for="campo_telefono_movil">Tel&eacute;fono m&oacute;vil
					</label>
			  <div>
					<input id="campo_telefono_movil" name="telefono_movil" type="number"  class="form-control"
           value="" maxlength="50" tabindex="9" style="width: 250px;"   />
			  </div>
		  </div>
		</div>

  <?php
      if(empty($idPais)) $idPais=170;
      if(empty($idDpto)) $idDpto=11;
      if(empty($idMuni)) $idMuni=1;
      $iSqlPais = "select nombre_pais, id_pais from sgd_def_paises order by nombre_pais";
      $rsPais = $db->conn->query($iSqlPais);
      $htmlPaisSelect = $rsPais->getMenu2("idPais",$idPais,false,false,false
                                  ,"class='form-control field select maximun' id='selectPais' name='idPais' tabindex='11' style=\"width: 250px;  \" onChange='' tabindex='11' " );

      $iSqlDpto = "select dpto_nomb, dpto_codi from departamento WHERE id_pais=$idPais  order by dpto_nomb";
      $rsDpto = $db->conn->query($iSqlDpto);
      $htmlDptoSelect = $rsDpto->getMenu2("idDpto",$idDpto,false,false,false
                                  ,"class='form-control field select maximun'
                                   id=\"selectDpto\" tabindex='9' style=\"width: 250px; \" tabindex='12' " );
      //$db->conn->debug = true;
      $iSqlMuni = "select muni_nomb, muni_codi from municipio where dpto_codi=$idDpto  and id_pais=$idPais order by muni_nomb";
      $rsMuni = $db->conn->query($iSqlMuni);
      $htmlMuniSelect = $rsMuni->getMenu2("idMuni",$idMuni,false,false,false
                                  ,"class='form-control field select maximun'
                                   id=\"selectMuni\" tabindex='10' style=\"width: 250px; \" tabindex='13' " );


   ?>
   	<div class='form-group  div_infPersonal'   id="div_infPersonal" >
        <div class="col-md-12">
    				<label class="control-label" id="lbl_pais"
    				for="label"> Residente en el extranjero: </label>
			<div>
    		<input type="checkbox" tabindex="10" id="esExtranjero" name="esExtranjero" value="1">
		  </div>
			</div>
      </div>


	  <div class='form-group div_infDivipola  div_infPersonal'   id="folPais" >
        <div class="col-md-6">
    				<label class="control-label" id="lbl_pais"
    				for="label"> Pais <font
    				color="#FF0000">*</font> </label>
			<div>
    			  <?=$htmlPaisSelect ?>
    			</select> &nbsp;<font color="#FF0000"></font>
          <input type="hidden" id="idCont" name="idCont" value="1">
		  </div>
			</div>
      </div>

				<div class='form-group div_infDivipola div_infPersonal' id="div_infPersonal" >
          <div class="col-md-6">
            <label class="control-label" id="lbl_deptop"
						for="label"> Departamento <font
						color="#FF0000">*</font> </label>
            <?=$htmlDptoSelect?>
              <font color="#FF0000"></font>
        </div>
      </DIV>



			<div class='form-group div_infDivipola div_infPersonal' id="foli112"  >
        <div class="col-md-12">
						<label class="control-label"
						id="lbl_municipio" for="label2"> Municipio <font
						color="#FF0000">*</font> </label>
					<?=$htmlMuniSelect?>
				</div>
      </div>
				<!--
						<div class='form-grooup'><label class="control-label" id="lbl_tema"
						for="campo_tema">Tema </label>
					<div><select id="campo_tema" name="tema"
						class="field select maximun" tabindex="11">
						<option value="0" selected="selected">Seleccione</option>
						<option value="1">Acerca del Ministerio</option>
						<option value="2">correlibre</option>
						<option value="3">Protecci&oacute;n Social</option>
						<option value="4">Atenci&oacute;n al Ciudadano</option>
						<option value="5">Centro de Comunicaciones</option>
					</select> &nbsp;<font color="#FF0000">*</font></div>
					</li>
					&nbsp;
					-->

			<div class='form-group '>
        <div class="col-md-6">
							<label class="control-label" id="lbl_mediorespuesta"
						for="campo_mediorespuesta">Seleccione un medio por el cual se le dar&aacute; respuesta <font
						color="#FF0000">*</font> </label>
					<select id="campo_mediorespuesta" name="mediorespuesta"
						class="form-control field select maximun" style="width: 250px;"  tabindex="14">
						<option value="0" selected="selected" >Correo Electr&oacute;nico</option>
						<option value="1">A la Dirección - Correo Postal</option>
					</select> &nbsp;<font color="#FF0000"></font>
				</div>
      </div>


		<div class='form-group'>
			<div class="col-md-6">
			  <label class="control-label" id="title_tipoPoblacion"
					for="tipoPoblacion">Tipo de poblaci&oacute;n
				</label>
					<select id="tipoPoblacion" name="tipoPoblacion"
						class="form-control field select maximun" tabindex="15" style="width: 250px;" >
						<?=$temas;?>
							<option value="0" selected="selected">No aplica</option>
				  		<option value="1">Poblaci&oacute;n Desplazada</option>
							<option value="2">Mujer Gestante</option>
							<option value="3">Ni&ntilde;os, Ni&ntilde;as, Adolescentes</option>
							<option value="4">Veterano Fueza P&uacute;blica</option>
							<option value="5">Adulto Mayor</option>
					</select>
				</div>
			</div>



  </fieldset>

  <ul class="pager">
  <!-- <li class="previous disabled"><a href="#">&larr; Anterior</a></li> -->
  <li class="next btnNext"><a href="#">Siguiente &rarr;</a></li>
  </ul>
<script>
   $("#selectDpto").change(function(data){

     $.ajax({
        type: "POST",
        url: "../include/ajax/ajaxDiviPola.php",
        dataType: "json",
        data: { idPais: $('#selectPais').val(), idDpto: $('#selectDpto').val(), vSearch:"muni" },
        success: function(data){
            $('#selectMuni').empty();
            $('#selectMuni').append("<option value='0'>-- Seleccione Municipio --</option>");
            $.each(data,function(i, item){
               if(item["MUNI_CODI"]==1) datos = " selected "; else datos = "  ";
               $('#selectMuni').append('<option value='+item["MUNI_CODI"]+' '+datos+' >'+item["MUNI_NOMB"]+'</option>');

            });
          }
        });
      });
</script>

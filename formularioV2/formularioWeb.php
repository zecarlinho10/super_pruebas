<?php

/**
 * Desarrollo para ArgoPhp V1.
 * Modulo de Formularios Web para atencion a Ciudadanos.
 * @autor JAIRO LOSADA @correlibre, CNSC
 * @fecha 2019/08
 *
 */

?>
<script language="javascript" type="text/javascript" src="js/jquery.js"></script>
<script language="javascript" type="text/javascript" src="js/popup.js"></script>
<link href="css/popup.css" rel="stylesheet" type="text/css" />
<style>
#pop {
   z-index:12;
   position:absolute;
   border: 1px solid #333333;
   text-align:center;
   background:#ffffff;
}
#cerrar {
   float:right;
   margin-right:5px;
   cursor:pointer;
   font:Verdana, Arial, Helvetica, sans-serif;
   font-size:12px;
   font-weight:bold;
   color:#000000;
   background-color:#ffffff;
   width:12px;
   position:relative;
   margin-top:-1px;
   text-align:center;
}

</style>

<script language="javascript" type="text/javascript">


function checkAir_ultra(){
  
  var anonimo = document.getElementById('air_ultra');
  
  if(anonimo.value==1){
    $("#viajes").show();
    //document.getElementById("aerolinea").setAttribute('required', '');
    //document.getElementById("reserva").setAttribute('required', '');
    //document.getElementById("relacion").setAttribute('required', '');
  }else{
    $("#viajes").hide();
    //document.getElementById("aerolinea").removeAttribute('required');
    //document.getElementById("reserva").removeAttribute('required');
    //document.getElementById("relacion").removeAttribute('required');
  }
}

</script>

<fieldset class='tarjeta'>

  <div class="form-group">
    <div class="col-md-12">
      <label class="control-label" id="title_Anonimo" for="anonimo">
        ¿Desea que su petición sea anónima?
      </label>

      <select id="chkAnonimo" name="anonimo" tabindex="2"
        class="form-control field select maximun" style="width: 250px;" >
        <?php
        if (!$anonimo) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }
        ?>
        <option value=0 <?=$datoss?>>No</option>
        <?php
        if ($anonimo == 1) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }
        ?>
        <option value=1 <?=$datoss?>>Sí</option>
      </select>
    </div>
  </div> 
  <?php

    $anonimo = 0;
    ?>
  <input type="hidden" value="0" id="chkAnonimo" name="anonimo" >
  <div  class="form-group div_infAnonimo" style="display:none">
    <div class="col-md-6">
      <div class="alert alert-warning" role="alert">
        Su solicitud sera anónima.  Si usted opta por presentar su comunicación en forma anónima,
        no será posible que reciba de manera directa respuesta por parte de <?=$entidad_largo?>.
        Si desea podr&aacute; indicar un correo electr&oacute;nico para enviar respuesta.
      </div>
    </div>
  </div>



  <div class='form-group '>
    <div class="col-md-6">
      <div>
        <label class="control-label" id="lbl_mediorespuesta"
          for="campo_mediorespuesta">Seleccione un medio para respuesta <font color="#FF0000">*</font>
        </label>
      </div>
<!--  -->
      <select id="campo_mediorespuesta" name="mediorespuesta" data-error="Debe seleccionar un tipo de respuesta."
        class="form-control field select maximun"  required tabindex="16">
      </select>

      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
    </div>
  </div>

  <div class='form-group  div_infPersonal' id="div_infPersonal" >
    <div class="col-md-6">
      <div>
        <label class="control-label" id="title_tipoDocumento"
          for="tipoDocumento">Titular del trámite <font color="#FF0000">*</font>
        </label>
      </div>

      <select name="tipoRem" id="tipoRem" data-error="Debe seleccionar un tipo de solicitante."
        class="form-control field select maximun"   tabindex="3" required>
        <?php if ($tipoDocumento == 1) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <!-- <option value="1"  <?=$datoss?> >Solicitante y apoderado</option>    -->
        <?php if ($tipoDocumento == 1) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="1"  <?=$datoss?> >Solicitante</option>
        <?php  //No cambiar el valor 5 de NIT porque se valida  formulariotx.php para guardarlo en empresa ?>
        <?php if ($tipoDocumento == 3) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="3"  <?=$datoss?> >Apoderado</option>
        <?php if ($tipoDocumento == 3) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>

      </select>

      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
    </div>
  </div>
<div class='form-group  ' id="infPersona">
<div class='form-group  div_infPersonal' id="div_infPersonal" >
    <div class="col-md-6">
      <div>
        <label class="control-label" id="title_tipoDocumento"
          for="tipoDocumento">Tipo de identificaci&oacute;n <font color="#FF0000">*</font>
        </label>
      </div>

      <select id="tipoDocumento" name="tipoDocumento" data-error="Debe seleccionar un tipo de identificación."
        class="form-control field select maximun"   tabindex="3" required>

        <?php if (!$tipoDocumento) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="0"  <?=$datoss?> >Seleccione</option>
        <?php if ($tipoDocumento == 1) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="1"  <?=$datoss?> >CC</option>
        <?php  //No cambiar el valor 5 de NIT porque se valida  formulariotx.php para guardarlo en empresa ?>
        <?php if ($tipoDocumento == 5) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="5"  <?=$datoss?> >NIT</option>
        <?php if ($tipoDocumento == 3) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="3"  <?=$datoss?> >CE</option>
        <?php if ($tipoDocumento == 2) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="2"  <?=$datoss?> >TI</option>
        <?php if ($tipoDocumento == 6) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="6"  <?=$datoss?> >RC</option>
        <?php if ($tipoDocumento == 4) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="4"  <?=$datoss?> >PAS</option>
        <?php if ($tipoDocumento == 7) {
            $datoss = "selected";
        } else {
            $datoss = "";
        }?>
        <option value="7"  <?=$datoss?> >MSI</option>        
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

      <input id="campo_numid" name="numid" type="number" class="form-control"
        value="<?=$numid?>" min="1" max="999999999999" tabindex="4"
        required data-error="Documento es Requerido, La longitud maxima es de 10 caracteres" />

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
    class="form-control"  tabindex="5" value="<?=$nombre_remitente?>"
        data-toggle="popover" data-trigger="focus" title="Dismissible popover" data-content="And here's some amazing content. It's very engaging. Right?"
 required />

      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
    </div>
  </div>

    <div class='form-group  div_infPersonal div_apellidos' id="div_infPersonal">
        <div class="col-md-6">
            <label for="campo_apellido" class="control-label">
        Primer apellido <font color="#FF0000">*</font>
            </label>

            <div>
                <input id="apellidos_remitente" name="apellidos_remitente" type="text"
              class="form-control" value="<?=$apellidos_remitente?>" size="30" tabindex="6"  required/>

        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
        <div class="help-block with-errors" ></div>
            </div>
        </div>
    </div>

        <div class='form-group  div_infPersonal div_apellidos' id="div_infPersonal">
                <div class="col-md-6">
                        <label for="campo_apellido2" class="control-label">
        Segundo apellido <font color="#FF0000"></font>
                        </label>

                        <div>
                                <input id="apellido2_remitente" name="apellido2_remitente" type="text"
                      class="form-control" value="<?=$apellidos_remitente?>" size="30" tabindex="6"  />

        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
        <div class="help-block with-errors" ></div>
                        </div>
                </div>
        </div>


  <div class='form-group div_infEmail'>
    <div class="col-sm-12 col-md-6">
      <label class="control-label" id="lbl_email" for="campo_email">
        E-mail
      </label>

      <div>
        <input id="campo_email" name="email" type="email" placeholder="usuario@empresa"
          class="form-control"  maxlength="50" tabindex="7" value="<?=$email?>"
          data-error="Email es Invalido." data-success="long success that results in various lines" class="active">

        <div class="help-block with-errors" ></div>
      </div>
    </div>
  </div>

  <div class='form-group div_infEmailVerifica'>
    <div class="col-md-6">
      <label class="control-label" id="lbl_email_verifica" for="campo_email_verifica">
        Confirme E-mail
      </label>

      <div>
      <input id="campo_email_verifica" name="email_verifica" type="email" placeholder="usuario@empresa"
        class="form-control"   maxlength="50" tabindex="8" value="<?=$email?>"
        data-match-error="Email no es el mismo." data-match="#campo_email"
        data-success="long success that results in various lines" class="active">

      <div class="help-block with-errors" ></div>
      </div>
    </div>
  </div>

  <div class='form-group  div_infPersonal div_infDireccion' id="div_infPersonal">

    <div class="col-md-6">
  <div id="pop">
   <div id="cerrar">X</div>
   <?php
     include("direccion.html");
    ?>
   <div id="cerrar2">Aceptar</div>
   </div>
      <label class="control-label" id="lbl_direccion" for="campo_direccion">
        Direcci&oacute;n
      </label>

      <div>


        <input id="campo_direccion" name="direccion" type="text"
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
        value="<?=$telefono?>" maxlength="50" tabindex="10"    />
      </div>
    </div>
  </div>

  <div class='form-group  div_infPersonal' id="div_infPersonal">
    <div class="col-md-6">
      <label class="control-label" id="lbl_telefono_movil" for="campo_telefono_movil">
        Tel&eacute;fono m&oacute;vil
      </label>

      <div>
        <input id="campo_telefono_movil" name="telefono_movil" type="number"  class="form-control"
          value="<?=$telefono_movil?>" maxlength="50" tabindex="11"  />
      </div>
      <div class="help-block with-errors" ></div>
    </div>
  </div>
  <?php
    if (empty($idPais)) {
        $idPais = 170;
    }
    if (empty($idDpto)) {
        $idDpto = 11;
    }
    if (empty($idMuni)) {
        $idMuni = 1;
    }

    if (!isset($esExtranjero)) {
          $busqueda_cod_pais = "  where id_pais=170 ";
    } else {
          $busqueda_cod_pais = " ";
    }

    $iSqlPais = "select nombre_pais, id_pais from sgd_def_paises $busqueda_cod_pais order by nombre_pais";
    $rsPais = $db->conn->query($iSqlPais);
    $htmlPaisSelect = $rsPais->getMenu2(
        "idPais",
        $idPais,
        false,
        false,
        false,
        "class='form-control field select maximun' id='selectPais' name='idPais' tabindex='11'    onChange='' tabindex='13' "
    );

    $iSqlDpto = "select dpto_nomb, dpto_codi from departamento WHERE id_pais=$idPais  order by dpto_nomb";
    $rsDpto = $db->conn->query($iSqlDpto);
    $htmlDptoSelect = $rsDpto->getMenu2(
        "idDpto",
        $idDpto,
        false,
        false,
        false,
        "class='form-control field select maximun'
                                 id=\"selectDpto\" tabindex='12'  tabindex='14' "
    );
    //$db->conn->debug = true;
    $iSqlMuni = "select muni_nomb, muni_codi from municipio where dpto_codi=$idDpto  and id_pais=$idPais order by muni_nomb";
    $rsMuni = $db->conn->query($iSqlMuni);
    $htmlMuniSelect = $rsMuni->getMenu2(
        "idMuni",
        $idMuni,
        false,
        false,
        false,
        "class='form-control field select maximun'
                                 id=\"selectMuni\" tabindex='13'  tabindex='15' "
    );
    ?>
<!--
  <div class="form-group  div_infPersonal text-center"   id="div_infPersonal" >
    <div class="col-md-4">
      <label class="form-check-label" id="lbl_esExtranjero" for="label">
        Residente en el extranjero:
      </label>

      <div>
      <span> </span>
    <input type="checkbox" class="form-check-input" tabindex="12" name="esExtranjero" value="1">
        <div class="help-block with-errors" ></div>
      </div>
    </div>
  </div>
-->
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
    <div class="col-md-6">
      <label class="control-label" id="lbl_municipio" for="label2">
        Municipio <font color="#FF0000">*</font>
      </label>

      <?=$htmlMuniSelect?>
      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
    </div>
  </div>
</div>  <!--  Div infPersona -->

    <!--
        <div class='form-grooup'>
      <label class="control-label" id="lbl_tema" for="campo_tema">Tema</label>

        <div>
        <select id="campo_tema" name="tema"
                class="field select maximun" tabindex="11">
                <option value="0" selected="selected">Seleccione</option>
                <option value="1">Acerca del Ministerio</option>
                <option value="2">correlibre</option>
                <option value="3">Protecci&oacute;n Social</option>
                <option value="4">Atenci&oacute;n al Ciudadano</option>
                <option value="5">Centro de Comunicaciones</option>
            </select>
        &nbsp;<font color="#FF0000">*</font>
      </div>
        </li>
        &nbsp;
        -->
    <script>
    $solicitante =0;
    $soli = false;
    $( document ).ready(function() {
      $("#agregarP").hide();
    });
   $(this).fadeOut('slow');
   $( "#campo_direccion" ).click(function() {
      $("#pop").fadeIn('slow');
   });
   $( "#campo_direccion" ).focus(function() {
       $("#pop").fadeIn('slow');
       $("#ord1").focus();
   });
   //Función para cerrar el popup
   $("#cerrar").click(function (){
      $("#pop").fadeOut('slow');
   });
   $("#cerrar2").click(function (){
      $("#pop").fadeOut('slow');
      funDir();
   });


   $("#ord1").change(function(){ funDir(); });
   $("#dirNumero1").change(function(){ funDir(); });
   $("#dirNumero2").change(function(){ funDir(); });
   $("#dirNumero3").change(function(){ funDir(); });
   $("#ord2").change(function(){ funDir(); });
   $("#dirAdicional").change(function(){ funDir(); });


   function funDir(){
     if($("#dirNumero1").val() && $("#dirNumero2").val() ){
        dir = $("#ord1").val() + " " + $("#dirNumero1").val() + " # " + $("#dirNumero2").val() + " " + $("#ord4").val() + " - " + $("#dirNumero3").val() + " "+$("#ord2").val()+ " " +$('#dirAdicional').val();
        $("#campo_direccion").val(dir);
     }
   }
   function agregarFila() {
       //$solicitante++;
       //console.log($solicitante);
       if(!validarFormulario('persona')){
        console.log("Error de validacion");
        return;
       }
       $('#countUsers').val(parseInt($('#countUsers').val())+1);
       var idUs=$('#countUsers').val();
       tipoRem = $("#tipoRem").val();
           var idTema = <?=$tema_1?>;
            if(tipoRem==1) tipoRemText = "Solicitante y titular";
            if(tipoRem==1) tipoRemText = "Solicitante";
        if(tipoRem==3) {tipoRemText = "Apoderado"; $solicitante =1;
         // if($idTema==10)$("#container-3").hide();
         // if($idTema==11)$("#container-6").hide();
        }

            identificacion = $("#campo_numid").val();
        nombres = $("#nombre_remitente").val() + " "+ $("#apellidos_remitente").val() +" "+ $("#apellido2_remitente").val();
            direccion = $("#campo_direccion").val();
            email = $("#campo_email").val();
        telefono = $("#telefono").val()+ " "+$("#telefono_movil").val();
//      var indexPersona = person+idUs;
//      console.log(indexPersona);
            var htmlTags = '<tr id="person'+idUs+'">'+
                    '<td><span class="tipoRem hidden">'+tipoRem+'</span>'+ tipoRemText + '</td>'+
                    '<td><span class="numIdentificacion">' + identificacion + '</span></td>'+
                    '<td><span class="nombre_remitente">' + $("#nombre_remitente").val() + '</span> <span class="apellidos_remitente">'+ $("#apellidos_remitente").val() +" "+ $("#apellido2_remitente").val()+ '</span></td>'+
                    '<td><span class="direccion">' + direccion + '</span></td>'+
                    '<td><span class="email">' + email + '</span></td>'+
                    '<td><span class="telefono">' + $("#campo_telefono").val() + '</span> <span class="telefono_movil">'+$("#campo_telefono_movil").val()+'</span></td>'+
                    '<td><img src="../img/icono_borrar.png" width="20" onclick="borrarPersona('+idUs+','+tipoRem+')" style="cursor:pointer;" ></td>'+
            '<td class="hidden">'+
            '<span class="tipoDocumento">'+$("#tipoDocumento").val()+'</span>'+
            '<span class="mediorespuesta">'+$("#campo_mediorespuesta").val()+'</span>'+
            '<span class="idPais">'+$("#selectPais").val()+'</span>'+
            '<span class="idDpto">'+$("#selectDpto").val()+'</span>'+
            '<span class="idMuni">'+$("#selectMuni").val()+'</span>'+
            '<span class="idCont">1</span>'+
            '</td>'+
                '</tr>';


        $('#tablaUsuarios tbody').append(htmlTags);
        $('#infPersona').hide();

        if(tipoRem==1) {$soli=true; $solicitante++;}
        if(tipoRem==2) {$soli=true;  $solicitante++;}
        //if(tipoRem==3 && $soli==true){$solicitante++;}
        if(tipoRem==3) {$soli=true;  $solicitante++;}

        console.log("Añadido");
        //$solicitante++;
        console.log($solicitante);
        $("#agregarP").show();
      }
  function limpiarDatos(){
      $("#nombre_remitente").val("");
      $("#campo_numid").val("");
      $("#apellidos_remitente").val("");
      $("#apellido2_remitente").val("");
      $("#campo_direccion").val("");
      $("#campo_email").val("");
      $("#telefono").val("");
  }
  function agregarPersona(){
      $('#infPersona').show();
      limpiarDatos();
      $('#agregarP').hide();

  }

  function borrarPersona(index,tipo){
      console.log("BORRANDO"+index);
      $("#person" + index).remove();
      console.log(tipo);
      if(tipo == 1 || tipo == 2){
          $soli==false;
          $solicitante=0;
      }
  }


</script>
   <div class="alert alert-warning alert-dismissible " role="alert" id="agregarP" >
      
      <input type="button" onClick="agregarPersona();" Value="Agregar otro solicitante" id="agregarPp" >
  </div>
  <center>
    <input type="button" onClick="agregarFila();" class='btn-clear' Value="Confirmar Datos" id="confirmarPersona">
  </center>


  <div class='form-group'>
  <div class="col-md-12">
    <input type="hidden" id="countUsers" name="countUsers" value=0>
  <table id="tablaUsuarios" width="100%" class="table">
  <thead>
    <tr>
      <th>Tipo Solicitante</th>
      <th>Identificación</th>
      <th>Nombres</th>
      <th>Dirección</th>
      <th>E-mail</th>
      <th>Teléfono</th>
      <th>Acción</th>
    </tr>
  </thead>
    <tbody>
    </tbody>
  </table>
</div>
</div>
  <div class='form-group'>
  <!--
    <div class="col-md-6">
      <label class="control-label" id="title_tipoPoblacion" for="tipoPoblacion">
        Tipo de poblaci&oacute;n <font color="#FF0000">*</font>
      </label>

      <select id="tipoPoblacion" name="tipoPoblacion[]" multiple
        class="form-control field select select-multiple maximun" tabindex="17" size="8"
         data-error="Debe seleccionar un tipo de población" required>
      </select>

      <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
      <div class="help-block with-errors" ></div>
    </div>
    -->
  </div>

  <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response">
  <input type="hidden" id="captcha_valido" name="captcha_valido">
</fieldset>

<ul class="pager">
  <!-- <li class="previous disabled"><a href="#">&larr; Anterior</a></li> -->
  <li class="next btnNext "><input class='btn-clear' type='button' value='Siguiente &rarr;'></li>
</ul>
    <script>
    $( document ).ready(function() {
      $("#agregarP").hide();
    });
   $("#pop").fadeOut('slow');

 $("#tipoRem").popover({title: 'Titular del trámite',placement:"top", content: '<ul><li></li><li>Si efectúa el trámite a través de un intermediario o tercero, seleccione "Apoderado”</li>',html:true});

</script>

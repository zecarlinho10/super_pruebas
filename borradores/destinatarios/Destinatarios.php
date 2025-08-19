<?php

session_start();
$nombusuario = $_SESSION['usua_nomb'];
$usua_nomb = $_SESSION['usua_nomb'];
$depe_nomb = $_SESSION['depe_nomb'];
$dependencia  = $_SESSION["dependencia"];
$borrador     = $_GET["codigo"];
$busq_salida  = $_GET["busq_salida"];
$tpradic      = $_GET["tpradic"];
$ruta_raiz= "./borradores/destinatarios";
?>

<html lang="en">

<head>
<title>Buscar Destinatarios</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<link rel="stylesheet" href="estilos/orfeo.css">-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" media="screen" href="../../estilos/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <style type="text/css">
   
    .pt10 { padding-top: 10px; padding-top: 5px; }
    .pt40 { padding-top: 30px;  }
    .pt20 { padding-top: 20px;  }

    .destinatarios {   font-size: 12px;  }

    .thead-up th {
        
            color: #ffff;
            background-color: #607D8B;
           
         }

    
  </style>
</head>

<div class="container pt10">

              <div class="form-group">    
                <input type="hidden" id="tpradic" class="form-control" value="<?=$tpradic?>">
                <input type="hidden" id="borrador" class="form-control" value="<?=$borrador?>">
              </div>  

            

  <?php if($tpradic == 1) { ?>

      <div class="row">
        <div class="card col-md-12">
            <div class="card-body">
                <div class="search">
                  <label class="form-label">Buscar Destinatario: </label>
                    <div class="form-group">
                      <input type="text" id="SearchInput" class="form-control" placeholder="Nombre / Cedula">
                    </div>
                        
              
                </div>            
            </div>          
          </div>
      </div>

    <?php } ?>  

    <?php if($tpradic == 3 || $tpradic == 5) { ?>

      <div class="row">
        <div class="card col-md-12">
            <div class="card-body">
                <div class="search">

               
                   
                    <div class="form-group row">
                      <label class="col-sm-2 col-form-label">Seleccione Dependencia:</label>
                      <div class="col-md-6">
                          <select name="dependencia" id="dependencia" class="form-control">  
                                  <option value="" > --- Seleccione --- </option>  
                          </select>
                      </div>
                    </div>
                   

                    <div class="form-group row">
                      <label class="col-sm-2 col-form-label">Buscar Destinatario:</label>
                      <div class="col-md-6">
                        <input type="text" id="SearchInput" class="form-control" placeholder="Nombre / Cedula">
                      </div>
                    </div>

                

                
                </div>            
            </div>          
          </div>
      </div>

    <?php } ?>
</div>


  <div class="container ">
    <div class="row">
      <div class="card col-md-12">
        <div class="card-body">
              <div class="col-md-12">
                <div class="table-responsive-md">
                  <table id="tableSearch" class="table table-striped table-bordered table-hover table-sm destinatarios">

                          <?php if($tpradic == 1) { ?>
                            <thead class="thead-dark">
                                <tr>
                                        <th>NOMBRE / RAZON SOCIAL</th>
                                        <th>APELLIDO / DIGNATARIO</th>
                                        <th>CEDULA / NIT</th>
                                        <th>CARGO</th>
                                        <th>DIRECCION</th>
                                        <th>TELEFONO</th>
                                        <th>CORREO ELECTRONICO</th>
                                        <th>ACCION</th>
                                </tr>
                                </thead>
                                <tbody id="tableBox"></tbody>
                          <?php } ?>
                          <?php if($tpradic == 3 ||  $tpradic == 5) { ?>

                            <thead class="thead-dark">
                                <tr>
                                    <th>NOMBRE</th>
                                    <th>CEDULA / NIT</th>                    
                                    <th>TIPO USUARIO</th>
                                    <th>SELECCIONAR</th>
                                </tr>
                            </thead>

                            <tbody id="tableDependencias"></tbody>
            

                          <?php } ?>

                  </table>
              </div>
          </div>
        </div>
      </div>     
    </div>


    <div class="row pt40">
      <div class="card col-md-12">
          <div class="card-body">
              <div class="col-md-12">
                  <h5  class="card-title"><i class="fa fa-envelope" aria-hidden="true"></i> Destinatarios Seleccionados :</h5>
              </div>
           
                <div class="col-md-12">
                  <div class="table-responsive-md">
                    <table  class="table table-striped table-bordered table-hover table-sm destinatarios">
                      
                          <thead class="thead-up">
                                  <tr>
                                          <th>NOMBRE / RAZON SOCIAL</th>
                                          <th>APELLIDO / DIGNATARIO</th>
                                          <th>CEDULA / NIT</th>
                                          <th>CARGO</th>
                                          <th>DIRECCION</th>
                                          <th>TELEFONO</th>
                                          <th>CORREO ELECTRONICO</th>
                                          <th>ACCION</th>
                                  </tr>
                                  </thead>
                            <tbody id="table_destinatarios"></tbody>
                      
                    </table>
                  </div>
                </div>

          </div>
        </div>     
    </div>
  </div>

  

  <div class="d-flex justify-content-center pt20 my-5">
    <button type='button' class='btn btn-primary' onclick="close_window()">Cerrar</button>

  </div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

<script src="js/destinatarios.js"></script>


<script language="JavaScript"> 
    
    function close_window() 
    { 
      opener.window.location.reload(); 
      self.close(); return false; 
    } 

</script> 
</body>
</html>

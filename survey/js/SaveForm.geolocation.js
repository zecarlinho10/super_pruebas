/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
(function(){
  //var content = document.getElementById("_geolocation");
  var content =  $('#_geolocation');

  if (navigator.geolocation)
  {
    navigator.geolocation.getCurrentPosition(function(objPosition)
    {
      var lon = objPosition.coords.longitude;
      var lat = objPosition.coords.latitude;
      var alt = objPosition.coords.altitude;
      
      //content.val(lat + " " + lon + " " + alt );
      content.val(lat + " " + lon );

    }, function(objPositionError)
    {
      switch (objPositionError.code)
      {
        case objPositionError.PERMISSION_DENIED:
          content.val("No se ha permitido el acceso a la posición del usuario.");
        break;
        case objPositionError.POSITION_UNAVAILABLE:
          content.val("No se ha podido acceder a la información de su posición.");
        break;
        case objPositionError.TIMEOUT:
          content.val("El servicio ha tardado demasiado tiempo en responder.");
        break;
        default:
          content.val("Error desconocido.");
      }
    }, {
      maximumAge: 75000,
      timeout: 15000
    });
  }
  else
  {
    content.val("Su navegador no soporta la API de geolocalización.");
  }
})();
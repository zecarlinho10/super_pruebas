
	function noty_alert  (text='',type = 'default',layout='bottomRight', afterclose ='',aceptar = '', cancelar = '',timeout = 900){
		/* Type : success, error, warning,	default, information, confirm */
		/* Layout : bottomRight, bottomLeft, center, bottom, top, topRight, topCenter, topLeft */
		if (text != '') {

			if (type == 'confirm'){

				noty({
				  text: text, 
				  layout: layout,
				  modal:true,
				  buttons: [{
				    addClass: 'btn btn-primary',
				    text: 'OK',
				    onClick: function($noty) {
				        $noty.close();
				        ejcutar(aceptar);
				    }
				  }, {
				    addClass: 'btn btn-danger',
				    text: 'Cancelar',
				    onClick: function($noty) {
				      $noty.close();
				      ejcutar(cancelar);
				    }
				  }]
				});

			}else{

				//if (timeout!=false) {timeout=900}

				noty({
	   				text: text,
	   				layout: layout,
	   				type: type,
	   				timeout: timeout,
	   				    animation: {
					        open: {height: 'toggle'}, // jQuery animate function property object
					        close: {height: 'toggle'}, // jQuery animate function property object
					        easing: 'swing', // easing
					        speed: 600 // opening & closing animation speed
					    },
					    callback: {
					        afterClose: function() { ejcutar(afterclose) },
			    	}
				});
			}
		}
		
		/* noty({
		    layout: 'bottomRight',
		    theme: 'relax', // or 'relax' or defaultTheme
		    type: 'success',
		    text: '', // can be html or string
		    dismissQueue: true, // If you want to use queue feature set this true
		    //template: '<div class="noty_message"><span class="noty_text"></span><div class="noty_close"></div></div>',
		    animation: {
		        open: {height: 'toggle'}, // or Animate.css class names like: 'animated bounceInLeft'
		        close: {height: 'toggle'}, // or Animate.css class names like: 'animated bounceOutLeft'
		        easing: 'swing',
		        speed: 500 // opening & closing animation speed
		    },
		    timeout: false, // delay for closing event. Set false for sticky notifications
		    force: false, // adds notification to the beginning of queue when set to true
		    modal: false,
		    maxVisible: 5, // you can set max visible notification for dismissQueue true option,
		    killer: false, // for close all notifications before show
		    closeWith: ['click'], // ['click', 'button', 'hover', 'backdrop'] // backdrop click will close all notifications
		    callback: {
		        onShow: function() {},
		        afterShow: function() {},
		        onClose: function() {},
		        afterClose: function() {},
		        onCloseClick: function() {},
		    },
		    buttons: false // an array of buttons
		}); */

		
	}

	function ejcutar(string){
		eval(string);
		//alert(string);
	}

/*
// ex1 - alert
$('.ex1.alert').click(function() {
  noty({text: 'noty - a jquery notification library!'});
});

*/

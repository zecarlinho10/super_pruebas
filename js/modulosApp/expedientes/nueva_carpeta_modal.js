let stateCheck = setInterval(() => {
  if (document.readyState === 'complete') {
    clearInterval(stateCheck);
	// document ready
	//capturamos los elementos
                    
                    
     function creaCarpeta(exp)
        {
            windowprops = "location=no,status=no, menubar=no,scrollbars=yes, resizable=yes,width=550,height=300";
             window.open( "./expediente/ventanasModales/carpetaExp.php?sessid=<?=session_id()?>&expNum="+exp+"&krd=<?=$krd?>&ind_ProcAnex=<?=$ind_ProcAnex?>","subExp<?=$fechaH?>",windowprops );
        }

  }
}, 100);




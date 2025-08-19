   /*
    *@author Cesar Buelvas
    *@mail cejebuto@gmail.com
    *@date 01/02/2017
   */
        function createPaginationQuestion(name,project_id,arrayData,arrayTitle) {
        	/*arrayData*/
            var container = $('#' + name);
            var titles = arrayTitle;

            var options = {
                //dataSource: sources,
                dataSource: arrayData,
                callback: function (response, pagination) {
                    // window.console && console.log(response, pagination);

                    var dataHtml = '<table class ="table table-hover table-condensed" >';
                    //var dataHtml = '';

                        dataHtml += '<tr class="warning">';
                        	dataHtml += '<th> Acción </th>';	
	                        $.each(titles, function (index2,item2) {
	                        	dataHtml += '<th>'+ item2 + '</th>';	
	                        	//console.log(item2);
	                        });
                        dataHtml += '</tr>';

                    $.each(response, function (index, item) {
                        //dataHtml += '<li>' +index +'<->'+ item + '</li>';  
                        dataHtml += '<tr>';

                        	/* Botones de acción */
                        	dataHtml += '<td>';	
                        		dataHtml += '<div class="btn-group">';	
                        			dataHtml += '<a class ="btn btn-primary btn-xs" href="index.php?mod=Survey&controlador=FieldSurvey&accion=editForm&id='+item['id']+'&idProyecto='+project_id+'"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>';	
                        			dataHtml += '<a class ="btn btn-danger btn-xs" onclick="confirmDeleteField('+item['id']+','+project_id+');"><i class="fa fa-trash-o" aria-hidden="true"></i></a>';	
                        		dataHtml += '<div>';	
                        	dataHtml += '</td>';	


                        $.each(item, function (index3,item3) {
                            //console.log(index3);
                            switch(index3) {
                                case 'visible':
                                    if (item3==1) {
                                        dataHtml += '<td id="td_'+item['id']+'" style="cursor: pointer;" ><i onclick="hideOrShow(this,'+item['id']+','+project_id+',true);" class="fa fa-eye" aria-hidden="true"></i></td>';
                                    }else{
                                        dataHtml += '<td id="td_'+item['id']+'" style="cursor: pointer;" ><i onclick="hideOrShow(this,'+item['id']+','+project_id+',false);" class="fa fa-eye-slash" aria-hidden="true"></i></td>';
                                    }
                                    break;
                                case 'orden':
                                    //dataHtml += '<td> <input type="text" value= "'+ item3 + '" /></td>';
                                    dataHtml += '<td>'+ item3 + '</td>';
                                    break;
                                case 'descripcion':
                                        while(item3.indexOf("'")>=0) item3 = item3.replace("'","");
                                        dataHtml += '<td>'+ item3 + '</td>';
                                        break;
                                default:
                                    if (item3.length > 20) {
                                       item3 = item3.substring(0, 21)+"...";
                                    }
                                    dataHtml += '<td>'+ item3 + '</td>';
                            }
                        });


                        dataHtml += '</tr>';

                    });

                    dataHtml += '</table>';
                    //dataHtml += '';

                    container.prev().html(dataHtml);
                }
            };

            //$.pagination(container, options); 

//            container.addHook('beforeInit', function () {
                // window.console && console.log('beforeInit...');
//            });
            container.pagination(options);

//            container.addHook('beforePageOnClick', function () {
                // window.console && console.log('beforePageOnClick...');
                //return false
//            });

            return container;
        }

var ruta_raiz = "../../..";



function loadDataTableScripts() {

    loadScript(ruta_raiz+"/js/plugin/datatables/jquery.dataTables-cust.min.js", dt_2);

    function dt_2() {
        loadScript(ruta_raiz+"/js/plugin/datatables/ColReorder.min.js", dt_3);
    }

    function dt_3() {
        loadScript(ruta_raiz+"/js/plugin/datatables/FixedColumns.min.js", dt_4);
    }

    function dt_4() {
        loadScript(ruta_raiz+"/js/plugin/datatables/ColVis.min.js", dt_5);
    }

    function dt_5() {
        loadScript(ruta_raiz+"/js/plugin/datatables/ZeroClipboard.js", dt_6);
    }

    function dt_6() {
        loadScript(ruta_raiz+"/js/plugin/datatables/media/js/TableTools.min.js", dt_7);
    }

    function dt_7() {
        loadScript(ruta_raiz+"/js/plugin/datatables/DT_bootstrap.js", runDataTables);
    }

}

function runDataTables() {

    /*
    * BASIC
    */
    $('#dt_basic').dataTable({
        "sPaginationType" : "bootstrap_full",
        "iDisplayLength": 50,
        "bDestroy": true
    });

    /* END BASIC */

    /* Add the events etc before DataTables hides a column */
    $("#datatable_fixed_column thead input").keyup(function() {
        oTable.fnFilter(this.value, oTable.oApi._fnVisibleToColumnIndex(oTable.fnSettings(), $("thead input").index(this)));
    });

    $("#datatable_fixed_column thead input").each(function(i) {
        this.initVal = this.value;
    });
    $("#datatable_fixed_column thead input").focus(function() {
        if (this.className == "search_init") {
            this.className = "";
            this.value = "";
        }
    });
    $("#datatable_fixed_column thead input").blur(function(i) {
        if (this.value == "") {
            this.className = "search_init";
            this.value = this.initVal;
        }
    });


    var oTable = $('#datatable_fixed_column').dataTable({
        "sDom" : "<'dt-top-row'><'dt-wrapper't><'dt-row dt-bottom-row'<'row'<'col-sm-6'i><'col-sm-6 text-right'p>>",
        //"sDom" : "t<'row dt-wrapper'<'col-sm-6'i><'dt-row dt-bottom-row'<'row'<'col-sm-6'i><'col-sm-6 text-right'>>",
        "oLanguage" : {
            "sSearch" : "Search all columns:"
        },
        "bSortCellsTop" : true,
        "bDestroy": true
    });



    /*
    * COL ORDER
    */
    $('#datatable_col_reorder').dataTable({
        "sPaginationType" : "bootstrap",
        "sDom" : "R<'dt-top-row'Clf>r<'dt-wrapper't><'dt-row dt-bottom-row'<'row'<'col-sm-6'i><'col-sm-6 text-right'p>>",
        "fnInitComplete" : function(oSettings, json) {
            $('.ColVis_Button').addClass('btn btn-default btn-sm').html('Columns <i class="icon-arrow-down"></i>');
        }
    });

    /* END COL ORDER */

    /* TABLE TOOLS */
    $('#datatable_tabletools').dataTable({
        "sDom" : "<'dt-top-row'Tlf>r<'dt-wrapper't><'dt-row dt-bottom-row'<'row'<'col-sm-6'i><'col-sm-6 text-right'p>>",
        "oTableTools" : {
            "aButtons" : ["copy", "print", {
                "sExtends" : "collection",
                "sButtonText" : 'Save <span class="caret" />',
                "aButtons" : ["csv", "xls", "pdf"]
            }],
            "sSwfPath" : ruta_raiz+"/js/plugin/datatables/media/swf/copy_csv_xls_pdf.swf"
        },
        "fnInitComplete" : function(oSettings, json) {
            $(this).closest('#dt_table_tools_wrapper').find('.DTTT.btn-group').addClass('table_tools_group').children('a.btn').each(function() {
                $(this).addClass('btn-sm btn-default');
            });
        }
    });

    
    pageSetUp();
    var pagefunction = function() {
        /*
        * CONVERT DIALOG TITLE TO HTML
        * REF: http://stackoverflow.com/questions/14488774/using-html-in-a-dialogs-title-in-jquery-ui-1-10
        */
        $.widget("ui.dialog", $.extend({}, $.ui.dialog.prototype, {
            _title : function(title) {
                if (!this.options.title) {
                    title.html("&#160;");
                } else {
                    title.html(this.options.title);
                }
            }
        }));
    
        /*
        * DIALOG HEADER ICON
        */


    $("#dialog-message").dialog({
        autoOpen : false,
        modal : true,
        title : "<div class='widget-header'><h4><i class='icon-ok'></i>Anexos Tecnicos CCU</h4></div>",
        buttons : [{
            html : "Salir",
            "class" : "btn btn-default",
            click : function() {
                $(this).dialog("close");
                setTimeout(function(){
                    window.location.reload(1);
                });
            }
        }, {
            html : "<i class='fa fa-check'></i>&nbsp; Anexar y Borrar",
            "class" : "btn btn-primary",
            "id" : "startUpload",
            click : function() {
            }
        }]

    });

    };

    // end pagefunction

    // run pagefunction on load

    pagefunction();

    /* END TABLE TOOLS */

}
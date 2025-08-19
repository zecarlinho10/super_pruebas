
const showDocuments = () => {

    if (tableMain){
        tableMain.fnClearTable()
    }

    documents.forEach(document => {
        const columns = new TableColumnDoc(document).getColumns()
        const row = new TableRow(columns)
        row.insertInto(tableDocumentsBody)
    });

    pageSetUp();
    loadDataTableScripts();

    $('input[name^="checkValue"]').on('change', clicTx);
}


const getDocuments = () => {
    const numExpedient = getParameterByName('numExpediente')
    const numRadicado = getParameterByName('numRadicado')

    $.ajax({
        url: `?action=getDocuments&numExpediente=${numExpedient}&numRadicado=${numRadicado}`,
    })
    .done(function(data) {
        saveDocuments(JSON.parse(data))
        showDocuments()
    })
    .fail(function() {
        alert("Error al traer la información");
    });
}

const saveDocuments = (data) => {
    documents = data
}




function markAll(){
    if(document.form1.elements.checkAll.checked) {
        for(i=2;i<document.form1.elements.length;i++) {
            document.form1.elements[i].checked=1;
        }
    } else {
        for(i=2;i<document.form1.elements.length;i++) {
            document.form1.elements[i].checked=0;
        }
    }

    clicTx();
}



function clicTx(){
    const documentsSelected = []
    rowsSelected = []

    const documentsCheckBoxes = document.getElementsByName('checkValue')

    for (let i = 0; i < documentsCheckBoxes.length; i++) {
        const document = documentsCheckBoxes[i];
        if (document.checked){
            documentsSelected.push(document)

            const indexDoc = documents.findIndex(doc => doc.NUMERO_DOCUMENTO == document.value)
            rowsSelected.push(documents[indexDoc])
        }
    }

    if (documentsSelected.length == 0){
        $('#selectorAccion').hide();
    } else {
        $('#selectorAccion').show();
        $('#AccionCaliope').val("0");
    }

    showCountFolios()
}

const showCountFolios = () => {
    countFolios.textContent = countFoliosDocsSelected()
}

const countFoliosDocsSelected = () => {
    let totalFolios = 0;

    rowsSelected.forEach(document => {
        totalFolios += parseInt(document.NUMERO_FOLIOS)
    });

    return totalFolios
}



const handleActionSelected = () => {
    if (codAccion= $('#AccionCaliope').val() == "1"){
        Swal.fire({
            icon: 'warning',
            title: 'Confirmación de inclusión',
            text: `¿Quieres incluir en total ${countFoliosDocsSelected()} folios en el tomo No.${currentFolder.TOMO}?`,
            confirmButtonText: 'Incluir',
            showCancelButton: true,
            cancelButtonText: 'Cancelar'
        })
        .then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                   url: `?action=includeDocs&idFolder=${currentFolder.ID_CARPETA}`,
                   type: 'POST',
                   data: JSON.stringify(rowsSelected)
                })
                .done(function (data) {
                    const responseData = JSON.parse(data)
                    let includedDocuments = responseData.documentsSuccess;
                    currentFolder = responseData.currentFolder
                    pendingDocuments = responseData.documentsFail;

                    showMainInfo()
                    showAlertResumeIncludeDocs(includedDocuments, pendingDocuments)
                })
                .fail(function (data) {
                    containerMessageError.innerHTML = data.responseText
                })
            }
        })
    }
}

const showAlertResumeIncludeDocs = (includedDocuments, pendingDocuments) => {
    let buttonFooter = ""
    let iconInterface = "info"
    let titleInterface = ""

    const tableIncludedDocs = getTableDocumentsActionResume(includedDocuments)
    const tablePendingDocs = getTableDocumentsActionResume(pendingDocuments)

    if (pendingDocuments.length > 0){
        buttonFooter = '<button type="button" class="btn btn-link" id="btnIncludePendingDocs">Incluir documentos faltantes en una nueva carpeta</button>'
    }

    if (pendingDocuments.length > 0 && includedDocuments.length == 0){
        iconInterface = 'error'
        titleInterface = 'Carpeta sin espacio'

    } else if (pendingDocuments.length == 0 && includedDocuments.length > 0){
        iconInterface = 'success'
        titleInterface = "Acción correcta"
    }

    const sweetAlert = Swal.fire({
        icon: iconInterface,
        title: titleInterface,
        text: 'A continuación puede ver los documentos que se incorporaron y los que no por falta de espacio.',
        html: 
            `A continuación puede ver los documentos que se incorporaron y los que no.<br/><h3 class="text-left"><b>Documentos incorporados:</b></h3>${tableIncludedDocs}<h3 class="text-left"><b>Documentos no incorporados:</b></h3>${tablePendingDocs}`,
        showConfirmButton: false,
        showCancelButton: true,
        cancelButtonText: 'Cerrar',
        footer: buttonFooter
    })

    const btnIncludePendingDocs = document.getElementById('btnIncludePendingDocs')
    if (btnIncludePendingDocs){
        btnIncludePendingDocs.addEventListener('click', () => {
            sweetAlert.close()
            $("#modalNewFolder").modal()
            showUnitConservationsIntoModal(inputUnitConservation)
        })
    }

    return sweetAlert
}

const getTableDocumentsActionResume = (documents) => {
    const table = document.createElement('table')
    table.classList.add('table')
    table.classList.add('table-bordered')

    const thead = document.createElement('thead')

    const th1 = document.createElement('th')
    th1.textContent = "Tipo documento"
    
    const th2 = document.createElement('th')
    th2.textContent = "Código"

    const th3 = document.createElement('th')
    th3.textContent = "Folios"

    thead.appendChild(th1)
    thead.appendChild(th2)
    thead.appendChild(th3)

    const tbody = document.createElement('tbody')
    tbody.classList.add('text-left')

    documents.map(doc => {
        const row = document.createElement('tr')

        const column1 = document.createElement('td')
        column1.textContent = doc.TIPO_DOCUMENTO

        const column2 = document.createElement('td')
        column2.textContent = doc.NUMERO_DOCUMENTO

        const column3 = document.createElement('td')
        column3.textContent = doc.NUMERO_FOLIOS

        row.appendChild(column1)
        row.appendChild(column2)
        row.appendChild(column3)

        tbody.appendChild(row)
    })

    table.appendChild(thead)
    table.appendChild(tbody)

    return table.outerHTML
}   


const showUnitConservationsIntoModal = (selectConservationUnit) => {
    $.ajax({
        url: `?action=getUnitConversations`
    })
    .done(function(data) {
        const conservationUnits = JSON.parse(data)

        // Selects
        selectConservationUnit.textContent = ''

        const optionDefault = document.createElement('option')
        optionDefault.value = "-1"
        optionDefault.textContent = "-- Seleccione una unidad de conservación --"

        // Selects
        selectConservationUnit.appendChild(optionDefault)

        conservationUnits.forEach(conservationUnit => {
            const option = document.createElement('option')
            option.value = conservationUnit.ID
            option.textContent = conservationUnit.NOMBRE

            // Selects
            selectConservationUnit.appendChild(option)
        });

    })
    .fail(function() {
        alert("Error al traer las unidades de conservación");
    });
}

const createFirstFolder = () => {
    if (inputUnitConservationNewFolder.value != "-1"){

        const payload = {
            code: inputCodeFolder.value,
            unitConservationId: inputUnitConservationNewFolder.value
        }

        $.ajax({
            url: `?action=createFolderFirstTime&numExpedient=${getParameterByName("numExpediente")}`,
            type: 'POST',
            data: JSON.stringify(payload)
        })
        .done(function (data) {
            currentFolder = JSON.parse(data)
            Swal.fire(
                'Acción correcta',
                `Se creó correctamente la carpeta con tomo No.${currentFolder.TOMO}`,
                'success'
            )
            showInfoContainers()
        })
        .fail(function(data) {
            containerMessageError.innerHTML = data.responseText
        })

    } else {
        //alert("Seleccione el tipo de unidad de conservación")
    }
}

// Crear nueva carpeta y incluir documentos
const createNewFolder = () => {
    if (inputUnitConservation.value != "-1"){
        const payload = {
            code: inputNewFolderCode.value,
            unitConservationId: inputUnitConservation.value,
            documents: pendingDocuments
        }

        $.ajax({
            url: `?action=createFolderAndIncludeDocs&numExpedient=${getParameterByName("numExpediente")}`,
            type: 'POST',
            data: JSON.stringify(payload)
        })
        .done(function (data) {
            let responseData = JSON.parse(data)
            let includedDocuments = responseData.documentsSuccess;
            pendingDocuments = responseData.documentsFail;
            currentFolder = responseData.currentFolder

            showInfoContainers()

            Swal.fire({
                icon: 'success',
                title: 'Acción correcta',
                text: `Se creó correctamente la carpeta con tomo No.${currentFolder.TOMO} y se incorporaron los documentos`,
                confirmButtonText: 'Más información'
            })
            .then((result) => {
                if (result.isConfirmed) {
                    showAlertResumeIncludeDocs(includedDocuments, pendingDocuments)
                }
            })
        })
        .fail(function (data) {
            containerMessageError.innerHTML = data.responseText
        })
    }
}

const showInfoContainers = () => {
    containerNoFolderCreated.classList.add('hide')
    containerListDocuments.classList.remove('hide')
    containerInfoFolder.classList.remove('hide')

    showMainInfo()
}


selectActions.addEventListener('click', (e) => {
    handleActionSelected()
})

// Evento crear primer carpeta de un expediente
btnCreateFirstFolder.addEventListener('click', (e) => {
    createFirstFolder()
})

// Evento crear nueva carpeta
btnCreateNewFolder.addEventListener('click', () => {
    createNewFolder()
})

btnShowModalNewFolder.addEventListener('click', () => {
    $("#modalFirstFolder").modal()
    showUnitConservationsIntoModal(inputUnitConservationNewFolder)
})

btnShowSticker.addEventListener('click', (e) => {
    var nameWindow = "Vista de Sticker"
    const numeroExp = getParameterByName('numExpediente')
	window.open(`../../expediente/stickerExp/index.php?numExp=${numeroExp}`, nameWindow, "scrollbars=1, height=550, width=700")

})

btnShowStickerBox.addEventListener('click', (e) => {
    var nameWindow = "Vista de Sticker"
    const boxId = currentFolder.ID_CAJA
    const numeroExp = getParameterByName('numExpediente')
    window.open(`../sticker/index.php?boxId=${boxId}&numExp=${numeroExp}`, nameWindow, "scrollbars=1, height=550, width=700")
})



//$('#carpper').on('change', changeFolder);
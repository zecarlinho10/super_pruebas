
// Traer el última carpeta de un expediente
const getLastFolder = () => {
    $.ajax({
        url: `?action=getDataCurrentFolder&numExpedient=${getParameterByName("numExpediente")}`
    })
    .done(function (data) {
        if (JSON.parse(data) == null){
            currentlyExistsFolder = false
        } else {
            currentlyExistsFolder = true
        }

        currentFolder = JSON.parse(data)
        updateDataFolder()
    })
    .fail(function() {
        alert("Ocurrió un error al traer los datos de la carpeta")
    })
}

// Actualizar toda la información de la carpeta
const updateDataFolder = () => {
    if (currentlyExistsFolder) {
        containerNoFolderCreated.classList.add('hide')
        containerListDocuments.classList.remove('hide')
        containerInfoFolder.classList.remove('hide')

        showMainInfo()
    } else {
        $("#modalFirstFolder").modal()
        showUnitConservationsIntoModal(inputUnitConservationNewFolder)
    }
}

const showMainInfo = () => {
    infoConservationUnitName.textContent = currentFolder.UNIDAD_CONSERVACION
    infoTotalFoliosConservationUnit.textContent = currentFolder.CANTIDAD_FOLIOS
    infoFolderTomo.textContent = currentFolder.TOMO
    infoBoxCode.textContent = currentFolder.CODIGO_CAJA
    infoTotalFoliosFolder.textContent = currentFolder.TOTAL_FOLIOS
    infoDateInitialDoc.textContent = currentFolder.FECHA_INICIAL || "--/--"
    infoDateFinalDoc.textContent = currentFolder.FECHA_FINAL || "--/--"

    rowsSelected = []
    showCountFolios()
    getDocuments()
}

getLastFolder()
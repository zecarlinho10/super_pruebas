
const formFilterExpedients = document.getElementById('formFilterExpedients')
const tableBodyExpedients = document.getElementById('tableBodyExpedients')
const btnSelectAll = document.getElementById('btnSelectAll')
const btnRequestPhysicalFile = document.getElementById('btnRequestPhysicalFile')
const btnModalRequestExpedient = document.getElementById('btnModalRequestExpedient')
const infoExpedientsModal = document.getElementById('infoExpedientsModal')
const observacionesReserva = document.getElementById('observacionesReserva')
const loaderExpedients = document.getElementById('loaderExpedients')

// Inputs
const inputExpedient = document.getElementById('inputExpedient')
const inputDateInitial = document.getElementById('inputDateInitial')
const inputDateFinal = document.getElementById('inputDateFinal')
const inputUsers = document.getElementById('inputUsers')
const inputDependencias = document.getElementById('inputDependencias')
const divContainerTable = document.getElementById('container-table')

var expedients = []
var expedientsSelected = []

formFilterExpedients.addEventListener('submit', (e) => {
    e.preventDefault()
    getExpedients()
})

const getExpedients = () => {
    const numExpedient = inputExpedient.value
    const dependencia = inputDependencias.value
    const inputUserExpedient = inputUsers.value
    const dateInitial = inputDateInitial.value
    const dateFinal = inputDateFinal.value

    const url = `?action=getExpedients&numExpedient=${numExpedient}&dependencia=${dependencia}&user=${inputUserExpedient}&dateInitial=${dateInitial}&dateFinal=${dateFinal}`
    tableBodyExpedients.textContent = ''
    loaderExpedients.classList.remove('hide')

    $.ajax({
        url: url
    })
    .done(function (data) {
        expedients = JSON.parse(data)
	if(expedients.error){
		loaderExpedients.classList.add('hide')
		showError(expedients.error)
	}else {
		loaderExpedients.classList.add('hide')
		showExpedients()
	}
    })
    .fail(function () {
        alert("Ocurrió un error al traer la información")
    })
}

const showError = (error) => {
    divContainerTable.textContent = error
}
const showExpedients = () => {
    tableBodyExpedients.textContent = ''
    expedients.map(expedient => {
        let row = createRow(expedient)
        tableBodyExpedients.appendChild(row)
    })
}

const createRow = ({ EXPEDIENTE, NOMBRE, SERIE, DEPENDENCIA, USUARIO, ESTADO }) => {
    const row = document.createElement('tr')
    insertColumnIntoRow(createColumnCheckBox(EXPEDIENTE), row)
    insertColumnIntoRow(createColumn(EXPEDIENTE), row)
    insertColumnIntoRow(createColumn(NOMBRE), row)
    insertColumnIntoRow(createColumn(SERIE), row)
    insertColumnIntoRow(createColumn(DEPENDENCIA), row)
    insertColumnIntoRow(createColumn(USUARIO), row)
    insertColumnIntoRow(createColumn(ESTADO), row)
    return row
}

const createColumn = (value) => {
    const column = document.createElement('td')
    column.textContent = value
    return column
}

const createColumnCheckBox = (value) => {
    const column = document.createElement('td')
    const input = document.createElement('input')
    input.setAttribute('type', 'checkbox')
    input.setAttribute('name', 'inputCheckBoxExpedient')
    input.setAttribute('value', value)
    column.appendChild(input)
    return column
}

const insertColumnIntoRow = (column, row) => {
    row.appendChild(column)
}

btnRequestPhysicalFile.addEventListener('click', () => {
    let inputsCheckBox = document.getElementsByName('inputCheckBoxExpedient')
    expedientsSelected = []

    for (let i = 0; i < inputsCheckBox.length; i++) {
        if (inputsCheckBox[i].checked == true){
            expedientsSelected.push(inputsCheckBox[i].value)
        }
    }

    if (expedientsSelected.length >= 1){
        $("#modalRequestExpedient").modal()
        infoExpedientsModal.textContent = (expedientsSelected.toString()).replaceAll(',', ' - ')
    }
})


const getTableExpedientsSelected = () => {
    const table = document.createElement('table')
    table.classList.add('table')
    table.classList.add('table-bordered')

    const thead = document.createElement('thead')

    const th1 = document.createElement('th')
    th1.textContent = "#"
    
    const th2 = document.createElement('th')
    th2.textContent = "Número expediente"

    thead.appendChild(th1)
    thead.appendChild(th2)

    const tbody = document.createElement('tbody')
    tbody.classList.add('text-left')

    expedientsSelected.map((numExpedient, index) => {
        const row = document.createElement('tr')

        const column1 = document.createElement('td')
        column1.textContent = index + 1
        const column2 = document.createElement('td')
        column2.textContent = numExpedient

        row.appendChild(column1)
        row.appendChild(column2)
        tbody.appendChild(row)
    })

    table.appendChild(thead)
    table.appendChild(tbody)

    return table.outerHTML
}


btnSelectAll.addEventListener('click', (e) => {
    let inputsCheckBox = document.getElementsByName('inputCheckBoxExpedient')
    for (let i = 0; i < inputsCheckBox.length; i++) {
        if (e.target.checked == true){
            inputsCheckBox[i].checked = true
        } else {
            inputsCheckBox[i].checked = false
        }
    }
})

const clearInputs = () => {
    inputExpedient.value = ""
    inputDateInitial.value = ""
    inputDateFinal.value = ""
}

btnModalRequestExpedient.addEventListener('click', () => {
    console.log(expedientsSelected)
    if (observacionesReserva.value != ""){
        let data = {
            numberExpedients: expedientsSelected,
            observaciones: observacionesReserva.value
        }
    
        $.ajax({
            url: `?action=solicitarExpedientes`,
            type: 'POST',
            data: JSON.stringify(data)
        })
        .done((data) => {
            clearInputs()
            getExpedients()
            Swal.fire({
                icon: 'success',
                title: 'Solitud correcta',
                text: 'La solicitud del expediente se realizó correctamente',
                showCancelButton: true,
                showConfirmButton: false,
                cancelButtonText: 'Cerrar'
            })
        })
        .fail(() => {
            console.log("Error al solicitar los expedientes")
        })
    } else {
        alert("Se requiere la observación")
    }
})

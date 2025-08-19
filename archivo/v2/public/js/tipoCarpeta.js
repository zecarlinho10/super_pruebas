const formNewUnitConservation = document.getElementById('formNewUnitConservation')

const inputNameUnit = document.getElementById('inputNameUnit')
const inputNumberFolios = document.getElementById('inputNumberFolios')

const tableBodyUnitConservation = document.getElementById('tableBodyUnitConservation')
const loaderUnit = document.getElementById('loaderUnit')
const tableUnitConservations = document.getElementById('tableUnitConservations')
const containerMessagesInfo = document.getElementById('containerMessagesInfo')
const messageSuccess = document.getElementById('messageSuccess')
const btnCreateConservationUnit = document.getElementById('btnCreateConservationUnit')


formNewUnitConservation.addEventListener('submit', (e) => {
    e.preventDefault()

    const data = {
        name: inputNameUnit.value,
        numberFolios: inputNumberFolios.value,
        numberFoldersTypeBoxes: getNumberFoldersPerBoxes()
    }

    if (inputNameUnit.value != "" && inputNumberFolios.value != ""){
        loaderUnit.classList.remove('hide')
        btnCreateConservationUnit.classList.add('hide')

        $.ajax({
            url: '?action=createUnitConservation',
            type: 'post',
            data: JSON.stringify(data)
        })
        .done(function(data) {
            messageSuccess.classList.remove('hide')
            clearInputs()
            showUnitConversations(JSON.parse(data))
        })
        .fail(function(data) {
            containerMessagesInfo.innerHTML = data.responseText
            hideLoader()
        });
    } else {
        alert("Se requiere tanto el nombre de la unidad de conservación y el número de folios");
    }
})

const clearInputs = () => {
    let inputs = document.getElementsByClassName('input-new-conservation-unit')
    if (inputs){
        for (let i = 0; i < inputs.length; i++) {
            inputs[i].value = ""
        }
    }
}

const hideLoader = () => {
    loaderUnit.classList.add('hide')
    btnCreateConservationUnit.classList.remove('hide')
}

const showUnitConversations = (data) => {
    hideLoader()
    
    tableBodyUnitConservation.textContent = ''
    data.map((unit, index) => {
        createRowForTable(unit.NOMBRE, index + 1, unit.CANTIDAD_FOLIOS, unit.JSON_CAPACIDAD)
    })
}

const createRowForTable = (name, index, totalFolios, capacityBoxes) => {

    capacityBoxesFormated = capacityBoxes.replace('{', '').replace('}', '')

    const row = document.createElement('tr')
    const column1 = createColumnForRow(index)
    const column2 = createColumnForRow(name)
    const column3 = createColumnForRow(totalFolios)
    const column4 = createColumnForRow(capacityBoxesFormated)
    row.appendChild(column1)
    row.appendChild(column2)
    row.appendChild(column3)
    row.appendChild(column4)
    tableBodyUnitConservation.appendChild(row)
}

const createColumnForRow = (value) => {
    const column = document.createElement('td')
    column.textContent = value
    return column
}

const getUnitConservations = () => {
    loaderUnit.classList.remove('hide')
    tableUnitConservations.classList.add('hide')

    $.ajax({
        url: '?action=getUnitConservations'
    }).done(function (data) {
        showUnitConversations(JSON.parse(data))
    })
}


const getNumberFoldersPerBoxes = () => {
    let data = {};
    const inputsTypeBox = document.getElementsByName('inputTypeBox')

    for (let i = 0; i < inputsTypeBox.length; i++) {
        let nameTypeBox = inputsTypeBox[i].getAttribute('type-box')
        let numberFolders = inputsTypeBox[i].value

        data = {
            ...data,
            [nameTypeBox]: numberFolders
        }
    }
    
    return data
}


$.ajax({
    url: '?action=getUnitConservations'
}).done(function (data) {
    console.log(data)
    showUnitConversations(JSON.parse(data))
})
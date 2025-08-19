
var rowsSelected = []
var tableMain = null
let totalFolios = 0
var documents = [];

var currentlyExistsFolder = false

var currentFolder = {
    ID_CARPETA: "Cargando",
    CODIGO_CARPETA: "Cargando",
    ID_EXPEDIENTE: "",
    TOMO: "--/--",
    ID_CAJA: "--/--",
    CODIGO_CAJA: "--/--",
    FECHA_CREACION: "--/--",
    ID_UNI_COSERVACION: "--/--",
    UNIDAD_CONSERVACION: "--/--",
    CANTIDAD_FOLIOS: "--/--",
    TOTAL_FOLIOS: 0,
    FECHA_INICIAL: '--/--',
    FECHA_FINAL: '--/--'
}

var pendingDocuments = []

// Filtros archivo

const selectActions = document.getElementById('AccionCaliope')
const countFolios = document.getElementById('countFolios')
const tableDocumentsBody = document.getElementById('tbl_arch_body')
const inputUnitConservationNewFolder = document.getElementById('inputUnitConservationNewFolder')
const btnCreateFirstFolder = document.getElementById('btnCreateFirstFolder')
const containerListDocuments = document.getElementById('containerListDocuments')
const containerInfoFolder = document.getElementById('containerInfoFolder')
const btnShowModalNewFolder = document.getElementById('btnShowModalNewFolder')
const containerNoFolderCreated = document.getElementById('containerNoFolderCreated')
const inputCodeFolder = document.getElementById('inputCodeFolder')
const btnShowSticker = document.getElementById('btnShowSticker')
const containerMessageError = document.getElementById('containerMessageError')
const btnShowStickerBox = document.getElementById('btnShowStickerBox')


// Elementos para mostrar la información importante
const infoConservationUnitName = document.getElementById('infoConservationUnitName')
const infoTotalFoliosConservationUnit = document.getElementById('infoTotalFoliosConservationUnit')
const infoFolderTomo = document.getElementById('infoFolderTomo')
const infoBoxCode = document.getElementById('infoBoxCode')
const infoTotalFoliosFolder = document.getElementById('infoTotalFoliosFolder')
const infoDateInitialDoc = document.getElementById('infoDateInitialDoc')
const infoDateFinalDoc = document.getElementById('infoDateFinalDoc')

// Modal new Folder
const inputNewFolderCode = document.getElementById('inputNewFolderCode')
const btnCreateNewFolder = document.getElementById('btnCreateNewFolder')
const inputUnitConservation = document.getElementById('inputUnitConservation')

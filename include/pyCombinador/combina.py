from docx import Document
from docx.shared import Inches
import json
import subprocess


import fileinput

for line in fileinput.input():
    records = line



records = json.loads(records)
#print_r(records["datosCombina"])

archivoOriginal   = records["datosCombina"]["ARCHIVO_ORIGINAL"]
archivoFinal      = records["datosCombina"]["ARCHIVO_FINAL"]
radicado          = records["datosCombina"]["RADICADO"]
print (records)

comandoConvertPdf = records["datosCombina"]["comandoConvertPdf"]


archivoFinal = archivoOriginal.replace(".docx",".finalx.docx")

terceros = records["terceros"]
datosRadicado = records["metaDatosRadicado"]
#print(archivoOriginal)
document = Document(archivoOriginal)

# print (document.tables[1].rows[0].cells[0].text)
# Realiza verficicacion de tablas a combinar...

i=0
tableIdCombina=0
for key in document.tables:
    #print ("Key:", key)
    if key:
        valorColumna = document.tables[i].rows[0].cells[0].text
        #print(valorColumna)
        if valorColumna=='TERCEROS_TABLA':
            tableCombina=document.tables[i]
            nombreCampos = tableCombina.rows[2].cells
            #print(nombreCampos[0].text)
            tableIdCombina = tableIdCombina+1

        i=i+1

if tableIdCombina<=0: print("Nose encontro tabla a combinar...")
i=0
arrNombre = []
if 'nombreCampos'  in locals():
    for nombre in nombreCampos:
        #arrNombre[i] =
        arrNombre.append(nombre.text)
        #print(nombre.text)

    i=3
    # Recorre el array con los campos a combinar.
    for datos in terceros:
        # si i = 2 significa que es el primer elemento de datos y este debe tener los datos del archivo.
        if i>2:
            iC=0
        #   Verifica si existe la celda i qeu inicia en 2 sin no existe la crea.
            try:
                if i>3: tableCombina.add_row().cells
                tableCombina.rows[i].cells
            except:
                for nombreCampo in arrNombre:
                    nombreCampoF = nombreCampo.replace("dir","DAT_").upper()
                    nombreCampoO = nombreCampo.replace("DAT_","dir")
                    #print(nombreCampoF, nombreCampo )
                    #print(datos[nombreCampoO])
                    try:
                        datos[nombreCampoO]
                    except:
                        valCampo = "**"
                    else:
                        valCampo = datos[nombreCampoO]
                        # valCampo = "Entro1"
                    #print("Cambiar Campo.... ",valCampo)
                    print ("Campo ",valCampo, "\n")
                    if type(valCampo) == int or type(valCampo) == float: 
                        valStrCampo = str(valCampo)
                    else:
                        valStrCampo = valCampo
                    tableCombina.rows[i-1].cells[iC].text = valStrCampo
                    iC=iC+1
        #   Verifica si existe la celda i qeu inicia en 2 si existe remplaza los datos.  La primera borra los campos de combiancion.
            else:
                #print("Entro a Else")
                nuevaRowCell = tableCombina.add_row().cells
                for nombreCampo in arrNombre:
                    nombreCampoF = nombreCampo.replace("dir","DAT_").upper()
                    nombreCampoO = nombreCampo.replace("DAT_","dir")
                    #print(nombreCampoF, nombreCampo )
                    #print(datos[nombreCampoO])

                    try:
                        datos[nombreCampoO]
                    except:
                        valCampo = "+"
                    else:
                        valCampo = datos[nombreCampoO]
                        valCampo = "Entro2"
                    nuevaRowCell[iC].text = valCampo
                    #print("Cambiar Campo 2.... ",valCampo)
                    iC=iC+1
        #print(i)
        i=i+1
    # Elimina el campo con el texto tabla_terceros que indica la tabla a usar.
    tableCombina.rows[0].cells[0].text = ""

# combinacion de campos adicionales...

#for paragraph in document.paragraphs:
#    for datos in datosRadicado:
#        #print paragraph.text

        #print("Datos", datos, datosRadicado[datos])
#        nombreCampo = "DAT_"+datos.upper()
#        valorCampo  = str(datosRadicado[datos])
#        styleP = paragraph.style
      


document.save(archivoOriginal)

#subprocess.call(comandoConvertPdf, shell=True)





#zairavz96@gmail.com

from docx import Document
from docx.shared import Inches
from docx.shared import Pt
import json
import subprocess
import sys
import base64

archivoDocx = sys.argv[1]
firmaPng = sys.argv[2]
campoFirma = sys.argv[3]
tablaFirmas = sys.argv[4]
nombreFirmante = sys.argv[5]
cargoFirmante = sys.argv[6]

print (archivoDocx)
print (firmaPng)
#print(archivoOriginal)
document = Document(archivoDocx)
nombreFirmante = base64.b64decode(nombreFirmante).decode('utf-8')
cargoFirmante = base64.b64decode(cargoFirmante).decode('utf-8')
nombreFirmante = nombreFirmante.replace('_',' ')
cargoFirmante = cargoFirmante.replace('_',' ')

# print (document.tables[1].rows[0].cells[0].text)
# Realiza verficicacion de tablas a combinar...

#for key in document.paragraphs:
#    if key.text==campoFirma:
#        #key.text = key.text.replace(campoFirma,"")
#        p=key
#r = p.add_run()
#r.add_picture(firmaPng)

i=0
tableIdCombina=0
for key in document.tables:
    #print ("Key:", key)
    if key:
        valorColumna = document.tables[i].rows[0].cells[0].text
        print(valorColumna.strip(),tablaFirmas.strip())
        if valorColumna.strip()==tablaFirmas.strip():
            print ("Encontro Tabla")
            tableCombina=document.tables[i]
            #tableCombina.rows[0].cells[0].text = ""
            if campoFirma=="FIRMA1":
                paragraph = tableCombina.rows[1].cells[0].paragraphs[0]
                run = paragraph.add_run()
                run.add_picture(firmaPng, width = 1000000, height = 900000)
                run.add_break()
                run.font.size = Pt(10)
                run.font.name = 'Arial'
                run.add_text(str(nombreFirmante))
                run.add_break()
                run.add_text(str(cargoFirmante))                
            if campoFirma=="FIRMA2":
                paragraph = tableCombina.rows[1].cells[1].paragraphs[0]
                run = paragraph.add_run()
                run.add_picture(firmaPng, width = 1000000, height = 900000)
                run.add_break()
                run.font.size = Pt(10)
                run.font.name = 'Arial'
                run.add_text(str(nombreFirmante))
                run.add_break()
                run.add_text(str(cargoFirmante))
            if campoFirma=="FIRMA3":
                paragraph = tableCombina.rows[2].cells[0].paragraphs[0]
                run = paragraph.add_run()
                run.add_picture(firmaPng, width = 1000000, height = 900000)
                run.add_break()
                run.font.size = Pt(10)
                run.font.name = 'Arial'
                run.add_text(str(nombreFirmante))
                run.add_break()
                run.add_text(str(cargoFirmante))
            if campoFirma=="FIRMA4":
                paragraph = tableCombina.rows[2].cells[1].paragraphs[0]
                run = paragraph.add_run()
                run.add_picture(firmaPng, width = 1000000, height = 900000)
                run.add_break()
                run.font.size = Pt(10)
                run.font.name = 'Arial'
                run.add_text(str(nombreFirmante))
                run.add_break()
                run.add_text(str(cargoFirmante))
        i=i+1






document.save(archivoDocx)

#subprocess.call(comandoConvertPdf, shell=True)

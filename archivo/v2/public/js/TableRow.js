
class TableRow {

    constructor(columns){
        this.columns = columns
        this.row = null
        this.build()
    }

    build(){
        this.row = document.createElement('tr')
        this.columns.forEach(column => {
            this.row.appendChild(column)
        });
    }

    insertInto(element){
        element.appendChild(this.row)
    }
}
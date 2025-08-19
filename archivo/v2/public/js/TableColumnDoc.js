
class TableColumnDoc {

    constructor(data){
        this.data = data
        this.columns = []
        this.build()
    }

    build(){
        const column1 = document.createElement('td')
        column1.classList.add(['inbox-table-icon', 'sorting_1'])
        const element2 = document.createElement('div')
        const element3 = document.createElement('label')
        element3.classList.add('checkbox')
        const element4 = document.createElement('input')
        element4.setAttribute('name', 'checkValue')
        element4.setAttribute('value', `${this.data.NUMERO_DOCUMENTO}`)
        element4.setAttribute('type', 'checkbox')
        const element5 = document.createElement('i')

        element3.appendChild(element4)
        element3.appendChild(element5)
        element2.appendChild(element3)
        column1.appendChild(element2)

        const column2 = document.createElement('td')
        column2.textContent = this.data.TIPO_DOCUMENTO

        const column3 = document.createElement('td')
        column3.textContent = this.data.NUMERO_DOCUMENTO

        const column4 = document.createElement('td')
        column4.textContent = this.data.FECHA_DOCUMENTO

        const column5 = document.createElement('td')
        column5.textContent = this.data.NUMERO_FOLIOS

        const column6 = document.createElement('td')
        column6.textContent = this.data.ASUNTO

        this.columns = [column1, column2, column3, column4, column5, column6]
    }

    getColumns(){
        return this.columns
    }
}


/*
<td class="inbox-table-icon sorting_1 ">
                                                    <div>
                                                        <label class="checkbox">
                                                            <input name="checkValue" value="1" type="checkbox">
                                                            <i></i>
                                                        </label>
                                                    </div>
                                                </td>*/

const itemMenuTab = document.getElementsByClassName('item-menu-tab')
const panels = document.getElementsByClassName('tab-pane')

var indexItem = 0


const inactiveMenuItems = () => {
    for (let i = 0; i < itemMenuTab.length; i++) {
        itemMenuTab[i].classList.remove('active')
    }
}

const showCurrentPanel = () => {
    for (let i = 0; i < panels.length; i++) {
        if (i == indexItem){
            panels[i].classList.add('active')
            panels[i].classList.remove('hide')
        }
    }
}

for (let i = 0; i < itemMenuTab.length; i++) {
    itemMenuTab[i].addEventListener('click', (e) => {
        inactiveMenuItems()
        itemMenuTab[i].classList.add('active')
        indexItem = i
        hidePanels()
        showCurrentPanel()
    })
}

const hidePanels = () => {
    for (let i = 0; i < panels.length; i++) {
        panels[i].classList.remove('active')
        panels[i].classList.add('hide')
    }
}



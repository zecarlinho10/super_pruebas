
const btnsCancelRequest = document.getElementsByClassName('btnCancelRequest')

for (let i = 0; i < btnsCancelRequest.length; i++) {
    btnsCancelRequest[i].addEventListener('click', (e) => {
        cancelRequest(e.target.dataset.expediente)
    })
}

const cancelRequest = (numExpedient) => {
    Swal.fire({
        icon: 'question',
        title: 'Confirmación cancelación',
        text: `¿Quieres cancelar la solicitud del expediente ${numExpedient}?`,
        showCancelButton: true,
        cancelButtonText: 'Cerrar',
        confirmButtonText: 'Cancelar Solicitud',
    })
    .then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `?action=cancelRequest&numExpediente=${numExpedient}`
            })
            .done((data) => {
                window.location.reload()
            })
            .fail(() => {
                alert("Error al cancelar la solicitud")
            })
        }
    })
}

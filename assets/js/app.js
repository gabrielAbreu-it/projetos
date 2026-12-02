// Pede confirmação, em uma janela do Bootstrap, antes de enviar formulários de exclusão.
(function () {
    const elemento = document.getElementById('modalConfirmar');
    if (!elemento) return;

    const modal = new bootstrap.Modal(elemento);
    let formularioPendente = null;

    document.addEventListener('submit', function (evento) {
        const formulario = evento.target.closest('form[data-confirmar]');
        if (!formulario) return;

        evento.preventDefault();
        formularioPendente = formulario;
        document.getElementById('modalConfirmarTexto').textContent = formulario.dataset.confirmar;
        modal.show();
    });

    document.getElementById('modalConfirmarSim').addEventListener('click', function () {
        // submit() direto não dispara o evento novamente
        if (formularioPendente) formularioPendente.submit();
    });
})();

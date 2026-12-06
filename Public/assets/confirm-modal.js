(function () {
    let formPendente = null;

    function fecharModal(overlay) {
        overlay.style.setProperty('display', 'none', 'important');
        document.body.style.overflow = '';
    }

    function exibirModal(overlay) {
        overlay.style.setProperty('display', 'flex', 'important');
        document.body.style.overflow = 'hidden';
    }

    function garantirModal() {
        let overlay = document.getElementById('modalConfirmacaoEscamboo');
        if (overlay) return overlay;

        overlay = document.createElement('div');
        overlay.id = 'modalConfirmacaoEscamboo';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');

        overlay.style.cssText = [
            'position: fixed !important',
            'top: 0 !important',
            'left: 0 !important',
            'right: 0 !important',
            'bottom: 0 !important',
            'width: 100vw !important',
            'height: 100vh !important',
            'margin: 0 !important',
            'padding: 1rem !important',
            'display: none !important',
            'align-items: center !important',
            'justify-content: center !important',
            'background-color: rgba(25, 15, 15, 0.65) !important',
            'z-index: 99999 !important',
            'box-sizing: border-box !important'
        ].join('; ');

        overlay.innerHTML = `
            <div id="modalConfirmacaoBox" style="
                width: 100% !important;
                max-width: 460px !important;
                margin: auto !important;
                border-radius: 18px !important;
                overflow: hidden !important;
                background-color: var(--escamboo-card-bg, #fcf9f2) !important;
                color: var(--escamboo-texto-escuro, #2b1f1d) !important;
                font-family: 'Poppins', sans-serif !important;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45) !important;
                border: none !important;
            ">
                <div style="
                    background-color: var(--escamboo-vinho, #590b1c) !important;
                    color: #ffffff !important;
                    padding: 16px 22px !important;
                    display: flex !important;
                    align-items: center !important;
                    justify-content: space-between !important;
                ">
                    <h5 id="modalConfirmacaoTitulo" style="
                        margin: 0 !important;
                        font-size: 1.15rem !important;
                        font-weight: 700 !important;
                        color: #ffffff !important;
                    ">Confirmar ação</h5>
                    <button type="button" id="modalConfirmacaoBtnFechar" aria-label="Fechar" style="
                        background: transparent !important;
                        border: none !important;
                        color: #ffffff !important;
                        font-size: 1.5rem !important;
                        line-height: 1 !important;
                        cursor: pointer !important;
                        padding: 0 4px !important;
                        opacity: 0.85 !important;
                    ">&times;</button>
                </div>

                <div id="modalConfirmacaoMensagem" style="
                    padding: 24px 22px 18px 22px !important;
                    font-size: 0.96rem !important;
                    line-height: 1.5 !important;
                    text-align: left !important;
                ">
                    Tem certeza que deseja continuar?
                </div>

                <div style="
                    padding: 0 22px 22px 22px !important;
                    display: flex !important;
                    justify-content: flex-end !important;
                    gap: 10px !important;
                ">
                    <button type="button" id="modalConfirmacaoBtnCancelar" style="
                        border-radius: 50px !important;
                        padding: 8px 22px !important;
                        font-weight: 600 !important;
                        font-size: 0.9rem !important;
                        background: transparent !important;
                        border: 1.5px solid #b8a892 !important;
                        color: var(--escamboo-texto-escuro, #2b1f1d) !important;
                        cursor: pointer !important;
                    ">Cancelar</button>

                    <button type="button" id="modalConfirmacaoBtnSim" style="
                        border-radius: 50px !important;
                        padding: 8px 22px !important;
                        font-weight: 700 !important;
                        font-size: 0.9rem !important;
                        background-color: var(--escamboo-vinho, #590b1c) !important;
                        border: 1.5px solid var(--escamboo-vinho, #590b1c) !important;
                        color: #ffffff !important;
                        cursor: pointer !important;
                    ">Confirmar</button>
                </div>
            </div>
        `;

        document.body.appendChild(overlay);

        const cancelar = function () {
            formPendente = null;
            fecharModal(overlay);
        };

        document.getElementById('modalConfirmacaoBtnSim').addEventListener('click', function () {
            if (formPendente) {
                const form = formPendente;
                formPendente = null;
                fecharModal(overlay);
                form.submit();
            }
        });

        document.getElementById('modalConfirmacaoBtnCancelar').addEventListener('click', cancelar);
        document.getElementById('modalConfirmacaoBtnFechar').addEventListener('click', cancelar);

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) cancelar();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay.style.display === 'flex') {
                cancelar();
            }
        });

        return overlay;
    }

    window.abrirModalConfirmacao = function (event, form) {
        if (event) event.preventDefault();

        const alvo = form || (event && event.target && event.target.form) || event.target;
        const overlay = garantirModal();

        formPendente = alvo;

        document.getElementById('modalConfirmacaoTitulo').textContent =
            alvo.dataset.confirmTitle || 'Confirmar ação';
        document.getElementById('modalConfirmacaoMensagem').textContent =
            alvo.dataset.confirmMessage || 'Tem certeza que deseja realizar esta ação?';
        document.getElementById('modalConfirmacaoBtnSim').textContent =
            alvo.dataset.confirmBtn || 'Confirmar';

        exibirModal(overlay);
        return false;
    };
})();
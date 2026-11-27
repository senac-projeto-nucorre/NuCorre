/**
 * Nu Corre — Interações principais do front-end.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Seletor de variações na página de produto
    const sizeButtons = document.querySelectorAll('.nc-size-btn');
    const variationInput = document.getElementById('ncSelectedVariationId');
    const stockText = document.getElementById('ncStockText');

    if (sizeButtons.length > 0 && variationInput) {
        sizeButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                sizeButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                variationInput.value = btn.dataset.variationId || '';
                if (stockText) {
                    const color = btn.dataset.color || '';
                    const stock = btn.dataset.stock || '0';
                    stockText.textContent = `Cor: ${color} · ${stock} unidades disponíveis em estoque.`;
                }
            });
        });
    }

    // 2. Filtro instantâneo na página de busca
    const searchInput = document.getElementById('ncSearchInput');
    const searchItems = document.querySelectorAll('.nc-search-item');
    if (searchInput && searchItems.length > 0) {
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();
            searchItems.forEach((item) => {
                const name = item.dataset.name || '';
                item.style.display = name.includes(term) ? '' : 'none';
            });
        });
    }

    // 3. Máscaras simples para CEP, CPF, telefone e cartão
    document.querySelectorAll('[data-nc-mask]').forEach((input) => {
        input.addEventListener('input', () => {
            const type = input.dataset.ncMask;
            const digits = input.value.replace(/\D/g, '');

            if (type === 'cep') {
                input.value = digits.length > 5
                    ? `${digits.slice(0, 5)}-${digits.slice(5, 8)}`
                    : digits;
            } else if (type === 'cpf') {
                let v = digits.slice(0, 11);
                v = v.replace(/(\d{3})(\d)/, '$1.$2');
                v = v.replace(/(\d{3})(\d)/, '$1.$2');
                v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                input.value = v;
            } else if (type === 'phone') {
                let v = digits.slice(0, 11);
                if (v.length > 6) {
                    input.value = `(${v.slice(0, 2)})${v.slice(2, 7)}-${v.slice(7)}`;
                } else if (v.length > 2) {
                    input.value = `(${v.slice(0, 2)})${v.slice(2)}`;
                } else {
                    input.value = v;
                }
            } else if (type === 'card') {
                const v = digits.slice(0, 16);
                input.value = v.replace(/(\d{4})(?=\d)/g, '$1 ');
            } else if (type === 'expiry') {
                const v = digits.slice(0, 4);
                input.value = v.length > 2 ? `${v.slice(0, 2)}/${v.slice(2)}` : v;
            }
        });
    });

    // 4. Contador e cópia do código Pix
    const pixTimerEl = document.getElementById('ncPixTimer');
    if (pixTimerEl) {
        let remaining = parseInt(pixTimerEl.dataset.seconds || '300', 10);
        const interval = setInterval(() => {
            remaining = Math.max(0, remaining - 1);
            const min = Math.floor(remaining / 60);
            const sec = remaining % 60;
            pixTimerEl.textContent = `${min}m e ${sec}s`;
            if (remaining === 0) {
                clearInterval(interval);
                pixTimerEl.textContent = 'Expirado';
            }
        }, 1000);
    }

    const pixCopyBox = document.getElementById('ncPixCopyBox');
    const pixCopyStatus = document.getElementById('ncPixCopyStatus');
    if (pixCopyBox && pixCopyStatus) {
        const copyPix = () => {
            const code = pixCopyBox.dataset.pixCode || pixCopyBox.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(() => {
                    pixCopyStatus.textContent = 'Código Pix copiado para a área de transferência!';
                }).catch(() => {
                    pixCopyStatus.textContent = 'Selecione o código acima e pressione Ctrl+C.';
                });
            } else {
                pixCopyStatus.textContent = 'Selecione o código acima e pressione Ctrl+C.';
            }
        };
        pixCopyBox.addEventListener('click', copyPix);
        pixCopyBox.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                copyPix();
            }
        });
    }

    // 5. Aviso amigável para botões de login social (fora do escopo inicial)
    document.querySelectorAll('[data-nc-social]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const provider = btn.dataset.ncSocial;
            alert(`Login com ${provider} estará disponível em uma próxima etapa.`);
        });
    });
});

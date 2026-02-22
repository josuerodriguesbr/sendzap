document.addEventListener('DOMContentLoaded', () => {
    // Referências do DOM
    const formConfig = document.getElementById('form-config');
    const formContato = document.getElementById('form-contato');
    const listaContatosUl = document.getElementById('lista-contatos');
    const btnEnviarTudo = document.getElementById('btn-enviar-tudo'); // Ocultado na interface
    const btnAbrirContato = document.getElementById('btn-abrir-contato');
    const modalContato = document.getElementById('modal-contato');
    const btnFecharModal = document.getElementById('btn-fechar-modal');
    const btnTema = document.getElementById('btn-tema');
    const labelTema = document.getElementById('label-tema');
    const htmlTag = document.documentElement;
    const inputImagem = document.getElementById('imagem');
    const divPreview = document.createElement('div');

    divPreview.id = 'preview-container';
    divPreview.style = 'margin-top: 10px; text-align: center; display: none;';
    inputImagem.parentNode.appendChild(divPreview);

    let contatosCache = [];
    let configCache = {};

    // --- Lógica de Tema ---

    function alternarTema() {
        const temaAtual = htmlTag.getAttribute('data-theme');
        const novoTema = temaAtual === 'dark' ? 'light' : 'dark';

        htmlTag.setAttribute('data-theme', novoTema);
        labelTema.textContent = novoTema === 'dark' ? 'Modo Claro' : 'Modo Escuro';
        localStorage.setItem('sendzap-tema', novoTema);
    }

    const temaSalvo = localStorage.getItem('sendzap-tema') || 'dark';
    htmlTag.setAttribute('data-theme', temaSalvo);
    labelTema.textContent = temaSalvo === 'dark' ? 'Modo Claro' : 'Modo Escuro';

    btnTema.onclick = alternarTema;

    // --- Funções de API ---

    async function carregarConfig() {
        try {
            const resposta = await fetch('api/configuracoes.php');
            configCache = await resposta.json();
            document.getElementById('mensagem').value = configCache.mensagem || '';
            document.getElementById('link').value = configCache.link || '';
            inputImagem.value = configCache.imagem || '';
            atualizarPreview();
        } catch (erro) {
            console.error('Erro ao carregar config:', erro);
        }
    }

    async function salvarConfig(event) {
        event.preventDefault();
        const dados = {
            mensagem: document.getElementById('mensagem').value,
            link: document.getElementById('link').value,
            imagem: document.getElementById('imagem').value
        };

        try {
            const resposta = await fetch('api/configuracoes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(dados)
            });
            if (resposta.ok) {
                configCache = dados;
                alert('Configurações salvas!');
            }
        } catch (erro) {
            console.error('Erro ao salvar config:', erro);
        }
    }

    async function carregarContatos() {
        try {
            const resposta = await fetch('api/contatos.php');
            contatosCache = await resposta.json();
            renderizarContatos();
        } catch (erro) {
            console.error('Erro ao carregar contatos:', erro);
        }
    }

    async function adicionarContato(event) {
        event.preventDefault();
        const nome = document.getElementById('nome').value;
        const telefone = document.getElementById('telefone').value;

        try {
            const resposta = await fetch('api/contatos.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ nome, telefone })
            });
            if (resposta.ok) {
                const resultado = await resposta.json();
                contatosCache.push(resultado.contato);
                renderizarContatos();
                formContato.reset();
                modalContato.style.display = 'none';
            }
        } catch (erro) {
            console.error('Erro ao adicionar contato:', erro);
        }
    }

    async function removerContato(id) {
        if (!confirm('Deseja remover este contato?')) return;

        try {
            const resposta = await fetch(`api/contatos.php?id=${id}`, {
                method: 'DELETE'
            });
            if (resposta.ok) {
                contatosCache = contatosCache.filter(c => c.id !== id);
                renderizarContatos();
            }
        } catch (erro) {
            console.error('Erro ao remover contato:', erro);
        }
    }

    function atualizarPreview() {
        const url = inputImagem.value;
        if (url && (url.match(/\.(jpeg|jpg|gif|png)$/) != null || url.includes('http'))) {
            divPreview.innerHTML = `<img src="${url}" style="max-width: 100%; max-height: 150px; border-radius: 8px; border: 1px solid var(--borda);">`;
            divPreview.style.display = 'block';
        } else {
            divPreview.style.display = 'none';
        }
    }

    inputImagem.oninput = atualizarPreview;

    function renderizarContatos() {
        listaContatosUl.innerHTML = '';
        if (contatosCache.length === 0) {
            listaContatosUl.innerHTML = '<li style="justify-content: center; color: var(--subtexto);">Nenhum contato cadastrado.</li>';
            return;
        }

        contatosCache.forEach(contato => {
            const li = document.createElement('li');
            li.innerHTML = `
                <div class="contato-info">
                    <span class="contato-nome">${contato.nome}</span>
                    <span class="contato-tel">${contato.telefone}</span>
                </div>
                <div class="contato-acoes">
                    <button class="btn-enviar-item" data-id="${contato.id}">🚀 Enviar</button>
                    <button class="btn-remover" data-id="${contato.id}">Excluir</button>
                </div>
            `;
            listaContatosUl.appendChild(li);
        });

        // Eventos dos botões da lista
        document.querySelectorAll('.btn-enviar-item').forEach(btn => {
            btn.onclick = () => enviarParaWhatsApp(btn.getAttribute('data-id'));
        });

        document.querySelectorAll('.btn-remover').forEach(btn => {
            btn.onclick = () => removerContato(btn.getAttribute('data-id'));
        });
    }

    // --- Lógica de Envio Direto Individual via WhatsApp ---

    async function enviarParaWhatsApp(id) {
        const contato = contatosCache.find(c => c.id === id);
        if (!contato) return;

        if (!configCache.mensagem) {
            alert('Configure a mensagem antes de enviar.');
            return;
        }

        const protocolo = window.location.protocol;
        const host = window.location.host;
        const caminho = window.location.pathname.replace('index.php', '');
        const urlCard = `${protocolo}//${host}${caminho}api/card.php`;

        const tituloShare = "Convite SendZap";
        let textoShare = `🖼️ Visualizar: ${urlCard}\n\n${configCache.mensagem}`;
        if (configCache.link) textoShare += `\n\n🔗 ${configCache.link}`;

        // Sanitização do telefone para WhatsApp
        let numLimpo = contato.telefone.replace(/\D/g, '');
        if (numLimpo.length === 10 || numLimpo.length === 11) numLimpo = '55' + numLimpo;
        else if (numLimpo.length === 12 && numLimpo.startsWith('5') && !numLimpo.startsWith('55')) numLimpo = '5' + numLimpo;

        const urlZap = `https://wa.me/${numLimpo}?text=${encodeURIComponent(textoShare)}`;

        /* 
        // CÓDIGO DE COMPARTILHAMENTO NATIVO (RESERVADO PARA USO FUTURO)
        if (navigator.share) {
            try {
                await navigator.share({
                    title: tituloShare,
                    text: textoShare,
                    url: urlCard
                });
                return;
            } catch (erro) {
                if (erro.name === 'AbortError') return;
            }
        }
        */

        // Envio Direto para o WhatsApp do contato
        window.open(urlZap, '_blank');
    }

    formConfig.onsubmit = salvarConfig;
    formContato.onsubmit = adicionarContato;

    // Ocultar botão de envio em massa (agora o envio é individual)
    if (btnEnviarTudo) btnEnviarTudo.style.display = 'none';

    btnAbrirContato.onclick = () => modalContato.style.display = 'block';
    btnFecharModal.onclick = () => modalContato.style.display = 'none';
    window.onclick = (e) => { if (e.target == modalContato) modalContato.style.display = 'none'; };

    carregarConfig();
    carregarContatos();
});

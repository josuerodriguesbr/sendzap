<!DOCTYPE html>
<html lang="pt-br" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SendZap - Mensageiro SPA</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div id="app">
        <header>
            <button id="btn-tema" class="tema-toggle">
                <span id="label-tema">Modo Claro</span>
            </button>
            <h1>SendZap</h1>
            <p>Gerencie contatos e envie campanhas</p>
        </header>

        <main>
            <section id="configuracao-sessao" class="card">
                <h2>Configurações da Mensagem</h2>
                <form id="form-config">
                    <div class="campo">
                        <label for="mensagem">Mensagem Principal</label>
                        <textarea id="mensagem" placeholder="Digite sua mensagem aqui..." required></textarea>
                    </div>
                    <div class="campo">
                        <label for="link">Link (opcional)</label>
                        <input type="url" id="link" placeholder="https://exemplo.com">
                    </div>
                    <div class="campo">
                        <label for="imagem">URL da Imagem (opcional)</label>
                        <input type="url" id="imagem" placeholder="https://exemplo.com/imagem.jpg">
                    </div>
                    <button type="submit" class="btn-primario">Salvar Configurações</button>
                </form>
            </section>

            <section id="contatos-sessao" class="card">
                <div class="cabecalho-contatos">
                    <h2>Meus Contatos</h2>
                    <button id="btn-abrir-contato" class="btn-secundario">+ Novo Contato</button>
                </div>

                <div id="modal-contato" class="modal">
                    <div class="modal-content">
                        <h3>Adicionar Contato</h3>
                        <form id="form-contato">
                            <div class="campo">
                                <label for="nome">Nome do Contato</label>
                                <input type="text" id="nome" placeholder="Ex: Josué" required>
                            </div>
                            <div class="campo">
                                <label for="telefone">Telefone (DD9XXXXXXXX)</label>
                                <input type="text" id="telefone" placeholder="859XXXXXXXX" required>
                            </div>
                            <div class="acoes-modal">
                                <button type="button" id="btn-fechar-modal" class="btn-cancelar">Cancelar</button>
                                <button type="submit" class="btn-primario">Adicionar</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="lista-container">
                    <ul id="lista-contatos">
                        <!-- Carregado via JS -->
                    </ul>
                </div>
            </section>

            <!-- O envio agora é individual por contato via botão 🚀 -->
        </main>

        <footer>
            <p>&copy; 2026 SendZap - Simples e Eficaz</p>
        </footer>
    </div>

    <script src="js/app.js"></script>
</body>
</html>

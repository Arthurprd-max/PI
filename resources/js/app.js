import './bootstrap';
function editarRenda() {
    const elemento = document.getElementById("renda");

    const valorAtual = elemento.innerText
        .replace("R$", "")
        .trim()
        .replace(".", "")
        .replace(",", ".");

    elemento.innerHTML = `
    <input
    id="novoValor"
    type="number"
    value="${valorAtual}"
    >
    <button onclick="salvarRenda()">/</button>
    <button onclick="cancelarREnda()">/</button>
    `;
}

// FORMATAR DINHEIRO
function moeda(valor) {
    return valor.toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });
}

// ABRIR MODAL
function abrirModal() {
    const modal = document.getElementById('modal');
    if (modal) {
        modal.classList.add('aberto');
    }
}

// FECHAR MODAL
function fecharModal() {
    const modal = document.getElementById('modal');
    if (modal) {
        modal.classList.remove('aberto');
    }

    const modalRenda = document.getElementById('modalRenda');
    if (modalRenda && window.bootstrap) {
        const instanciaRenda = bootstrap.Modal.getInstance(modalRenda)
            || bootstrap.Modal.getOrCreateInstance(modalRenda);
        instanciaRenda.hide();
    }

    const modalBootstrap = document.getElementById('exampleModal');
    if (modalBootstrap && window.bootstrap) {
        const instancia = bootstrap.Modal.getInstance(modalBootstrap)
            || bootstrap.Modal.getOrCreateInstance(modalBootstrap);
        instancia.hide();
    }
}

// CALCULAR SALDO
function calcularSaldo() {

    const rendaInput = document.getElementById('rendas');
    const despesaInput = document.getElementById('despesas');

    if (!rendaInput || !despesaInput) {
        return;
    }

    let renda = Number(rendaInput.value) || 0;
    let despesa = Number(despesaInput.value) || 0;

    let saldo = renda - despesa;
    let restante = Math.max(saldo, 0);

    document.getElementById('saldo').innerHTML = moeda(saldo);

    document.dispatchEvent(new CustomEvent('saldo-financeiro-atualizado', {
        detail: { saldo }
    }));

    document.getElementById('dinheiroRestante').innerHTML = moeda(restante);

    const valorSOS = document.getElementById('valorSOS');
    const valorInvestimento = document.getElementById('valorInvestimento');
    const valorLazer = document.getElementById('valorLazer');

    if (valorSOS) {
        valorSOS.innerHTML = moeda(restante * 0.40);
    }

    if (valorInvestimento) {
        valorInvestimento.innerHTML = moeda(restante * 0.35);
    }

    if (valorLazer) {
        valorLazer.innerHTML = moeda(restante * 0.25);
    }
}

// EXECUTAR QUANDO A PÁGINA CARREGAR
document.addEventListener('DOMContentLoaded', function () {
    calcularSaldo();
});

// ATUALIZAR VALORES
const rendaInput = document.getElementById('rendas');
const despesaInput = document.getElementById('despesas');
if (rendaInput) {
    rendaInput.addEventListener('input', calcularSaldo);
}
if (despesaInput) {
    despesaInput.addEventListener('input', calcularSaldo);
}


// CADASTRAR RENDA
const formRenda = document.getElementById('formRenda');

if (formRenda) {
    formRenda.addEventListener('submit', async function (event) {
        event.preventDefault();

        const valor = Number(document.getElementById('valorRenda').value);

        if (valor <= 0) {
            alert('Digite um valor válido!');
            return;
        }

        try {
            const response = await fetch(formRenda.action, {
                method: 'POST',
                body: new FormData(formRenda),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                const erro = await response.text();

                console.error('Erro do servidor:', response.status, erro);

                alert('Erro ao cadastrar. Código HTTP: ' + response.status);
                return;
            }

            alert('Renda cadastrada com sucesso!');

            formRenda.reset();

            fecharModal();

            window.location.reload();

        } catch (error) {
            console.error('Erro na requisição:', error);
            alert('Falha na comunicação com o servidor.');
        }
    });
}



// CADASTRAR SAÍDA
const formDespesa = document.getElementById('formDespesa');

if (formDespesa) {
    formDespesa.addEventListener('submit', async function (event) {
        event.preventDefault();

        const valor = Number(
            document.getElementById('valorDespesa').value
        );

        if (valor <= 0) {
            alert('Digite um valor válido!');
            return;
        }

        try {
            const response = await fetch(formDespesa.action, {
                method: 'POST',
                body: new FormData(formDespesa),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                const erro = await response.text();
                console.error('Erro:', response.status, erro);

                alert('Não foi possível cadastrar a saída.');
                return;
            }

            alert('Saída cadastrada com sucesso!');

            formDespesa.reset();

            fecharModal();

            window.location.reload();

        } catch (error) {
            console.error(error);
            alert('Falha na comunicação com o servidor.');
        }
    });
}


// SOMAR DESPESA
let despesas = Number(document.getElementById('despesas').value) || 0;

document.getElementById('despesas').value = despesas + valor;

// REMOVER MENSAGEM VAZIA
let mensagem = document.getElementById('mensagemVazia');

if (mensagem) {
    mensagem.remove();
}

// CRIAR ITEM
let lista = document.getElementById('listaDespesas');

let item = document.createElement('div');

item.className = 'despesa-item';

let linha = document.createElement('div');

linha.className = 'linha';

let descricao = document.createElement('span');

descricao.textContent = nome + ' - ' + categoria;

let preco = document.createElement('strong');

preco.textContent = moeda(valor);

linha.appendChild(descricao);
linha.appendChild(preco);

let dataTexto = document.createElement('small');

dataTexto.className = 'secundario';

dataTexto.textContent = 'Data: ' + data.split('-').reverse().join('/');

item.appendChild(linha);
item.appendChild(dataTexto);

lista.appendChild(item);

// ATUALIZAR SALDO
calcularSaldo();

// LIMPAR FORMULÁRIO
document.getElementById('formDespesa').reset();

// FECHAR MODAL
fecharModal();

// CALCULAR AO ABRIR
calcularSaldo();

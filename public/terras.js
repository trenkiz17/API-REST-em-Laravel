'use strict';
const $ = selector => document.querySelector(selector);
const api = '/api/propriedades';
const form = $('form');
const modal = $('dialog');
const number = new Intl.NumberFormat('pt-BR', { maximumFractionDigits: 2 });
const normalize = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
let records = [], selected, deleting;

async function request(path, options = {}) {
    const response = await fetch(path, {
        ...options, headers: { Accept: 'application/json', 'Content-Type': 'application/json' }
    });
    if (!response.ok) {
        if (response.status === 422) throw Error('Confira o responsável, o nome, a localização e a área com até duas casas decimais.');
        if (response.status === 404) throw Error('Cadastro não encontrado. Atualize a lista.');
        throw Error('Falha ao acessar a API. Confira a conexão e as migrações.');
    }
    return response.status === 204 ? null : response.json();
}

function element(tag, text, style = '') {
    const node = document.createElement(tag);
    node.textContent = text;
    node.className = style;
    return node;
}

function render() {
    const term = normalize($('#search').value);
    const rows = records.filter(r => normalize(r.nome + ' ' + r.localizacao).includes(term));
    rows.sort((a,b) => $('#order').value === 'size' ? b.hectares - a.hectares : a.nome.localeCompare(b.nome, 'pt-BR'));
    $('#total').textContent = records.length;
    $('#area').textContent = number.format(records.reduce((sum,r) => sum + Number(r.hectares), 0));
    $('#types').textContent = new Set(records.map(r => r.tipo_solo).filter(Boolean).map(normalize)).size;
    $('#status').textContent = rows.length ? rows.length + ' de ' + records.length + ' registros' :
        records.length ? 'Nenhum resultado. Experimente outro nome.' : 'Cadastre a primeira propriedade.';
    $('#rows').replaceChildren(...rows.map(r => {
        const row = element('article', '');
        const info = element('div', '');
        info.append(element('strong', r.nome), element('div', r.localizacao, 'city'));
        const actions = element('div', '', 'actions');
        const edit = element('button', 'Editar', 'secondary');
        const remove = element('button', 'Excluir', 'danger');
        edit.onclick = () => openForm(r);
        remove.onclick = () => openForm(r, true);
        actions.append(edit, remove);
        row.append(info, element('span', r.tipo_solo || 'Solo não informado'), element('b', number.format(r.hectares) + ' ha'), actions);
        return row;
    }));
}

async function load() {
    $('#reload').disabled = true;
    try {
        records = await request(api);
        render();
        $('#add').disabled = !form.elements.usuario_id.options.length;
    } catch (error) {
        $('#status').textContent = error.message;
    } finally {
        $('#reload').disabled = false;
    }
}

function openForm(record, remove = false) {
    form.reset();
    selected = record;
    deleting = remove;
    $('#title').textContent = remove ? 'Excluir ' + record.nome + '?' : record ? 'Editar propriedade' : 'Nova propriedade';
    $('fieldset').hidden = $('fieldset').disabled = remove;
    $('#warning').hidden = !remove;
    $('#save').textContent = remove ? 'Excluir' : 'Salvar';
    $('#save').classList.toggle('danger', remove);
    $('#error').textContent = '';
    if (record) for (const field of form.querySelectorAll('[name]')) field.value = record[field.name] ?? '';
    modal.showModal();
}
$('#add').onclick = () => openForm();
$('#cancel').onclick = () => modal.close();
modal.oncancel = event => { if ($('#save').disabled) event.preventDefault(); };
form.onsubmit = async event => {
    event.preventDefault();
    $('#save').disabled = $('#cancel').disabled = true;
    try {
        await request(selected ? api + '/' + selected.id : api, {
            method: deleting ? 'DELETE' : selected ? 'PATCH' : 'POST',
            body: deleting ? undefined : JSON.stringify(Object.fromEntries(new FormData(form)))
        });
        modal.close();
        $('#search').value = '';
        await load();
    } catch (error) {
        $('#error').textContent = error.message;
    } finally {
        $('#save').disabled = $('#cancel').disabled = false;
    }
};
$('#search').oninput = $('#order').onchange = render;
$('#reload').onclick = load;
load();

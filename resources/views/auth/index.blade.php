@extends('layouts.app')

@section('content')

<section class="cabecario">
    <h1>Usuários</h1>

    <div class="cabExtras">

        <div class="dropdown">
            <button class="dropdown-toggle" id="dropdownFiltroUsuarios" data-bs-toggle="dropdown" data-bs-auto-close="false" aria-expanded="false">
                <div class="btFiltros filtros">
                    <figure>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-filter"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                    </figure>
                    <span>Filtros</span>
                </div>
            </button>

            <form id="filter-form-users" class="dropdown-menu bloco-filtros" aria-labelledby="dropdownFiltroUsuarios">

                <div class="row d-flex flex-column">

                    <div class="col d-flex flex-wrap justify-content-start">

                        <label for="status" class="form-label">Status</label>
                        <div class="form-check">
                            <label class="form-check-label" for="status1">
                                <input class="form-check-input" type="checkbox" name="status[]" id="status1" value="ativo" checked>Ativo
                            </label>
                        </div>

                        <div class="form-check">
                            <label class="form-check-label" for="status2">
                                <input class="form-check-input" type="checkbox" name="status[]" id="status2" value="inativo" checked>Inativo
                            </label>
                        </div>

                    </div>

                    <div class="col">
                        <label for="funcao" class="form-label">Função:</label>
                        <select name="funcao" id="funcao" class="form-select">
                            <option>Todas</option>
                            <option value="admin">Administrador</option>
                            <option value="recruiter">Recrutador</option>
                        </select>
                    </div>

                    <div class="col mb-4">
                        <label for="filtro_data" class="form-label">Data:</label>
                        <select name="filtro_data" id="filtro_data" class="form-select">
                            <option>Todas</option>
                            <option value="7">Últimos 7 dias</option>
                            <option value="15">Últimos 15 dias</option>
                            <option value="30">Últimos 30 dias</option>
                            <option value="90">Últimos 90 dias</option>
                        </select>
                    </div>

                    <div class="col mt-1 d-flex justify-content-between">
                        <button type="submit" class="btn btn-padrao btn-cadastrar" name="filtrar" value="filtrar">Filtrar</button>
                        <button type="submit" class="btn btn-padrao btn-cancelar" name="limpar" value="limpar">Limpar</button>
                    </div>

                </div>

            </form>

        </div>

    </div>

</section>

<div class="bloco-filtros-ativos">

    Filtros ativos <span class="filtros-ativos-lista"></span>

</div>

<section class="sessao">

    <article class="f-interna">

        <div id="users-table">
            @include('auth.partials.table', ['users' => $users])
        </div>

    </article>

    <article class="f4 bts-interna">
        <a href="{{ route('register') }}" class="btInt btCadastrar">Cadastrar <small>Cadastrar novo usuário</small></a>
        {{-- @if (Auth::user()->email === 'marketing@asppe.org' || Auth::user()->email === 'clayton@email.com')
            <a href="{{ route('reports.export.users') }}" class="btInt btExportar">Exportar <small>Exporte em excel</small></a>            
        @endif
        <a href="{{ route('companies.create') }}" class="btInt btHistorico">Histórico <small>Log de atividades</small></a> --}}
    </article>

</section>
@endsection

@push('scripts-custom')
<script>

// Evita submit em cascata quando o formulário é sincronizado após o AJAX
let syncingFormFilters = false;

$(document).ready(function() {

    $('#funcao').select2({
        placeholder: "Selecione",
    });
    $('#filtro_data').select2({
        placeholder: "Selecione",
    });

    // Deixa o formulário e os badges coerentes com os filtros da URL
    syncFormWithFilters();
    updateActiveFilters();

    // Filtro via AJAX: atualiza apenas a tabela, sem recarregar a página
    $('#filter-form-users').on('submit', function(e){

        e.preventDefault();

        let query = serializeUserFilters();

        loadUsers("{{ route('users.index') }}" + (query ? '?' + query : ''), query);

    });

    // Limpar: restaura o padrão (Ativo e Inativo) e recarrega sem filtros
    $('#filter-form-users').on('click', 'button[name="limpar"]', function(e){

        e.preventDefault();

        $('#filter-form-users .form-check-input').prop('checked', true);
        $('#funcao').val('Todas').trigger('change.select2');
        $('#filtro_data').val('Todas').trigger('change.select2');

        loadUsers("{{ route('users.index') }}", '');

    });

    // Mantém o conteúdo coerente ao usar voltar/avançar do navegador
    $(window).on('popstate', function(){
        window.location.reload();
    });
});

// Deixa o formulário e os badges coerentes com os filtros da URL
function syncFormWithFilters() {
    let params = new URLSearchParams(window.location.search);

    syncingFormFilters = true;

    try {
        $('#filter-form-users').find('input, select').each(function () {
            let name = $(this).attr('name');

            if (!name) {
                return;
            }

            // Checkboxes e radios refletem os valores presentes na URL
            if (this.type === 'checkbox' || this.type === 'radio') {
                let values = params.getAll(name);

                // Sem filtro de status na URL, mantém o padrão (todos marcados)
                if (values.length === 0 && name === 'status[]') {
                    return;
                }

                this.checked = values.includes(this.value);
                return;
            }

            let value = params.get(name);

            if (value !== null) {
                $(this).val(value);
            } else {
                // Sem o parâmetro, volta para a primeira opção (ou vazio)
                $(this).val($(this).find('option').first().val() ?? '');
            }

            $(this).trigger('change.select2');
        });
    } finally {
        syncingFormFilters = false;
    }
}

// Carrega a tabela de usuários via AJAX
function loadUsers(url, query) {
    if (query === undefined) {
        let index = url.indexOf('?');
        query = index !== -1 ? url.substring(index + 1) : '';
    }

    let $container = $('#users-table');

    $container.addClass('carregando');

    $.ajax({
        url: "{{ route('users.data') }}",
        type: "GET",
        data: query,
        dataType: "json",
        cache: false,
        success: function(response) {
            $container.html(response.html);

            window.history.pushState(null, '', url);

            syncFormWithFilters();
            updateActiveFilters();

            $('.dropdown-menu').removeClass('show');
            $('#dropdownFiltroUsuarios').attr('aria-expanded', 'false');
        },
        error: function(xhr, status, error) {
            console.error("Erro ao buscar usuários:", error, xhr.responseText);
        },
        complete: function() {
            $container.removeClass('carregando');
        }
    });
}

// Monta a querystring apenas com os filtros preenchidos
function serializeUserFilters() {
    let params = new URLSearchParams();

    $('#filter-form-users').find('input, select').each(function () {
        let name = $(this).attr('name');

        if (!name) {
            return;
        }

        if (this.type === 'checkbox' || this.type === 'radio') {
            if (this.checked) {
                params.append(name, this.value);
            }
            return;
        }

        let value = $(this).val();

        if (Array.isArray(value)) {
            value.forEach(function (item) {
                if (item && item !== 'Todos' && item !== 'Todas') {
                    params.append(name, item);
                }
            });
            return;
        }

        if (value && value !== 'Todos' && value !== 'Todas') {
            params.append(name, value);
        }
    });

    return params.toString();
}

// Rótulo amigável de cada filtro ativo
function filterLabel(key, value) {
    switch (key.replace('[]', '')) {
        case 'form_busca':
            return 'Busca: ' + value;
        case 'status': {
            let labels = { ativo: 'Ativo', inativo: 'Inativo' };
            return 'Status: ' + (labels[value] || value);
        }
        case 'funcao': {
            let labels = { admin: 'Administrador', recruiter: 'Recrutador' };
            return 'Função: ' + (labels[value] || value);
        }
        case 'filtro_data':
            return 'Últimos ' + value + ' dias';
        default:
            return key.replace('[]', '') + ': ' + value;
    }
}

// Função para mostrar filtros ativos
function updateActiveFilters(){
    let params = new URLSearchParams(window.location.search);
    let activeFilters = [];
    let filtersContainer = $('.bloco-filtros-ativos .filtros-ativos-lista');
    filtersContainer.empty(); // Limpa os filtros anteriores

    params.forEach((value, paramKey) => {
        // Ignora parâmetros de paginação e filtros sem valor
        if( paramKey === 'page' || !value || value === 'Todos' || value === 'Todas'){
            return;
        }

        activeFilters.push(createFilterBadge(paramKey, value, filterLabel(paramKey, value)));
    });

    if(activeFilters.length > 0) {
        filtersContainer.append(activeFilters);
        $('.bloco-filtros-ativos').slideDown(150);
    } else {
        $('.bloco-filtros-ativos').slideUp(150);
    }
}

// Cria um badge para cada filtro com botão de remover
function createFilterBadge(key, value, label) {
    let badge = $('<span class="filter-badge"></span>');

    badge.append($('<span class="filter-badge-texto"></span>').text(label));

    let removeBtn = $('<button type="button" class="remove-filter" title="Remover filtro" aria-label="Remover filtro"><span aria-hidden="true">&times;</span></button>');

    removeBtn.data('key', key).data('value', value);

    badge.append(removeBtn);

    return badge;
}

// Remove apenas o filtro clicado e recarrega a tabela via AJAX
$(document).on('click', '.remove-filter', function(e){
    e.preventDefault();

    let key   = String($(this).data('key')),
        value = String($(this).data('value')),
        params = new URLSearchParams(window.location.search),
        remaining = new URLSearchParams();

    params.forEach(function (paramValue, paramKey) {
        if (paramKey === 'page') {
            return;
        }

        // Remove somente o valor clicado, preservando os demais filtros
        if (paramKey === key && paramValue === value) {
            return;
        }

        remaining.append(paramKey, paramValue);
    });

    let query = remaining.toString();

    loadUsers("{{ route('users.index') }}" + (query ? '?' + query : ''), query);
});

</script>
@endpush

@push('css-custom')
<style>
    td,tr{
        font-size: 12px;
    }

    .subtitulo{
        font-weight: 500;
        font-size: 12px;
        color: #aaa;
    }
    .btInt{
    flex-wrap: nowrap;
}

.linha-tabela{
    cursor: pointer;
    transition: all 0.25s ease-in-out;
}
.linha-tabela:hover{
    box-shadow: 0 3px 3px rgba(0, 0, 0, 0.16) !important;
    border-radius: 8px;
}

.col1-admin{
width: 25% !important;
}
.col2-admin{
    width: 25% !important;
}
.col3-admin{
    width: 10% !important;
}
.col4-admin{
    width: 15% !important;
}
.col5-admin{
    width: 10% !important;
}
.btn-deletar-entidades{    
    z-index: 0;
    background-color: #e4e4e4;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50px;
    -moz-border-radius: 50px;
    -webkit-border-radius: 50px;
    -ms-border-radius: 50px;
    width: 34px;
    height: 34px;
    transition: all 0.25s ease-in-out;
}
.btn-deletar-entidades:hover{    
   background-color: #fff;
}
/* Estado de carregamento das requisições AJAX */
#users-table.carregando{
    opacity: 0.5;
    pointer-events: none;
    transition: opacity 0.2s ease-in-out;
}

/* Badges dos filtros ativos */
.bloco-filtros-ativos .filter-badge{
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin: 3px 6px 3px 0;
    padding: 4px 4px 4px 12px;
    background-color: #FFFFFF;
    border: 1px solid #E0E0E0;
    border-radius: 999px;
    color: #333333;
    font-size: 12px;
    font-weight: 500;
    line-height: 1;
    letter-spacing: normal;
    box-shadow: 0 1px 2px rgba(0, 0, 0, .06);
    transition: all .2s ease-in-out;
}

.bloco-filtros-ativos .filter-badge:hover{
    border-color: #0d6efd;
    box-shadow: 0 1px 4px rgba(13, 110, 253, .25);
}

.bloco-filtros-ativos .filter-badge .remove-filter{
    position: static;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    padding: 0;
    margin: 0;
    background-color: #F2F2F2;
    border: none;
    border-radius: 50%;
    color: #777777;
    font-size: 13px;
    font-weight: 400;
    line-height: 1;
    cursor: pointer;
    transition: all .2s ease-in-out;
}

.bloco-filtros-ativos .filter-badge .remove-filter span{
    line-height: 1;
}

.bloco-filtros-ativos .filter-badge .remove-filter:hover{
    background-color: #dc3545;
    color: #FFFFFF;
}

</style>

@endpush

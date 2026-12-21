@extends('layouts.app')

@section('content')
<section class="cabecario">

    <h1>Empresas</h1>

    <div class="cabExtras">

        <div class="dropdown">
            <button class="dropdown-toggle" id="dropdownFiltroEmpresas" data-bs-toggle="dropdown" data-bs-auto-close="false" aria-expanded="false">
                <div class="btFiltros filtros">
                    <figure>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-filter"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                    </figure>
                    <span>Filtros</span>
                </div>
            </button>

            <form id="filter-form-companies" class="dropdown-menu bloco-filtros" aria-labelledby="dropdownFiltroEmpresas">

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
                            <label for="empresa" class="form-label">Empresa</label>
                            <input type="text" name="empresa" id="empresa" class="form-control" value="{{ request('empresa') }}" placeholder="Nome da empresa">
                        </div>

                    <div class="col">
                        <label for="cidade" class="form-label">Cidade:</label>
                        <select id="cidade" name="cidade" class="form-select">
                            <option>Todas</option>
                            @php
                            echo get_cidades($companies);
                            @endphp
                        </select>
                    </div>

                    <div class="col">
                        <label for="cidade" class="form-label">UF:</label>
                        <select name="uf" id="uf" class="form-select">
                            <option>Todos</option>
                            @php
                            echo get_estados();
                            @endphp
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
                        {{-- <button type="submit" class="btn btn-padrao btn-cadastrar" name="filtrar" value="filtrar">Filtrar</button>
                        <button type="submit" class="btn btn-padrao btn-cancelar" name="limpar" value="limpar">Limpar</button> --}}
                        <button type="submit" class="btn btn-padrao btn-cadastrar">Filtrar</button>                        
                        <a href="{{ route('companies.index') }}" class="btn btn-padrao btn-cancelar" name="limpar" value="limpar">Limpar</a>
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

        <div id="companies-table">
            @include('companies.partials.table', ['companies' => $companies])
        </div>

    </article>

    <article class="f4 bts-interna">
        <a href="{{ route('companies.create') }}" class="btInt btCadastrar">Cadastrar <small>Crie uma nova empresa</small></a>
        {{-- @if (Auth::user()->email === 'marketing@asppe.org' || Auth::user()->email === 'clayton@email.com')
            <a href="{{ route('reports.export.companies') }}" class="btInt btExportar">Exportar <small>Exporte em excel</small></a>            
        @endif
        
        <a href="{{ route('companies.create') }}" class="btInt btHistorico">Histórico <small>Log de atividades</small></a> --}}
    </article>

</section>

@endsection

@push('scripts-custom')
<script>
$(document).ready(function() {

    // Deixa o formulário e os badges coerentes com os filtros da URL
    syncFormWithFilters();
    updateActiveFilters();

    $('#cidade').select2({
        placeholder: "Selecione",
    });
    $('#uf').select2({
        placeholder: "Selecione",
    });
    $('#filtro_data').select2({
        placeholder: "Selecione",
    });

    // Filtro via AJAX: atualiza apenas a tabela, sem recarregar a página
    $('#filter-form-companies').on('submit', function(e) {

        e.preventDefault();

        let query = serializeCompanyFilters();

        loadCompanies("{{ route('companies.index') }}" + (query ? '?' + query : ''), query);

    });

    // Paginação via AJAX, sem recarregar a página
    $(document).on('click', '#companies-table .pagination a', function(e) {

        e.preventDefault();

        loadCompanies($(this).attr('href'));

    });

    // Mantém o conteúdo coerente ao usar voltar/avançar do navegador
    $(window).on('popstate', function() {
        window.location.reload();
    });

});

// Carrega a tabela e a paginação de empresas via AJAX
function loadCompanies(url, query) {

    if (query === undefined) {
        let index = url.indexOf('?');
        query = index !== -1 ? url.substring(index + 1) : '';
    }

    let $container = $('#companies-table');

    $container.addClass('carregando');

    $.ajax({
        url: "{{ route('companies.data') }}",
        type: "GET",
        data: query,
        dataType: "json",
        cache: false,
        success: function(response) {
            $container.html(response.html);

            window.history.pushState(null, '', url);

            syncFormWithFilters();
            updateActiveFilters();
            window.reinitTableSorter();

            $('.dropdown-menu').removeClass('show');
            $('#dropdownFiltroEmpresas').attr('aria-expanded', 'false');
        },
        error: function(xhr, status, error) {
            console.error("Erro ao buscar empresas:", error, xhr.responseText);
        },
        complete: function() {
            $container.removeClass('carregando');
        }
    });

}

// Normaliza chaves de array: status[], status[0] e status viram "status"
function normalizeFilterKey(key) {
    return String(key).replace(/\[\d*\]$/, '');
}

// Monta a querystring apenas com os filtros preenchidos
function serializeCompanyFilters() {
    let params = new URLSearchParams();
    let $status = $('#filter-form-companies input[name="status[]"]');

    // Os dois status marcados significam "todos", então não filtram nada
    let allStatusChecked = $status.length > 0 && $status.filter(':checked').length === $status.length;

    $('#filter-form-companies').find('input, select').each(function () {
        let name = $(this).attr('name');

        if (!name) {
            return;
        }

        if (this.type === 'checkbox') {
            if (this.checked && !(name === 'status[]' && allStatusChecked)) {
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
    switch (key) {
        case 'status':
            return value === 'ativo' ? 'Ativo' : 'Inativo';
        case 'empresa':
            return 'Empresa: ' + value;
        case 'cidade':
            return 'Cidade: ' + value;
        case 'uf':
            return 'UF: ' + value;
        case 'filtro_data':
            return 'Últimos ' + value + ' dias';
        default:
            return key + ': ' + value;
    }
}

// Seleciona um valor no select (ou o padrão, se a opção não existir)
function setSelectValue(selector, value, fallback) {
    let $select = $(selector);

    $select.val(value);

    if ($select.val() === null) {
        $select.val(fallback);
    }

    $select.trigger('change.select2');
}

// Deixa o formulário coerente com os filtros da URL atual
function syncFormWithFilters() {
    let params = new URLSearchParams(window.location.search);
    let statusValues = [];

    params.forEach(function (value, paramKey) {
        if (normalizeFilterKey(paramKey) === 'status') {
            statusValues.push(value);
        }
    });

    if (statusValues.length > 0) {
        $('input[name="status[]"]').prop('checked', false);
        statusValues.forEach(function (value) {
            $('input[name="status[]"][value="' + value + '"]').prop('checked', true);
        });
    } else {
        $('input[name="status[]"]').prop('checked', true);
    }

    $('#empresa').val(params.get('empresa') || '');
    setSelectValue('#cidade', params.get('cidade') || 'Todas', 'Todas');
    setSelectValue('#uf', params.get('uf') || 'Todos', 'Todos');
    setSelectValue('#filtro_data', params.get('filtro_data') || 'Todas', 'Todas');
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

        let key = normalizeFilterKey(paramKey);

        activeFilters.push(createFilterBadge(key, value, filterLabel(key, value)));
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
    // Cria um elemento span para o badge
    let badge = $('<span class="filter-badge"></span>');

    // Adiciona o rótulo do filtro
    badge.append($('<span class="filter-badge-texto"></span>').text(label));

    // Adiciona o botão de remover (x)
    let removeBtn = $('<button type="button" class="remove-filter" title="Remover filtro" aria-label="Remover filtro"><span aria-hidden="true">&times;</span></button>');

    removeBtn.data('key', key).data('value', value);

    badge.append(removeBtn);

    return badge;
}

// Remove apenas o filtro clicado e recarrega a tabela via AJAX
$(document).on('click', '.remove-filter', function(e){
    e.preventDefault();

    let key   = normalizeFilterKey($(this).data('key')),
        value = String($(this).data('value')),
        params = new URLSearchParams(window.location.search),
        remaining = new URLSearchParams();

    params.forEach(function (paramValue, paramKey) {
        // Volta para a primeira página ao remover um filtro
        if (paramKey === 'page') {
            return;
        }

        // Remove somente o valor clicado, preservando os demais filtros
        if (normalizeFilterKey(paramKey) === key && paramValue === value) {
            return;
        }

        remaining.append(paramKey, paramValue);
    });

    let query = remaining.toString();

    loadCompanies("{{ route('companies.index') }}" + (query ? '?' + query : ''), query);
});


////////// //////// SISTEMA DE ORDENAÇÃO /////////////////
class TableSorter {
    constructor(containerSelector) {
        this.container = document.querySelector(containerSelector);
        this.headerRow = this.container.querySelector('.tit-lista');
        this.dataRows = Array.from(this.container.querySelectorAll('ul:not(.tit-lista)'));
        this.currentSort = { column: null, direction: null };
        
        this.init();
    }
    
    init() {
        // Adicionar event listeners para cada coluna ordenável
        const sortableHeaders = this.headerRow.querySelectorAll('.sortable');
        
        sortableHeaders.forEach(header => {
            header.addEventListener('click', (e) => {
                this.handleSort(e.target);
            });
        });
    }
    
    handleSort(clickedHeader) {
        const column = clickedHeader.dataset.column;
        const dataType = clickedHeader.dataset.type || 'text';
        
        // Determinar direção da ordenação
        let direction = 'asc';
        if (this.currentSort.column === column) {
            direction = this.currentSort.direction === 'asc' ? 'desc' : 'asc';
        }
        
        // Remover classes de ordenação de todos os headers
        this.headerRow.querySelectorAll('.sortable').forEach(h => {
            h.classList.remove('asc', 'desc');
        });
        
        // Adicionar classe ao header atual
        clickedHeader.classList.add(direction);
        
        // Realizar a ordenação
        this.sortData(column, direction, dataType);
        
        // Atualizar estado atual
        this.currentSort = { column, direction };
    }
    
    sortData(column, direction, dataType) {
        // Adicionar classe visual durante ordenação
        this.container.classList.add('sorting');
        
        const columnIndex = this.getColumnIndex(column);
        
        // Ordenar os dados
        this.dataRows.sort((a, b) => {
            const aValue = this.getCellValue(a, columnIndex);
            const bValue = this.getCellValue(b, columnIndex);
            
            let comparison = this.compareValues(aValue, bValue, dataType);
            
            return direction === 'desc' ? -comparison : comparison;
        });
        
        // Reordenar os elementos no DOM
        setTimeout(() => {
            this.dataRows.forEach(row => {
                this.container.appendChild(row);
            });
            
            // Remover classe visual
            this.container.classList.remove('sorting');
        }, 100);
    }
    
    getColumnIndex(column) {
        const headers = Array.from(this.headerRow.children);
        return headers.findIndex(header => header.dataset.column === column);
    }
    
    getCellValue(row, columnIndex) {
        const cell = row.children[columnIndex];
        if (!cell) return '';
        
        // Para colunas com estrutura complexa (como nome com badge)
        if (cell.querySelector('.info-nome strong')) {
            return cell.querySelector('.info-nome strong').textContent.trim();
        }
        
        // Para colunas com ícones de status
        if (cell.textContent.includes('Disponível')) return 'Disponível';
        if (cell.textContent.includes('Em processo')) return 'Em processo';
        if (cell.textContent.includes('Contratado')) return 'Contratado';
        if (cell.textContent.includes('Inativo')) return 'Inativo';
        
        return cell.textContent.trim();
    }
    
    compareValues(a, b, dataType) {
        if (a === '' && b === '') return 0;
        if (a === '') return 1;
        if (b === '') return -1;
        
        switch (dataType) {
            case 'date':
                return this.compareDates(a, b);
            case 'number':
                return this.compareNumbers(a, b);
            case 'text':
            default:
                return a.localeCompare(b, 'pt-BR', { 
                    numeric: true, 
                    sensitivity: 'base' 
                });
        }
    }
    
    compareDates(a, b) {
        // Converte datas no formato DD/MM/YYYY para objeto Date
        const parseDate = (dateStr) => {
            if (!dateStr || dateStr === '-') return new Date(0);
            const parts = dateStr.split('/');
            if (parts.length === 3) {
                return new Date(parts[2], parts[1] - 1, parts[0]);
            }
            return new Date(dateStr);
        };
        
        const dateA = parseDate(a);
        const dateB = parseDate(b);
        
        return dateA.getTime() - dateB.getTime();
    }
    
    compareNumbers(a, b) {
        const numA = parseFloat(a.replace(/[^\d.-]/g, '')) || 0;
        const numB = parseFloat(b.replace(/[^\d.-]/g, '')) || 0;
        return numA - numB;
    }
}

// Inicializar o sistema de ordenação quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', function() {
    const sorter = new TableSorter('.lista-empresas');
    
    console.log('Sistema de ordenação inicializado!');
});

// Função auxiliar para reinicializar após mudanças AJAX (se necessário)
window.reinitTableSorter = function() {
    new TableSorter('.lista-empresas');
};

////// FIM SISTEMA DE ORDENAÇÃO ///////




</script>
@endpush

@push('css-custom')
<style>
    td,tr{
        font-size: 12px;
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
.col1, .col2, .col4{
    width: 400px !important;
    justify-content: start !important;
    
}
.col3{
    width: 200px !important;
    justify-content: start !important; 
}

.col5, .col6{
    width: 100px !important;
    justify-content: center !important; 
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

.table-container.lista-empresas{
    height: 450px;
    overflow: auto;
}

.table-container.lista-empresas ul{
    flex-wrap: nowrap;
    width: fit-content;
}

.table-container.lista-empresas .tit-lista {
    width: fit-content;
    position: sticky;
    top: 0;
    background-color: #fff;
    z-index: 4;
    min-width: 100%;
}

/* Estado de carregamento das requisições AJAX */
#companies-table.carregando{
    opacity: 0.5;
    pointer-events: none;
    transition: opacity 0.2s ease-in-out;
}

/******** CSS Personalizado sortable **********/
.sortable {
    cursor: pointer;
    position: relative;
    padding-right: 20px;
    user-select: none;
}

.sortable:hover {
    /* background-color: #f8f9fa; */
}

.sortable::after {
    content: "↕";
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.5;
    font-size: 20px;
}

.sortable.asc::after {
    content: "↑";
    opacity: 1;
    color: #007bff;
}

.sortable.desc::after {
    content: "↓";
    opacity: 1;
    color: #007bff;
}

/* Animação suave para reordenação */
.lista-empresas ul {
    transition: all 0.3s ease;
}

/* Destaque visual durante ordenação */
.sorting {
    opacity: 0.7;
}


/******** FIM CSS Personalizado sortable **********/

.btn.btn-padrao.btn-cancelar{
    padding: 8px 20px;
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
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    padding: 0;
    background-color: #F2F2F2;
    border-radius: 50%;
    color: #777777;
    font-size: 13px;
    line-height: 1;
    cursor: pointer;
    transition: all .2s ease-in-out;
}

.bloco-filtros-ativos .filter-badge .remove-filter:hover{
    background-color: #dc3545;
    color: #FFFFFF;
}

</style>

@endpush

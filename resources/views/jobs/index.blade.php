@extends('layouts.app')

@section('content')

<section class="cabecario">
    <h1>Vagas</h1>

    <div class="cabExtras">

        <div class="dropdown">
            <button class="dropdown-toggle" id="dropdownFiltroVagas" data-bs-toggle="dropdown" data-bs-auto-close="false" aria-expanded="false">
                <div class="btFiltros filtros">
                    <figure>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-filter"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                    </figure>
                    <span>Filtros</span>
                </div>
            </button>

            <form id="filter-form-jobs" class="dropdown-menu bloco-filtros" aria-labelledby="dropdownFiltroVagas">

                <div class="row d-flex">

                    <div class="col-6">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option>Todos</option>
                            <option value="aberta" {{ request('status') == 'aberta' ? 'selected' : '' }}> Aberta</option>
                            <option value="fechada" {{ request('status') == 'fechada' ? 'selected' : '' }}> Fechada</option>
                            <option value="espera" {{ request('status') == 'espera' ? 'selected' : '' }}> Espera</option>
                            <option value="cancelada" {{ request('status') == 'cancelada' ? 'selected' : '' }}> Cancelada</option>
                        </select>
                    </div>

                    <div class="col-6">
                        <label for="filtro_data" class="form-label">Filtrar por Data</label>
                        <select name="filtro_data" id="filtro_data" class="form-select">
                            <option>Todas</option>
                            <option value="7" {{ request('filtro_data') == '7' ? 'selected' : '' }}>Últimos 7 dias</option>
                            <option value="15" {{ request('filtro_data') == '15' ? 'selected' : '' }}>Últimos 15 dias</option>
                            <option value="30" {{ request('filtro_data') == '30' ? 'selected' : '' }}>Últimos 30 dias</option>
                            <option value="90" {{ request('filtro_data') == '90' ? 'selected' : '' }}>Últimos 90 dias</option>
                        </select>
                    </div>
                    <div class="col-6 mb-4">
                        <label for="setor" class="form-label">Área</label>
                        <input type="text" name="setor" id="setor" class="form-control" value="{{ request('setor') }}">
                    </div>

                    <div class="col-6">
                        <label for="cbo" class="form-label">CBO</label>
                        <select name="cbo" id="cbo" class="form-select" >
                            <option>Todos</option>
                            <option value="4110-10" {{ request('cbo') == '4110-10' ? 'selected' : '' }}>4110-10 / Assistente Administrativo</option>
                            <option value="4122-05" {{ request('cbo') == '4122-05' ? 'selected' : '' }}>4122-05 / Contínuo</option>
                            <option value="4211-25" {{ request('cbo') == '4211-25' ? 'selected' : '' }}>4211-25 / Operador de Caixa</option>
                            <option value="4221-05" {{ request('cbo') == '4221-05' ? 'selected' : '' }}>4221-05 / Recepcionista Geral</option>
                            <option value="5133-15" {{ request('cbo') == '5133-15' ? 'selected' : '' }}>5133-15 / Camareiro de Hotel</option>
                            <option value="5134-05" {{ request('cbo') == '5134-05' ? 'selected' : '' }}>5134-05 / Garçom</option>
                            <option value="5134-15" {{ request('cbo') == '5134-15' ? 'selected' : '' }}>5134-15 / Cumim</option>
                            <option value="5134-25" {{ request('cbo') == '5134-25' ? 'selected' : '' }}>5134-25 / Copeiro</option>
                            <option value="5134-35" {{ request('cbo') == '5134-35' ? 'selected' : '' }}>5134-35 / Atendente de lanchonete</option>
                            <option value="5135-05" {{ request('cbo') == '5135-05' ? 'selected' : '' }}>5135-05 / Aux. nos Serviços de Alimentação</option>
                            <option value="5142-25" {{ request('cbo') == '5142-25' ? 'selected' : '' }}>5142-25 / Trabalhador de serviços de limpeza e conservação</option>
                            <option value="5143-25" {{ request('cbo') == '5143-25' ? 'selected' : '' }}>5143-25 / Trabalhador na Manutenção de Edificações</option>
                            <option value="5211-25" {{ request('cbo') == '5211-25' ? 'selected' : '' }}>5211-25 / Repositor de Mercadorias</option>
                            <option value="5211-35" {{ request('cbo') == '5211-35' ? 'selected' : '' }}>5211-35 / Frentista</option>
                            <option value="5211-40" {{ request('cbo') == '5211-40' ? 'selected' : '' }}>5211-40 / Atendente de lojas e mercados</option>  
                        </select>
                    </div>

                    <div class="col-6">
                        <label for="recruiters" class="form-label" >Recrutador</label>
                        <select name="recruiters" id="recruiters" class="form-select">
                            <option>Todos</option>
                            @foreach ($recruiters as $recruiter)
                                <option value="{{ $recruiter->name }}"
                                    {{ request('recruiters') == $recruiter->name ? 'selected' : '' }}
                                > {{ $recruiter->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6">
                        <label for="sexo" class="form-label">Gênero</label>
                        <select name="sexo" id="sexo" class="form-select">
                            <option>Todos</option>
                            <option value="Masculino" {{ request('sexo') == 'Masculino' ? 'selected' : '' }}> Masculino</option>
                            <option value="Feminino" {{ request('sexo') == 'Feminino' ? 'selected' : '' }}> Feminino</option>
                            <option value="Indiferente" {{ request('sexo') == 'Indiferente' ? 'selected' : '' }}> Indiferente</option>
                        </select>
                    </div>

                    <div class="col-6">
                        <label for="cidade" class="form-label">Cidade:</label>
                        <select id="cidade" name="cidade" class="form-select">
                            <option>Todas</option>
                            @php
                            echo get_cidades($jobs, 2);
                            @endphp
                        </select>
                    </div>

                    <div class="col-6">
                        <label for="cidade" class="form-label">UF:</label>
                        <select name="uf" id="uf" class="form-select">
                            <option>Todos</option>
                            @php
                            echo get_estados();
                            @endphp
                        </select>
                    </div>


                    <div class="col-6">
                        <label for="informatica" class="form-label">Informática</label>
                        <select name="informatica" id="informatica" class="form-select">
                            <option>Todos</option>
                            <option value="Básico" {{ request('informatica') == 'Básico' ? 'selected' : '' }}> Básico</option>
                            <option value="Intermediário" {{ request('informatica') == 'Intermediário' ? 'selected' : '' }}> Intermediário</option>
                            <option value="Avançado" {{ request('informatica') == 'Avançado' ? 'selected' : '' }}> Avançado</option>
                            <option value="Nenhum" {{ request('informatica') == 'Nenhum' ? 'selected' : '' }}> Nenhum</option>
                        </select>
                    </div>


                    <div class="col-6">
                        <label for="ingles" class="form-label">Inglês</label>
                        <select name="ingles" id="ingles" class="form-select">
                            <option>Todos</option>
                            <option value="Básico" {{ request('ingles') == 'Básico' ? 'selected' : '' }}> Básico</option>
                            <option value="Intermediário" {{ request('ingles') == 'Intermediário' ? 'selected' : '' }}> Intermediário</option>
                            <option value="Avançado" {{ request('ingles') == 'Avançado' ? 'selected' : '' }}> Avançado</option>
                            <option value="Nenhum" {{ request('ingles') == 'Nenhum' ? 'selected' : '' }}> Nenhum</option>
                        </select>
                    </div>


                    <div class="col-6">
                        <label for="company" class="form-label">Empresa</label>
                        <select name="company" id="company_id" class="form-select" >
                            <option>Todas</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->nome_fantasia }}"
                                    {{ request('company') == $company->nome_fantasia ? 'selected' : '' }}
                                > {{ $company->nome_fantasia }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 mb-4">
                        <label for="min_salario" class="form-label">Salário (min):</label>
                        <input type="text" name="min_salario" id="min_salario" class="form-control" value="{{ request('min_salario') }}">
                    </div>

                    <div class="col-6 mb-4">
                        <label for="max_salario" class="form-label">Salário (max):</label>
                        <input type="text" name="max_salario" id="max_salario" class="form-control" value="{{ request('max_salario') }}">
                    </div>

                    <div class="col-6 mb4">
                        <label for="data_min" class="form-label">Data Entrevista (de):</label>
                        <input type="date" name="data_min" id="data_min" class="form-control" value="{{ request('data_min')}}">
                    </div>

                    <div class="col-6 mb4">
                        <label for="data_max" class="form-label">Data Entrevista (até):</label>
                        <input type="date" name="data_max" id="data_max" class="form-control" value="{{ request('data_max')}}">
                    </div>

                    <div class="col-12 mt-1 d-flex justify-content-between">
                        {{-- <button type="submit" class="btn btn-padrao btn-cadastrar" name="filtrar" value="filtrar">Filtrar</button>
                        <button type="submit" class="btn btn-padrao btn-cancelar" name="limpar" value="limpar">Limpar</button> --}}
                        <button type="submit" class="btn btn-padrao btn-cadastrar">Filtrar</button>                        
                        <a href="{{ route('jobs.index') }}" class="btn btn-padrao btn-cancelar" name="limpar" value="limpar">Limpar</a>
                    </div>

                </div>

            </form>

        </div>

        {{-- <div class="btFiltros datas">
            <figure>
                <svg width="18px" height="20px" viewBox="0 0 18 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <!-- Generator: Sketch 52.5 (67469) - http://www.bohemiancoding.com/sketch -->
                    <title>date_range</title>
                    <desc>Created with Sketch.</desc>
                    <g id="Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <g id="Rounded" transform="translate(-307.000000, -244.000000)">
                            <g id="Action" transform="translate(100.000000, 100.000000)">
                                <g id="-Round-/-Action-/-date_range" transform="translate(204.000000, 142.000000)">
                                    <g>
                                        <polygon id="Path" points="0 0 24 0 24 24 0 24"></polygon>
                                        <path d="M19,4 L18,4 L18,3 C18,2.45 17.55,2 17,2 C16.45,2 16,2.45 16,3 L16,4 L8,4 L8,3 C8,2.45 7.55,2 7,2 C6.45,2 6,2.45 6,3 L6,4 L5,4 C3.89,4 3.01,4.9 3.01,6 L3,20 C3,21.1 3.89,22 5,22 L19,22 C20.1,22 21,21.1 21,20 L21,6 C21,4.9 20.1,4 19,4 Z M19,19 C19,19.55 18.55,20 18,20 L6,20 C5.45,20 5,19.55 5,19 L5,9 L19,9 L19,19 Z M7,11 L9,11 L9,13 L7,13 L7,11 Z M11,11 L13,11 L13,13 L11,13 L11,11 Z M15,11 L17,11 L17,13 L15,13 L15,11 Z" id="?Icon-Color" fill="#1D1D1D"></path>
                                    </g>
                                </g>
                            </g>
                        </g>
                    </g>
                </svg>
            </figure>

            <span>Este m&ecirc;s</span>
        </div> --}}

    </div>

</section>

<div class="bloco-filtros-ativos">

    Filtros ativos <span class="filtros-ativos-lista"></span>

</div>

<section class="sessao">

    <article class="f-interna">

        <h4>Vagas em Destaque</h4>

        <div id="jobs-table">
            @include('jobs.partials.table', ['jobs' => $jobs])
        </div>

    </article>

    <article class="f4 bts-interna">
        <a href="{{ route('jobs.create') }}" class="btInt btCadastrar">Cadastrar <small>Crie uma nova vaga</small></a>
        {{-- @if (Auth::user()->email === 'marketing@asppe.org' || Auth::user()->email === 'clayton@email.com')
            <a href="{{ route('reports.export.jobs') }}" class="btInt btExportar">Exportar <small>Exporte em excel</small></a>            
        @endif
        <a href="{{ route('companies.create') }}" class="btInt btHistorico">Histórico <small>Log de atividades</small></a> --}}
    </article>

</section>
@endsection



@push('scripts-custom')
<script src="{{ asset('js/jquery.mask.js') }}"></script>
<script>
$(document).ready(function() {

    $('#min_salario').mask('#.##0,00', { reverse: true });
    $('#max_salario').mask('#.##0,00', { reverse: true });

    $('#status, #filtro_data, #cbo, #recruiters, #sexo, #cidade, #uf, #informatica, #ingles, #company_id').select2({
        placeholder: "Selecione",
    });

    // Deixa o formulário e os badges coerentes com os filtros da URL
    syncFormWithFilters();
    updateActiveFilters();

    // Filtro via AJAX: atualiza apenas a tabela, sem recarregar a página
    $('#filter-form-jobs').on('submit', function(e) {

        e.preventDefault();

        let query = serializeJobFilters();

        loadJobs("{{ route('jobs.index') }}" + (query ? '?' + query : ''), query);

    });

    // Paginação via AJAX, sem recarregar a página
    $(document).on('click', '#jobs-table .pagination a', function(e) {

        e.preventDefault();

        loadJobs($(this).attr('href'));

    });

    // Mantém o conteúdo coerente ao usar voltar/avançar do navegador
    $(window).on('popstate', function() {
        window.location.reload();
    });

});

// Carrega a tabela e a paginação de vagas via AJAX
function loadJobs(url, query) {

    if (query === undefined) {
        let index = url.indexOf('?');
        query = index !== -1 ? url.substring(index + 1) : '';
    }

    let $container = $('#jobs-table');

    $container.addClass('carregando');

    $.ajax({
        url: "{{ route('jobs.data') }}",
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
            $('#dropdownFiltroVagas').attr('aria-expanded', 'false');
        },
        error: function(xhr, status, error) {
            console.error("Erro ao buscar vagas:", error, xhr.responseText);
        },
        complete: function() {
            $container.removeClass('carregando');
        }
    });

}

// Monta a querystring apenas com os filtros preenchidos
function serializeJobFilters() {
    let params = new URLSearchParams();

    $('#filter-form-jobs').find('input, select').each(function () {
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

// Formata uma data Y-m-d para d/m/Y
function formatFilterDate(value) {
    let parts = String(value).split('-');
    return parts.length === 3 ? parts[2] + '/' + parts[1] + '/' + parts[0] : value;
}

// Rótulo amigável de cada filtro ativo
function filterLabel(key, value) {
    switch (key) {
        case 'status': {
            let labels = { aberta: 'Aberta', fechada: 'Fechada', espera: 'Espera', cancelada: 'Cancelada' };
            return 'Status: ' + (labels[value] || value);
        }
        case 'setor':
            return 'Área: ' + value;
        case 'cbo':
            return 'CBO: ' + value;
        case 'recruiters':
            return 'Recrutador: ' + value;
        case 'sexo':
            return 'Gênero: ' + value;
        case 'cidade':
            return 'Cidade: ' + value;
        case 'uf':
            return 'UF: ' + value;
        case 'informatica':
            return 'Informática: ' + value;
        case 'ingles':
            return 'Inglês: ' + value;
        case 'company':
            return 'Empresa: ' + value;
        case 'min_salario':
            return 'Salário mín.: ' + value;
        case 'max_salario':
            return 'Salário máx.: ' + value;
        case 'filtro_data':
            return 'Últimos ' + value + ' dias';
        case 'data_min':
            return 'Entrevista de: ' + formatFilterDate(value);
        case 'data_max':
            return 'Entrevista até: ' + formatFilterDate(value);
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

    setSelectValue('#status', params.get('status') || 'Todos', 'Todos');
    setSelectValue('#filtro_data', params.get('filtro_data') || 'Todas', 'Todas');
    setSelectValue('#cbo', params.get('cbo') || 'Todos', 'Todos');
    setSelectValue('#recruiters', params.get('recruiters') || 'Todos', 'Todos');
    setSelectValue('#sexo', params.get('sexo') || 'Todos', 'Todos');
    setSelectValue('#cidade', params.get('cidade') || 'Todas', 'Todas');
    setSelectValue('#uf', params.get('uf') || 'Todos', 'Todos');
    setSelectValue('#informatica', params.get('informatica') || 'Todos', 'Todos');
    setSelectValue('#ingles', params.get('ingles') || 'Todos', 'Todos');
    setSelectValue('#company_id', params.get('company') || 'Todas', 'Todas');

    $('#setor').val(params.get('setor') || '');
    $('#min_salario').val(params.get('min_salario') || '');
    $('#max_salario').val(params.get('max_salario') || '');
    $('#data_min').val(params.get('data_min') || '');
    $('#data_max').val(params.get('data_max') || '');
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

    let key   = String($(this).data('key')),
        value = String($(this).data('value')),
        params = new URLSearchParams(window.location.search),
        remaining = new URLSearchParams();

    params.forEach(function (paramValue, paramKey) {
        // Volta para a primeira página ao remover um filtro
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

    loadJobs("{{ route('jobs.index') }}" + (query ? '?' + query : ''), query);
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
        if (cell.textContent.includes('Aberta')) return 'Aberta';
        if (cell.textContent.includes('Fechada')) return 'Fechada';
        if (cell.textContent.includes('Espera')) return 'Espera';
        if (cell.textContent.includes('Cancelada')) return 'Cancelada';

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
    const sorter = new TableSorter('.lista-vagas');

    console.log('Sistema de ordenação inicializado!');
});

// Função auxiliar para reinicializar após mudanças AJAX (se necessário)
window.reinitTableSorter = function() {
    new TableSorter('.lista-vagas');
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

.status-aberta{
    background-color: #ffff00 !important;
}
.status-fechada{
    background-color: #008000 !important;
}
.status-espera{
    background-color: #808080 !important;
}
.status-cancelada{
    background-color: #ff0000 !important;
}


/* .status-aberta{
    background-color: #008000 !important;
}
.status-fechada{
    background-color: #ff0000 !important;
}
.status-espera{
    background-color: #ffff00 !important;
}
.status-cancelada{
    background-color: #808080 !important; 
} */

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

.table-container.lista-vagas{
    height: 450px;
    overflow: auto;
}
.table-container.lista-vagas ul{
    flex-wrap: nowrap;
    width: fit-content;
}
.table-container.lista-vagas .tit-lista{
    width: fit-content;
    position: sticky;
    top: 0;
    background-color: #fff;
    z-index: 4;
    min-width: 100%;
}

.col1, .col2{
    width: 300px !important;
    justify-content: start !important;
}
.col3, .col5{
    width: 200px !important;
    justify-content: start !important; 
}
.col5{
    width: 150px !important;
    justify-content: start !important; 
}
.col4, .col6, .col7,.col8, .col9, .col10{
    width: 100px !important;
    justify-content: start !important;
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
.lista-curriculos ul {
    transition: all 0.3s ease;
}

/* Destaque visual durante ordenação */
.sorting {
    opacity: 0.7;
}


/******** FIM CSS Personalizado sortable **********/


/* Estilo dos badges de filtro*/
.bloco-filtros-ativos {
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    width: 100%;
    font-weight: 700;
    font-size: 12px;
    margin: 10px 0;
    border-radius: 20px;
    -moz-border-radius: 20px;
    -webkit-border-radius: 20px;
    -ms-border-radius: 20px;
    padding: 3px 14px;
    background-color: #F2F2F2;
    letter-spacing: normal;
}

.filter-badge {
    display: inline-block;
    margin-right: 8px;   
    padding: 5px 10px;
    padding-left: 24px;
    background: #fff;
    border-radius: 15px;
    font-size: 12px;
    position: relative;
}

.remove-filter {
    margin-left: 5px;
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    padding: 0 5px;
    color: #ff0000;
    font-size: 15px;
    position: absolute;
    top: 3px;
    left: 0;
    font-weight: 700;
    font-family: 'Montserrat';
    line-height: 1em;
}

.remove-filter:hover {
    color: #dc3545;
}

.btn.btn-padrao.btn-cancelar{
    padding: 8px 20px;
}

/* Estado de carregamento das requisições AJAX */
#jobs-table.carregando{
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
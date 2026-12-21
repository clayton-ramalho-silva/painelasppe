@extends('layouts.app')

@section('content')
<section class="cabecario">

    <h1>Entrevistas</h1>

    <div class="cabExtras">

        <div class="dropdown">
            <button class="dropdown-toggle" id="dropdownFiltroEntrevistas" data-bs-toggle="dropdown" data-bs-auto-close="false" aria-expanded="false">
                <div class="btFiltros filtros">
                    <figure>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-filter"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                    </figure>
                    <span>Filtros</span>
                </div>
            </button>

            <form id="filter-form-interviews" method="GET" action="{{route('interviews.index')}}" class="dropdown-menu bloco-filtros" aria-labelledby="dropdownFiltroEntrevistas">

                <div class="row d-flex container-filtros">

                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label" style="font-weight: 700; color:#333; padding-bottom: 7px;">Nome do Candidato</label>
                        <input type="text" name="nome" id="nome" class="form-control" value="{{ request('nome') }}" placeholder="Buscar por nome...">
                    </div>

                    <div class="col-6 mb-4">
                        <label for="celular" class="form-label">4 últimos dígitos do Celular</label>
                        <input type="text" name="celular" id="celular" class="form-control" value="{{ request('celular') }}" placeholder="Ex: 9999">
                    </div>

                    <div class="col-6 mb-4">
                        <label for="telefone_contato" class="form-label">4 últimos dígitos do Tel. Contato</label>
                        <input type="text" name="telefone_contato" id="telefone_contato" class="form-control" value="{{ request('telefone_contato') }}" placeholder="Ex: 9999">
                    </div>
                     <div class="col col-6 mb-4">
                        <div class="mb-3">
                            <label for="cpf" class="form-label">CPF:</label>
                            <input type="text" class="form-control" id="cpf" name="cpf"  value="{{ request('cpf') }}" placeholder="000.000.000-00" maxlength="14">
                            @error('cpf') <div class="alert alert-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col col-6 mb-4">
                        <div class="form-group">
                            <label class="form-label">Ordenação:</label>
                            <select name="ordem" class="form-select select2">
                                <option value="desc" {{ $ordem == 'desc' ? 'selected' : '' }}>Mais Recente</option>
                                <option value="asc" {{ $ordem == 'asc' ? 'selected' : '' }}>Mais Antigo</option>
                            </select>
                        </div>
                    </div>
                    <div class="col col-6 mb-4">
                        <label for="min_age" class="form-label">Idade mínima:</label>
                        <input type="number" name="min_age" id="min_age" class="form-control" value="{{ request('min_age')}}" >
                    </div>
                    <div class="col col-6 mb-4">
                        <label for="max_age" class="form-label">Idade máxima:</label>
                        <input type="number" name="max_age" id="max_age" class="form-control" value="{{ request('max_age')}}" >
                    </div>

                    <div class="col-6">
                        <label for="vagas_interesse" class="form-label">Vagas de Interesse</label>
                        <select name="vagas_interesse[]" id="vagas_interesse" class="form-select" multiple>
                            @foreach (  
                                        ['Administrativo', 'Copa & Cozinha', 'Camareiro(a) de Hotel', 
                                        'Recepcionista', 'Atendente de Lojas e Mercados (Comércio & Varejo)',
                                        'Construção e Reparos', 'Conservação e Limpeza'] as $option)
                                <option value="{{ $option }}" {{ in_array($option, request('vagas_interesse', []))? 'selected' : ''}}>
                                    {{ $option }}
                                </option>
                            @endforeach                           
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="experiencia_profissional" class="form-label">Experiência Profissional</label>
                        <select name="experiencia_profissional[]" id="experiencia_profissional" class="form-select" multiple>
                            @foreach (  
                                        ['Nenhuma por enquanto', 'Administrativo','Copa & Cozinha', 'Camareiro(a) de Hotel', 
                                        'Recepcionista', 'Atendente de Lojas e Mercados (Comércio & Varejo)', 'TI (Tecnologia da Informação',
                                        'Construção e Reparos', 'Conservação e Limpeza'] as $option)
                                <option value="{{ $option }}" {{ in_array($option, request('experiencia_profissional', []))? 'selected' : ''}}>
                                    {{ $option }}
                                </option>
                            @endforeach                            
                        </select>
                    </div>

                    {{-- <div class="col-6">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="ativo" {{ request('status') == 'ativo' ? 'selected' : '' }} > Disponível</option>
                            <option value="processo" {{ request('status') == 'processo' ? 'selected' : '' }}> Em processo</option>
                            <option value="contratado" {{ request('status') == 'contratado' ? 'selected' : '' }} > Contratado</option>
                            <option value="inativo" {{ request('status') == 'inativo' ? 'selected' : '' }}> Inativo</option>
                        </select>
                    </div> --}}


                    <div class="col-6">
                        <label class="form-label">Status</label>
                        <div class="form-check">
                            @foreach (['ativo', 'processo', 'contratado', 'inativo'] as $option)
                                @php
                                    $label = match($option) {
                                        'ativo' => 'Disponivel',
                                        'processo' => 'Em processo',
                                        'contratado' => 'Contratado',
                                        'inativo' => 'Inativo',
                                        default => $option
                                    };
                                @endphp
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="status[]" 
                                        id="status_{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, request('status', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_{{ $loop->index }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- <div class="col-6">
                        <label for="sexo" class="form-label">Gênero</label>
                        <select name="sexo" id="sexo" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Homem" {{ request('sexo') == 'Homem' ? 'selected' : '' }}> Homem</option>
                            <option value="Mulher" {{ request('sexo') == 'Mulher' ? 'selected' : '' }}> Mulher</option>
                            <option value="Prefiro não dizer" {{ request('sexo') == 'Prefiro não dizer' ? 'selected' : '' }}> Prefiro não dizer</option>
                        </select>
                    </div> --}}

                     <div class="col-6">
                        <label class="form-label">Gênero</label>
                        <div class="form-check">
                            @foreach (['Homem', 'Mulher', 'Prefiro não dizer', 'Outro'] as $option)
                                @php
                                    $label = match($option) {
                                        'Homem' => 'Masculino',
                                        'Mulher' => 'Feminino',                                        
                                        default => $option
                                    };
                                @endphp
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="sexo[]" 
                                        id="sexo_{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, request('sexo', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="sexo_{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- <div class="col-6">
                        <label for="cnh" class="form-label">Possui CNH?</label>
                        <select name="cnh" id="cnh" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Sim"  {{ request('cnh') == 'Sim' ? 'selected' : '' }}> Sim</option>
                            <option value="Não"  {{ request('cnh') == 'Não' ? 'selected' : '' }}> Não</option>
                            <option value="Em andamento"  {{ request('cnh') == 'Em andamento' ? 'selected' : '' }}> Em andamento</option>
                        </select>
                    </div> --}}

                    <div class="col-6">
                        <label for="cnh" class="form-label">Possui CNH?</label>
                        <div class="form-check">
                            @foreach (['Sim', 'Não', 'Em andamento'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="cnh[]" 
                                        id="cnh{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, request('cnh', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cnh{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <!--<select name="cnh[]" id="cnh" class="form-select" multiple>
                            {{-- <option value="">Todos</option> --}}
                            {{-- @foreach (  
                                        ['Sim', 'Não', 'Em andamento'] as $option)
                                <option value="{{ $option }}" {{ in_array($option, request('reservista', []))? 'selected' : ''}}>
                                    {{ $option }}
                                </option>
                            @endforeach  --}}
                            {{-- <option value="Sim"  {{ request('cnh') == 'Sim' ? 'selected' : '' }}> Sim</option>
                            <option value="Não"  {{ request('cnh') == 'Não' ? 'selected' : '' }}> Não</option>
                            <option value="Em andamento"  {{ request('cnh') == 'Em andamento' ? 'selected' : '' }}> Em andamento</option> --}}
                        </select>-->
                    </div>

                    
                    {{-- <div class="col-6">
                        <label for="reservista" class="form-label">Possui Reservista?</label>
                        <select name="reservista" id="reservista" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Sim" {{ request('reservista') == 'Sim' ? 'selected' : '' }}> Sim</option>
                            <option value="Não" {{ request('reservista') == 'Não' ? 'selected' : '' }}> Não</option>
                            <option value="Em andamento" {{ request('reservista') == 'Em andamento' ? 'selected' : '' }}> Em andamento</option>
                        </select>
                    </div> --}}

                    <div class="col-6">
                        <label for="reservista" class="form-label">Possui Reservista?</label>
                        <div class="form-check">
                            @foreach (['Sim', 'Não', 'Em andamento'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="reservista[]" 
                                        id="reservista{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, request('reservista', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="reservista{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        {{-- <select name="reservista[]" id="reservista" class="form-select" multiple>
                          
                            @foreach (  
                                        ['Sim', 'Não', 'Em andamento'] as $option)
                                <option value="{{ $option }}" {{ in_array($option, request('reservista', []))? 'selected' : ''}}>
                                    {{ $option }}
                                </option>
                            @endforeach 
                          
                        </select> --}}
                    </div>

                    {{-- <div class="col-6">
                        <label for="foi_jovem_aprendiz" class="form-label">Já foi Jovem Aprendiz?</label>
                        <select name="foi_jovem_aprendiz" id="foi_jovem_aprendiz" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Sim, da ASPPE"  {{ request('foi_jovem_aprendiz') == 'Sim, da ASPPE' ? 'selected' : '' }}> Sim, da ASPPE</option>
                            <option value="Sim, de Outra Qualificadora"  {{ request('foi_jovem_aprendiz') == 'Sim, de Outra Qualificadora' ? 'selected' : '' }}> Sim, de Outra Qualificadora</option>
                            <option value="Não"  {{ request('foi_jovem_aprendiz') == 'Não' ? 'selected' : '' }}> Não</option>
                        </select>
                    </div> --}}

                    <div class="col-6">
                        <label for="foi_jovem_aprendiz" class="form-label">Já foi Jovem Aprendiz?</label>
                        <div class="form-check">
                            @foreach (['Sim, da ASPPE', 'Sim, de Outra Qualificadora', 'Não'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="foi_jovem_aprendiz[]" 
                                        id="foi_jovem_aprendiz{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, request('foi_jovem_aprendiz', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="foi_jovem_aprendiz{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        {{-- <select name="foi_jovem_aprendiz[]" id="foi_jovem_aprendiz" class="form-select" multiple>                            
                             @foreach (  
                                        ['Sim, da ASPPE', 'Sim, de Outra Qualificadora', 'Não'] as $option)
                                <option value="{{ $option }}" {{ in_array($option, request('foi_jovem_aprendiz', []))? 'selected' : ''}}>
                                    {{ $option }}
                                </option>
                            @endforeach                             
                        </select> --}}
                    </div>
                     <div class="col-6">
                        <label for="perfil" class="form-label">Perfil?</label>
                        <div class="form-check">
                            @foreach (['ADMINISTRATIVO', 'OPERACIONAL','ADM / OPERACIONAL'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="perfil[]" 
                                        id="perfil{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, request('perfil', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perfil{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        {{-- <select name="foi_jovem_aprendiz[]" id="foi_jovem_aprendiz" class="form-select" multiple>                            
                             @foreach (  
                                        ['Sim, da ASPPE', 'Sim, de Outra Qualificadora', 'Não'] as $option)
                                <option value="{{ $option }}" {{ in_array($option, request('foi_jovem_aprendiz', []))? 'selected' : ''}}>
                                    {{ $option }}
                                </option>
                            @endforeach                             
                        </select> --}}
                    </div>

                    {{-- <div class="col-6">
                        <label for="escolaridade" class="form-label">Formação/Escolaridade</label>
                        <select name="escolaridade" id="escolaridade" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Ensino Fundamental Completo" {{ request('escolaridade') == 'Ensino Fundamental Completo' ? 'selected' : '' }}> Ensino Fundamental Completo</option>
                            <option value="Ensino Fundamental Cursando" {{ request('escolaridade') == 'Ensino Fundamental Cursando' ? 'selected' : '' }}> Ensino Fundamental Cursando</option>
                            <option value="Ensino Médio Completo" {{ request('escolaridade') == 'Ensino Médio Completo' ? 'selected' : '' }}> Ensino Médio Completo</option>
                            <option value="Ensino Médio Incompleto" {{ request('escolaridade') == 'Ensino Médio Incompleto' ? 'selected' : '' }}>  Ensino Médio Cursando</option>
                            <option value="Ensino Técnico Completo" {{ request('escolaridade') == 'Ensino Técnico Completo' ? 'selected' : '' }}> Ensino Técnico Completo</option>
                            <option value="Ensino Técnico Cursando" {{ request('escolaridade') == 'Ensino Técnico Cursando' ? 'selected' : '' }}> Ensino Técnico Cursando</option>
                            <option value="Superior Completo" {{ request('escolaridade') == 'Superior Completo' ? 'selected' : '' }}> Superior Completo</option>
                            <option value="Superior Cursando" {{ request('escolaridade') == 'Superior Cursando' ? 'selected' : '' }}> Superior Cursando</option>
                            <option value="Outro" {{ request('escolaridade') == 'Outro' ? 'selected' : '' }}> Outro</option>
                        </select>
                    </div> --}}

                     <div class="col-12">
                        <label class="form-label">Formação/Escolaridade</label>
                        <div class="form-check d-flex flex-wrap">
                            @foreach ( ['Ensino Fundamental Completo', 'Ensino Fundamental Cursando', 'Ensino Médio Completo', 
                                        'Ensino Médio Incompleto','Ensino Técnico Completo','Ensino Técnico Cursando', 
                                        'Superior Completo', 'Superior Cursando', 'Outro'] as $option)
                                <div class="form-check w-50">
                                    <input class="form-check-input" type="checkbox" name="escolaridade[]" 
                                        id="escolaridade_{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, (array) request('escolaridade', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="escolaridade_{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- <div class="col-6">
                        <label for="informatica" class="form-label">Possui conhecimento no pacote Office (Excel/Word)?</label>
                        <select name="informatica" id="informatica" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Básico" {{ request('informatica') == 'Básico' ? 'selected' : '' }}> Básico</option>
                            <option value="Intermediário" {{ request('informatica') == 'Intermediário' ? 'selected' : '' }}> Intermediário</option>
                            <option value="Avançado" {{ request('informatica') == 'Avançado' ? 'selected' : '' }}> Avançado</option>
                            <option value="Nenhum" {{ request('informatica') == 'Nenhum' ? 'selected' : '' }}> Nenhum</option>
                        </select>
                    </div> --}}

                    <div class="col-6">
                        <label for="informatica" class="form-label">Possui conhecimento no pacote Office (Excel/Word)?</label>
                        <div class="form-check">
                            @foreach (['Básico', 'Intermediário', 'Avançado','Nenhum'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="informatica[]" 
                                        id="informatica{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, request('informatica', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="informatica{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        {{-- <select name="informatica[]" id="informatica" class="form-select" multiple>
                            <option value="">Todos</option>
                            @foreach (  
                                        ['Básico', 'Intermediário', 'Avançado', 'Nenhum'] as $option)
                                <option value="{{ $option }}" {{ in_array($option, request('informatica', []))? 'selected' : ''}}>
                                    {{ $option }}
                                </option>
                            @endforeach                             
                        </select> --}}
                    </div>

                    {{-- <div class="col-6">
                        <label for="ingles" class="form-label">Inglês</label>
                        <select name="ingles" id="ingles" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Básico" {{ request('ingles') == 'Básico' ? 'selected' : '' }}> Básico</option>
                            <option value="Intermediário" {{ request('ingles') == 'Intermediário' ? 'selected' : '' }}> Intermediário</option>
                            <option value="Avançado" {{ request('ingles') == 'Avançado' ? 'selected' : '' }}> Avançado</option>
                            <option value="Nenhum" {{ request('ingles') == 'Nenhum' ? 'selected' : '' }}> Nenhum</option>
                        </select>
                    </div> --}}

                    <div class="col-6">
                        <label for="ingles" class="form-label">Inglês</label>
                        <div class="form-check">
                            @foreach (['Básico', 'Intermediário', 'Avançado','Nenhum'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="ingles[]" 
                                        id="ingles{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, request('ingles', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="ingles{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        {{-- <select name="ingles[]" id="ingles" class="form-select" multiple>
                            <option value="">Todos</option>
                            @foreach (  
                                        ['Básico', 'Intermediário', 'Avançado', 'Nenhum'] as $option)
                                <option value="{{ $option }}" {{ in_array($option, request('ingles', []))? 'selected' : ''}}>
                                    {{ $option }}
                                </option>
                            @endforeach                            
                        </select> --}}
                    </div>

                     <div class="col-12">
                        <label for="bairro" class="form-label">Bairro:</label>
                        <input type="text" name="bairro" id="bairro" class="form-control" value="{{ request('bairro') }}">
                    </div>
                                  
                    
                    <div class="col-12">
                        <label for="cidade" class="form-label">Cidade:</label>
                        <select id="cidade" name="cidade[]" class="" multiple="multiple">
                            {{-- <option>Todas</option> --}}
                            @foreach($cidades as $cidade)
                                <option value="{{ $cidade }}" 
                                    {{ is_array(request('cidade')) && in_array($cidade, request('cidade')) ? 'selected' : '' }}>
                                    {{ $cidade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- <div class="col-6">
                        <label for="cidade" class="form-label">Cidade:</label>
                        <select id="cidade" name="cidade[]" class="form-select select2" multiple>
                            {{-- <option>Todas</option> --}}
                            @foreach($cidades as $cidade)
                                <option value="{{ $cidade }}" 
                                    {{ is_array(request('cidade')) && in_array( $cidade, request('cidade')) ? 'selected' : '' }}>
                                    {{ $cidade }}
                                </option>
                            @endforeach
                            @php
                            //echo get_cidades($resumes, 3);
                            @endphp
                        </select>
                    </div> -->

                    <div class="col-6 mb-4">
                        <label for="data_min" class="form-label">Data Cadastro (de):</label>
                        <input type="date" name="data_min" id="data_min" class="form-control" value="{{ request('data_min') }}">
                    </div>

                    <div class="col-6 mb-4">
                        <label for="data_max" class="form-label">Data Cadastro (até):</label>
                        <input type="date" name="data_max" id="data_max" class="form-control" value="{{ request('data_max') }}">
                    </div>

                    <div class="col-6 mb-4">
                        <label for="filtro_data" class="form-label">Filtrar por Data</label>
                        <select name="filtro_data" id="filtro_data" class="form-select select2">
                            <option value="">Todas</option>
                            <option value="7" {{ request('filtro_data') == '7' ? 'selected' : '' }}>Últimos 7 dias</option>
                            <option value="15" {{ request('filtro_data') == '15' ? 'selected' : '' }}>Últimos 15 dias</option>
                            <option value="30" {{ request('filtro_data') == '30' ? 'selected' : '' }}>Últimos 30 dias</option>
                            <option value="90" {{ request('filtro_data') == '90' ? 'selected' : '' }}>Últimos 90 dias</option>
                        </select>
                    </div>

                    {{-- <div class="col-6 mb-4">
                        <label for="ingles" class="form-label">PCD</label>
                        <select name="pcd" id="pcd" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Sim, com laudo." {{ request('pcd') == 'Sim, com laudo.' ? 'selected' : '' }}> Sim, com laudo.</option>
                            <option value="Sim, sem laudo." {{ request('pcd') == 'Sim, sem laudo.' ? 'selected' : '' }}> Sim, sem laudo.</option>
                            <option value="Não" {{ request('pcd') == 'Não' ? 'selected' : '' }}> Não</option>                            
                        </select>
                    </div> --}}

                    <div class="col-6 mb-4">
                        <label for="ingles" class="form-label">Sua família é atendida por algum equipamento do governo?</label>
                        <select name="cras" id="cras" class="form-select select2">
                            <option value="">Todos</option>
                            <option value="Sim" {{ request('cras') == 'Sim' ? 'selected' : '' }}> Sim</option>                            
                            <option value="Não" {{ request('cras') == 'Não' ? 'selected' : '' }}> Não</option>                            
                        </select>
                    </div>

                    <div class="col-6 mb-4">
                        <label for="pcd" class="form-label">PCD</label>
                        <div>
                            @foreach (['Sim, com laudo.', 'Sim, sem laudo.', 'Não'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pcd[]" 
                                        id="pcd_{{ $loop->index }}" value="{{ $option }}"
                                        {{ in_array($option, (array) request('pcd', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pcd_{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <hr>
                    {{-- Parecer entrevistador --}}
                    <div class="col-12 mb-3">
                        <label for="parecer_recrutador" class="form-label" style="font-weight: 700; color:#333; padding-bottom: 7px;">Parecer do entrevistador</label>
                        <input type="text" name="parecer_recrutador" id="parecer_recrutador" class="form-control" value="{{ request('parecer_recrutador') }}" placeholder="Palavras chaves..">
                    </div>

                    {{-- Habilidades --}}
                    <div class="col-12 mb-3">
                        <label for="habilidades" class="form-label" style="font-weight: 700; color:#333; padding-bottom: 7px;">Habilidades</label>
                        <input type="text" name="habilidades" id="habilidades" class="form-control" value="{{ request('habilidades') }}" placeholder="Palavras chaves..">
                    </div>

                    {{-- Apresentação Pessoal --}}
                    <div class="col-12 mb-3">
                        <label for="apresentacao_pessoal" class="form-label" style="font-weight: 700; color:#333; padding-bottom: 7px;">Apresentação Pessoal</label>
                        <input type="text" name="apresentacao_pessoal" id="apresentacao_pessoal" class="form-control" value="{{ request('apresentacao_pessoal') }}" placeholder="Palavras chaves..">
                    </div>

                    {{-- Caracteristicas positivas --}}
                    <div class="col-12 mb-3">
                        <label for="caracteristicas_positivas" class="form-label" style="font-weight: 700; color:#333; padding-bottom: 7px;">Características Positivas</label>
                        <input type="text" name="caracteristicas_positivas" id="caracteristicas_positivas" class="form-control" value="{{ request('caracteristicas_positivas') }}" placeholder="Palavras chaves..">
                    </div>

                    
                    {{-- <div class="col">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Todos</option>
                            <option value="ativo"  {{ request('status') == 'ativo' ? 'selected' : '' }}> Disponível</option>
                            <option value="inativo" {{ request('status') == 'inativo' ? 'selected' : '' }}> Inativo</option>
                            <option value="processo" {{ request('status') == 'processo' ? 'selected' : '' }}> Em processo</option>
                            <option value="contratado" {{ request('status') == 'contratado' ? 'selected' : '' }}> Contratado</option>
                        </select>
                    </div> --}}

                    {{-- <div class="col">
                        <label for="entrevistado" class="form-label">Entrevistado</label>
                        <select name="entrevistado" id="entrevistado" class="form-select">
                            <option>Todos</option>
                            <option value="1" {{ request('entrevistado') == '1' ? 'selected' : '' }}>Já entrevistado</option>
                            <option value="0" {{ request('entrevistado') == '0' ? 'selected' : '' }}>Não entrevistado</option>
                        </select>
                    </div> --}}

                    {{-- <div class="col mb-4">
                        <label for="filtro_data" class="form-label">Filtrar por Data</label>
                        <select name="filtro_data" id="filtro_data" class="form-select">
                            <option>Todas</option>                            
                            <option value="7" {{ request('filtro_data') == '7' ? 'selected' : '' }}>Últimos 7 dias</option>
                            <option value="15" {{ request('filtro_data') == '15' ? 'selected' : '' }}>Últimos 15 dias</option>
                            <option value="30" {{ request('filtro_data') == '30' ? 'selected' : '' }}>Últimos 30 dias</option>
                            <option value="90" {{ request('filtro_data') == '90' ? 'selected' : '' }}>Últimos 90 dias</option>
                        </select>
                    </div> --}}
                    

                    <div class="col-12 mt-1 d-flex justify-content-between">
                        <button type="submit" class="btn btn-padrao btn-cadastrar">Filtrar</button>
                        <a href="{{ route('interviews.index') }}" class="btn btn-padrao btn-cancelar" name="limpar" value="limpar">Limpar</a>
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

        <h4>Últimos currículos</h4>

        <div id="interviews-table">
            @include('interviews.partials.table', ['resumes' => $resumes])
        </div>

    </article>

    <article class="f4 bts-interna">
        <a href="{{ route('interviews.create') }}" class="btInt btCadastrar">Entrevistar <small>Realize uma entrevista</small></a>
        {{-- @if (Auth::user()->email === 'marketing@asppe.org' || Auth::user()->email === 'clayton@email.com')
            <a href="{{ route('reports.export.interviews') }}" class="btInt btExportar">Exportar <small>Exporte em excel</small></a>            
        @endif
        <a href="{{ route('companies.create') }}" class="btInt btHistorico">Histórico <small>Log de atividades</small></a> --}}
    </article>

</section>
@endsection

@push('scripts-custom')
<script src="{{ asset('js/jquery.mask.js') }}"></script>
<script>

// Evita submit em cascata quando o formulário é sincronizado após o AJAX
let syncingFormFilters = false;

$(document).ready(function(){
    // Inicializa o Select2
    $('.bloco-filtros .select2').select2({
        placeholder: "Selecione",
    });

    $('#cidade').select2({
        //placeholder: 'Todas as cidades (selecione para filtrar)',
        width: '100%',
        closeOnSelect: true,
        allowClear: true
    });

    $('#cpf').mask('000.000.000-00');

    // Botão limpar - redireciona para URL sem parâmetros
    $('a[name="limpar"]').on('click', function(e){
        e.preventDefault();
        window.location.href = "{{ route('interviews.index') }}";
    });

    // Deixa o formulário e os badges coerentes com os filtros da URL
    syncFormWithFilters();
    updateActiveFilters();

    // Filtro via AJAX: atualiza apenas a tabela, sem recarregar a página
    $('#filter-form-interviews').on('submit', function(e){

        e.preventDefault();

        let query = serializeInterviewFilters();

        loadInterviews("{{ route('interviews.index') }}" + (query ? '?' + query : ''), query);

    });

    // Ordenação via AJAX: segue o mesmo fluxo dos filtros
    $('#filter-form-interviews').on('change', 'select[name="ordem"]', function(){

        if (syncingFormFilters) {
            return;
        }

        $(this).closest('form').trigger('submit');

    });

    // Paginação via AJAX, sem recarregar a página
    $(document).on('click', '#interviews-table .pagination a', function(e){

        e.preventDefault();

        loadInterviews($(this).attr('href'));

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
        $('#filter-form-interviews').find('input, select').each(function () {
            let name = $(this).attr('name');

            if (!name) {
                return;
            }

            // Checkboxes e radios refletem os valores presentes na URL
            if (this.type === 'checkbox' || this.type === 'radio') {
                this.checked = params.getAll(name).includes(this.value);
                return;
            }

            // Selects múltiplos (cidade, vagas de interesse, etc.)
            if ($(this).is('select[multiple]')) {
                $(this).val(params.getAll(name));
                $(this).trigger('change.select2');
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

// Carrega a tabela e a paginação de entrevistas via AJAX
function loadInterviews(url, query) {
    if (query === undefined) {
        let index = url.indexOf('?');
        query = index !== -1 ? url.substring(index + 1) : '';
    }

    let $container = $('#interviews-table');

    $container.addClass('carregando');

    $.ajax({
        url: "{{ route('interviews.data') }}",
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

            if (window.adjustInterviewColumnWidth) {
                window.adjustInterviewColumnWidth();
            }

            $('.dropdown-menu').removeClass('show');
            $('#dropdownFiltroEntrevistas').attr('aria-expanded', 'false');
        },
        error: function(xhr, status, error) {
            console.error("Erro ao buscar entrevistas:", error, xhr.responseText);
        },
        complete: function() {
            $container.removeClass('carregando');
        }
    });
}

// Monta a querystring apenas com os filtros preenchidos
function serializeInterviewFilters() {
    let params = new URLSearchParams();

    $('#filter-form-interviews').find('input, select').each(function () {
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
    switch (key.replace('[]', '')) {
        case 'form_busca':
            return 'Busca: ' + value;
        case 'nome':
            return 'Nome: ' + value;
        case 'cpf':
            return 'CPF: ' + value;
        case 'celular':
            return 'Celular: ' + value;
        case 'telefone_contato':
            return 'Tel. contato: ' + value;
        case 'bairro':
            return 'Bairro: ' + value;
        case 'min_age':
            return 'Idade mín.: ' + value;
        case 'max_age':
            return 'Idade máx.: ' + value;
        case 'vagas_interesse':
            return 'Vaga de interesse: ' + value;
        case 'experiencia_profissional':
            return 'Experiência: ' + value;
        case 'status': {
            let labels = { ativo: 'Disponível', processo: 'Em processo', contratado: 'Contratado', inativo: 'Inativo' };
            return 'Status: ' + (labels[value] || value);
        }
        case 'escolaridade':
            return 'Formação: ' + value;
        case 'sexo':
            return 'Gênero: ' + value;
        case 'cnh':
            return 'CNH: ' + value;
        case 'reservista':
            return 'Reservista: ' + value;
        case 'foi_jovem_aprendiz':
            return 'Jovem aprendiz: ' + value;
        case 'pcd':
            return 'PCD: ' + value;
        case 'informatica':
            return 'Informática: ' + value;
        case 'ingles':
            return 'Inglês: ' + value;
        case 'cidade':
            return 'Cidade: ' + value;
        case 'cras':
            return 'Família atendida: ' + value;
        case 'perfil':
            return 'Perfil: ' + value;
        case 'parecer_recrutador':
            return 'Parecer: ' + value;
        case 'habilidades':
            return 'Habilidades: ' + value;
        case 'apresentacao_pessoal':
            return 'Apresentação: ' + value;
        case 'caracteristicas_positivas':
            return 'Características: ' + value;
        case 'filtro_data':
            return 'Últimos ' + value + ' dias';
        case 'data_min':
            return 'Cadastro de: ' + formatFilterDate(value);
        case 'data_max':
            return 'Cadastro até: ' + formatFilterDate(value);
        case 'ordem':
            return 'Ordenação: ' + (value === 'asc' ? 'Mais antigo' : 'Mais recente');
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

    loadInterviews("{{ route('interviews.index') }}" + (query ? '?' + query : ''), query);
});

//////////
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
    const sorter = new TableSorter('.lista-entrevistas');
    
    console.log('Sistema de ordenação inicializado!');
});

// Função auxiliar para reinicializar após mudanças AJAX (se necessário)
window.reinitTableSorter = function() {
    new TableSorter('.lista-entrevistas');
};


// Script para gerenciar a coluna fixa com efeitos visuais
document.addEventListener('DOMContentLoaded', function() {
    const tableContainer = document.querySelector('.table-container.lista-entrevistas');
    
    if (!tableContainer) return;
    
    // Função para controlar a sombra baseada na posição do scroll
    function handleScroll() {
        const scrollLeft = tableContainer.scrollLeft;
        
        // Remove ou adiciona a classe 'no-shadow' baseado na posição
        if (scrollLeft <= 5) {
            tableContainer.classList.add('no-shadow');
        } else {
            tableContainer.classList.remove('no-shadow');
        }
    }
    
    // Adiciona o listener de scroll
    tableContainer.addEventListener('scroll', handleScroll);
    
    // Verifica a posição inicial
    handleScroll();
    
    // Opcional: Ajusta a largura da coluna nome dinamicamente
    function adjustColumnWidth() {
        const nomeColumns = document.querySelectorAll('.col-nome');
        let maxWidth = 0;
        
        nomeColumns.forEach(col => {
            const width = col.scrollWidth;
            if (width > maxWidth) {
                maxWidth = width;
            }
        });
        
        // Define uma largura mínima e máxima
        const finalWidth = Math.max(200, Math.min(maxWidth + 20, 400));
        
        nomeColumns.forEach(col => {
            col.style.minWidth = finalWidth + 'px';
        });
    }
    
    // Permite reajustar as larguras após atualizações via AJAX
    window.adjustInterviewColumnWidth = adjustColumnWidth;

    // Ajusta na carga da página
    adjustColumnWidth();
    
    // Reajusta ao redimensionar a janela
    window.addEventListener('resize', adjustColumnWidth);
});

// Função alternativa: Se quiser fixar múltiplas colunas
function setupMultipleFrozenColumns(columns = ['col-inscricao', 'col-nome']) {
    let cumulativeLeft = 0;
    
    columns.forEach((columnClass, index) => {
        const columnElements = document.querySelectorAll(`.${columnClass}`);
        
        columnElements.forEach(el => {
            el.style.position = 'sticky';
            el.style.left = cumulativeLeft + 'px';
            el.style.zIndex = 20 - index;
            el.style.backgroundColor = '#fff';
        });
        
        // Calcula a largura da coluna para a próxima
        if (columnElements.length > 0) {
            cumulativeLeft += columnElements[0].offsetWidth;
        }
    });
}


</script>
</script>
@endpush

@push('css-custom')
<style>

/* Estilo para o container da tabela */
.table-container {
    position: relative;
    overflow-x: auto;
    overflow-y: auto;
    max-height: calc(100vh - 200px); /* Ajuste conforme necessário */
}

/* Cabeçalho (tit-lista) - Fixo no topo */
.tit-lista {
    position: sticky !important;
    top: 0;
    z-index: 50 !important;
    background-color: #f8f9fa; /* Ajuste conforme a cor do seu cabeçalho */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* Estilo para as listas (linhas) */
.lista-curriculos ul {
    display: flex;
    position: relative;
    min-width: max-content;
}

/* Coluna Nome - Fixa */
.col-nome {
    position: sticky;
    left: 0;
    z-index: 10;
    background-color: #fff;
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
}

/* Coluna Nome no cabeçalho - z-index maior para ficar acima de tudo */
.tit-lista .col-nome {
    z-index: 40;
    background-color: #fff; /* Ajuste conforme a cor do seu cabeçalho */
    font-weight: bold;
}

/* Remove a sombra quando estiver no início do scroll */
.table-container.no-shadow .col-nome {
    box-shadow: none;
    background-color: transparent;
}

/* Opcional: Adicionar uma transição suave na sombra */
.col-nome {
    transition: box-shadow 0.3s ease;
}

/* Garante que o conteúdo da coluna nome não quebre */
.col-nome {
    white-space: nowrap;
    min-width: 200px; /* Ajuste conforme necessário */
}

/* Ajuste para a coluna de ícone também ficar fixa (opcional) */
.col-inscricao {
    position: sticky;
    left: 0;
    z-index: 9;
    /* background-color: #fff; */
}

.tit-lista .col-inscricao {
    /* z-index: 39;
    background-color: #f8f9fa; */
}

/* Se quiser fixar ambas (inscricao e nome), ajuste as posições */
.col-nome.with-inscricao {
    left: 150px; /* Largura da col-inscricao + margem */
}




/* Fim */


    td,tr{
        font-size: 12px;
    }
    .btInt{
    flex-wrap: nowrap;
}

.lista-entrevistas{
    overflow: scroll;
    height: 500px;
}

.linha-tabela{
    cursor: pointer;
    transition: all 0.25s ease-in-out;
}
.linha-tabela:hover{
    box-shadow: 0 3px 3px rgba(0, 0, 0, 0.16) !important;
    border-radius: 8px;
}

.link-entrevista{
    transition: all ease-in-out 0.25s;
}
.link-entrevista:hover{
    text-decoration: underline;
}

.table-container.lista-entrevistas .col5{
    justify-content: center;
    flex-direction: column;
    font-weight: 700;
    font-size: 11px;
    color: #244f77;
    text-align: center;
}





/* css paginate */
/* Em seu arquivo CSS */
.pagination-container {
    margin-top: 20px;
}

.pagination {
    display: flex;
    list-style: none;
    padding: 0;
    justify-content: center;
}

.page-item {
    margin: 0 2px;
}

.page-link {
    display: block;
    padding: 8px 12px;
    border-radius: 4px;
    border: 1px solid #ddd;
    color: #007bff;
    text-decoration: none;
    transition: 0.2s;
}

.page-item.active .page-link {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.page-item.disabled .page-link {
    color: #6c757d;
    pointer-events: none;
    cursor: default;
    background-color: #fff;
    border-color: #ddd;
}

.page-link:hover {
    background-color: #f8f9fa;
}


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




/* css paginate */
/* Em seu arquivo CSS */
.pagination-container {
    margin-top: 20px;
}

.pagination {
    display: flex;
    list-style: none;
    padding: 0;
    justify-content: center;
}

.page-item {
    margin: 0 2px;
}

.page-link {
    display: block;
    padding: 8px 12px;
    border-radius: 4px;
    border: 1px solid #ddd;
    color: #007bff;
    text-decoration: none;
    transition: background-color 0.2s;
}

.page-item.active .page-link {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.page-item.disabled .page-link {
    color: #6c757d;
    pointer-events: none;
    cursor: default;
    background-color: #fff;
    border-color: #ddd;
}

.page-link:hover {
    background-color: #f8f9fa;
}

.btn-cancelar{
    padding: 8px 30px;
}

/* Estilo responsivo */
@media (max-width: 576px) {
    .pagination {
        flex-wrap: wrap;
    }
    
    .page-item {
        margin-bottom: 5px;
    }
}



.table-container.lista-entrevistas {
    width: 100%;
    overflow-x: auto; /* Habilita scroll horizontal quando necessário */
    overflow-y: auto; /* Mantém o scroll vertical */
    white-space: nowrap; /* Impede que o conteúdo quebre em várias linhas */
    -webkit-overflow-scrolling: touch; /* Melhora o scroll em dispositivos móveis */
}

.tit-lista, .lista-entrevistas > ul {
    min-width: 100%; /* Garante que a largura mínima seja 100% do container */
    display: inline-block; /* Ou você pode usar display: flex */
}

/* Se estiver usando flexbox (opcional) */

.tit-lista {
    display: flex;
    position: sticky;
    top: 0;
    background-color: #fff;
    z-index: 4;
}


.lista-entrevistas > ul {
    display: flex;
}



.tit-lista {
    display: flex;
    flex-wrap: nowrap; /* Isso é essencial! */
}

.tit-lista li {
    flex-shrink: 0; /* Impede que os itens encolham */    
}

.lista-entrevistas > ul {
    display: flex;
    flex-wrap: nowrap;
}

.lista-entrevistas > ul > li {
    flex-shrink: 0;
    margin-right: 10px;
   
}

.table-container.lista-entrevistas ul{
    width: fit-content;
}

/* coluna data inscricao */
.col-icon{
margin-right: 10px;
}

.col-entrevista{
    min-width: 185px !important;
    
}

/* coluna nome */
.col-nome{
    min-width: 350px !important;
}

.col-info{
    position: relative;
    /* margin-left: 15px; */
}

p.badge{
    position: absolute;
    top: -18px;
    right: -30px;
}

/* coluna email */
.col-email{
    min-width: 350px !important;
    max-width: 350px !important;

}

.col-data_nascimento{
    min-width: 190px !important;
    max-width: 190px !important;
}

.col-rg{
    width: 160px;
}
.col-cpf{
    min-width: 160px !important;
    max-width: 160px !important;
}

.col-estado_civil{
    min-width: 160px !important;
    max-width: 160px !important;
}
.col-possui_filhos{
    min-width: 160px !important;
    max-width: 160px !important;
}

.col-filhos_sim{
    min-width: 180px !important;
    max-width: 180px !important;
}

.col-instagram{
   min-width: 160px !important;
    max-width: 160px !important;
}
.col-linkedin{
   min-width: 160px !important;
    max-width: 160px !important;
}
.col-telefone_celular{
    min-width: 200px !important;
    max-width: 200px !important;
}
.col-telefone_recado{
    min-width: 200px !important;
    max-width: 200px !important;
}
.col-nome_recado{
    min-width: 200px !important;
    max-width: 200px !important;
}

.col-endereco{
    min-width: 300px !important;
    max-width: 300px !important;
    white-space: pre-wrap;
}
.col-cidade{
    min-width: 150px !important;
    max-width: 150px !important;
    white-space: pre-wrap;
}
.col-uf{
    min-width: 50px !important;
    max-width: 50px !important;
    white-space: pre-wrap;
}



/* coluna vaga */
.col-vaga{
    max-width: 350px !important;
    min-width: 350px !important;
    overflow: hidden;
}

.col-vaga p{
    white-space: pre-wrap;
    margin-bottom: 5px;
}

.col-experiencia_profissional{
    min-width: 350px !important;
    max-width: 350px !important;
    overflow: hidden;
}

.col-experiencia_profissional p{
    white-space: pre-wrap;
    margin-bottom: 5px;
}

.col-tamanho_uniforme{
    min-width: 200px !important;
    max-width: 200px !important;
}


/* coluna cnh */
.col-cnh{
    min-width: 100px !important;
    max-width: 100px !important;
    
}

.col-tipo_cnh{
    min-width: 100px !important;
    max-width: 100px !important;
    
}
.col-nacionalidade{
    min-width: 160px !important;
    max-width: 160px !important;
    
}
/* coluna genero */
.col-genero{
    min-width: 100px !important;
    max-width: 100px !important;
}

.col-genero_outro{
    min-width: 180px !important;
    max-width: 180px !important;
}


.col-pcd{
    min-width: 100px !important;
    max-width: 100px !important;
}
.col-pcd_sim{
    min-width: 180px !important;
    max-width: 180px !important;
}


/* coluna reservista */
.col-reservista{
    min-width: 120px !important;
    max-width: 120px !important;
}

.col-jovem-aprendiz{
    min-width: 350px !important;
    max-width: 350px !important;
    white-space: pre-wrap;
}

.col-formacao{
    min-width: 350px !important;
    max-width: 350px !important;
    white-space: pre-wrap;
}

.col-formacao_complemento{
    min-width: 350px !important;
    max-width: 350px !important;
    white-space: pre-wrap;
}
.col-informatica{
    min-width: 350px !important;
    max-width: 350px !important;
    white-space: pre-wrap;
}
.col-ingles{
    min-width: 350px !important;
    max-width: 350px !important;
    white-space: pre-wrap;

}





/* coluna entrevistado */

/* coluna genero */
.col-obs{
    min-width: 175px !important;
    max-width: 175px !important;
    white-space: pre-wrap;
}

/* coluna reservista */
.col-saude{
    min-width: 120px !important;
    max-width: 120px !important;
    overflow: hidden;
    white-space: pre-wrap;
}

.col-vacina{
    min-width: 120px !important;
    max-width: 120px !important;
    white-space: pre-wrap;
}

.col-perfil{
    min-width: 175px !important;
    max-width: 175px !important;
}
.col-perfil-stacasa{
    min-width: 150px !important;
    max-width: 150px !important;
}
.col-classificacao{
    min-width: 150px !important;
    max-width: 150px !important;
}
.col-entrevistado{
    min-width: 150px !important;
    max-width: 150px !important;
    display: flex;
    justify-content: center;
}

.col-entrevistado a{
    width: auto;
    padding: 5px;
}


.col-formadora{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}

.col-parecer{
    min-width: 400px !important;
    max-width: 400px !important;
    white-space: pre-wrap;
}
.col-curso-extracurriculares{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-apresentacao-pessoal{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-experiencia-profissional{
    min-width: 400px !important;
    max-width: 400px !important;
    white-space: pre-wrap;
}

.col-caracteristicas-positivas{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-habilidades{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-porque-gostaria-jovem-aprendiz{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-demissao{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-pretencoes-candidato{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-objetivo-longo-prazo{
    min-width: 220px !important;
    max-width: 220px !important;
    white-space: pre-wrap;
}
.col-pontos-melhoria{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-familia{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-disponibilidade-horario{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-fale-um-pouco{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}

.col-rotina{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-idiomas{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-cras{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-fonte-curriculo{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}
.col-sugestao-empresa{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}

.col-obs-entrevista{
    min-width: 400px !important;
    max-width: 400px !important;
    white-space: pre-wrap;
}
.col-pontuacao{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}

.col-status{
    min-width: 125px !important;
    max-width: 125px !important;
}

.col-status i{
    margin-right: 10px;
}

.col-filhos_sim, .col-genero_outro, 
.col-pcd, .col-pcd_sim, .col-superior_periodo, .col-cras{
    min-width: 200px !important;
    max-width: 200px !important;
    white-space: pre-wrap;
}

.col-nacionalidade, .col-renda_familiar, .col-obs_rh{
    min-width: 150px !important;
    max-width: 150px !important;
    white-space: pre-wrap;
}




/******** CSS Personalizado **********/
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

/* Estilos base para demonstração */
/* .table-container {
    border: 1px solid #ddd;
    border-radius: 5px;
    overflow-x: auto;
} */

.tit-lista {
    /* background-color: #f8f9fa; */
    font-weight: bold;
    /* border-bottom: 2px solid #ddd; */
    margin: 0;
    padding: 0;
    display: flex;
    list-style: none;
}

.tit-lista li {
    padding: 10px 8px;
    /* border-right: 1px solid #ddd; */
    flex: 1;
    min-width: 100px;
}

.lista-curriculos ul:not(.tit-lista) {
    margin: 0;
    padding: 0;
    display: flex;
    list-style: none;
    /* border-bottom: 1px solid #eee; */
}

.lista-curriculos ul:not(.tit-lista):hover {
    /* background-color: #f8f9fa; */
}

.lista-curriculos ul:not(.tit-lista) li {
    padding: 8px;
    /* border-right: 1px solid #eee; */
    flex: 1;
    min-width: 100px;
    /* font-size: 12px; */
}

.badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
}

.bg-danger {
    background-color: #dc3545;
    color: white;
}

.bg-light {
    background-color: #f8f9fa;
    color: #212529;
}

.text-success {
    color: #28a745;
}

.text-danger {
    color: #dc3545;
}

.fw-bold {
    font-weight: bold;
}
        


/* Css do multiple select */

.select2-container--default .select2-selection--multiple .select2-selection__choice{
    display: flex;
    width: fit-content;
    height: 30px;
    align-items: center;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove{
    height: 30px;
    display: flex;
    align-items: center;
}

.select2-container--default.select2-container--focus .select2-selection--multiple{
    border: solid #cacaca 1px;
    
}
.select2-container--default .select2-selection--multiple{
    display: flex;
    flex-wrap: wrap;
    align-content: center;
    align-items: center;
    border: solid #cacaca 1px;
}

.select2-container .select2-selection--multiple .select2-selection__rendered{
    display: flex;
    flex-wrap: wrap;
    align-content: center;
    align-items: center;
    width: fit-content
}

.select2-container--default .select2-search--inline .select2-search__field{
    height: 30px;
    display: flex;
    box-shadow: none !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__clear{
    display: none;
}


.bloco-filtros .col-12{
    width: 100%;
    margin: 0 !important;
    
    padding-bottom: 7px;
    
}

.bloco-filtros .col-12 .form-label{
    font-weight: 700;
    font-size: 13px;
    color: #333333;
}   
/*filtro*/
.container-filtros{
    height: 500px;
    overflow-y: auto
}

.topo-main .buscar{
    width: 35%
}
/* Estado de carregamento das requisições AJAX */
#interviews-table.carregando{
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

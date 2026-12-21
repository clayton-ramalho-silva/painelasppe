@php
    $isAdmin = Auth::user()->role == 'admin' ? true : false;
@endphp

<div class="table-container lista-vagas">
    <ul class="tit-lista">
                <li class="col1 sortable" data-column="empresa" data-type="text">Empresa</li>
                <li class="col2 sortable" data-column="area" data-type="text">Área</li>
                <li class="col3 sortable" data-column="titulo" data-type="text">CBO</li>
                <li class="col4 sortable" data-column="vagas" data-type="text">Vagas</li>
                <li class="col5 sortable" data-column="associador" data-type="text">Associador</li>
                <li class="col5 sortable" data-column="recrutador" data-type="text">Recrutador</li>
                <li class="col6 sortable" data-column="inicio_processo" data-type="date" >Início</li>
                <li class="col7 sortable" data-column="fim_processo" data-type="date" >Fim</li>
                <li class="col8 sortable" data-column="data_entrevista" data-type="date">Data Entrevista Empresa</li>
                <li class="col9 sortable" data-column="status" data-type="text">Status</li>
                 @if ($isAdmin)
                    <li class="col10">Ações</li>                            
                @endif 
            </ul>

            @if ($jobs->count() > 0)

            @foreach ($jobs as $job)
                {{-- <a href="{{ route('jobs.edit', $job) }}"> --}}
                     <ul class="row-list" onclick="window.open('{{ route('jobs.edit', $job) }}', '_blank')" title="Ver vaga"> 
                    {{-- <ul> --}}
                        <li class="col1">
                            @if ($job->company->logotipo)
                                <b>Empresa</b>
                                @if (file_exists(public_path('documents/companies/images/'.$job->company->logotipo)))
                                    <img src="{{ asset("documents/companies/images/{$job->company->logotipo}") }}" alt="{{ $job->company->nome_fantasia }}" title="{{ $job->company->nome_fantasia }}">
                                @else
                                    <svg class="ico-lista" xmlns="http://www.w3.org/2000/svg" data-aa="{{ asset("documents/companies/images/{$job->company->logotipo}") }}" viewBox="0 0 24 24"><g><path fill="none" d="M0 0h24v24H0z"></path><path d="M3 19V5.7a1 1 0 0 1 .658-.94l9.671-3.516a.5.5 0 0 1 .671.47v4.953l6.316 2.105a1 1 0 0 1 .684.949V19h2v2H1v-2h2zm2 0h7V3.855L5 6.401V19zm14 0v-8.558l-5-1.667V19h5z"></path></g></svg>
                                @endif
                            @else
                                <svg class="ico-lista" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g><path fill="none" d="M0 0h24v24H0z"></path><path d="M3 19V5.7a1 1 0 0 1 .658-.94l9.671-3.516a.5.5 0 0 1 .671.47v4.953l6.316 2.105a1 1 0 0 1 .684.949V19h2v2H1v-2h2zm2 0h7V3.855L5 6.401V19zm14 0v-8.558l-5-1.667V19h5z"></path></g></svg>
                            @endif
                            <span>
                                <strong>{{ $job->company->nome_fantasia }}</strong>
                            </span>
                        </li>
                        {{-- Este campo represnta o Campo Área com texto livre --}}
                         <li class="col2">
                            <b>Área</b>
                            {!! limite($job->setor, 28) !!}
                        </li>
                        {{-- Este campo represnta o Setor select --}}
                        <li class="col3">
                            <b>Título</b>                            
                            {!! limite($job->exibirCBO(), 28) !!} 
                        </li>
                        <li class="col4" data-bs-toggle="tooltip" data-bs-placement="top" title="Preenchidas/Disponíveis">
                            <b>Vagas</b>
                            {{ $job->filled_positions }} / {{ $job->qtd_vagas }}
                        </li>
                        <li class="col5">
                            @if ($job->recruiters()->exists())
                            @foreach ($job->recruiters as $recruiter)                            
                                {{-- pivot->associator retorna o User que fez a associação --}}
                                {{ $recruiter->pivot->associator?->name ?? '—' }}                                    
                            @endforeach
                            @endif
                        </li>

                        <li class="col5">
                            <b>Recrutador</b>
                            @if ($job->recruiters()->exists())
                            @foreach ($job->recruiters as $recruiter)
                            {{ $recruiter->name }}
                            @endforeach
                            @else
                            Nenhum recrutador associado
                            @endif
                        </li>
                        <li class="col6">
                            <b>Início</b>
                            @if (!$job->data_inicio_contratacao)
                                Processo não iniciado
                            @else
                                {{ $job->data_inicio_contratacao->format('d/m/Y') }}

                            @endif
                        </li>
                        <li class="col7">
                            <b>Fim</b>
                            @if ($job->data_fim_contratacao && $job->data_fim_contratacao !== null)
                                {{ $job->data_fim_contratacao->format('d/m/Y') }}

                            @elseif (!$job->data_inicio_contratacao)

                            @else
                                Em andamento
                            @endif
                        </li>
                        <li class="col8">
                            {{$job->data_entrevista_empresa ? $job->data_entrevista_empresa->format('d/m/Y') : '' }}
                        </li>
                        <li class="col9">
                            <b>Status</b>
                            @switch($job->status)
                                @case('aberta')
                                    <i title="Aberta" class="status-aberta"></i>        
                                    @break
                                @case('fechada')
                                    <i title="Fechada" class="status-fechada"></i>              
                                    @break
                                @case('cancelada')
                                    <i title="Cancelada" class="status-cancelada"></i>        
                                    @break
                                @case('espera')
                                    <i title="Espera" class="status-espera"></i>        
                                    @break
                            
                                @default
                                    
                            @endswitch                            
                       
                        </li>
                        @if ($isAdmin) 
                        <li class="col10">
                            <form action="{{ route('jobs.destroy', $job->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-deletar-entidades" data-bs-toggle="tooltip" data-bs-placement="top" title="Deletar Vaga" onclick="event.preventDefault(); if(confirm('Tem certeza que deseja excluir esta Vaga? ')){this.closest('form').submit()}">
                                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                   
                                </button>
                            </form>
                        </li>
                        @endif 

                    </ul>
                {{-- </a> --}}
                @endforeach

            @else
            <span class="sem-resultado">Nenhuma vaga encontrada</span>
            @endif

        </div>
        <!-- No final da página, após a tabela ou lista de vagas -->
        <div class="pagination-wrapper mt-3">
            {{ $jobs->appends(request()->query())->links('vendor.pagination.custom') }}
            <p class="pagination-info">Mostrando {{ $jobs->firstItem() }} a {{ $jobs->lastItem() }} de {{ $jobs->total() }} vagas</p>
        </div>

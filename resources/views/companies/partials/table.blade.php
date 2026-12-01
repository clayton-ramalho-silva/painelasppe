@php
    $isAdmin = Auth::user()->role == 'admin' ? true : false;
@endphp

<div class="table-container lista-empresas">

    <ul class="tit-lista">
        <li class="col1 sortable" data-column="nome" data-type="text">Nome</li>
        <li class="col2 sortable" data-column="email" data-type="text">E-mail</li>
        <li class="col3 sortable" data-column="telefone" data-type="text">Telefone</li>
        <li class="col4 sortable" data-column="endereco" data-type="text">Endereço</li>
        <li class="col5 sortable" data-column="status" data-type="text">Status</li>

        @if ($isAdmin)
            <li class="col6">Ações</li>
        @endif
    </ul>

    @if ($companies->count() > 0)

        @foreach ($companies as $company)
            <ul class="row-list" onclick="window.open('{{ route('companies.edit', $company) }}', '_blank')" title="Ver vaga">
                <li class="col1">
                    <b>Nome</b>

                    @if ($company->logotipo)
                        @if (file_exists(public_path('documents/companies/images/'.$company->logotipo)))
                            <img src="{{ asset("documents/companies/images/{$company->logotipo}") }}" alt="{{ $company->nome_fantasia }}" title="{{ $company->nome_fantasia }}">
                        @else
                            <svg class="ico-lista" xmlns="http://www.w3.org/2000/svg" data-aa="{{ asset("documents/companies/images/{$company->logotipo}") }}" viewBox="0 0 24 24"><g><path fill="none" d="M0 0h24v24H0z"></path><path d="M3 19V5.7a1 1 0 0 1 .658-.94l9.671-3.516a.5.5 0 0 1 .671.47v4.953l6.316 2.105a1 1 0 0 1 .684.949V19h2v2H1v-2h2zm2 0h7V3.855L5 6.401V19zm14 0v-8.558l-5-1.667V19h5z"></path></g></svg>
                        @endif
                    @else
                        <svg class="ico-lista" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g><path fill="none" d="M0 0h24v24H0z"></path><path d="M3 19V5.7a1 1 0 0 1 .658-.94l9.671-3.516a.5.5 0 0 1 .671.47v4.953l6.316 2.105a1 1 0 0 1 .684.949V19h2v2H1v-2h2zm2 0h7V3.855L5 6.401V19zm14 0v-8.558l-5-1.667V19h5z"></path></g></svg>
                    @endif
                    <span>
                        <strong>{{ $company->nome_fantasia }}</strong><br>{{ $company->cnpj }}
                    </span>
                </li>
                <li class="col2">
                    <b>E-mail</b>
                    {{ $company->contacts->email }}
                </li>
                <li class="col3">
                    <b>Telefone</b>
                    {{ $company->contacts->telefone }}
                </li>
                <li class="col4">
                    <b>Endereço</b>
                    {{ $company->location->logradouro.', '.$company->location->numero }}
                </li>
                <li class="col5">
                    <b>Status</b>
                    <i title="{{ $company->status === 'inativo' ? 'Inativo' : 'Ativo' }}"></i>
                </li>
                @if ($isAdmin)
                <li class="col6">
                    <form action="{{ route('companies.destroy', $company->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-deletar-entidades" data-bs-toggle="tooltip" data-bs-placement="top" title="Deletar Empresa" onclick="event.preventDefault(); if(confirm('Tem certeza que deseja excluir esta Empresa? Junto você deletará as vagas associadas a ela.')){this.closest('form').submit()}">
                            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>

                        </button>
                    </form>
                </li>
                @endif

            </ul>
        @endforeach

    @else
        <span class="sem-resultado">Nenhuma empresa encontrada</span>
    @endif

</div>
<!-- No final da página, após a tabela ou lista de empresas -->
<div class="pagination-wrapper mt-3">
    {{ $companies->appends(request()->query())->links('vendor.pagination.custom') }}
    <p class="pagination-info mt-3">Mostrando {{ $companies->firstItem() }} a {{ $companies->lastItem() }} de {{ $companies->total() }} empresas</p>
</div>

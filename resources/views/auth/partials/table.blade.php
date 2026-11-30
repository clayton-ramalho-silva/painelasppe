        <div class="table-container lista-usuarios">
            @php
                $isAdmin = Auth::user()->role == 'admin' ? true : false;                        
            @endphp 
            <ul class="tit-lista">
                <li class="col1 {{ $isAdmin ? 'col1-admin' : ''}}">Usuário</li>
                <li class="col2 {{ $isAdmin ? 'col2-admin' : ''}}">E-mail</li>
                <li class="col3 {{ $isAdmin ? 'col3-admin' : ''}}">Função</li>
                <li class="col4 {{ $isAdmin ? 'col4-admin' : ''}}">Status</li>
                 @if ($isAdmin)
                    <li class="col5 {{ $isAdmin ? 'col5-admin' : ''}}">Ações</li>                            
                @endif
            </ul>

            @if ($users->count() > 0)

                @foreach ($users as $user)
                <a href="{{ route('users.edit', $user) }}"{!! ($user->status === 1) ? '' : ' class="inativo"' !!}>
                    <ul>
                        <li class="col1 {{ $isAdmin ? 'col1-admin' : ''}}">
                            <b>Usuário</b>
                            @if ($user->image)
                                @if (file_exists(public_path('documents/users/image/'.$user->image)))
                                    <img src="{{ asset("documents/users/image/{$user->image}") }}" alt="{{ $user->name }}" title="{{ $user->name }}">
                                @else
                                    <svg class="ico-lista" xmlns="http://www.w3.org/2000/svg" data-aa="{{ asset("documents/users/image/{$user->image}") }}" viewBox="0 0 24 24"><g><path fill="none" d="M0 0h24v24H0z"></path><path d="M3 19V5.7a1 1 0 0 1 .658-.94l9.671-3.516a.5.5 0 0 1 .671.47v4.953l6.316 2.105a1 1 0 0 1 .684.949V19h2v2H1v-2h2zm2 0h7V3.855L5 6.401V19zm14 0v-8.558l-5-1.667V19h5z"></path></g></svg>
                                @endif
                            @else
                                <svg class="ico-lista" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g><path fill="none" d="M0 0h24v24H0z"></path><path d="M3 19V5.7a1 1 0 0 1 .658-.94l9.671-3.516a.5.5 0 0 1 .671.47v4.953l6.316 2.105a1 1 0 0 1 .684.949V19h2v2H1v-2h2zm2 0h7V3.855L5 6.401V19zm14 0v-8.558l-5-1.667V19h5z"></path></g></svg>
                            @endif
                            <span>
                                <strong>{{ $user->name }}</strong>
                            </span>
                        </li>
                        <li class="col2 {{ $isAdmin ? 'col2-admin' : ''}}">
                            <b>E-mail</b>
                            {{ $user->email }}
                        </li>
                        <li class="col3 {{ $isAdmin ? 'col3-admin' : ''}}">
                            <b>Função</b>
                            {{ $user->role === 'recruiter' ? 'Recrutador' : 'Administrador' }}
                        </li>
                        <li class="col4 {{ $isAdmin ? 'col4-admin' : ''}}">
                            <b>Status</b>
                            <i title="{{ $user->status === '1' ? 'Ativo' : 'Inativo' }}"></i>                        
                        </li>
                         @if ($isAdmin) 
                        <li class="col5 {{ $isAdmin ? 'col5-admin' : ''}}">
                            <form action="{{ route('users.destroy', $user->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-deletar-entidades" data-bs-toggle="tooltip" data-bs-placement="top" title="Deletar Usuário" onclick="event.preventDefault(); if(confirm('Tem certeza que deseja excluir este Usuário?')){this.closest('form').submit()}">
                                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                   
                                </button>
                            </form>
                        </li>
                        @endif 

                    </ul>
                </a>
                @endforeach

            @else
            <span class="sem-resultado">Nenhum usuário encontrada</span>
            @endif

        </div>

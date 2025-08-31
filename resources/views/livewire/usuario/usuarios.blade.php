<div class="container">

        {{-- Mensagem de sucesso --}}

        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        {{-- Mensagem de erro --}}
        
        @if (session()->has('messageerro'))
            <div class="alert alert-danger">
                {{ session('messageerro') }}
            </div>
        @endif

        <!-- Verifica carregamento do botão -->
        <br>
        <br>
        <div>             
             <button wire:navigate href="{{ route('dashboard') }}" class="btn btn-secondary">Voltar</button>
        </div>
        <hr>
    
        {{-- opções de pesquisa inicio --}}

        <div class="row">
            
            <div class="container mb-3  text-center">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="btnradio0" id="btnradio0" value=0 autocomplete="off"
                        wire:model.live='oppesquisa'>
                    <label class="btn btn-outline-success" for="btnradio0">Sem Filtro</label>

                    
                    <input type="radio" class="btn-check" name="btnradio1" id="btnradio1" value=1 autocomplete="off"
                        wire:model.live='oppesquisa'>
                    <label class="btn btn-outline-success" for="btnradio1">Nome</label>

                    <input type="radio" class="btn-check" name="btnradio2" id="btnradio2" value=2 autocomplete="off"
                        wire:model.live='oppesquisa'>
                    <label class="btn btn-outline-success" for="btnradio2">Tipo</label>

                    <input type="radio" class="btn-check" name="btnradio3" id="btnradio3" value=3 autocomplete="off"
                        wire:model.live='oppesquisa'>
                    <label class="btn btn-outline-success" for="btnradio3">Status</label>
                    
                </div>
            </div>

            @if ($oppesquisa)
            <form wire:submit.prevent="pesquisa">
                
                @if ($oppesquisa == 1)
                    <div class="text-center mb-3">
                        <input type="text" class="form-control-lg" placeholder="Digite o nome" wire:model="pesquisa" >
                        <button class="btn btn-light" wire:click='$refresh' hidden>Buscar</button>
                    </div>                
                @endif

                @if ($oppesquisa == 2)
                <div class="text-center mb-3">
                    <input type="text" class="form-control-lg" placeholder="Digite o Tipo " wire:model="pesquisa" >
                    <button class="btn btn-light" wire:click='$refresh' hidden>Buscar</button>
                </div>
                @endif
                
                @if ($oppesquisa == 3)
                <div class="text-center mb-3">
                    <input type="text" class="form-control-lg" placeholder="Digite o Status" wire:model="pesquisa">
                    <button wire:click='$refresh' hidden></button>
                </div>
                @endif
                           
            </form>
            @endif
        </div>

        {{-- opções de pesquisa fim --}}


               
                <p> <b> Para ordenação, clique no nome da coluna </b></p>

                <div class="row">
                    <div class="table-responsive-sm">
                        <table class="table table-bordered mt-5 table-responsive-sm table-success table-striped">
                            <thead>
                                <tr>                                  
                                    <th width="10px" class="sort" wire:click="SortOrder('id')"> Id. {!! $sortLink !!}</th>                                    
                                    <th width="50px" class="sort" wire:click="SortOrder('name)"> Nome {!! $sortLink !!}</th>
                                    <th width="50px" class="sort" wire:click="SortOrder('tipo')">Tipo {!! $sortLink !!}</th>                    
                                    <th width="550px" class="sort" wire:click="SortOrder('status')">Status {!! $sortLink !!}</th>                                    
                                    <th width="210px" align="center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usuarios as $usuario)
                                    <tr>
                                        <td>{{ $usuario->id }}</td>                                        
                                        <td>{{ $usuario->name }}</td>
                                        <td>{{ $usuario->tipo }}</td>
                                        <td>{{ $usuario->status }}</td>                                        
                                        <td>  
                                        
                                            <!-- Ações -->                                             
                                            <a href="{{ route('usuario.edicao', ['id' => $usuario->id]) }}" class="btn btn-primary btn-sm" style="width:55px;">Editar</a>
                                            <button wire:click="delete({{ $usuario->id }})" class="btn btn-danger btn-sm" style="width:55px;" style="width:55px;">Excluir</button>                                                                
                                            
                                        </td>
                                    </tr>
                                @endforeach           
                            </tbody>
        
                        </table>
                    </div>
                </div>    

                <div class="row">
                    <div class="col">    
                        <!-- carregamento de dos linnk de paginação e totallização de registros  -->
                        <div>
                            {{$usuarios->links()}} 
                            <hr>
                            <label for="TotalREG"> Total de registros : {{$usuarios->total()}} </label>       
                        </div>
                    </div>    
                </div>    
        {{-- Adiciona espaço para a barra --}}
        <div style="height:100px;"></div>          
</div>

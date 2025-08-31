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

        <!-- Verifica carregamento do botão incluir -->
        <br>
        <br>
        <h5><b> CADIMP | Cadastro de Fornecedores Impedidos de Licitar e Contratar com a Administração Pública </b></h5>
        <div> 
            
            <button wire:navigate href="{{ route('cadimp.create') }}" class="btn btn-dark">Incluir</button>                             
            <button wire:navigate href="{{ route('dashboard') }}" class="btn btn-secondary">Voltar</button>                 
        </div>
        <hr>
    
        {{-- opções de pesquisa inicio --}}

        <div class="row">
            
            <div class="container mb-7  text-center">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="btnradio0" id="btnradio0" value=0 autocomplete="off"
                        wire:model.live='oppesquisa'>
                    <label class="btn btn-outline-success" for="btnradio0">Sem Filtro</label>

                    
                    <input type="radio" class="btn-check" name="btnradio1" id="btnradio1" value=1 autocomplete="off"
                        wire:model.live='oppesquisa'>
                    <label class="btn btn-outline-success" for="btnradio1">CNPJ/CPF</label>

                    <input type="radio" class="btn-check" name="btnradio2" id="btnradio2" value=2 autocomplete="off"
                        wire:model.live='oppesquisa'>
                    <label class="btn btn-outline-success" for="btnradio2">Data</label>                    

                </div>
            </div>

            {{-- Adiciona uma linha de espaço entre elemento e outro --}}
            <div style="height:10px;"></div>

            @if ($oppesquisa)
            <form wire:submit.prevent="pesquisa">
                                
                @if ($oppesquisa == 1)
                <div class="text-center mb-3">
                    <input type="text" class="form-control-lg" placeholder="Digite CNPJ/CPF" wire:model="pesquisa">
                    <button class="btn btn-light" wire:click='$refresh'>Buscar</button>
                </div>
                @endif
                
                @if ($oppesquisa == 2)
                <div class="text-center mb-3">                      
                    <input type="date" class="form-control-lg" placeholder="Data Inicial" wire:model="pesquisa">
                    <label><b> &nbsp; E &nbsp; </b> </label>
                    <input type="date" class="form-control-lg" placeholder="Data Final" wire:model="pesquisa1">
                    
                    <button class="btn btn-light" wire:click='$refresh'>Buscar</button>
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
                                    <th width="50px" class="sort" wire:click="SortOrder('cnpj')">CNPJ/CPF {!! $sortLink !!}</th>
                                    <th width="550px" class="sort" wire:click="SortOrder('tipo_sancao')">Sanção Aplicada {!! $sortLink !!}</th>                    
                                    <th width="550px" class="sort" wire:click="SortOrder('motivo_do_impedimento')">Motivo do Impedimento ou Suspensão {!! $sortLink !!}</th>
                                    <th width="70px" class="sort" wire:click="SortOrder('termo_inicial')">Termo Inicial/Final{!! $sortLink !!}</th>
                                    <th width="550px" class="sort" wire:click="SortOrder('discriminacao')">Discriminação do Orgão Portaria/Publicação {!! $sortLink !!}</th>
                                    <th width="300px" align="center">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cadimps as $cadimp)
                                    <tr>                                                                   
                                        <td>{{ $cadimp->cnpj }} <br>{{ $cadimp->cpf }} <br> {{ $cadimp->razao_social}} <br> {{ $cadimp->fornecedor }}</td>
                                        <td align="justify" style="height:100px;"> {!!html_entity_decode($cadimp->tipo_sancao)!!}  </td>
                                        <td align="justify" style="height:100px;"> {!!html_entity_decode($cadimp->motivo_do_impedimento)!!}  </td>
                                        <td>Inicial:<br> {{ date( 'd/m/Y' , strtotime($cadimp->termo_inicial))}} <br><br> Final:<br> {{ date( 'd/m/Y' , strtotime($cadimp->termo_final))}}</td>                                        
                                        <td align="justify" style="height:100px;"> {!!html_entity_decode($cadimp->discriminacao)!!} <br><br> Publicação:<br> {!!html_entity_decode($cadimp->publicacao)!!}  </td>
                        
                                        <td>                                          
                                            <!-- Ações -->                                        
                                                                                                                                    
                                            <a href="{{ route('cadimp.edit', ['id' => $cadimp->id]) }}" class="btn btn-primary btn-sm" style="width:55px;">Editar</a>
                                            {{-- 
                                            <a href="{{ route('cadimp.view', ['id' => $cadimp->id]) }}" class="btn btn-success btn-sm" style="width:55px;">Ver</a>   
                                            --}}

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
						
							{{-- exibe links de paginação --}}
                            {{$cadimps->links()}} 
                            <hr>
                            {{-- exibe total de registros --}}
                            <label for="TotalREG"> Total de registros : {{ $total }} </label>
							                            
                        </div>
                    </div>    
                </div>    
        {{-- Adiciona espaço para a barra --}}
        <div style="height:100px;"></div>
</div>

{{--
@script
<script>
    function printDiv(divName) 
    {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;
    }
</script>    
@endscript
--}}

<div class="container">

        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        <br>
        <br>

        <div class="row">
            <h6>Edição</h6>
            <div>
                <button wire:click.prevent="update()" class="btn btn-success">Gravar</button>
                <button wire:click.prevent="cancel()" class="btn btn-danger">Cancelar</button>
                <button wire:navigate href="{{ route('usuario.usuarios') }}" class="btn btn-secondary">Voltar</button>

            </div>    
        </div>
        
        <hr>
        
        {{-- Nome --}}
        <div class="row">            
            <div class="col">
                <div class="form-group">                
                    <label for="exampleFormControlInput1">Nome:</label>                
                    <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Informe o nome" wire:model="name" style="text-transform:uppercase;">
                    @error('name') <span class="text-danger">{{ $message }}</span>@enderror
                </div>  
            </div>    
        </div>    


        {{-- email --}}

        <div class="row">            
            <div class="col">
                <div class="form-group">                
                    <label for="exampleFormControlInput1">email:</label>                
                    <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Informe o nome" wire:model="email" style="text-transform:uppercase;">
                    @error('email') <span class="text-danger">{{ $message }}</span>@enderror
                </div>  
            </div>    
        </div>    

      
        {{-- tipo --}}
        @if($usuarios->tipo == 'A')
                <div class="row">            
                    <div class="col">
                        <div class="form-group">        
                            <label for="exampleFormControlInput7">Tipo:</label>
                                <select class="form-control" id="exampleFormControlInput7" wire:model="tipo" style="width:180px;">                            
                                    <option value="A" > ADMINISTRADOR</option>
                                    <option value="D" > DIRETOR</option>
                                    <option value="P" > PROFESSOR</option>                            
                                </select>                        
                                @error('tipo') <span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>         
        @endif
        
        {{-- Status --}}
        @if($usuarios->tipo == 'A')
                    <div class="col">
                        <div class="form-group">        
                            <label for="exampleFormControlInput7">Status:</label>
                            <select class="form-control" id="exampleFormControlInput7" wire:model="status" style="width:170px;">                            
                                <option value="HABILITADO" > HABILITADO</option>
                                <option value="DESABILITADO" > DESABILITADO</option>                                
                            </select>                        
                            @error('status') <span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>         
                </div>  
        @endif
        <br>
</div>

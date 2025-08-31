<div class="container">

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

        <br>
        <br>

        <div class="row">
            <h6><b>Inclusão</b></h6>
            <div>
                <button wire:click.prevent="create()" class="btn btn-success">Gravar</button>                
                <button wire:navigate href="{{ route('cadimp.cadimps') }}" class="btn btn-danger">Cancelar</button>                
            </div>    
        </div>
        
        <hr>
        
        {{-- id --}}
        <div class="row">       
            {{-- 
            <div class="col">
                <div class="form-group">                
                    <label for="exampleFormControlInput1">Id:</label>                
                    <input type="text" class="form-control" id="exampleFormControlInput1" wire:model="id" style="width:500px; text-transform:uppercase;" readonly>
                </div>  
            </div>    
            --}}    
            
        <div class="row">    
            <div class="col">            
                    <div class="form-group">
                        <label for="exampleFormControlInput3">Tipo</label>
                        <select name="ativo" class="form-control" id="exampleFormControlInput3" wire:model="tipo" style="width:100px;" wire:click="$refresh">
                            <option value="" > </option>
                            <option value="CNPJ" selected>CNPJ</option>
                            <option value="CPF" selected>CPF</option>
                        </select>            
                        @error('tipo') <span class="text-danger">{{ $message }}</span>@enderror                        
                    </div>
            </div>    
        </div>
        
            {{-- CNPJ --}}        
            @if ($tipo=='CNPJ')            
                <div class="col">
                    <div class="form-group">
                        <label for="exampleFormControlInput2">CNPJ:</label>                        
                        <input type="input" x-mask="99.999.999/9999-99" class="form-control" id="exampleFormControlInput2" wire:model="cnpj" style="text-transform:uppercase; width:200px;">
                    </div>
                </div>
                {{-- razao_social --}}        
                
                <div class="col">
                    <div class="form-group">
                        <label for="exampleFormControlInput2">Razão Social:</label>                        
                        <input type="input" class="form-control" id="exampleFormControlInput2" wire:model="razao_social" style="text-transform:uppercase;" >
                    </div>
                </div>
            
            @endif

            {{-- CPF --}} 
            @if ($tipo=='CPF')          
                <div class="col">
                    <div class="form-group">
                        <label for="exampleFormControlInput2">CPF:</label>                        
                        <input type="input" x-mask="999.999.999-99" class="form-control" id="exampleFormControlInput2" wire:model="cpf" style="text-transform:uppercase; width:200px;" >
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="exampleFormControlInput2">Fornecedor:</label>                        
                        <input type="input" class="form-control" id="exampleFormControlInput2" wire:model="fornecedor" style="text-transform:uppercase;" >
                    </div>
                </div>
            @endif
                        
        </div>
        
        {{-- Tipo sanção --}} 
        <div class="row">
            <div class="col">
                    <div class="form-group" wire:ignore>
                        <label for="exampleFormControlInput13">Tipo sanção:</label>            
                        <textarea rows="5" cols="100" style="text-align: justify;white-space: normal;" class="ckeditor form-control" id="tipo_sancao" name="tipo_sancao" wire:model.live="tipo_sancao" style="text-transform:uppercase;"></textarea>            
                    </div>
            </div>            
        </div>  
                
        {{-- motivo_do_impedimento --}} 
        <div class="row">
            <div class="col">
                    <div class="form-group" wire:ignore>
                        <label for="exampleFormControlInput13">Motivo do Impedimento:</label>            
                        <textarea rows="5" cols="100" style="text-align: justify;white-space: normal;" class="ckeditor form-control" id="motivo_impedimento" name="motivo_do_impedimento" wire:model.live="motivo_do_impedimento" style="text-transform:uppercase;"></textarea>            
                    </div>
            </div>            
        </div>  
        
        {{-- termo inicial | termo final --}}
        <div class="row">            
            <div class="col">
                <div class="form-group">                
                    <label for="exampleFormControlInput1">Termo Inicial:</label>                
                    <input type="date" class="form-control" id="exampleFormControlInput1" wire:model="termo_inicial" style="width:500px; text-transform:uppercase; width:180px;">
                </div>  
            </div>    
        
            {{-- termo final --}}        
            <div class="col">
                    <div class="form-group">
                        <label for="exampleFormControlInput2">Termo Final:</label>                        
                        <input type="date" class="form-control" id="exampleFormControlInput2" wire:model="termo_final" style="text-transform:uppercase; width:180px;">
                    </div>
            </div>
        </div>

        {{-- Discriminação --}} 
        <div class="row">
            <div class="col">
                    <div class="form-group" wire:ignore>
                        <label for="exampleFormControlInput13">Discriminacao:</label>            
                        <textarea rows="5" cols="100" style="text-align: justify;white-space: normal;" class="ckeditor form-control" id="discriminacao" name="discriminacao" wire:model.live="discriminacao" style="text-transform:uppercase;"></textarea>            
                    </div>
            </div>            
        </div>  

        {{-- Publicacao --}} 
        <div class="row">
            <div class="col">
                    <div class="form-group" wire:ignore>
                        <label for="exampleFormControlInput13">Publicação:</label>            
                        <textarea rows="5" cols="100" style="text-align: justify;white-space: normal;" class="ckeditor form-control" id="publicacao" name="publicacao" wire:model.live="publicacao" style="text-transform:uppercase;"></textarea>            
                    </div>
            </div>            
        </div>  


        {{-- data cadastro | data alteracao --}}
        <div class="row">            
            <div class="col">
                <div class="form-group">                
                    <label for="exampleFormControlInput1">Data Cadastro:</label>                
                    <input type="text" class="form-control" id="exampleFormControlInput1" wire:model="data_cadastro" style="width:500px; text-transform:uppercase; width:150px;">
                </div>  
            </div>    
        
            {{-- data alteracao --}}        
            <div class="col">
                    <div class="form-group">
                        <label for="exampleFormControlInput2">Data Alteração:</label>                        
                        <input type="text" class="form-control" id="exampleFormControlInput2" wire:model="data_alteracao" style="text-transform:uppercase; width:150px;" readonly>
                    </div>
            </div>
        </div>

        <div class="row">    
            <div class="col">            
                    <div class="form-group">
                        <label for="exampleFormControlInput3">Status</label>
                        <select name="ativo" class="form-control" id="exampleFormControlInput3" wire:model="status" style="width:160px;">
                            <option value="" > </option>
                            <option value="HABILITADO" selected>HABILITADO</option>
                            <option value="DESABILITADO" selected>DESABILITADO</option>
                        </select>            
                        @error('tipo') <span class="text-danger">{{ $message }}</span>@enderror                        
                    </div>
            </div>    
        </div>
                
        {{-- Adiciona espaço para a barra --}}
        <div style="height:100px;"></div>
        
</div>

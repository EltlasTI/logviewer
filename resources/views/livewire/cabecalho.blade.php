<div class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light bg-light text-black">
        <div class="container-fluid">
            <!-- cabecalho prefeitura -->     
            <!--       
            <a class="navbar-brand" href="{{ route('dashboard') }}"><img class="brand" style="height:100px; width:230px;" src="{{ url('imgs/Trabalho-pela-Vida_Marca-PMC-Hor.png') }}" alt=""></a>
            -->       
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                 <!-- Verifica se esta autenticado para carregar link -->
                 @auth                    
                    <a wire:navigate href="{{ route('cadimp.cadimps') }}" >
                        <button class="btn btn-primary mt-3 mb-5"> 
                            <i style="margin-right: 5px;" class="bi bi-flag"></i> 
                            CADIMP - LOGVIEWER
                        </button>
                   </a>                    
                 @endauth
            </div>                        
        </div>
    </nav>
</div>
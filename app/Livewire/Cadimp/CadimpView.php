<?php

namespace App\Livewire\Cadimp;

use Livewire\Component;

use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\User;

use App\Models\vw_cadimp;
use App\Models\cadimp;

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Collection;


class CadimpView extends Component
{

    use WithPagination;
    use WithFileUploads;
    
    // estiliza a paginação para o formato bootstrap
    protected $paginationTheme = 'bootstrap';

    // variaveis da tabela

    public $id,$cnpj,$razao_social,$cpf,$fornecedor,$tipo_sancao,$motivo_do_impedimento,$termo_inicial,$termo_final,$discriminacao,$publicacao,$status,$data_cadastro,$data_alteracao,$lixo;

    // variavel para edicao de registro
    public $reg;


    // função que é disparada em cada renderização
    public function updated()
    {
        $this->resetPage();
    }

     // carrega informações para visualição
     public function mount($id)
     {
                 
         if ($id) 
         {          
            $cadimps = cadimp::findOrFail($id);
           
             $this->id = $cadimps->id;
             $this->cnpj = $cadimps->cnpj;
             $this->razao_social = $cadimps->razao_social;
             $this->cpf = $cadimps->cpf;
             $this->fornecedor= $cadimps->fornecedor;
             $this->tipo_sancao = $cadimps->tipo_sancao;
             $this->motivo_do_impedimento = $cadimps->motivo_do_impedimento;
             $this->termo_inicial = date( 'd/m/Y' , strtotime($cadimps->termo_inicial)); 
             $this->termo_final = date( 'd/m/Y' , strtotime($cadimps->termo_final)); 
             $this->discriminacao = $cadimps->discriminacao;
             $this->publicacao = $cadimps->publicacao;
             $this->data_cadastro = date( 'd/m/Y' , strtotime($cadimps->data_cadastro)); 
             $this->data_alteracao = date( 'd/m/Y' , strtotime($cadimps->data_alteracao)); 
             $this->lixo = $cadimps->lixo;
             
             
             // atribui id do registro para variavel de controle de edição
             $this->reg=$id;
         
         }
     }

    public function render()
    {
        return view('livewire.cadimp.cadimpview');
    }
}

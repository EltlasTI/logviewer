<?php

namespace App\Livewire\Cadimp;

use Livewire\Component;

use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\cadimp;

use Carbon\Carbon;


class CadimpEdit extends Component
{

    use WithPagination;
    use WithFileUploads;
    
    // estiliza a paginação para o formato bootstrap
    protected $paginationTheme = 'bootstrap';

    // variaveis da tabela
    public $id,$cnpj, $razao_social,$cpf,$fornecedor,$tipo_sancao,$motivo_do_impedimento,$termo_inicial,$termo_final,$discriminacao,$publicacao,$status,$data_cadastro,$data_alteracao,$lixo;

    public $tipo='';
    
     // variavel para edicao de registro
     public $reg;
    
    
     // função que é disparada em cada renderização
     public function updated()
     {
         $this->resetPage();
     }
     
     
     // função que cancela edição
     public function cancel()
     {        
         $this->resetPage();
     }



      // carrega informações para edição
    public function mount($id)
    {
                
        if ($id) 
        {
          
          $cadimp = cadimp::findOrFail($id);
         
          $this->cnpj= $cadimp->cnpj;
          $this->razao_social= $cadimp->razao_social;
          $this->cpf= $cadimp->cpf;
          $this->fornecedor= $cadimp->fornecedor;
          $this->tipo_sancao= $cadimp->tipo_sancao;
          $this->motivo_do_impedimento= $cadimp->motivo_do_impedimento;
          $this->termo_inicial= $cadimp->termo_inicial;
          $this->termo_final= $cadimp->termo_final;
          $this->discriminacao= $cadimp->discriminacao;
          $this->publicacao= $cadimp->publicacao;
          $this->status= $cadimp->status;
          //$this->data_cadastro= $cadimp->data_cadastro;

          $this->data_cadastro= date( 'd/m/Y' , strtotime($cadimp->data_cadastro));
          
          $this->data_alteracao= Carbon::now()->format('d/m/Y');          
          $this->lixo= $cadimp->lixo;
          
          
          // atribui id do registro para variavel de controle de edição
          $this->reg=$id;
        
        }
    }



    public function edit($id)
    {
                          
        $cadimp = cadimp::findOrFail($id);
         
        $this->cnpj= $cadimp->cnpj;
        $this->razao_social= $cadimp->razao_social;
        $this->cpf= $cadimp->cpf;
        $this->fornecedor= $cadimp->fornecedor;
        $this->tipo_sancao= $cadimp->tipo_sancao;
        $this->motivo_do_impedimento= $cadimp->motivo_do_impedimento;
        $this->termo_inicial= $cadimp->termo_inicial;
        $this->termo_final= $cadimp->termo_final;
        $this->discriminacao= $cadimp->discriminacao;
        $this->publicacao= $cadimp->publicacao;
        $this->status= $cadimp->status;
        $this->data_cadastro= date( 'd/m/Y' , strtotime($cadimp->data_cadastro));  
        $this->data_alteracao= $cadimp->data_alteracao;
        $this->lixo= $cadimp->lixo;
          
          
          // atribui id do registro para variavel de controle de edição
          $this->reg=$id;                
    }


     // função atualização/validação dos campos
     public function update()
     {        
         $validatedDate = $this->validate([
            'tipo_sancao' => 'required',
            'motivo_do_impedimento' => 'required',
            'termo_inicial' => 'required',
            'termo_final' => 'required',
            'discriminacao' => 'required',
            'publicacao' => 'required',
        ]);
  
            
         $cadimp = cadimp::find($this->reg);

         $this->data_alteracao = Carbon::now()->format('Y-m-d');
          
         // update de registro
         $cadimp->update([
                
            'cnpj' => strtoupper($this->cnpj),
            'razao_social' => strtoupper($this->razao_social),
            'cpf' => strtoupper($this->cpf),
            'fornecedor' => strtoupper($this->fornecedor),
            'tipo_sancao' => strtoupper($this->tipo_sancao),
            'motivo_do_impedimento' => strtoupper($this->motivo_do_impedimento),
            'termo_inicial' => $this->termo_inicial,
            'termo_final' => $this->termo_final,
            'discriminacao' => strtoupper($this->discriminacao),
            'publicacao' => strtoupper($this->publicacao),
            'status' => strtoupper($this->status),            
            'data_alteracao' => $this->data_alteracao,                
            ]
        );
                 
        session()->flash('message', 'CADIMP atualizado com sucesso.');
  
     }


    public function render()
    {
        return view('livewire.cadimp.cadimp-edit');
    }
}

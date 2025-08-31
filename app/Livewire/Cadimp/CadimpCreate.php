<?php

namespace App\Livewire\Cadimp;

use Livewire\Component;


use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\cadimp;

use Carbon\Carbon;

class CadimpCreate extends Component
{

    use WithPagination;
    use WithFileUploads;
    
    // estiliza a paginação para o formato bootstrap
    protected $paginationTheme = 'bootstrap';

    // variaveis da tabela
    public $id,$cnpj, $razao_social,$cpf,$fornecedor,$tipo_sancao,$motivo_do_impedimento,$termo_inicial,$termo_final,$discriminacao,$publicacao,$status,$data_cadastro,$data_alteracao,$lixo;

    public $tipo='';
    
    // Regra de validação
     protected $rules = [           
        'tipo_sancao' => 'required',
        'motivo_do_impedimento' => 'required',
        'termo_inicial' => 'required',
        'termo_final' => 'required',
        'discriminacao' => 'required',
        'publicacao' => 'required',        
    ];


    // função para limpeza dos campos
    private function resetInputFields()
    {        
         
        $this->cnpj='';
        $this->razao_social='';
        $this->cpf='';
        $this->fornecedor='';
        $this->tipo_sancao='';
        $this->motivo_do_impedimento='';        
        $this->termo_inicial = Carbon::now()->format('d/m/Y');
        $this->termo_final = Carbon::now()->format('d/m/Y');
        $this->discriminacao='';
        $this->publicacao='';
        $this->status='HABILITADO';
        $this->data_cadastro = Carbon::now()->format('d/m/Y');
        $this->data_alteracao = '';
        
    }



    // função para validação e inserção/gravação na base
    public function create()
    {      
               
        // Grava data no formato SQL-SERVER        
        $this->termo_inicial = Carbon::parse($this->termo_inicial)->format('Y-m-d');
        $this->termo_final = Carbon::parse($this->termo_final)->format('Y-m-d');        
        
        $this->data_cadastro = Carbon::now()->format('Y-m-d');
                  
            $validatedDate = $this->validate([
                'tipo_sancao' => 'required',
                'motivo_do_impedimento' => 'required',
                'termo_inicial' => 'required',
                'termo_final' => 'required',
                'discriminacao' => 'required',
                'publicacao' => 'required',
            ]);
                       
                                 
            // Inserção de registro
            cadimp::create([
                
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
                'data_cadastro' => $this->termo_final,
                'data_alteracao' => $this->data_alteracao,                
                ]
            );

            session()->flash('message', 'Cadastro gravado com sucesso.');
                  
            $this->resetInputFields();
    
    }

    // função para inserção na base setando as variavies de estados
    public function add()
    {   

         $this->resetInputFields();      
 
    }


    // função construtora
    public function mount()
    {
         $this->add();
    }

    public function render()
    {        
    
        if ($this->tipo=='CPF') 
        {        
            $this->validateOnly($this->cpf);        
        }    
        else
        {        
            $this->validateOnly($this->cnpj);        
        }    
        
        return view('livewire.cadimp.cadimpcreate');
    }
}

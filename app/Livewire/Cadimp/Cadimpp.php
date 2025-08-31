<?php

/*
  Componente Laravel 10 - LiveWire CadImps Lista todas
*/


namespace App\Livewire\Cadimp;

use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\User;

use App\Models\vw_cadimp;
use App\Models\cadimp;

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Collection;

use Livewire\Component;
use Exception;

class Cadimpp extends Component
{

    use WithPagination;
    use WithFileUploads;
    
    // estiliza a paginação para o formato bootstrap
    protected $paginationTheme = 'bootstrap';


    // variaveis da tabela

    public $id,$cnpj_cpf,$sancao_aplicada,$motivo_impedimento,$termo_ini_fim,$disc_pub,$status,$data_cadastro,$data_alteracao,$lixo;

     // variavel para verificacao ordenação
     public $ord_aux=1;
      
      
     // variaveis de pesquisa geral
     public $pesquisa;
     public $pesquisa1;
     public $pesquisam;
     public $oppesquisa = 0;

	// variavel total de registro
    public $totalcadimp;
            
     //  variaveis de ordenação    
     public $orderColumn = "id";
     public $sortOrder = "asc";
     public $sortLink = '<i class="sorticon fa-solid fa-caret-up"></i>';
   
     // função de ordenação
     public function SortOrder($columnName="")
     {
         $caretOrder = "up";
            if($this->sortOrder == 'asc'){
                 $this->sortOrder = 'desc';
                 $caretOrder = "down";
            }else{
                 $this->sortOrder = 'asc';
                 $caretOrder = "up";
            } 
            $this->sortLink = '<i class="sorticon fa-solid fa-caret-'.$caretOrder.'"></i>';
    
            $this->orderColumn = $columnName;
   
            // seta para 2a. ordenação
            $this->ord_aux=2;
    
     }

    // atualiza opção de pesquisa selecionada
    public function updatingOppesquisa($value)
    {
        if ($value != $this->oppesquisa) 
        {
            $this->reset('pesquisa');
            $this->resetPage();
        } 
        elseif ($value == 0) 
        {
            $this->reset('pesquisa');
            $this->resetPage();
        } 
        else 
        {
            $this->resetPage();
        }
    }
	
    public function render()
    {

    try
    {    
        // Seta ordenação geral por data e desc na 1a. vez                
        if ($this->ord_aux==1)
        {
            $this->sortOrder="asc";
            $this->orderColumn="data_cadastro";
        }    
        
        // CARGA - FILTRO PAGINAÇÃO E ORDENAÇÃO POR TODOS OS CAMPOS | INICIO
        //$cadimpp = vw_cadimp::select('id','cnpj_cpf','sancao_aplicada','motivo_impedimento','termo_ini_fim','disc_pub','status','data_cadastro','data_alteracao','lixo')->orderBy($this->orderColumn,$this->sortOrder)->select('*');

        $cadimpp = cadimp::select('id','cnpj','cpf','razao_social','fornecedor',
                                  'tipo_sancao','motivo_do_impedimento','termo_inicial','termo_final',
                                  'discriminacao','status','data_cadastro','data_alteracao','lixo')->orderBy($this->orderColumn,$this->sortOrder)->select('*');



        //* Verifica pesquisa inicio
          
         $this->pesquisa= trim($this->pesquisa);

         $this->pesquisam= trim($this->pesquisa);


        if ($this->pesquisa)        
        {
          
            if ($this->oppesquisa == 1) 
            {                                                      
                $cadimpp->where('cnpj','like', '%'.$this->pesquisa.'%');
                $this->reset('pesquisa');
         
            } else if ($this->oppesquisa == 2) 
            {                                  
                
                $this->pesquisa=date('Y-m-d', strtotime($this->pesquisa)); 
                $this->pesquisa1=date('Y-m-d', strtotime($this->pesquisa1)); 
                        
                $cadimpp->whereDate('data_cadastro', '>=', $this->pesquisa)
                        ->whereDate('data_cadastro', '<=', $this->pesquisa1);
        

                $this->reset('pesquisa');
                $this->reset('pesquisa1');
         
            }             

            else 
            {
                $this->reset('pesquisa');                
            }
        }
 
        //* verifica pesquisa fim

        $cadimpp = $cadimpp->paginate(5)->withQueryString();
		
		// Busca total de registro
        $this->totalcadimp= $cadimpp->total(); 

        if ($this->totalcadimp==0)
        {
            session()->flash('messageerro', 'Não foram encontrado(s) nenhum registro para o CPF/CNPJ No.:  .'.$this->pesquisam);

        }
        
    }
    catch (Exception $e)
    {
        //session()->flash('messageerro', 'Ocorreu uma instabilidade/erro recarrague a página no seu navegador (F5)'.' | '.'Caso a instabilidade/erro persista envie um e-mail para sistemas@contagem.mg.gov.br ');

    }
          
        // seta para primeira página e retorna dados para view

        $this->resetPage(); 
        
        return view('livewire.cadimp.cadimpp',['cadimpp' => $cadimpp,'total' => $this->totalcadimp,]);
        
    }
}

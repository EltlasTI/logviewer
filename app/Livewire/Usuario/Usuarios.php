<?php
/*
  Componente Laravel 10 - LiveWire Usuarios Lista todas
*/

namespace App\Livewire\Usuario;

use Livewire\Component;

use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\User;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Collection;

class Usuarios extends Component
{

    use WithPagination;
    use WithFileUploads;
    
    // estiliza a paginação para o formato bootstrap
    protected $paginationTheme = 'bootstrap';


    // variaveis da tabela
        
    public $name,$email,$email_verified_at,$Password,$tipo,$status;

      
    // variavel para verificacao ordenação
    public $ord_aux=1;
      
      
    // variaveis de pesquisa geral
    public $pesquisa;
    public $oppesquisa = 0;
  
        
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
            
    public function render()
    {

        // Seta ordenação geral por data e desc na 1a. vez                
        if ($this->ord_aux==1)
        {
            $this->sortOrder="desc";
            $this->orderColumn="name";
        }    
                  
        // CARGA - FILTRO PAGINAÇÃO E ORDENAÇÃO POR TODOS OS CAMPOS | INICIO
        $usuarios = User::select('id','name', 'email','tipo','status')->orderBy($this->orderColumn,$this->sortOrder)->select('*');
                    
                  //* Verifica pesquisa inicio
          
                  if ($this->pesquisa)
                  {
                      
                      if ($this->oppesquisa == 1) 
                      {                                                      
                            $usuarios->where('name','like', '%'.$this->pesquisa.'%');
                            $this->reset('pesquisa');
                          
                      } else if ($this->oppesquisa == 2) 
                      
                      {                  
                            $usuarios->where('tipo','like', '%'.$this->pesquisa.'%');
                            $this->reset('tipo');
                          
                      } 
                      else if ($this->oppesquisa == 3) 
                      {
                          $usuarios->where('status', 'like', '%'.$this->pesquisa.'%');
                          $this->reset('pesquisa');
                      }                      
                      
                      else 
                      {
                          $this->reset('pesquisa');                
                      }
                  } 
                  else 
                  {
                      $this->reset('pesquisa');        
                  } 
          
                  //* verifica pesquisa fim
                  
                  $usuarios = $usuarios->paginate(5);
                  
                  // seta para primeira página e retorna dados para view
          
                  $this->resetPage();    

        return view('livewire.usuario.usuarios',['usuarios' => $usuarios,]);   
        
    }

    // função exclusão de registro
    public function delete($id)
    {
            user::find($id)->delete();
            
            session()->flash('message', 'Usuário excluido com sucesso.');
    }

}

<?php

/*
  Componente Laravel 10 - LiveWire CreateProfessor | Editar usuario
*/

namespace App\Livewire\Usuario;

use Livewire\Component;

use Livewire\WithPagination;
use Livewire\WithFileUploads;

use App\Models\User;

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Collection;

use Illuminate\Support\Facades\Auth;

class EditUsuario extends Component
{

    use WithPagination;
    use WithFileUploads;
    
    // estiliza a paginação para o formato bootstrap
    protected $paginationTheme = 'bootstrap';

    // variaveis da tabela
    public $id,$name,$email,$tipo,$status;            
        
    // variavel para edicao de registro
    public $reg;

    
     // função que cancela edição
    public function cancel()
    {        
      $this->resetPage();
    }

    // função que é disparada em cada renderização
    public function updated()
    {
        $this->resetPage();
    }


    // carrega informações para edição
    public function mount($id)
    {
            
        if ($id) 
        {      
            $usuarios = user::findOrFail($id);
      
            $this->name = $usuarios->name;
            $this->email = $usuarios->email;
            $this->tipo = $usuarios->tipo;
            $this->status = $usuarios->status;
      
            // atribui id do registro para variavel de controle de edição
            $this->reg=$id;
    
        }
    }


    public function edit($id)
    {

         $usuarios = user::findOrFail($id);

        $this->name = $usuarios->name;
        $this->email = $usuarios->email;
        $this->tipo = $usuarios->tipo;
        $this->status = $usuarios->status;
     
        // atribui id do registro para variavel de controle de edição
        $this->reg=$id;
         
    }



    // função atualização/validação dos campos
    public function update()
    {        
         $validatedDate = $this->validate([
            'name' => 'required',
            'email' => 'required',
            'tipo' => 'required',
            'status' => 'required',         
            ]);

            // busca usuários     
            $usuarios = User::find($this->reg);

            $usuarios->update([
                'name' => strtoupper($this->name),        
                'email' => $this->email,                                             
                'tipo' => strtoupper($this->tipo),
                'status' => strtoupper($this->status),         
            ]);
     
        
        session()->flash('message', 'Usuário atualizada com sucesso.');

    }

    public function render()
    {

        // busca dados na base de dados do tipo do usuário

        $usuarios = User::where('name', Auth()->user()->samaccountname)->first();

        //dd($usuarios);
        
        return view('livewire.usuario.edit-usuario',['usuarios' => $usuarios,]);   

        
    }

}

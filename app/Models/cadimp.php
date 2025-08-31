<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;


class cadimp extends Model
{
    use HasApiTokens, HasFactory, Notifiable;


    /* seta timestamps para false 
       forçando desconsiderar os campos
       created_at e updated_at padão do Laravel
    */
    
   public $timestamps = false;

   protected $fillable = [                    
        'id',
        'cnpj',
        'razao_social',
        'cpf',
        'fornecedor',
        'tipo_sancao',
        'motivo_do_impedimento',
        'termo_inicial',
        'termo_final',
        'discriminacao',
        'publicacao',
        'status',
        'data_cadastro',
        'data_alteracao',
        'lixo',

    ];


}

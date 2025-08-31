<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;



class vw_cadimp extends Model
{
    use HasApiTokens, HasFactory, Notifiable;


    /* seta timestamps para false 
       forçando desconsiderar os campos
       created_at e updated_at padão do Laravel
    */
    
    public $timestamps = false;

    protected $fillable = [                    
        'id',
        'cnpj_cpf',
        'sancao_aplicada',
        'motivo_impedimento',
        'termo_ini_fim',
        'disc_pub',
        'status',
        'data_cadastro',
        'data_alteracao',
        'lixo',        
    ];
    
}

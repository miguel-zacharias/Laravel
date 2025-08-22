<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Medico - Representa a entidade Medico no banco de dados
 * 
 * @property int $id
 * @property string $nome
 * @property string $crm
 * @property string $email
 * @property string|null $foto
 */
class Medico extends Model
{
    /**
     * Campos que podem ser preenchidos em massa (mass assignment)
     * @var array
     */
    protected $fillable = ['nome', 'crm', 'email', 'foto'];
}

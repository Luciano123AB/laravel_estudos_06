<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesteModel extends Model
{
    //Se quiser definir qual é a tabela do model:
    protected $table = "products";
    //Definir a chave primária:
    protected $primaryKey = "id";
    public $incrementing = false;
    protected $keyType = "string";
    public $timestamps = false;
    protected $dateFormat = "Y-m-d H:i:s";
    const CREATED_AT = "data_criacao";
    const UPDATED_AT = "data_atualizacao";
    protected $connection = "mysql_new";
}

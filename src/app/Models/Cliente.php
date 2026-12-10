<?php

namespace App\Models;
// chamar HasApiTokens
use Laravel\Sanctum\HasApiTokens;
// chamar Authenticatable
use Illuminate\Foundation\Auth\User as Authenticatable;

Class Cliente extends Authenticatable{

    use HasApiTokens;

    protected $table = 'tbl_cliente';
    protected $primaryKey = 'id_cliente';
    public $timestamps = true;

    const  CREATED_AT = 'data_criacao_cliente';
    const  UPDATED_AT = 'data_atualizacao_cliente';

    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'senha_cliente',
        'foto_cliente',
        'status_cliente',
    ];

    protected $hidden = [
        'senha_cliente',
    ];

    // O Casts() determina que a senha_cliente será transformada em hash
    protected function casts(): array {

        return [
            'senha_cliente' => 'hashed',
        ];

    }

    // getAuthPasswordName retorna o nome do campo para identificar a senha
    public function getAuthPasswordName(): string {
        return 'senha_cliente';
    }

    // getAuthPassword retorna a senha para autenticação
    public function getAuthPassword(): string {
        return $this->senha_cliente;
    }

    //Relacionamento onde um CLIENTE pertence a muitas avaliações(depoimentos)
    //hasMany (tem muitos)

    public function ClienteDepoimento(){
        return $this->hasMany(Depoimento::class, 'id_cliente', 'id_cliente');
    }

   

    public function ClienteVenda(){
        return $this->hasMany(Venda::class, 'id_cliente', 'id_cliente');

}
}


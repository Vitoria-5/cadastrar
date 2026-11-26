<?php

namespace App\Livewire\Cadastro;

use Livewire\Component;

class CadastroCreate extends Component
{
    public $nome;
    public $cpf;
    public $email;
    
    public function render()
    {
        return view('livewire.cadastro.cadastro-create');
    }
}

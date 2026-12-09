<?php

namespace App\Enums;

enum Role: string
{
    case Administrator = 'administrador';
    case Manager = 'gerente';
    case Customer = 'cliente';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}

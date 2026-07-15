<?php

namespace App\Controller;

class CheckAppController
{
    public function index(array $query, array $data): array
    {
        return ['message'=> 'Успешная авторизация'];
    }
}
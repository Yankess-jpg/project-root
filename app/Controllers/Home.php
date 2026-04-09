<?php

namespace App\Controllers;

/**
 
Kontroler Home obsługuje główne ścieżki Twojej strony.
Każda metoda (funkcja) odpowiada za wyświetlenie konkretnego pliku z folderu app/Views.*/
class Home extends BaseController
{
    // Główna strona - wyświetla plik app/Views/welcome_message.php
    public function index()
    {
        return view('welcome_message');
    }

    // Metoda obsługująca podstronę 
    public function podstrona1()
    {
        return view('podstrona1');
    }

    // Metoda obsługująca podstronę 
    public function podstrona2()
    {
        return view('podstrona2');
    }

    // Metoda obsługująca podstronę 
    public function podstrona3()
    {
        return view('podstrona3');
    }
}
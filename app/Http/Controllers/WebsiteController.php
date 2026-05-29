<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;


class WebsiteController extends Controller
{
    public function home(){

    $produtos = [
      ['id' => 1,
       'nome' => 'God of War',
       'preco' => 200.00,
       'categoria' => 'games',
       'imagem' => 'assets/img/godofwar.jpg',
      ],

      ['id' => 2,
       'nome' => 'Coleção Nintendo Swich',
       'preco' => 2000.00,
       'categoria' => 'console',
       'imagem' => 'assets/img/nintendo.jpg',
      ],

      ['id' => 3,
       'nome' => 'Xbox',
       'preco' => 2000.00,
       'categoria' => 'console',
       'imagem' => 'assets/img/xbox.jpg',
       ],

      ['id' => 4,
       'nome' => 'Controle Bluetooth',
       'preco' => 150,00,
       'categoria' => 'games',
       'imagem' => 'assets/img/controle.jpg',
       ],

    ];
        
       

      return view('home', compact('produtos'));
    

        
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        // devolvendo todos os dados de uma tabela
        // $clients = DB::table('clients')->get(); // SELECT * FROM clients

        //apresentar um array associativo
        //$clients = DB::table('clients')->get()->toArray();

        //apresentar um array de arrays associativos
        //    $results = DB::table('products')->get()->map(function($item){
        //     return (array) $item;

        //    });

        //apresentar os dados a partir dos resultados
        // $products = DB::table('products')->get();
        // foreach ($products as $product ) {
        //     echo $product->product_name . '<br>';
        // }

        //obter apenas algumas colunas 
        //$products = DB::table('products')->get(['product_name', 'price']);

        //pluck - obter de forma simples os dados de uma coluna especifica 
        // $results = DB::table('products')->pluck('product_name');
        
        //devolveer apenas a primeira linha de um resultado
        // $results = DB::table('products')->get()->first();

        //devolveer apenas a ultima linha de um resultado
        // $results = DB::table('products')->get()->last();

        // SELECT * FROM products WHERE id  = 10
        $results = DB::table('products')->find(10);


        $this->showRawData($results);
        // $this->showDataTable($results);



    }

    private function showRawData($data)
    {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    private function showDataTable($data)
    {
        echo '<table border="1">';
        //header
        echo '<tr>';
        foreach ($data[0] as $key => $value) {
            echo '<th>' . $key . '</th>';
        }
        echo '<tr>';
        echo '</table';
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\select;
use Illuminate\Contracts\Database\Query\Builder;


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
        //$results = DB::table('products')->find(10);

        //SELECT com WHERE
        // $products = DB::table('products')->where('id', ">=", 10)->get();

        //
        // $products = DB::table('products')
        //     ->select('product_name', 'price')
        //     ->get();

        // $products = DB::table('products')
        //     ->select('product_name')->get();

        // SELECT * FROM products WHERE price > 50
        // $products = DB::table('products')
        //     ->where('price', '>', 50)
        //     ->get();

        // SELECT * FROM products WHERE price > 50 AND products_name LIKE "A%" 
        // $products = DB::table('products')
        //     ->where('price', '>', 50)
        //     ->where('product_name', 'like', 'A%')
        //     ->get();

        // SELECT * FROM products WHERE price > 50 OR products_name LIKE "A%" 
        // $products = DB::table('products')
        //     ->where('price', '>', 80)
        //     ->orwhere('product_name', 'like', 'A%')
        //     ->get();


        // $products = DB::table('products')
        //     ->where([
        //         ['price', '>', 80],
        //         ['product_name', 'like', 'A%'] 
        //     ])
        //     ->get();

        // com query builder
        // $products = DB::table('products')
        //     ->where('price', '>', 90)
        //     ->orwhere(function(Builder $query) {
        //         $query->where('product_name', 'banana')
        //             ->orwhere('product_name', 'cereja');

        //     })
        //     ->get();

        // $products = DB::table('products')
        //     ->where('product_name', 'not like', 'M%')
        //     ->get();

        // $products = DB::table('products')
        //     ->whereNot('product_name', 'like', 'M%')
        //     ->get();

        // $results = DB::table('clients')
        //     ->whereAny(['client_name', 'email'], 'like', '%tr%')
        //     ->get();

        // $products = DB::table('products')
        //     ->whereBetween('price', [25,50])
        //     ->get();

        // $products = DB::table('products')
        //     ->whereNotBetween('price', [25,50])
        //     ->get();

        //SELECT * FROM products WHERE id = 1 OR id = 3 OR id = 5
        // $products = DB::table('products')
        //     ->whereIn('id', [1,3,5])
        //     ->get();

        // $products = DB::table('products')
        //     ->whereNotIn('id', [1,3,5])
        //     ->get();

        // $clients = DB::table('clients')
        //     ->whereNotNull('deleted_at')
        //     ->get();

        // $clients = DB::table('clients')
        //     ->whereDate('created_at', '2032-02-14')
        //     ->get();

        // $clients = DB::table('clients')
        //     ->whereDay('created_at', 10)
        //     ->get();

        //buscar dadso agregados
        // $count = DB::table('products')->count();
        // $max_price = DB::table('products')->max('price');
        // $min_price = DB::table('products')->min('price');
        // $avg_price = DB::table('products')->avg('price');
        // $sum_prices = DB::table('products')->sum('price');

        // echo '<pre>';
        // \print_r([
        //     'count' => $count,
        //     'max_price' => $max_price,
        //     'min_price' => $min_price,
        //     'avg_price' => $avg_price,
        //     'sum_prices' => $sum_prices
        // ]);

        //ordenar os produtos por preço descendente
        // $results = DB::table('products')
        //     ->orderBy('price', 'desc')
        //     ->get();

        //buscar produtos com o os 3 preços mais altos
        $results = DB::table('products')
            ->orderBy('price', 'desc')
            ->limit(3)
            ->get();



        //$this->showRawData($data);
        $this->showDataTable($results);
    }

    private function showRawData($data)
    {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    private function showDataTable($data)
    {
        //     echo '<table border="1">';
        //     //header
        //     echo '<tr>';
        //     foreach ($data[0] as $key => $value) {
        //         echo '<th>' . $key . '</th>';
        //     }
        //     echo '<tr>';
        //     echo '</table';
        // }

        echo '<table border="1">';

        // Converte a collection para um array, se necessário, e verifica se não está vazia.
        $dataArray = $data->toArray();
        if (empty($dataArray)) {
            echo '<tr><td>Nenhum dado encontrado.</td></tr>';
            echo '</table>';
            return;
        }

        // Header
        echo '<tr>';
        foreach (array_keys((array) $dataArray[0]) as $key) {
            echo '<th>' . htmlspecialchars($key) . '</th>';
        }
        echo '</tr>';

        // Data Rows
        foreach ($dataArray as $item) {
            echo '<tr>';
            foreach ((array) $item as $value) {
                echo '<td>' . htmlspecialchars($value) . '</td>';
            }
            echo '</tr>';
        }

        echo '</table>';
    }
}

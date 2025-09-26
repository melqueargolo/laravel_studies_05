<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\select;
use Illuminate\Contracts\Database\Query\Builder;


class MainController extends Controller
{
    public function index()
    {
        //insert
        //adicionar um novo cliente
        // $new_client = [
        //     'client_name' => 'john doe',
        //     'email' => 'johndoe@teste.com'
        // ];
        // DB::table('clients')->insert($new_client);

        // DB::table('clients')
        //     ->insert([
        //         'client_name' => 'jane doe',
        //         'email' => 'janedoe@teste.com'
        //     ]);

        //adicionar 2 clientes
        DB::table('clients')
            ->insert([
                [
                    'client_name' => 'jane doe1',
                    'email' => 'janedoe1@teste.com',
                    'created_at' => Carbon::now()
                ],
                [
                    'client_name' => 'jane doe2',
                    'email' => 'janedoe2@teste.com',
                    'created_at' => Carbon::now()
                ]
            ]);

            //update
            // DB::table('clients')
            // ->where('id', 1)
            // ->update([
            //     'client_name' => 'alterado',
            //     'email' => 'alterado@teste.com',
            //     'updated_at' => Carbon::now()
            // ]);

            // DB::table('clients')
            // ->where('client_name', 'Catarina Melany Cunha')
            // ->update([
            //     'email' => 'novo@teste.com',
            //     'updated_at' => Carbon::now()
            // ]);

            //delete
            // DB::table('clients')
            // ->where('id', 10)
            // ->delete();

            //soft delete
            DB::table('clients')
            ->where('id', 11)
            ->update([
                'deleted_at' => Carbon::now()
            ]);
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

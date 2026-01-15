<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index() {
        echo "Eloquest Relações!";
    }

    public function oneToOne() {
        
        //Buscar o telefone de um cliente:
        // $client01 = Client::find(12)->phone;

        // echo "Telefone do cliente ID" . $client01->client_id . ": " . $client01->phone_number;
        // echo "<hr>";

        //Todos os dados do cliente e o telefone dele:
        // $client02 = Client::find(12);
        // $phone = $client02->phone->phone_number;

        // echo "<br>";
        // echo "Nome do cliente: " . $client02->client_name . "<br>";
        // echo "Telefone do cliente: " . $phone;
        // echo "<hr>";

        //Outra forma é usando o método with():
        // $client03 = Client::with("phone")->find(12);

        // echo "<br>";
        // echo "Nome do cliente: " . $client03->client_name . "<br>";
        // echo "Telefone do cliente: " . $client03->phone->phone_number;
        // echo "<hr>";

        //Se quisermos ir buscar um conjunto de clientes e os seus telefones:
        $clients = Client::with("phone")->get();

        foreach ($clients as $client) {
            echo "<br>";
            echo "Nome do cliente: " . $client->client_name . " - Telefone: " . $client->phone->phone_number;
        }
    }

    private function showData($data) {
        echo "<pre>";
            print_r($data);
        echo "</pre>";
    }

    private function arrayOfObject($data) {
        
        $tmp = [];

        foreach ($data as $key => $value) {
            $tmp[] = (object) $value;
        }

        return $tmp;
    }
}

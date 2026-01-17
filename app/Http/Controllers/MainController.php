<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Phone;
use App\Models\Product;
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
        // $clients = Client::with("phone")->get();

        // foreach ($clients as $client) {
        //     echo "<br>";
        //     echo "Nome do cliente: " . $client->client_name . " - Telefone: " . $client->phone->phone_number;
        // }
    }

    public function oneToMany() {
        
        //Buscar o ID e o nome do cliente e todos os telefones dele:
        // $client01 = Client::find(10);
        // $phones = $client01->phones;

        // echo "Clientes: " . $client01->client_name . "<br>";
        // echo "Telefones: <br>";
        
        // foreach ($phones as $phone) {
        //     echo $phone->phone_number . "<br>";
        // }

        //Outra forma é usando o método with():
        // $client02 = Client::with("phones")->find(10);

        // echo "<br>";
        // echo "Clientes: " . $client02->client_name . "<br>";
        // echo "Telefones: <br>";

        // foreach ($client02->phones as $phone) {
        //     echo $phone->phone_number . "<br>";
        // }

        //Vamos buscar todos os clientes e os seus telefones:
        // $clients = Client::with("phones")->get();

        // foreach ($clients as $client) {
        //     echo "<br>";
        //     echo "Cliente: " . $client->client_name . "<br>";
        //     echo "Telefones: <br>";

        //     foreach ($client->phones as $phone) {
        //         echo $phone->phone_number . "<br>";
        //     }
        // }
    }

    public function belongsTo() {

        //Neste método vamos pegar no telefone e descobrir a que cliente pertence:
        // $phone01 = Phone::find(10);
        // $client = $phone01->client;

        // echo "Telefone: " . $phone01->phone_number . "<br>";
        // echo "Client: " . $client->client_name;

        //Outra forma é usando o método with():
        // echo "<br>";
        
        // $phone02 = Phone::with("client")->find(10);

        // echo "<br>";
        // echo "Telefone: " . $phone02->phone_number . "<br>";
        // echo "Cliente: " . $phone02->client->client_name;
    }

    public function manyToMany() {

        //Buscar um cliente e todos os produtos que ele comprou:
        // $client01 = Client::find(1);
        // $products = $client01->products;

        // echo "Cliente: " . $client01->client_name . "<br>";
        // echo "Produtos: <br>";

        // foreach ($products as $product) {
        //     echo $product->product_name . "<br>";
        // }

        //Agora vamos buscar todos os clientes que compraram um determinado produto:
        // $product01 = Product::find(1);
        // $clients = $product01->clients;

        // echo "<br>";
        // echo "Produto: " . $product01->product_name . "<br>";
        // echo "Clientes: <br>";

        // foreach ($clients as $client) {
        //     echo $client->client_name . "<br>";
        // }
    }

    public function runningQueries() {

        //Vamos buscar um cliente e os seus telefones, mas só queremos os telefones que começa por 8:
        // $client01 = Client::find(1);
        // $phones = $client01->phones()->where("phone_number", "like", "8%")->get();

        // echo "Client: " . $client01->client_name . "<br>";
        // echo "Telefones: <br>";

        // foreach ($phones as $phone) {
        //     echo $phone->phone_number . "<br>";
        // }

        //Buscar todos os produtos que um cliente comprou, mas só queremos os produtos que custam mais de 50:
        // $client02 = Client::find(1);
        // $products = $client02->products()->where("price", ">", 50)->get();
        
        // echo "Cliente: " . $client02->client_name . "<br>";
        // echo "Produtos: <br>";

        // foreach ($products as $product) {
        //     echo $product->product_name . " - " . $product->price . "<br>";
        // }

        //Vão aparecer produtos repetidos. Para evitar isso, podemos usar o método distinct() e vamos ordernar os produtos por ordem alfabética do nome:
        // $client03 = Client::find(1);
        // $products = $client03->products()
        //                      ->where("price", ">", 50)
        //                      ->distinct()
        //                      ->orderBy("product_name")
        //                      ->get();
        
        // echo "Cliente: " . $client03->client_name . "<br>";
        // echo "Produtos: <br>";

        // foreach ($products as $product) {
        //     echo $product->product_name . " - " . $product->price . "<br>";
        // }
    }

    public function sameResults() {
        //Vamos buscar os mesmos resultados, mas sem usar as relações
        
        //Vamos buscar um cliente e os seus telefones:
        // $client01 = Client::find(1);
        // $phones = Phone::where("client_id", $client01->id)->get();

        // echo "Cliente: " . $client01->client_name . "<br>";
        // echo "Telefones: <br>";

        // foreach ($phones as $phone) {
        //     echo $phone->phone_number . "<br>";
        // }

        //Vamos buscar todos os produtos que um cliente comprou:
        // $client02 = Client::find(1);
        // $products = Product::join("orders", "products.id", "=", "orders.product_id")
        //                    ->where("orders.client_id", $client02->id)
        //                    ->get();

        // echo "<br>";
        // echo "Cliente: " . $client02->client_name . "<br>";
        // echo "Produtos: <br>";

        // foreach ($products as $product) {
        //     echo $product->product_name . " - " . $product->price . "<br>";
        // }
    }

    public function collections() {

        // $clients = Client::take(5)->get();

        // foreach ($clients as $client) {
        //     echo $client->client_name . "<br>";
        // }

        //APPEND:
        $clients = Client::take(5)->get();
        $clients->each->append(["client_name_uppercase", "email_domain"]);

        foreach ($clients as $client) {
            $client->client_name_uppercase = strtoupper($client->client_name);
            $client->email_domain = explode("@", $client->email)[1];
        }

        //Agora podemos apresentar os dados:
        foreach ($clients as $client) {
            echo $client->client_name . " - " . $client->client_name_uppercase . " - " . $client->email_domain . "<br>";
        }

        //CONTAINS:
        $clients = Client::take(5)->get();
        $results = $clients->contains("client_name", "Mirela Alice Lopes");

        var_dump($results);

        //DIFF:
        $clients01 = Client::take(5)->get();
        $clients02 = Client::take(3)->get();
        $results = $clients01->diff($clients02)->toArray();

        $this->showData($results);

        //INTERSECT:
        $clients01 = Client::take(5)->get();
        $clients02 = Client::where("id", ">", 3)->take(5)->get();
        $results = $clients01->intersect($clients02)->toArray();

        $this->showData($results);

        echo "<hr>";

        //MAKEHIDDEN:
        $clients = Client::take(15)->get();
        $clients->makeHidden([
            "id",
            "created_at",
            "updated_at",
            "deleted_at"
        ]);

        $this->showData($clients->toArray());
    }

    public function serialization() {

        // $clients = Client::take(10)->get();
        // $clients = $clients->toArray();

        // $this->showData($clients);

        // $clients = Client::take(10)->get()->toArray();

        // $this->showData($clients);

        // $client = Client::find(100)->toArray();

        // $this->showData($client);

        // $clients = Client::take(10)->get()->toJson(JSON_PRETTY_PRINT);

        // echo "<pre>";
        // echo $clients;

        // $clients = Client::take(10)
        //                 ->get()
        //                 ->setHidden([
        //                     "id",
        //                     "active",
        //                     "created_at",
        //                     "updated_at",
        //                     "deleted_at"
        //                 ])->toJson(JSON_PRETTY_PRINT);

        // $this->showData($clients);

        $clients = Client::take(10)
                        ->get()
                        ->setVisible([
                            "client_name",
                            "email"
                        ])->toJson(JSON_PRETTY_PRINT);

        $this->showData($clients);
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

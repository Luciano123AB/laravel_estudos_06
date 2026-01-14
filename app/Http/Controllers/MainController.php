<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index() {

        //Buscar todos os dados dos produtos:
        // $results = Product::all(); //SELECT * FROM products

        //Buscar todos os dados como um array associativo:
        // $results = Product::all()->toArray();

        //Retornar os dados como um array de objetos stdClass:
        // $results = $this->arrayOfObject(Product::all()->toArray());

        //Buscar produtos ordenados pelo nome alfabeticamente:
        // $results = Product::orderBy("product_name")
        //                     ->get()
        //                     ->toArray();

        //Buscar os 3 primeiros produtos:
        // $results = Product::limit(3)
        //                     ->get()
        //                     ->toArray();

        //Buscar um produto pelo seu id:
        // $results = Product::find(10)->toArray();

        //Usar a cláusula where:
        // $results = Product::where("price", ">=", 70)
        //                     ->get()
        //                     ->toArray();

        //Buscar apenas o primeiro resultado:
        // $results = Product::where("price", ">=", 70)
        //                     ->first()
        //                     ->toArray();

        //Buscar apenas o primeiro elemento se ele existir, caso contrário retorna array vazio:
        // $results = Product::where("price", ">=", 190)
        //                     ->firstOr(function() {
        //                         return [];
        //                     });

        // $product = Product::find(10);
        // echo $product->price; //Valor da DB.
        // echo "<br>";

        // $product->price = 200; //Definir um novo preço apenas no código (não na DB).
        // echo $product->price;
        // echo "<br>";

        // $product->refresh(); //Volta a recuperar o preço original da DB.
        // echo $product->price;
        // echo "<br>";

        // $this->showData($results);

        // $product = Product::find(10);
        // echo $product->product_name . "<br>";

        // $product = Product::where("price", ">=", 70)->first();
        // echo $product->product_name . " tem um preço de " . $product->price . "<br>";

        // $product = Product::firstWhere("price", ">=", 60);
        // echo $product->product_name . " tem um preço de " . $product->price . "<br>";

        // $product = Product::findOr(100, function() {
        //     echo "Não foi encontrado o produto desejado!";
        // });

        // if ($product) {
        //     echo $product->product_name . " tem um preço de " . $product->price . "<br>";
        // }

        // $product = Product::findOrFail(120);
        // echo $product->product_name . " tem um preço de " . $product->price . "<br>";

        // $total_products = Product::count();
        // $product_max_price = Product::max("price");
        // $product_min_price = Product::min("price");
        // $product_avg_price = Product::avg("price");
        // $product_sum_price = Product::sum("price");

        // $results = [
        //     "total_products" => $total_products,
        //     "product_max_price" => $product_max_price,
        //     "product_min_price" => $product_min_price,
        //     "product_avg_price" => $product_avg_price,
        //     "product_sum_price" => $product_sum_price
        // ];

        // $this->showData($results);

        //Inserir novo produto na tabela products:
        //INSERT INTO products(product_name, price) VALUES("Novo Produto", 50):
        // $new_product = new Product();
        // $new_product->product_name = "Novo Produto";
        // $new_product->price = 50;
        // $new_product->save();

        // Product::create([
        //     "product_name" => "Novo Produto 02",
        //     "price" => 60
        // ]);

        // Product::insert([
        //     [
        //         "product_name" => "Produto 04",
        //         "price" => 40,
        //         "created_at" => Carbon::now(),
        //         "updated_at" => Carbon::now()
        //     ],

        //     [
        //         "product_name" => "Produto 05",
        //         "price" => 50,
        //         "created_at" => Carbon::now(),
        //         "updated_at" => Carbon::now()
        //     ],

        //     [
        //         "product_name" => "Produto 06",
        //         "price" => 60,
        //         "created_at" => Carbon::now(),
        //         "updated_at" => Carbon::now()
        //     ]
        // ]);

        //UPDATE:
        // $product = Product::find(10);
        // $product->product_name = "PRODUTO ALTERADO";
        // $product->price = 10;
        // $product->save();

        // Product::where("price", "<=", 10)
        //         ->update([
        //             "price" => 250
        //         ]);

        //Atualizar (se existir) ou criar:
        // Product::updateOrCreate(
        //     ["product_name" => "XAROPE"],
        //     ["price" => 25]
        // );

        //DELETE - hard delete e o soft delete:
        //hard delete:
        // $product = Product::find(10);
        // $product->delete();

        //Se quiser limpar tudo da tabela:
        // Product::truncate();

        // Product::destroy(1);
        // Product::destroy(1, 3, 5);
        // Product::destroy([2, 4, 6]);

        // Product::where("price", ">=", 70)->delete();

        //soft delete:
        // $product = Product::find(25);
        // $product->delete();

        //Recuperar produto com soft delete:
        $product = Product::withTrashed()->find(25);
        $product->restore();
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

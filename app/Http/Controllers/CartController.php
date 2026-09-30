<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get("cart", []);
        return view("cart", compact("cart"));
    }

    public function add($id)
    {
        $product = DB::table("products")->where("id", $id)->first();

        if (!$product) {
            return redirect()->back();
        }

        $cart = session()->get("cart", []);

        if (isset($cart[$id])) {
            $cart[$id]["quantity"]++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "quantity" => 1
            ];
        }

        session()->put("cart", $cart);
        return redirect()->back()->with("success", "Producto agregado al carrito");
    }

    public function clear()
    {
        session()->forget("cart");
        return redirect()->route("cart.index")->with("success", "Carrito vaciado");
    }

    public function checkout()
    {
        session()->forget("cart");
        return redirect()->route("cart.index")->with("success", "¡Gracias por tu compra en LANY\"S SOCKS!");
    }
};

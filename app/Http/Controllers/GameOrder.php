<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameOrder extends Controller
{
    // latezien cart

        public function index()
        {
            $cart = session()->get('cart', []); //get cart van session

            return view('basket', compact('cart'));
        }

        //game toevogen naaar cart

        public function add(Request $request)
        {
            $game = Game::findOrFail($request->id);

            $cart = session()->get('cart', []);

            if (isset($cart[$game->id])) {
                $cart[$game->id]['quantity']++;
            } else {
                $cart[$game->id] = [
                    'name' => $game->name,
                    'price' => $game->price,
                    'quantity' => 1
                ];
            }

            session()->put('cart', $cart);

            return redirect()->back();
        }

        //game verwijderen van cart

        public function remove($id)
        {
            $cart = session()->get('cart', []);

            unset($cart[$id]);

            session()->put('cart', $cart);

            return redirect()->back();
        }

        //games kopen

        public function buy()
        {
            $cart = session()->get('cart', []); //cart, [] - of cart of niks, maar niet fout

            if (empty($cart)) {
                return redirect()->back()->with('error', 'Uw winkelwage is leeg!');
            }

            session()->forget('cart');

            return redirect()->back()->with('success', 'Uw games grlukt gekocht!');
        }
    }

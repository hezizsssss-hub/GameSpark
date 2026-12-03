<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * latezien alle games en zoekfunctie
     */
    public function index(Request $request)
    {
        if (request()->is('admin')) {
            $games = Game::query()
                ->when($request->search, function ($query, $search) {
                    $query->where('name', 'LIKE', "%{$search}%");
                })
                ->paginate(6)
                ->withQueryString();

            return view('admin_panel', compact('games'));
        }

        $games = Game::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->paginate(6)
            ->withQueryString();

        return view('games', compact('games'));
    }

    /**
     * latezien details van games met $id
     */
    public function showdetails(Game $game)
    {
        return view('details', compact('game'));
    }

    /**
     * latezien pagina create
     */
    public function create()
    {
        return view('create');
    }

    /**
     * opslan niuwe game in db
     */
    public function store(Request $request)
    {
        $file = $request->file('img');
        $path = $file->store('images/games', 'public');

        $create = Game::create([
            'img' => $path,
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
        ]);



        return redirect()->route('admin');
    }

    /**
     * latezien form bewerking en zoek $id
     */
    public function edit(string $id)
    {
        $game = Game::findOrFail($id);

        return view('update', compact('game'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $game = Game::findOrfail($id);

        $file = $request->file('img');
        $path = $game->img;

        if($file !== null){
            $path = $file->store('images/games', 'public');
        }

        $game->update([
            'img' => $path,
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
        ]);

        return redirect()->route('admin');
    }

    /**
     * verwijderen game
     */
    public function destroy(string $id)
    {
        $game = Game::findOrfail($id);
        $game->delete();

        return redirect()->route('admin');
    }
}

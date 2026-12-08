<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        return response()->json($request->user()->books);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'pages' => 'required|integer|min:1',
            'is_finished' => 'boolean',
        ]);

        $book = $request->user()->books()->create($validated);

        return response()->json($book, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
        return $book;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //
        $validated = $request->validate([
            'title'       => 'sometimes|required|string',
        'author'      => 'sometimes|required|string',
        'pages'       => 'sometimes|required|integer|min:1',
        'is_finished' => 'sometimes|boolean',
        ]);
        $book->update($validated);
        return $book;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
    }
}

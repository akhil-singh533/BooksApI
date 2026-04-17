<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Log;

class BookController extends Controller
{
    public function store(Request $req)
    {
        $req->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'published_date' => 'required|date'
        ]);

        try {
            $book = Book::create($req->only([
                'title','author','price','published_date'
            ]));

            return response()->json([
                'status' => true,
                'data' => $book
            ], 201);

        } catch (\Exception $e) {
            Log::error('Store Book Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'msg' => 'failed to create book'
            ], 500);
        }
    }

    public function index(Request $req)
    {
        try {
            $q = Book::where('_deleted', 0);

            if ($req->search) {
                $q->where(function($query) use ($req) {
                    $query->where('title', 'like', "%{$req->search}%")
                          ->orWhere('author', 'like', "%{$req->search}%");
                });
            }

            $books = $q->paginate(10);

            return response()->json([
                'status' => true,
                'data' => $books
            ]);

        } catch (\Exception $e) {
            Log::error('Fetch Books Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'msg' => 'failed to fetch books'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $book = Book::where('id',$id)
                        ->where('_deleted',0)
                        ->first();

            if (!$book) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Book not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'data' => $book
            ]);

        } catch (\Exception $e) {
            Log::error('Show Book Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'msg' => 'error fetching book'
            ], 500);
        }
    }

    public function update(Request $req, $id)
    {
        $req->validate([
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'published_date' => 'sometimes|date'
        ]);

        try {
            $book = Book::where('id',$id)
                        ->where('_deleted',0)
                        ->first();

            if (!$book) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Book not found'
                ], 404);
            }

            $book->update($req->only([
                'title','author','price','published_date'
            ]));

            return response()->json([
                'status' => true,
                'data' => $book
            ]);

        } catch (\Exception $e) {
            Log::error('Update Book Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'msg' => 'failed to update book'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $book = Book::where('id',$id)
                        ->where('_deleted',0)
                        ->first();

            if (!$book) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Book not found'
                ], 404);
            }

            $book->_deleted = 1;
            $book->save();

            return response()->json([
                'status' => true,
                'msg' => 'deleted'
            ]);

        } catch (\Exception $e) {
            Log::error('Delete Book Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'msg' => 'failed to delete'
            ], 500);
        }
    }
}
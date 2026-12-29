<?php

namespace App\Services;

use App\Models\CodingLanguage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
class CodingLanguageService
{

    public function all()
    {
        $languages = CodingLanguage::with('book')->orderBy('id', 'desc')->get();
        return  $languages;
    }
     public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator
        {
            $query = CodingLanguage::latest();
            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('language_name', 'like', "%{$search}%");

                });
            }

            return $query->paginate($perPage)->withQueryString();
        }
    public function create(array $data)
    {
        $languages = CodingLanguage::create([
            'book_id' => $data['book_id'],
            'language_name' => $data['language_name'],
        ]);

        return response()->json([
            'message' => 'language created successfully',
            'data' => $languages,
        ], 201);
    }

    public function find(int $id)
    {
        return CodingLanguage::find($id);
    }

    public function edit(int $id, array $data)
    {
        $languages = CodingLanguage::findOrFail($id);
        $languages->update([
            'book_id' => $data['book_id'],
            'language_name' => $data['language_name'],
        ]);
        return response()->json([
            'message' => 'languages updated successfully',
            'data' => $languages,
        ], 200);
    }
    public function delete(int $id){
            $language = CodingLanguage::findOrFail($id);
           return $language->delete();
        }

}

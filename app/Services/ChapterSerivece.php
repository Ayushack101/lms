<?php

namespace App\Services;

use App\Models\Chapter;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ChapterSerivece
{
    /**
     * Create a new class instance.
     */

        public function all()
        {
            return Chapter::with('book')->orderBy('id', 'asc')->get();
        }
        public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = Chapter::latest();

        // if ($search) {
        //     $query->where(function ($query) use ($search) {
        //         $query->where('content_name', 'like', "%{$search}%")
        //             ->orWhere('allow', 'like', "%{$search}%");
        //     });
        // }

        return $query->paginate($perPage)->withQueryString();
    }
        public function create(array $data){
            $chapters = Chapter::create([
                        'book_id' => $data['book_id'],
                        'chapter_position' => $data['chapter_position'],
                        'chapter_name' => $data['chapter_name'],
                    ]);

                    return response()->json([
                    'message' => 'Chapters created successfully',
                    'data' => $chapters,
                    ], 201);
        }
         public function find(int $id){
             return Chapter::find($id);
         }
        public function edit(int $id, array $data){
              $chapters = Chapter::findOrFail($id);
            $chapters->update([
                'book_id' => $data['book_id'],
                'chapter_position' => $data['chapter_position'],
                'chapter_name' => $data['chapter_name'],
            ]);
            return response()->json([
                'message' => 'Chapters updated successfully',
                'data' => $chapters,
            ], 200);
        }

        public function delete(int $id){
            $chapters = Chapter::findOrFail($id);
           return $chapters->delete();
        }
    }


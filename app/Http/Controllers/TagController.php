<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Http\Resources\TagResource;
use App\Services\CsvParserService;
use App\Services\TagService;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function __construct(protected TagService $tagService)
    {}

    public function index()
    {
        return $this->successResponse(
            TagResource::collection($this->tagService->getAllTags()),
            'Tags retrieved successfully'
        );
    }
    public function store(StoreTagRequest $request)
    {
        $data = $request->validated();

        $tag = $this->tagService->createTag($data);

        return $this->createResponse(
            new TagResource($tag),
            'Tag created successfully'
        );
    }

    public function import(Request $request , CsvParserService $csvParser)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240'
        ]);

        $filePath = $request->file('file')->getRealPath();
        $chunkSize = 500;
        $records = [];
        $totalImported = 0;

        DB::beginTransaction();

        try
        {
            foreach($csvParser->readCsvLineByLine($filePath) as $row) {
                if (!isset($row['name'])) {
                    throw new \Exception('The CSV file must contain a "name" column.');
                }

                $records[] = [
                    'name' => $row['name'] , 
                    'slug' => Str::slug($row['name']) ,
                    'created_at' => now(),
                    'updated_at' => now()
                ];

                if (count($records) === $chunkSize) {
                    // Tag::insert($records); 
                    DB::table('tags')->insert($records); // we use Db (Query Builder) to enhance performance for bulk insert
                    $totalImported += count($records);
                    $records = [];
                }
            }

            if (count($records) > 0 ) {
                DB::table('tags')->insert($records);
                $totalImported += count($records);
            }

            DB::commit();
            return $this->successResponse(
                null ,
                "Successfully imported {$totalImported} tags." , 201
            );

        }
        catch(\Exception $e)
        {
            DB::rollBack();
            return $this->errorResponse(
                "Error importing tags: " . $e->getMessage() , 500
            );
        }
    }
}

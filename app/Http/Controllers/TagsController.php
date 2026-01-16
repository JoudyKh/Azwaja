<?php

namespace App\Http\Controllers;

use App\Http\Resources\Blog\TagResource;
use App\Models\Tags;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $search = $request->input('search');
        $type = $request->input('type');

        $tags = Tags::where('name', 'like', "%$search%")
            ->when(in_array($type, ['tag', 'keyword']), function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->get();

        return success(TagResource::collection($tags));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = [

            'tag' => [
                'ar' => $request->title_ar,
                'en' => $request->title_en,
            ],
            'slug' => [
                'ar' => Str::slug($request->title_ar),
                'en' => Str::slug($request->title_en)
            ],
        ];
        return Tags::create($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tags $tags)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tags $tags)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tags $tags)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tags $tags)
    {
        //
    }
}

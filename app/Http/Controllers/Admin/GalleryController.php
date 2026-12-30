<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\StoreGalleryRequest;
use App\Http\Requests\Admin\UpdateGalleryRequest;
use Intervention\Image\Facades\Image;


class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $gallerys = Gallery::all();

        return view('admin.gallery.index', compact('gallerys'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.gallery.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreGalleryRequest $request)
    {
       $request->validate([
        'photo.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

       if ($request->hasFile('photo')) {

    foreach ($request->file('photo') as $file) {

        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

        // Save Original
        $original = Image::make($file);
        $original->save(public_path('Images/original/'.$filename), 90);

        // Save Thumbnail
        $thumb = Image::make($file);
        $thumb->fit(300, 300);
        $thumb->save(public_path('Images/thumbnail/'.$filename), 80);

        // Save to database
        Gallery::create([
            'photo' => $filename
        ]);
    }
}

        return redirect()->route('admin.gallery.index')->with('message', 'Record added successfully');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\Http\Response
     */
    public function show(Gallery $gallery)
    {
        return view('admin.gallery.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\Http\Response
     */
    public function edit(Gallery $gallery)
    {
         return view('admin.gallery.edit', compact('gallery'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateGalleryRequest $request, Gallery $gallery)
    {
        $data_array=$request->except('photo');

        if($request->file('photo')){
            $file= $request->file('photo');
            $filename = rand() . '.' . $file->getClientOriginalExtension(); // renameing image
            $file-> move(public_path('/Images'), $filename);
            $data_array['photo']= $filename;
        }

        $gallery->update($data_array);
        return redirect()->route('admin.gallery.index')->with('message', 'Record updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\Http\Response
     */
    public function destroy(Gallery $gallery)
    {
         $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('message', 'gallery record deleted successfully');

    }

     /**
     * Delete all selected events at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        Gallery::whereIn('id', request('ids'))->delete();

        return response()->noContent();
    }

     /**
     * List of trashed ertries
     * works if the softdelete is enabled.
     *
     * @return Response
     */
    public function trashed()
    {
        $gallerys = Gallery::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate();;

        return view(
            "admin.gallery.trash",
            compact('gallerys')
        );
    }

    /**
     * Restore a soft deleted entry.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function restore($id)
    {
        $gallery = Gallery::withTrashed()->find($id);
        $gallery->restore();

        return redirect()->route('admin.gallery.index')->with('message', 'Record restored successfully');
    }
}

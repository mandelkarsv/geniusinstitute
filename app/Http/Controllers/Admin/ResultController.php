<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\StoreResultRequest;
use App\Http\Requests\Admin\UpdateResultRequest;


class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $results = Result::all();

        return view('admin.result.index', compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.result.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreResultRequest $request)
    {
        
        $data_array=$request->except('file');

        if($request->file('file')){
            $file= $request->file('file');
            $filename = rand() . '.' . $file->getClientOriginalExtension(); // renameing image
            $file-> move(public_path('/Files'), $filename);
            $data_array['file']= $filename;
        }
      
        $result = Result::create($data_array);

        return redirect()->route('admin.result.index')->with('message', 'Record added successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Result  $result
     * @return \Illuminate\Http\Response
     */
    public function show(Result $result)
    {
        return view('admin.result.show', compact('result'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Result  $result
     * @return \Illuminate\Http\Response
     */
    public function edit(Result $result)
    {
        return view('admin.result.edit', compact('result'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Result  $result
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateResultRequest $request, Result $result)
    {
        $data_array=$request->except('file');

        if($request->file('file')){
            $file= $request->file('file');
            $filename = rand() . '.' . $file->getClientOriginalExtension(); // renameing image
            $file-> move(public_path('/Files'), $filename);
            $data_array['file']= $filename;
        }

        $result->update($data_array);

        return redirect()->route('admin.result.index')->with('message', 'Record updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Result  $result
     * @return \Illuminate\Http\Response
     */
    public function destroy(Result $result)
    {
        $result->delete();

        return redirect()->route('admin.result.index')->with('message', 'Record deleted successfully');
    }

    /**
     * Show the application  for result details.
     *
     * @return \Illuminate\Http\Response
     */
    public function resultDetail($id)
    {
        $result = Result::findorfail($id);

        return view('frontend.pages.result-details', compact('result'));
    }

     /**
     * Delete all selected staff categories at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        Result::whereIn('id', request('ids'))->delete();

        return response()->noContent();
    }
}

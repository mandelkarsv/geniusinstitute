<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Storage;
use App\Models\Result;
use App\Models\Gallery;
use Illuminate\Support\Facades\Response;
class FrontendController extends Controller
{
     /**
     * Show the application home page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       
        return view('frontend.pages.index');

    }

    /**
     * Show the application about us.
     *
     * @return \Illuminate\Http\Response
     */
    public function about()
    {
        return view('frontend.pages.aboutus');
    }

     /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function visionmission()
    {
        return view('frontend.pages.vision-and-mission');
    }

     /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function directordesk()
    {
        return view('frontend.pages.director-desk');
    }

    /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function iitjee()
    {
        return view('frontend.pages.iitjee');
    }

    /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function neetug()
    {
        return view('frontend.pages.neetug');
    }

    /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function mhtcet()
    {
        return view('frontend.pages.mhtcet');
    }

    /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function stateboard()
    {
        return view('frontend.pages.stateboard');
    }

    /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function foundation()
    {
        return view('frontend.pages.foundationcourse');
    }

    /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function result()
    {
        $results = Result::all();
        return view('frontend.pages.result', compact('results'));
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
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function blog()
    {
        return view('frontend.pages.blog');
    }

     /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function gallery()
    {
        $galleries = Gallery::latest('id')->paginate(12);
        return view('frontend.pages.gallery', compact('galleries'));
    }

     /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function admission()
    {
        return view('frontend.pages.admission');
    }

     /**
     * Show the application contact us.
     *
     * @return \Illuminate\Http\Response
     */
    public function contact()
    {
        return view('frontend.pages.contactus');
    }

    
}

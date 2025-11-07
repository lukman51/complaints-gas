<?php

namespace App\Http\Controllers;

use App\Models\Home;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('index');
    
    }
    public function about()
    {
        return view('about');
    
    }
    public function contact()
    {
        return view('contact');
    
    }

    public function admin()
{
    $homes = \App\Models\Home::latest()->get();
    return view('admin', compact('homes'));
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $home = new Home();
        $home->name = $request->input('name');
        $home->phone = $request->input('phone');
        $home->email = $request->input('email');
        $home->location = $request->input('location');
        $home->type = $request->input('type');
        $home->message = $request->input('message');
        $home->status = 'New';
        $home->save();
        return redirect()->back()->with('success', 'Your inquiry has been submitted successfully!');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Home  $home
     * @return \Illuminate\Http\Response
     */
    public function show(Home $home)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Home  $home
     * @return \Illuminate\Http\Response
     */
   public function edit($id)
{
    $home = Home::find($id);
    return view('edit', compact('home'));
}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Home  $home
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request, $id)
{
    $home = Home::findOrFail($id);
    $home->name = $request->input('name');
    $home->phone = $request->input('phone');
    $home->email = $request->input('email');
    $home->location = $request->input('location');
    $home->type = $request->input('type');
    $home->message = $request->input('message');
    $home->status = $request->input('status');
    $home->save();

    return redirect()->route('admin')->with('success', 'Inquiry updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Home  $home
     * @return \Illuminate\Http\Response
     */
   public function destroy($id)
{
    $home = Home::findOrFail($id);
    $home->delete();

    return redirect()->route('admin')->with('success', 'Inquiry deleted successfully!');
}
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
{
    return view('user.home');

}

  public function about()
{
    return view('user.about');

}

public function service()
{
    return view('user.service');

}

public function events()
{
    return view('user.events');

}

public function menu()
{
    return view('user.menu');

}

public function booking()
{
    return view('user.booking');

}

public function blog()
{
    return view('user.blog');

}


public function team()
{
    return view('user.team');

}




public function testimonial()
{
    return view('user.testimonial');

}






















}

<?php
namespace App\Http\Controllers;
use Inertia\Inertia;
class MovieController extends Controller
{
    public function index()
    {
        return Inertia::render('Movies/Index');
    }
}

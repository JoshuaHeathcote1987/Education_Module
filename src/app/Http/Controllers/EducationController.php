<?php

namespace Education\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class EducationController extends Controller
{
    public function index()
    {
        return Inertia::render('education/education/index');
    }
}
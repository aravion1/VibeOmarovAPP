<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;
use App\Models\Review;
use App\Models\Property;

class AdminController extends Controller
{
    public function dashboard()
    {
        $newConsultationsCount = Consultation::where('processed', false)->count();
        $newReviewsCount = Review::where('is_approved', false)->count();
        $propertiesCount = Property::count();

        return view('admin.dashboard', compact(
            'newConsultationsCount',
            'newReviewsCount',
            'propertiesCount'
        ));
    }
}
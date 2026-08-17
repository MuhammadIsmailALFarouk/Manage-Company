<?php


namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class DetailCompanyController extends Controller
{
    public function show($id){
        $data = Company::findOrFail($id);
        return view('detailcompany',compact('data'));
    }   
    
}
<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;


class CompanyController extends Controller
{
    public function show(Request $request){
        $query = Company::latest();
        if($request->filled('search')){
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        $companies = $query->paginate(10)->withQueryString();
        return view('dashboard',compact('companies'));
    }

    public function destroy($id){
        $companies = Company::findOrFail($id);
        $companies->delete();

        
         return redirect()->route('list-company');

    }
   
    
}

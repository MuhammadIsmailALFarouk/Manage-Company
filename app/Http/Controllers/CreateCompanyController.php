<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CreateCompanyController extends Controller
{
    public function create(){
        return view('addcompany');
    }
    public function store(Request $request){
        $fullPhoneNumber = '+' . $request->input('code-phone') . $request->input('phone') ;
        $slug = Str::slug($request->input('name'));
        
        $request->validate([
        'name' => 'required|string|max:255',
        'industry' => 'required|string|max:255',
        'email' => 'required|email|unique:companies,email',
        'phone' => 'required|string|max:12',
        'website' => 'required|url',
        'city' => 'required|string|max:255',
        'country' => 'required|string|max:255',
        'status' => 'required|in:active,inactive',
        ]);
        
        
        // ngambil data selain phone
        $data = $request->except(['phone','slug']);
        $data['phone'] = $fullPhoneNumber;
        $data['slug'] = $slug;

        Company::create($data);
        
        return redirect()->route('list-company')->with('succes','Data Berhasil Di Tambahkan');

    }
}

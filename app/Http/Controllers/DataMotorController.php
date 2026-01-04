<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataMotor;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ImageHelper;

class DataMotorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
{
    $search = $request->search;

    $index = DataMotor::when($search, function ($query) use ($search) {
        $query->where('namamotor', 'like', "%{$search}%")
              ->orWhere('jenis', 'like', "%{$search}%");
    })
    ->orderBy('created_at', 'desc')
    ->get();

    return view('backend.v_data_motor.index', [
        'judul' => 'Data Motor',
        'index' => $index
    ]);
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_data_motor.create' , [
            'judul' => 'DataMotor',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'nama' => 'required|max:255',
    //         'email' => 'required|max:255|email|unique:DataMotor',
    //         'role' => 'required',
    //         'hp' => 'required|min:10|max:13',
    //         'password' => 'required|min:4',
    //         ]);
    //     $validatedData['status'] = 1;

    //     // Password kombinasi
    //     $password = $request->input('password');
    //     $pattern = '/^(?=.[a-z])(?=.[A-Z])(?=.\d)(?=.[\W_]).+$/';
    //     // huruf kecil ([a-z]), huruf besar ([A-Z]), angka (\d), dan simbol karakter (non-alphanumeric)

    //     if (preg_match($pattern, $password)) {
    //         $validatedData['password'] = Hash::make($validatedData['password']);
    //         DataMotor::create($validatedData, $messages);

    //         return redirect()->route('backend.DataMotor.index')->with('success', 'Data berhasil tersimpan');
    //     } else {
    //         return redirect()->back()->withErrors([
    //             'password' => 'Password harus terdiri dari kombinasi huruf besar, huruf kecil, angka, dan simbol karakter.'
    //         ]);
    //     }

    // }


    public function store(Request $request)
{
    $request->validate([
        'namamotor' => 'required',
        'jenis' => 'required',
        'harga' => 'required',
        
    ]);

    DataMotor::create([
        'namamotor' => $request->namamotor,
        'jenis' => $request->jenis,
        'harga' => $request->harga,
        
    ]);

    return redirect()->route('backend.data_motor.index')
           ->with('success', 'DataMotor berhasil ditambahkan!');
}




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $DataMotor = DataMotor::findOrFail($id);
        return view('backend.v_data_motor.edit' , [
            'judul' => 'Edit Data Admin' ,
            'edit' => $DataMotor
        ]);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        $dataMotor = DataMotor::findOrFail($id);

        $validated = $request->validate([
            'namamotor'   => 'required|max:255',
            'jenis'   => 'required|max:255',
            'harga'   => 'required|numeric',
            
        ]);


        $dataMotor->update($validated);

        return redirect()->route('backend.data_motor.index')
                        ->with('success', 'Data berhasil diperbaharui');
    }


    // public function update(Request $request, string $id)
    // {
    //     $DataMotor = DataMotor::findOrFail($id);
    //     $rules = [
    //         'nama' => 'required|max:255',
    //         'email' => 'required|max:255|email|unique:DataMotor,email,' . $DataMotor->id,
    //         'role' => 'required',
    //         'hp' => 'required|min:10|max:13',
    //         'password' => 'required|min:10',
    //         'status' => 'required|boolean',
    //     ];

    //     if ($request->email != $DataMotor->email) {
    //         $rules['email'] = 'required|max:255|email|unique:DataMotor';
    //     }
    //     $validatedData = $request->validate($rules);
    //     $DataMotor->update($validatedData);

    //     return redirect()->route('backend.DataMotor.index')->with('Success' , 'Data berhasil diperbaharui');
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $DataMotor = DataMotor::findOrFail($id);
        $DataMotor->delete();
        return redirect()->route('backend.data_motor.index')->with('success' , 'Data Berhasil dihapus');
    }
}
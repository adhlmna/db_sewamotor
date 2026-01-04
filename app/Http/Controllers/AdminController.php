<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = User::orderBy('id', 'desc')->get();
        return view('backend.v_user.index', [
            'judul' => 'Data User',
            'index' => $admin ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {        
       return view('backend.v_user.create', [
            'judul' => 'Tambah Admin'
]); 
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
{
    $validatedData = $request->validate([
        'nama' => 'required|max:255',
        'email' => 'required|max:255',
        'hp' => 'required|min:10|max:13',
        'password' => 'required|min:4',
        'role' => 'required',
        'status' => 'required',
    ]);

    User::create([
        'nama' => $validatedData['nama'],
        'email' => $validatedData['email'],
        'hp' => $validatedData['hp'],
        'password' => bcrypt($validatedData['password']), // encrypt
        'role' => $validatedData['role'],
        'status' => $validatedData['status'],
    ]);

    return redirect()->route('backend.user.index');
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
         $user = User::find($id); // Sama seperti Anggota::find($id)
        return view('backend.v_user.edit', [
        'judul' => 'Ubah User',
        'edit' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    // Ambil user berdasarkan ID
    $user = User::findOrFail($id);

    // Validasi data
    $validatedData = $request->validate([
        'nama' => 'required|max:255',
        'email' => 'required|email|max:255|unique:user,email,' . $id,
        'hp' => 'required|min:10|max:13',
        'password' => 'nullable|min:4',
        'role' => 'required|in:0,1',
        'status' => 'required|in:0,1',
    ]);

    // Kalau password diisi, update; kalau tidak, biarkan
    if (!empty($validatedData['password'])) {
        $validatedData['password'] = bcrypt($validatedData['password']);
    } else {
        unset($validatedData['password']);
    }

    // Update langsung
    $user->update($validatedData);

    return redirect()->route('backend.user.index')
                     ->with('success', 'Data user berhasil diperbarui.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
     $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('backend.user.index')
                     ->with('success', 'Data user berhasil dihapus.');
    }
}
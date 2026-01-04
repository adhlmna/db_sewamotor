<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ImageHelper;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $search = $request->search;

    $index = User::when($search, function ($query) use ($search) {
        $query->where('nama', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
    })
    ->orderBy('created_at', 'desc')
    ->get();

    return view('backend.v_user.index', [
        'judul' => 'Data User',
        'index' => $index
    ]);
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_user.create' , [
            'judul' => 'Tambah user',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'nama' => 'required|max:255',
    //         'email' => 'required|max:255|email|unique:user',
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
    //         User::create($validatedData, $messages);

    //         return redirect()->route('backend.user.index')->with('success', 'Data berhasil tersimpan');
    //     } else {
    //         return redirect()->back()->withErrors([
    //             'password' => 'Password harus terdiri dari kombinasi huruf besar, huruf kecil, angka, dan simbol karakter.'
    //         ]);
    //     }

    // }


    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'email' => 'required|email',
        'role' => 'required',
        'hp' => 'required|min:5',
        'password' => 'required|min:4',
        'status' => 'required'
    ]);

    User::create([
        'nama' => $request->nama,
        'email' => $request->email,
        'role' => $request->role,
        'hp' => $request->hp,
        'status' => $request->status,
        'password' => bcrypt($request->password),
    ]);

    return redirect()->route('backend.user.index')
           ->with('success', 'User berhasil ditambahkan!');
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
        $user = User::findOrFail($id);
        return view('backend.v_user.edit' , [
            'judul' => 'Edit Data Admin' ,
            'edit' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'nama'   => 'required|max:255',
            'email'  => 'required|email|unique:user,email,' . $user->id,
            'role'   => 'required',
            'hp'     => 'required|min:10|max:13',
            'status' => 'required|in:0,1',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'min:4';
        }

        $data = $request->validate($rules);

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('backend.user.index')
                        ->with('success', 'Data berhasil diperbaharui');
    }


    // public function update(Request $request, string $id)
    // {
    //     $user = User::findOrFail($id);
    //     $rules = [
    //         'nama' => 'required|max:255',
    //         'email' => 'required|max:255|email|unique:user,email,' . $user->id,
    //         'role' => 'required',
    //         'hp' => 'required|min:10|max:13',
    //         'password' => 'required|min:10',
    //         'status' => 'required|boolean',
    //     ];

    //     if ($request->email != $user->email) {
    //         $rules['email'] = 'required|max:255|email|unique:user';
    //     }
    //     $validatedData = $request->validate($rules);
    //     $user->update($validatedData);

    //     return redirect()->route('backend.user.index')->with('Success' , 'Data berhasil diperbaharui');
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('backend.user.index')->with('success' , 'Data Berhasil dihapus');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data staff dan diurutkan dari id terbesar (terbaru)
        $ar_staff = Staff::orderBy('id', 'desc')->get();
        return view('staff.index', compact('ar_staff'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menyediakan data array untuk opsi dropdown gender di form
        $ar_gender = ['L', 'P'];
        return view('staff.form', compact('ar_gender'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Form
        $request->validate([
            'nip' => 'required|unique:staff|max:3',
            'nama' => 'required|max:50',
            'gender' => 'required',
            'alamat' => 'required',
            'email' => 'required|unique:staff|max:50',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:9000',
        ]);

        // 2. Set foto default jika tidak ada file foto yang diupload
        $foto = 'profile.jpg';

        // 3. Jika user mengupload file foto, simpan ke storage public
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('staff', 'public');
        }

        // 4. Daftarkan data ke database menggunakan Model Staff
        Staff::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'foto' => $foto,
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Menampilkan detail informasi satu orang staff berdasarkan ID
        $row = Staff::find($id);
        return view('staff.show', compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Mengambil data lama staff yang mau diedit untuk ditampilkan di form
        $ar_gender = ['L', 'P'];
        $row = Staff::find($id);
        return view('staff.form_edit', compact('row', 'ar_gender'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        // 1. Validasi Input (Abaikan keunikan data milik ID ini sendiri agar tidak bentrok saat update)
        $request->validate([
            'nip' => 'required|max:3|unique:staff,nip,' . $staff->id,
            'nama' => 'required|max:50',
            'gender' => 'required',
            'alamat' => 'required',
            'email' => 'required|max:50|unique:staff,email,' . $staff->id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:9000',
        ]);

        // 2. Gunakan nama foto yang lama sebagai cadangan awal
        $foto = $staff->foto;

        // 3. Jika user mengganti dengan file foto baru, proses simpan
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('staff', 'public');
        }

        // 4. Update perubahan ke database
        $staff->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'foto' => $foto,
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Staff $staff)
    {
        // Menghapus data staff terpilih
        $staff->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Staff deleted successfully.');
    }
}
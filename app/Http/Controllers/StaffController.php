<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;

class StaffController extends Controller
{
    /**
     * Menampilkan daftar semua staff.
     */
    public function index() 
    {
        // Menyusun array untuk judul/header tabel di view index
        $ar_judul = ['No', 'NIP', 'Nama', 'Gender', 'Alamat', 'Email', 'Foto', 'Aksi']; 
        
        // Mengambil semua data staff diurutkan dari yang terbaru
        $ar_staff = Staff::orderBy('id', 'desc')->get();
        
        return view('staff.index', compact('ar_staff', 'ar_judul'));
    }

    /**
     * Menampilkan form untuk membuat staff baru.
     */
    public function create()
    {
        $ar_gender = ['L', 'P'];
        
        return view('staff.form', compact('ar_gender'));
    }

    /**
     * Menyimpan data staff baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip'    => 'required|unique:staff|max:3',
            'nama'   => 'required|max:50',
            'gender' => 'required',
            'alamat' => 'required',
            'email'  => 'required|unique:staff|max:50',
            'foto'   => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|min:2|max:9000',
        ]);

        Staff::create([
            'nip'    => $request->nip,
            'nama'   => $request->nama,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email'  => $request->email,
            'foto'   => $request->foto, 
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff created successfully.');
    }

    /**
     * Menampilkan detail informasi satu staff.
     */
    public function show(Staff $staff)
    {
        return view('staff.show', compact('staff'));
    }

    /**
     * Menampilkan form edit untuk satu staff.
     */
    public function edit(Staff $staff)
    {
        $ar_gender = ['L', 'P'];
        
        return view('staff.form_edit', compact('staff', 'ar_gender'));
    }

    /**
     * Memperbarui data staff di database.
     */
    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'nip'    => 'required|max:3|unique:staff,nip,' . $staff->id,
            'nama'   => 'required|max:50',
            'gender' => 'required',
            'alamat' => 'required',
            'email'  => 'required|max:50|unique:staff,email,' . $staff->id,
        ]);

        $staff->update([
            'nip'    => $request->nip,
            'nama'   => $request->nama,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email'  => $request->email,
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff updated successfully');
    }

    /**
     * Menghapus data staff dari database.
     */
    public function destroy(Staff $staff)
    {
        $staff->delete();
        
        return redirect()->route('staff.index')
            ->with('success', 'Staff deleted successfully');
    }
}
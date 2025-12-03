<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EmployeeClientController extends Controller
{
    private $api = "http://127.0.0.1:8000/api";

    // ---------------------------
    // LIST KARYAWAN
    // ---------------------------
    public function index()
    {
        if (!session('token')) {
            return redirect('/login');
        }

        $response = Http::withToken(session('token'))->get("$this->api/employees");

        return view('karyawan.manage-karyawan', [
            'employees' => $response->json()
        ]);
    }

    // ---------------------------
    // FORM TAMBAH
    // ---------------------------
    public function create()
    {
        if (!session('token')) return redirect('/login');

        return view('karyawan.add-karyawan');
    }

    // PROSES TAMBAH
    public function store(Request $request)
    {
        $response = Http::withToken(session('token'))->post("$this->api/employees", $request->all());

        if ($response->failed()) {
            return back()->with('error', $response->json());
        }

        return redirect('/employees')->with('success', 'Karyawan berhasil ditambahkan');
    }

    // ---------------------------
    // FORM EDIT
    // ---------------------------
    public function edit($id)
    {
        if (!session('token')) return redirect('/login');

        $response = Http::withToken(session('token'))->get("$this->api/employees/$id");

        return view('karyawan.edit-karyawan', [
            'employee' => $response->json()
        ]);
    }

    // PROSES UPDATE
    public function update(Request $request, $id)
    {
        $response = Http::withToken(session('token'))->put("$this->api/employees/$id", $request->all());

        if ($response->failed()) {
            return back()->with('error', $response->json());
        }

        return redirect('/employees')->with('success', 'Karyawan berhasil diperbarui');
    }

    // ---------------------------
    // HAPUS
    // ---------------------------
    public function destroy($id)
    {
        Http::withToken(session('token'))->delete("$this->api/employees/$id");

        return redirect('/employees')->with('success', 'Karyawan berhasil dihapus');
    }

    public function logs(){
        if (!session('token')) {
            return redirect('/login');
        }

        $response = Http::withToken(session('token'))->get("$this->api/logs");

        return view('logs.index', [
            'logs' => $response->json()
        ]);
    }
}

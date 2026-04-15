<?php

namespace App\Http\Controllers;

use App\Exports\AccountssExport;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;



class AccountController extends Controller
{
    public function index()
    {
        $roleUserLogin = Auth::user()->role;
        $accounts = Account::all();

        $type = ($roleUserLogin == 1) ? '1' : '2';

        return view('admin.account.index', compact('accounts', 'type'));
    }

    public function create()
    {
        return view('admin.account.create');
    }

    /**
     * Store: Menambah data baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:accounts,email',
            'role' => 'required'
        ]);

        $prefix = substr($request->email, 0, 4);
        $count = Account::count() + 1;
        $passwordPlain = $prefix . $count;

        Account::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($passwordPlain),
        ]);

        $type = ($request->role == 1) ? '1' : '2';

        return redirect()->route('admin.account.index')
            ->with('success', 'Akun berhasil dibuat!')
            ->with('generated_password', $passwordPlain);
    }

    public function resetpassword($id)
    {
        $user = Account::findOrFail($id);
        $emailPart = substr($user->email, 0, 4);
        $newPassword = $emailPart . $user->id;

        $user->update([
            'password' => Hash::make($newPassword)
        ]);

        return redirect()->back()->with('reset_success', "Password berhasil direset menjadi: " . $newPassword);
    }

    public function edit(string $id)
    {
        $account = Account::findOrFail($id);
        return view('admin.account.edit', compact('account'));
    }

    /**
     * Update: Mengubah data yang sudah ada
     */
    public function update(Request $request, string $id)
    {
        $account = Account::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:accounts,email,' . $id,
            'role' => 'required',
            'new_password' => 'nullable|min:5',
        ]);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role
        ];

        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->new_password);
        }

        $account->update($data);

        return redirect()->route('admin.account.index')->with('success', 'Data berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $account = Account::findOrFail($id);
        $account->delete();
        return redirect()->route('admin.account.index')->with('success', 'Data berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new AccountssExport, 'data-account.xlsx');
    }
}

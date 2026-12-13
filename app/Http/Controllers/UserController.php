<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    public function index() {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:owner,staff,customer',
            'phone' => 'nullable|string|max:20',
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }
    public function destroy(User $user) {
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
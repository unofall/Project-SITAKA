<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    private function checkAccess(Request $request): void
    {
        abort_unless($request->user() && $request->user()->role === 'super_admin' && (int) $request->user()->status === 1, 403);
    }

    // Menampilkan seluruh data user
    public function index(Request $request)
    {
        $this->checkAccess($request);

        $users = User::query()->select('id', 'name', 'email', 'phone', 'role', 'status')->latest('id')->get();

        return view('super-admin.user.index', compact('users'));
    }

    public function ubahStatus(Request $request, $id)
    {
        $this->checkAccess($request);

        $user = User::findOrFail($id);

        // Mencegah perubahan status akun sendiri
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun sendiri.');
        }

        $validated = $request->validate([
            'status' => 'required|in:0,1',
        ]);

        $user->status = (int) $validated['status'];
        $user->save();

        return redirect('/super-admin/data-user')->with('success', $user->status == 1 ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.');
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);

        // Mencegah penghapusan akun sendiri
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        try {
            $user->delete();

            return redirect('/super-admin/data-user')->with('success', 'Data User berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                return back()->with('error', 'User masih terhubung dengan data lain.');
            }

            throw $e;
        }
    }
}

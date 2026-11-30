<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    private function checkAccess(Request $request): void
    {
        abort_unless(
            $request->user()
            && $request->user()->role === 'super_admin'
            && (int) $request->user()->status === 1,
            403
        );
    }

    public function index(Request $request)
    {
        $this->checkAccess($request);

        $users = User::query()
            ->select('id', 'name', 'email', 'phone', 'role', 'status')
            ->latest('id')
            ->get();

        return view('super-admin.user.index', compact('users'));
    }

    public function ubahStatus(Request $request, $id)
    {
        $this->checkAccess($request);

        if ((string) $request->user()->id === (string) $id) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun sendiri.');
        }

        $validated = $request->validate([
            'status' => 'required|in:0,1',
        ]);

        $status = (int) $validated['status'];

        DB::transaction(function () use ($id, $status) {
            $user = User::lockForUpdate()->findOrFail($id);
            $user->status = $status;
            $user->save();

            if ($user->role === 'guru') {
                Guru::where('user_id', $user->id)->update([
                    'status' => $status === 1 ? 'aktif' : 'nonaktif',
                ]);
            }
        });

        return back()->with('success', $status === 1
            ? 'Akun berhasil diaktifkan.'
            : 'Akun berhasil dinonaktifkan.');
    }

    // Kompatibilitas dengan nama method pada route lama.
    public function toggleStatus(Request $request, $id)
    {
        return $this->ubahStatus($request, $id);
    }

    public function delete($id)
    {
        $request = request();
        $this->checkAccess($request);
        $user = User::findOrFail($id);

        if ((string) $request->user()->id === (string) $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Lindungi profil akademik, termasuk jika FK aktual memakai cascade.
        if (Guru::where('user_id', $user->id)->exists()
            || Siswa::where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Akun masih terhubung dengan profil guru atau siswa. Silakan nonaktifkan akun.');
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                return back()->with('error', 'Akun masih terhubung dengan data lain. Silakan nonaktifkan akun.');
            }

            throw $e;
        }

        return back()->with('success', 'User berhasil dihapus.');
    }
    // Kompatibilitas dengan route lama.
    public function destroy(Request $request, $id)
    {
        return $this->delete($id);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MentorController extends Controller
{
    public function index()
    {
        $mentors = DB::table('users')
            ->where('role', 'mentor')
            ->leftJoin('sse_profiles', 'users.id', '=', 'sse_profiles.mentor_id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.jabatan',
                'users.created_at',
                DB::raw('COUNT(sse_profiles.id) as total_mentee')
            )
            ->groupBy('users.id', 'users.name', 'users.email', 'users.jabatan', 'users.created_at')
            ->orderBy('users.name')
            ->get();

        return view('admin.mentor', compact('mentors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::table('users')->insert([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'jabatan' => $validated['jabatan'] ?: 'Mentor Lapangan',
            'role' => 'mentor',
            'password' => Hash::make($validated['password'] ?: 'password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('mentors.index')->with('success', 'Data mentor berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $mentor = DB::table('users')->where('id', $id)->where('role', 'mentor')->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($mentor->id)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'jabatan' => $validated['jabatan'] ?: $mentor->jabatan,
            'updated_at' => now(),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        DB::table('users')->where('id', $id)->update($data);

        return redirect()->route('mentors.index')->with('success', 'Data mentor berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mentor = DB::table('users')->where('id', $id)->where('role', 'mentor')->firstOrFail();

        DB::transaction(function () use ($mentor) {
            DB::table('sse_profiles')->where('mentor_id', $mentor->id)->update(['mentor_id' => null]);
            DB::table('users')->where('id', $mentor->id)->where('role', 'mentor')->delete();
        });

        return redirect()->route('mentors.index')->with('success', 'Data mentor berhasil dihapus.');
    }
}

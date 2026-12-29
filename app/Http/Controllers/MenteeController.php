<?php

namespace App\Http\Controllers;

use App\Models\F002Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MenteeController extends Controller
{
    private array $jabatanList = [
        'Rigger',
        'Roustabout',
        'Floorman',
        'Derrickman',
        'Tool Pusher',
        'Rig Supt',
    ];

    public function index()
    {
        $mentees = DB::table('sse_profiles')
            ->leftJoin('users as mentee', 'sse_profiles.mentee_id', '=', 'mentee.id')
            ->leftJoin('users as mentor', 'sse_profiles.mentor_id', '=', 'mentor.id')
            ->select(
                'sse_profiles.*',
                'mentee.name as mentee_name',
                'mentee.email as mentee_email',
                'mentor.name as mentor_name'
            )
            ->orderByDesc('sse_profiles.created_at')
            ->get();

        $mentors = DB::table('users')
            ->where('role', 'mentor')
            ->orderBy('name')
            ->get();

        return view('admin.mantee', [
            'mentees' => $mentees,
            'mentors' => $mentors,
            'jabatanList' => $this->jabatanList,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jabatan_sse' => ['required', 'string', Rule::in($this->jabatanList)],
            'kontraktor' => ['required', 'string', 'max:255'],
            'no_kru' => ['nullable', 'string', 'max:50'],
            'mentor_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'mentor')],
            'start_sse' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated) {
            $menteeId = DB::table('users')->insertGetId([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make(Str::random(32)),
                'role' => 'mentee',
                'jabatan' => $validated['jabatan_sse'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('sse_profiles')->insert([
                'mentee_id' => $menteeId,
                'mentor_id' => $validated['mentor_id'] ?: null,
                'jabatan_sse' => $validated['jabatan_sse'],
                'kontraktor' => $validated['kontraktor'],
                'no_kru' => $validated['no_kru'] ?? null,
                'start_sse' => $validated['start_sse'],
                'status_sse' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('mentees.index')->with('success', 'Data mentee berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $profile = DB::table('sse_profiles')->where('id', $id)->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($profile->mentee_id)],
            'jabatan_sse' => ['required', 'string', Rule::in($this->jabatanList)],
            'kontraktor' => ['required', 'string', 'max:255'],
            'no_kru' => ['nullable', 'string', 'max:50'],
            'mentor_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'mentor')],
            'start_sse' => ['required', 'date'],
            'status_sse' => ['required', 'in:aktif,release,early_release,perpanjang'],
        ]);

        DB::transaction(function () use ($validated, $profile, $id) {
            DB::table('users')->where('id', $profile->mentee_id)->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'jabatan' => $validated['jabatan_sse'],
                'updated_at' => now(),
            ]);

            DB::table('sse_profiles')->where('id', $id)->update([
                'mentor_id' => $validated['mentor_id'] ?: null,
                'jabatan_sse' => $validated['jabatan_sse'],
                'kontraktor' => $validated['kontraktor'],
                'no_kru' => $validated['no_kru'] ?? null,
                'start_sse' => $validated['start_sse'],
                'status_sse' => $validated['status_sse'],
                'updated_at' => now(),
            ]);

            F002Evaluation::where('sse_profile_id', $id)->update([
                'rekomendasi_status' => $validated['status_sse'],
            ]);
        });

        return redirect()->route('mentees.index')->with('success', 'Data mentee berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $profile = DB::table('sse_profiles')->where('id', $id)->firstOrFail();

        DB::transaction(function () use ($profile, $id) {
            DB::table('sse_profiles')->where('id', $id)->delete();
            DB::table('users')->where('id', $profile->mentee_id)->where('role', 'mentee')->delete();
        });

        return redirect()->route('mentees.index')->with('success', 'Data mentee berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalMentee = DB::table('sse_profiles')->count();
        $totalMentor = DB::table('users')->where('role', 'mentor')->count();
        $totalAktif = DB::table('sse_profiles')->where('status_sse', 'aktif')->count();
        $totalRelease = DB::table('sse_profiles')->whereIn('status_sse', ['release', 'early_release'])->count();
        $totalPerpanjang = DB::table('sse_profiles')->where('status_sse', 'perpanjang')->count();
        $menungguVerifikasi = DB::table('sse_profiles')
            ->join('f002_evaluations', 'sse_profiles.id', '=', 'f002_evaluations.sse_profile_id')
            ->whereNotNull('f002_evaluations.submitted_at')
            ->whereNull('f002_evaluations.verified_at')
            ->count();

        $mentees = DB::table('sse_profiles')
            ->leftJoin('users as mentee', 'sse_profiles.mentee_id', '=', 'mentee.id')
            ->leftJoin('users as mentor', 'sse_profiles.mentor_id', '=', 'mentor.id')
            ->leftJoin('f002_evaluations', 'sse_profiles.id', '=', 'f002_evaluations.sse_profile_id')
            ->select(
                'sse_profiles.*',
                'mentee.name as mentee_name',
                'mentee.jabatan as mentee_jabatan',
                'mentor.name as mentor_name',
                'f002_evaluations.pelatihan_mandatory',
                'f002_evaluations.skor_total',
                'f002_evaluations.rekomendasi_status',
                'f002_evaluations.evaluator_id',
                'f002_evaluations.submitted_at',
                'f002_evaluations.verified_at'
            )
            ->orderByDesc('sse_profiles.created_at')
            ->get();

        return view('admin.homepage', compact(
            'user',
            'totalMentee',
            'totalMentor',
            'totalAktif',
            'totalRelease',
            'totalPerpanjang',
            'menungguVerifikasi',
            'mentees'
        ));
    }
}

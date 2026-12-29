<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MentorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $mentees = DB::table('sse_profiles')
            ->where('sse_profiles.mentor_id', $user->id)
            ->leftJoin('users as mentee', 'sse_profiles.mentee_id', '=', 'mentee.id')
            ->leftJoin('f002_evaluations', 'sse_profiles.id', '=', 'f002_evaluations.sse_profile_id')
            ->select(
                'sse_profiles.*',
                'mentee.name as mentee_name',
                'mentee.email as mentee_email',
                'f002_evaluations.pelatihan_mandatory',
                'f002_evaluations.skor_total',
                'f002_evaluations.rekomendasi_status',
                'f002_evaluations.tanggal_evaluasi',
                'f002_evaluations.evaluator_id',
                'f002_evaluations.submitted_at',
                'f002_evaluations.verified_at'
            )
            ->orderByDesc('sse_profiles.created_at')
            ->get();

        $totalMentee = $mentees->count();
        $totalAktif = $mentees->where('status_sse', 'aktif')->count();
        $totalRelease = $mentees->whereIn('status_sse', ['release', 'early_release'])->count();
        $belumEvaluasi = $mentees->whereNull('evaluator_id')->count();

        return view('mentor.dashboard', compact(
            'user',
            'mentees',
            'totalMentee',
            'totalAktif',
            'totalRelease',
            'belumEvaluasi'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\F002Evaluation;
use App\Models\SseProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EvaluasiController extends Controller
{
    private array $pelatihanList = [
        'Induksi HES / Safety Orientation',
        'Basic First Aid & CPR',
        'Basic Fire Fighting',
        'Working at Height (WAH)',
        'Confined Space Entry',
        'LOTO (Lock Out Tag Out)',
        'Stop Work Authority (SWA)',
    ];

    public function show($sseProfileId = null)
    {
        $user = Auth::user();
        $isMentor = $user->isMentor();

        if ($sseProfileId !== null) {
            $requestedProfile = SseProfile::findOrFail($sseProfileId);

            if ($isMentor && (int) $requestedProfile->mentor_id !== (int) $user->id) {
                abort(403, 'Anda hanya dapat mengakses evaluasi mentee bimbingan Anda.');
            }
        }

        $query = DB::table('sse_profiles')
            ->leftJoin('users as mentee', 'sse_profiles.mentee_id', '=', 'mentee.id')
            ->leftJoin('users as mentor', 'sse_profiles.mentor_id', '=', 'mentor.id')
            ->select(
                'sse_profiles.*',
                'mentee.name as mentee_name',
                'mentee.email as mentee_email',
                'mentor.name as mentor_name'
            )
            ->orderByDesc('sse_profiles.created_at');

        if ($isMentor) {
            $query->where('sse_profiles.mentor_id', $user->id);
        }

        $allMentees = $query->get();

        $selectedProfile = $sseProfileId !== null
            ? $allMentees->firstWhere('id', (int) $sseProfileId)
            : $allMentees->first();

        $evaluation = null;
        $savedPelatihan = [];

        if ($selectedProfile) {
            $evaluation = F002Evaluation::with(['evaluator:id,name', 'verifier:id,name'])
                ->where('sse_profile_id', $selectedProfile->id)
                ->first();

            $savedPelatihan = is_array($evaluation?->pelatihan_mandatory)
                ? $evaluation->pelatihan_mandatory
                : [];
        }

        $pelatihanList = $this->pelatihanList;

        return view('admin.evaluasi-sse', compact(
            'allMentees',
            'selectedProfile',
            'evaluation',
            'pelatihanList',
            'savedPelatihan'
        ));
    }

    public function store(Request $request, $sseProfileId)
    {
        $profile = SseProfile::findOrFail($sseProfileId);
        $user = Auth::user();
        $isMentor = $user->isMentor();

        if ($isMentor && (int) $profile->mentor_id !== (int) $user->id) {
            abort(403, 'Anda tidak berwenang menilai mentee ini.');
        }

        $existing = F002Evaluation::where('sse_profile_id', $profile->id)->first();

        if ($existing && $existing->verified_at !== null) {
            abort(403, 'Evaluasi F002 ini sudah terverifikasi dan terkunci.');
        }

        if ($isMentor && $existing && $existing->submitted_at !== null) {
            abort(403, 'Evaluasi F002 sudah dikirim ke Admin HSE dan tidak dapat diubah.');
        }

        if (!$isMentor && (!$existing || $existing->submitted_at === null)) {
            return back()
                ->withInput()
                ->withErrors([
                    'submitted_at' => 'Menunggu Mentor menyelesaikan dan mengirim evaluasi terlebih dahulu.',
                ]);
        }

        $rules = [
            'tanggal_evaluasi' => ['nullable', 'date'],
            'pelatihan_mandatory' => ['nullable', 'array'],
            'pelatihan_mandatory.*' => ['string', Rule::in($this->pelatihanList)],
            'skor_komunikasi' => ['nullable', 'integer', 'min:0', 'max:100'],
            'skor_k3' => ['nullable', 'integer', 'min:0', 'max:100'],
            'skor_teknis' => ['nullable', 'integer', 'min:0', 'max:100'],
            'skor_disiplin' => ['nullable', 'integer', 'min:0', 'max:100'],
            'nama_sertifikat' => ['nullable', 'string', 'max:255'],
            'tgl_berlaku_sertifikat' => ['nullable', 'date'],
            'catatan_evaluator' => ['nullable', 'string'],
            'rekomendasi_status' => ['required', 'in:aktif,release,early_release,perpanjang'],
        ];

        if ($isMentor) {
            $rules['action'] = ['nullable', 'in:draft,submit'];
        } else {
            $rules['approval_rig_supt'] = ['nullable', 'string', 'max:255'];
            $rules['approval_wsr'] = ['nullable', 'string', 'max:255'];
            $rules['approval_phr'] = ['nullable', 'string', 'max:255'];
        }

        $validated = $request->validate($rules);

        $action = $isMentor ? ($validated['action'] ?? 'submit') : 'verify';
        $pelatihanSelected = array_values(array_unique($validated['pelatihan_mandatory'] ?? []));

        $rawScores = [
            $validated['skor_komunikasi'] ?? null,
            $validated['skor_k3'] ?? null,
            $validated['skor_teknis'] ?? null,
            $validated['skor_disiplin'] ?? null,
        ];
        $filledScores = array_filter($rawScores, fn ($v) => $v !== null);

        if ($isMentor && $action === 'submit') {
            if (count($pelatihanSelected) < count($this->pelatihanList)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'pelatihan_mandatory' => 'Semua 7 pelatihan mandatory wajib dicentang sebelum mengirim evaluasi ke Admin HSE.',
                    ]);
            }

            if (count($filledScores) < 4) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'skor_komunikasi' => 'Ke-4 skor kompetensi wajib diisi sebelum mengirim evaluasi ke Admin HSE.',
                    ]);
            }
        }

        if (!$isMentor && in_array($validated['rekomendasi_status'], ['release', 'early_release'], true) && count($filledScores) < 4) {
            return back()
                ->withInput()
                ->withErrors([
                    'rekomendasi_status' => 'Semua 4 skor kompetensi wajib diisi sebelum memutuskan status Release / Early Release.',
                ]);
        }

        $skorTotal = count($filledScores) > 0
            ? (int) round(array_sum($filledScores) / count($filledScores))
            : null;

        DB::transaction(function () use ($validated, $profile, $user, $isMentor, $action, $existing, $pelatihanSelected, $skorTotal) {
            $evaluation = $existing ?? new F002Evaluation([
                'sse_profile_id' => $profile->id,
            ]);

            if ($isMentor || !$evaluation->evaluator_id) {
                $evaluation->evaluator_id = $user->id;
            }

            $evaluation->tanggal_evaluasi = $validated['tanggal_evaluasi']
                ?? $evaluation->tanggal_evaluasi
                ?? now()->toDateString();
            $evaluation->pelatihan_mandatory = $pelatihanSelected;
            $evaluation->skor_komunikasi = $validated['skor_komunikasi'] ?? null;
            $evaluation->skor_k3 = $validated['skor_k3'] ?? null;
            $evaluation->skor_teknis = $validated['skor_teknis'] ?? null;
            $evaluation->skor_disiplin = $validated['skor_disiplin'] ?? null;
            $evaluation->skor_total = $skorTotal;
            $evaluation->nama_sertifikat = $validated['nama_sertifikat'] ?? null;
            $evaluation->tgl_berlaku_sertifikat = $validated['tgl_berlaku_sertifikat'] ?? null;
            $evaluation->catatan_evaluator = $validated['catatan_evaluator'] ?? null;
            $evaluation->rekomendasi_status = $validated['rekomendasi_status'];

            if ($isMentor && $action === 'submit') {
                $evaluation->submitted_at = now();
            }

            if (!$isMentor) {
                $evaluation->approval_rig_supt = $validated['approval_rig_supt'] ?? null;
                $evaluation->approval_wsr = $validated['approval_wsr'] ?? null;
                $evaluation->approval_phr = $validated['approval_phr'] ?? null;
                $evaluation->verified_by = $user->id;
                $evaluation->verified_at = now();

                $profile->update([
                    'status_sse' => $validated['rekomendasi_status'],
                ]);
            }

            $evaluation->save();
        });

        if ($isMentor) {
            $message = $action === 'draft'
                ? 'Progres evaluasi F002 berhasil disimpan sebagai draft.'
                : 'Evaluasi F002 berhasil dikirim ke Admin HSE untuk verifikasi.';
        } else {
            $message = 'Evaluasi F002 berhasil diverifikasi, disahkan, dan dikunci.';
        }

        return redirect()
            ->route('evaluasi.sse', $profile->id)
            ->with('success', $message);
    }
}

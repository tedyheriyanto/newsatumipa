<?php

namespace App\Observers;

use App\Models\SeminarSidang;
use App\Models\TugasAkhir;

class VerifiedObserver
{
    public function updated(TugasAkhir $tugas_akhir)
    {
        // Jika status berubah menjadi 'Diterima', isi otomatis kolom verified_at
        if (in_array($tugas_akhir->status, ['Diterima', 'Ditolak']) && is_null($tugas_akhir->verified_at)) {
            $tugas_akhir->update(['verification_at' => now()]);
        }
        
    }

    public function mengupdate(SeminarSidang $seminar_sidang)
    {
        // Jika status berubah menjadi 'Diterima', isi otomatis kolom verified_at
        if (in_array($seminar_sidang->status, ['Diterima', 'Ditolak']) && is_null($seminar_sidang->verified_at)) {
            $seminar_sidang->update(['verification_at' => now()]);
        }
    }
}

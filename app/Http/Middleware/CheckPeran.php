<?php

namespace App\Http\Middleware;

use App\Models\Peran;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPeran
{
    /**
     * Menangani permintaan masuk dan memeriksa kecocokan peran pengguna.
     *
     * Format penggunaan:
     * - ->middleware('peran:admin')
     * - ->middleware('peran:admin,dokter')
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $user = $request->user();

        
        $daftarPeran = [];
        foreach ($peran as $item) {
            foreach (explode(',', $item) as $kode) {
                $trimmed = trim($kode);
                if ($trimmed !== '') {
                    $daftarPeran[] = $trimmed;
                }
            }
        }

       
        if ($user && $user->peran()->count() === 0) {
            $peranPasien = Peran::firstOrCreate(
                ['kode' => 'pasien'],
                [
                    'nama' => 'Pasien',
                    'deskripsi' => 'Mendaftar kunjungan dan mengakses informasi layanan miliknya.',
                ]
            );

            $user->peran()->syncWithoutDetaching([$peranPasien->id]);
            $user->unsetRelation('peran');
        }

        
        if (! $user || ! $user->punyaPeran(...$daftarPeran)) {
           
            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman ini.');
        }

        return $next($request);
    }
}

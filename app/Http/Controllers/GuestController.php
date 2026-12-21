<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;

class GuestController extends Controller
{
    public function landing()
    {
        $stats = [
            'mahasiswa'   => Mahasiswa::count(),
            'dosen'       => Dosen::count(),
            'mata_kuliah' => MataKuliah::count(),
            'pengumuman'  => Pengumuman::where('target_role', 'all')->count(),
        ];

        $pengumuman = Pengumuman::where('target_role', 'all')
            ->latest()
            ->take(3)
            ->get();

        // Data Jurusan & Program Studi Politeknik Negeri Indramayu
        // Sumber: polindra.ac.id (SM-KPN 2026 & Skuling)
        $jurusan = [
            [
                'nama'      => 'Jurusan Teknik',
                'ikon'      => 'bi-gear-wide-connected',
                'prodi'     => [
                    [
                        'nama'      => 'D3 Teknik Pendingin dan Tata Udara',
                        'jenjang'   => 'D3',
                        'deskripsi' => 'Sistem refrigerasi, tata udara, dan teknologi pendinginan industri.',
                    ],
                    [
                        'nama'      => 'D3 Teknik Mesin',
                        'jenjang'   => 'D3',
                        'deskripsi' => 'Perancangan, produksi, dan perawatan mesin industri.',
                    ],
                    [
                        'nama'      => 'S1 Terapan Instrumentasi dan Kontrol',
                        'jenjang'   => 'D4',
                        'deskripsi' => 'Sistem pengukuran, otomasi, dan kendali proses industri.',
                    ],
                    [
                        'nama'      => 'S1 Terapan Teknologi Material',
                        'jenjang'   => 'D4',
                        'deskripsi' => 'Rekayasa dan pengujian material maju untuk industri.',
                    ],
                    [
                        'nama'      => 'S1 Terapan Perancangan Manufaktur',
                        'jenjang'   => 'D4',
                        'deskripsi' => 'Desain dan proses produksi manufaktur terintegrasi.',
                    ],
                ],
            ],
            [
                'nama'      => 'Jurusan Teknik Informatika',
                'ikon'      => 'bi-cpu',
                'prodi'     => [
                    [
                        'nama'      => 'D3 Teknik Informatika',
                        'jenjang'   => 'D3',
                        'deskripsi' => 'Pengembangan aplikasi, jaringan komputer, dan infrastruktur TI.',
                    ],
                    [
                        'nama'      => 'S1 Terapan Teknologi Rekayasa Komputer',
                        'jenjang'   => 'D4',
                        'deskripsi' => 'Sistem komputer, jaringan, dan keamanan siber terapan.',
                    ],
                    [
                        'nama'      => 'S1 Terapan Sistem Informasi Kota Cerdas',
                        'jenjang'   => 'D4',
                        'deskripsi' => 'Integrasi data kota, IoT, dan tata kelola smart city.',
                    ],
                    [
                        'nama'      => 'S1 Terapan Rekayasa Perangkat Lunak',
                        'jenjang'   => 'D4',
                        'deskripsi' => 'Rekayasa perangkat lunak skala industri dan pengujian kualitas.',
                    ],
                ],
            ],
            [
                'nama'      => 'Jurusan Kesehatan',
                'ikon'      => 'bi-heart-pulse',
                'prodi'     => [
                    [
                        'nama'      => 'D3 Keperawatan',
                        'jenjang'   => 'D3',
                        'deskripsi' => 'Asuhan keperawatan klinis, komunitas, dan manajemen kesehatan.',
                    ],
                    [
                        'nama'      => 'S1 Terapan Teknologi Laboratorium Medis',
                        'jenjang'   => 'D4',
                        'deskripsi' => 'Analisis laboratorium klinis dan diagnostik biomedis.',
                    ],
                    [
                        'nama'      => 'S1 Terapan Teknologi Rekayasa Elektro-Medis',
                        'jenjang'   => 'D4',
                        'deskripsi' => 'Perancangan dan pemeliharaan peralatan elektromedik rumah sakit.',
                    ],
                ],
            ],
        ];

        return view('guest.landing', compact('stats', 'pengumuman', 'jurusan'));
    }
}
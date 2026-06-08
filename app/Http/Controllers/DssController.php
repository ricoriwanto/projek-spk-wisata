<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DssController extends Controller
{
    // Fungsi untuk mendapatkan data default dari sesi atau set default awal
    private function getData() {
        $defaultAhp = [
            ['Biaya', 1.000, 0.500, 0.333, 0.500, 0.333],
            ['Fasilitas', 2.000, 1.000, 0.333, 2.000, 0.500],
            ['Keindahan Alam', 3.000, 3.000, 1.000, 4.000, 2.000],
            ['Aksesibilitas', 2.000, 0.500, 0.250, 1.000, 0.333],
            ['Keamanan', 3.000, 2.000, 0.500, 3.000, 1.000],
        ];

        $defaultSaw = [
            ['Kawah Putih Ciwidey', 3, 3, 5, 3, 4],
            ['Tangkuban Perahu', 4, 3, 4, 3, 3],
            ['Pantai Pangandaran', 3, 4, 5, 2, 3],
            ['Gunung Gede Pangrango', 2, 2, 5, 2, 3],
            ['Situ Patenggang', 3, 3, 4, 3, 4],
            ['Green Canyon', 3, 3, 5, 2, 3],
            ['Taman Safari Indonesia', 5, 5, 3, 4, 5],
            ['Curug Cimarinjung', 2, 2, 4, 1, 3],
        ];

        return [
            'kriteria' => ['Biaya', 'Fasilitas', 'Keindahan Alam', 'Aksesibilitas', 'Keamanan'],
            'tipe_kriteria' => ['cost', 'benefit', 'benefit', 'benefit', 'benefit'],
            'alternatif' => array_column($defaultSaw, 0),
            'ahp' => Session::get('ahp_matrix', $defaultAhp),
            'saw' => Session::get('saw_matrix', $defaultSaw),
        ];
    }

    // Fungsi Matematika AHP & SAW
    private function calculateDSS(array $data): array {
        $matriksAhp = $data['ahp'];
        $n = count($data['kriteria']);

        // 1. Hitung Jumlah Kolom AHP
        $jumlahKolom = array_fill(0, $n, 0);
        for ($i=0; $i < $n; $i++) {
            for ($j=0; $j < $n; $j++) {
                $jumlahKolom[$j] += $matriksAhp[$i][$j+1];
            }
        }

        // 2. Normalisasi AHP & Bobot
        $normalisasiAhp = [];
        $bobot = array_fill(0, $n, 0);
        for ($i=0; $i < $n; $i++) {
            $rowNorm = [$data['kriteria'][$i]];
            for ($j=0; $j < $n; $j++) {
                $val = $matriksAhp[$i][$j+1] / $jumlahKolom[$j];
                $rowNorm[] = $val;
                $bobot[$i] += $val;
            }
            $bobot[$i] /= $n;
            $normalisasiAhp[] = $rowNorm;
        }

        // 3. Konsistensi AHP
        $lambdaMax = 0;
        for ($i=0; $i < $n; $i++) {
            $rowSum = 0;
            for ($j=0; $j < $n; $j++) {
                $rowSum += $matriksAhp[$i][$j+1] * $bobot[$j];
            }
            $lambdaMax += ($rowSum / $bobot[$i]);
        }
        $lambdaMax /= $n;
        $CI = ($lambdaMax - $n) / ($n - 1);
        $RI_Table = [0, 0, 0.58, 0.9, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
        $RI = $RI_Table[$n-1] ?? 1.12;
        $CR = $RI == 0 ? 0 : $CI / $RI;

        // 4. SAW Normalisasi
        $matriksSaw = $data['saw'];
        $maxMin = [];
        for ($j=0; $j < $n; $j++) {
            $colVals = array_column($matriksSaw, $j+1);
            $maxMin[$j] = $data['tipe_kriteria'][$j] == 'cost' ? min($colVals) : max($colVals);
        }

        $normalisasiSaw = [];
        foreach ($matriksSaw as $i => $row) {
            $rowNorm = [$row[0]];
            for ($j=0; $j < $n; $j++) {
                if($data['tipe_kriteria'][$j] == 'cost') {
                    $rowNorm[] = $maxMin[$j] / $row[$j+1];
                } else {
                    $rowNorm[] = $row[$j+1] / $maxMin[$j];
                }
            }
            $normalisasiSaw[] = $rowNorm;
        }

        // 5. SAW Perankingan
        $peringkat = [];
        foreach ($normalisasiSaw as $i => $row) {
            $skor = 0;
            $rowV = [$row[0]];
            for ($j=0; $j < $n; $j++) {
                $valV = $row[$j+1] * $bobot[$j];
                $rowV[] = $valV;
                $skor += $valV;
            }
            $rowV[] = $skor;
            $peringkat[] = $rowV;
        }

        // Urutkan peringkat
        usort($peringkat, function($a, $b) {
            return $b[6] <=> $a[6]; // Index 6 adalah Skor Akhir
        });

        // Tambahkan kolom peringkat
        foreach ($peringkat as $i => &$row) {
            $row[] = $i + 1; // Index 7 adalah Peringkat
        }

        return compact('jumlahKolom', 'normalisasiAhp', 'bobot', 'lambdaMax', 'CI', 'RI', 'CR', 'maxMin', 'normalisasiSaw', 'peringkat');
    }

    // --- ROUTE HANDLERS ---

    public function updateAhpPerbandingan(Request $request) {
        $matriks = $request->matriks;
        $kriteria = ['Biaya', 'Fasilitas', 'Keindahan Alam', 'Aksesibilitas', 'Keamanan'];
        
        $finalMatriks = [];
        for ($i=0; $i < 5; $i++) {
            $row = [$kriteria[$i]];
            for ($j=0; $j < 5; $j++) {
                $row[] = (float)($matriks[$i][$j] ?? 1);
            }
            $finalMatriks[] = $row;
        }
        Session::put('ahp_matrix', $finalMatriks);
        return redirect()->route('ahp.perbandingan')->with('success', 'Matriks AHP berhasil diperbarui!');
    }

    public function updateSawMatriks(Request $request) {
        $alt = $request->alt;
        $nilai = $request->nilai;
        
        $finalMatriks = [];
        for ($i=0; $i < count($alt); $i++) {
            $row = [$alt[$i]];
            for ($j=0; $j < 5; $j++) {
                $row[] = (int)($nilai[$i][$j] ?? 1);
            }
            $finalMatriks[] = $row;
        }
        Session::put('saw_matrix', $finalMatriks);
        return redirect()->route('saw.matriks')->with('success', 'Matriks SAW berhasil diperbarui!');
    }

    public function dashboard() {
        $data = $this->getData();
        $calc = $this->calculateDSS($data);
        $best = $calc['peringkat'][0] ?? null;
        return view('dashboard', ['kriteria' => $data['kriteria'], 'alternatif' => $data['alternatif'], 'best' => $best]);
    }

    public function ahpPerbandingan() {
        $data = $this->getData();
        return view('ahp.perbandingan', ['kriteria' => $data['kriteria'], 'data' => $data['ahp']]);
    }

    public function ahpNormalisasi() {
        $data = $this->getData();
        $calc = $this->calculateDSS($data);
        return view('ahp.normalisasi', ['kriteria' => $data['kriteria'], 'data' => $calc['normalisasiAhp'], 'bobot' => $calc['bobot']]);
    }

    public function ahpKonsistensi() {
        $data = $this->getData();
        $calc = $this->calculateDSS($data);
        return view('ahp.konsistensi', [
            'lambdaMax' => $calc['lambdaMax'], 
            'CI' => $calc['CI'], 
            'RI' => $calc['RI'], 
            'CR' => $calc['CR'], 
            'status' => $calc['CR'] < 0.1 ? 'Konsisten' : 'Tidak Konsisten'
        ]);
    }

    public function sawMatriks() {
        $data = $this->getData();
        return view('saw.matriks', ['kriteria' => $data['kriteria'], 'data' => $data['saw']]);
    }

    public function sawNormalisasi() {
        $data = $this->getData();
        $calc = $this->calculateDSS($data);
        return view('saw.normalisasi', ['kriteria' => $data['kriteria'], 'data' => $calc['normalisasiSaw']]);
    }

    public function sawPerankingan() {
        $data = $this->getData();
        $calc = $this->calculateDSS($data);
        return view('saw.perankingan', ['kriteria' => $data['kriteria'], 'data' => $calc['peringkat']]);
    }

    public function visualisasi() {
        $data = $this->getData();
        $calc = $this->calculateDSS($data);
        
        $labels = array_column($calc['peringkat'], 0);
        $scores = array_column($calc['peringkat'], 6);
        $bobotLabels = $data['kriteria'];
        $bobotValues = $calc['bobot'];

        return view('visualisasi', compact('labels', 'scores', 'bobotLabels', 'bobotValues'));
    }
}
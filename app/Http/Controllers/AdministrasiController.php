<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\Pendaftaran;
use App\Models\CalonSiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdministrasiController extends Controller
{
    

    public function periodeIndex(Request $request)
    {
        $data = Periode::when($request->search, function ($q) use ($request) {
            $q->where('tahun_ajaran', 'like', '%' . $request->search . '%');
        })->latest()->paginate(10)->withQueryString();

        $title = 'Periode Pendaftaran';
        $route = 'periode';

        $columns = [
            'tahun_ajaran' => 'Tahun Ajaran',
            'tanggal_mulai' => 'Tanggal Mulai',
            'tanggal_selesai' => 'Tanggal Selesai',
            'kuota' => 'Kuota',
            'status' => 'Status',
        ];

        return view('administrasi.index', compact(
            'data', 'title', 'route', 'columns'
        ));
    }

    private function periodeFields()
    {
        return [
            'tahun_ajaran' => ['Tahun Ajaran', 'text'],
            'tanggal_mulai' => ['Tanggal Mulai', 'date'],
            'tanggal_selesai' => ['Tanggal Selesai', 'date'],
            'kuota' => ['Kuota Siswa', 'number'],
            'status' => [
                'Status', 'select',
                [
                    'Aktif' => 'Aktif',
                    'Tidak Aktif' => 'Tidak Aktif'
                ]
            ],
        ];
    }

    public function periodeCreate()
    {
        return view('administrasi.form', [
            'title' => 'Tambah Periode',
            'route' => 'periode',
            'fields' => $this->periodeFields(),
            'item' => null,
        ]);
    }

    public function periodeStore(Request $request)
    {
        $data = $request->validate([
            'tahun_ajaran' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'kuota' => 'required|integer|min:1',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        DB::transaction(function () use ($data) {
            if ($data['status'] === 'Aktif') {
                Periode::where('status', 'Aktif')
                    ->update(['status' => 'Tidak Aktif']);
            }

            Periode::create($data);
        });

        return redirect()->route('periode.index')
            ->with('success', 'Periode berhasil ditambahkan.');
    }

    public function periodeEdit(Periode $periode)
    {
        return view('administrasi.form', [
            'title' => 'Edit Periode',
            'route' => 'periode',
            'fields' => $this->periodeFields(),
            'item' => $periode,
        ]);
    }

    public function periodeUpdate(Request $request, Periode $periode)
    {
        $data = $request->validate([
            'tahun_ajaran' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'kuota' => 'required|integer|min:1',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        DB::transaction(function () use ($data, $periode) {
            $periode = Periode::lockForUpdate()
                ->findOrFail($periode->id);

            $diterima = $periode->pendaftaran()
                ->where('status', 'Diterima')->count();

            if ($data['kuota'] < $diterima) {
                throw ValidationException::withMessages([
                    'kuota' => 'Kuota tidak boleh kurang dari jumlah siswa diterima.'
                ]);
            }

            if ($data['status'] === 'Aktif') {
                Periode::where('id', '!=', $periode->id)
                    ->where('status', 'Aktif')
                    ->update(['status' => 'Tidak Aktif']);
            }

            $periode->update($data);
        });

        return redirect()->route('periode.index')
            ->with('success', 'Periode berhasil diperbarui.');
    }

    public function periodeDestroy(Periode $periode)
    {
        if ($periode->pendaftaran()->exists()) {
            return back()->with('error',
                'Periode tidak dapat dihapus karena memiliki data pendaftaran.');
        }

        $periode->delete();

        return back()->with('success', 'Periode berhasil dihapus.');
    }

    

    public function pendaftaranIndex(Request $request)
    {
        $data = Pendaftaran::with(['calonSiswa', 'periode'])
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('no_pendaftaran', 'like',
                        '%' . $request->search . '%')
                    ->orWhereHas('calonSiswa', function ($s) use ($request) {
                        $s->where('nama_lengkap', 'like',
                            '%' . $request->search . '%');
                    });
                });
            })->latest()->paginate(10)->withQueryString();

        $title = 'Data Pendaftaran';
        $route = 'pendaftaran';

        $columns = [
            'no_pendaftaran' => 'No. Pendaftaran',
            'calonSiswa.nama_lengkap' => 'Nama Siswa',
            'periode.tahun_ajaran' => 'Tahun Ajaran',
            'tanggal_daftar' => 'Tanggal Daftar',
            'kelompok' => 'Kelompok',
            'status' => 'Status',
        ];

        return view('administrasi.index', compact(
            'data', 'title', 'route', 'columns'
        ));
    }

    private function pendaftaranFields($item = null)
    {
        $periode = Periode::where(function ($q) use ($item) {
            $q->where('status', 'Aktif');

            if ($item) {
                $q->orWhere('id', $item->periode_id);
            }
        })->pluck('tahun_ajaran', 'id')->toArray();

        return [
            'calon_siswa_id' => [
                'Calon Siswa', 'select',
                CalonSiswa::orderBy('nama_lengkap')
                    ->pluck('nama_lengkap', 'id')->toArray()
            ],

            'periode_id' => [
                'Periode Pendaftaran', 'select', $periode
            ],

            'tanggal_daftar' => [
                'Tanggal Pendaftaran', 'date'
            ],

            'kelompok' => [
                'Kelompok', 'select',
                ['A' => 'Kelompok A', 'B' => 'Kelompok B']
            ],

            'catatan' => [
                'Catatan', 'textarea', [], false
            ],
        ];
    }

    public function pendaftaranCreate()
    {
        return view('administrasi.form', [
            'title' => 'Tambah Pendaftaran',
            'route' => 'pendaftaran',
            'fields' => $this->pendaftaranFields(),
            'item' => null,
        ]);
    }

    public function pendaftaranStore(Request $request)
    {
        $data = $request->validate([
            'calon_siswa_id' => [
                'required',
                'exists:calon_siswa,id',
                Rule::unique('pendaftaran')
                    ->where('periode_id', $request->periode_id),
            ],

            'periode_id' => [
                'required',
                Rule::exists('periode', 'id')->where('status', 'Aktif'),
            ],

            'tanggal_daftar' => 'required|date',
            'kelompok' => 'required|in:A,B',
            'catatan' => 'nullable|string',
        ]);

        $periode = Periode::findOrFail($data['periode_id']);

        if ($data['tanggal_daftar'] < $periode->tanggal_mulai->toDateString()
            || $data['tanggal_daftar'] > $periode->tanggal_selesai->toDateString()) {

            return back()->withInput()->withErrors([
                'tanggal_daftar' => 'Tanggal daftar harus berada dalam periode pendaftaran.'
            ]);
        }

        $data['no_pendaftaran'] = 'PSB-' . now()->format('Ymd')
            . '-' . strtoupper(\Illuminate\Support\Str::random(8));

        $data['status'] = 'Menunggu';

        Pendaftaran::create($data);

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil ditambahkan.');
    }

    public function pendaftaranEdit(Pendaftaran $pendaftaran)
    {
        return view('administrasi.form', [
            'title' => 'Edit Pendaftaran',
            'route' => 'pendaftaran',
            'fields' => $this->pendaftaranFields($pendaftaran),
            'item' => $pendaftaran,
        ]);
    }

    public function pendaftaranUpdate(
        Request $request, Pendaftaran $pendaftaran
    ) {
        $data = $request->validate([
            'calon_siswa_id' => [
                'required',
                'exists:calon_siswa,id',
                Rule::unique('pendaftaran')
                    ->where('periode_id', $request->periode_id)
                    ->ignore($pendaftaran->id),
            ],

            'periode_id' => 'required|exists:periode,id',
            'tanggal_daftar' => 'required|date',
            'kelompok' => 'required|in:A,B',
            'catatan' => 'nullable|string',
        ]);

        $periode = Periode::findOrFail($data['periode_id']);

        if ($periode->status !== 'Aktif'
            && $periode->id !== $pendaftaran->periode_id) {

            return back()->withInput()->withErrors([
                'periode_id' => 'Periode yang dipilih tidak aktif.'
            ]);
        }

        if ($data['tanggal_daftar'] < $periode->tanggal_mulai->toDateString()
            || $data['tanggal_daftar'] > $periode->tanggal_selesai->toDateString()) {

            return back()->withInput()->withErrors([
                'tanggal_daftar' => 'Tanggal daftar harus sesuai periode.'
            ]);
        }

        if ($pendaftaran->status === 'Diterima'
            && ($pendaftaran->periode_id != $data['periode_id']
            || $pendaftaran->calon_siswa_id != $data['calon_siswa_id'])) {

            return back()->withInput()->withErrors([
                'periode_id' => 'Siswa yang sudah diterima tidak dapat dipindahkan sebelum status penerimaannya diubah.'
            ]);
        }

        $pendaftaran->update($data);

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil diperbarui.');
    }

    public function pendaftaranDestroy(Pendaftaran $pendaftaran)
    {
        $pendaftaran->delete();

        return back()->with('success', 'Pendaftaran berhasil dihapus.');
    }

    
    public function verifikasi(Request $request)
    {
        $data = Pendaftaran::with([
            'calonSiswa.orangTua', 'periode'
        ])->when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        })->latest()->paginate(10)->withQueryString();

        return view('administrasi.verifikasi', compact('data'));
    }

    public function verifikasiUpdate(
        Request $request, Pendaftaran $pendaftaran
    ) {
        $data = $request->validate([
            'status' => 'required|in:Menunggu,Terverifikasi,Diterima,Tidak Diterima',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $pendaftaran) {
            $periode = Periode::lockForUpdate()
                ->findOrFail($pendaftaran->periode_id);

            $pendaftaran = Pendaftaran::lockForUpdate()
                ->findOrFail($pendaftaran->id);

            if ($data['status'] === 'Diterima') {
                $jumlah = Pendaftaran::where(
                    'periode_id', $periode->id
                )->where('status', 'Diterima')
                ->where('id', '!=', $pendaftaran->id)
                ->count();

                if ($jumlah >= $periode->kuota) {
                    throw ValidationException::withMessages([
                        'status' => 'Kuota penerimaan sudah penuh.'
                    ]);
                }

                if (!in_array($pendaftaran->status, [
                    'Terverifikasi', 'Diterima'
                ])) {
                    throw ValidationException::withMessages([
                        'status' => 'Verifikasi pendaftaran terlebih dahulu.'
                    ]);
                }
            }

            $pendaftaran->update($data);
        });

        return back()->with('success', 'Status penerimaan berhasil diperbarui.');
    }

    public function diterima()
    {
        $data = Pendaftaran::with(['calonSiswa', 'periode'])
            ->where('status', 'Diterima')
            ->latest()->paginate(10);

        $title = 'Siswa Diterima';
        $route = null;

        $columns = [
            'no_pendaftaran' => 'No. Pendaftaran',
            'calonSiswa.nama_lengkap' => 'Nama Siswa',
            'periode.tahun_ajaran' => 'Tahun Ajaran',
            'kelompok' => 'Kelompok',
            'status' => 'Status',
        ];

        return view('administrasi.index', compact(
            'data', 'title', 'route', 'columns'
        ));
    }

    

    public function laporan(Request $request)
    {
        $request->validate([
            'periode_id' => 'nullable|exists:periode,id',
            'status' => 'nullable|in:Menunggu,Terverifikasi,Diterima,Tidak Diterima',
        ]);

        $periode = Periode::latest()->get();

        $data = Pendaftaran::with([
            'calonSiswa.orangTua', 'periode'
        ])->when($request->periode_id, function ($q) use ($request) {
            $q->where('periode_id', $request->periode_id);
        })->when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        })->latest()->get();

        return view('administrasi.laporan', compact(
            'data', 'periode'
        ));
    }

   

    public function penggunaIndex(Request $request)
    {
        $data = User::when($request->search, function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        })->latest()->paginate(10)->withQueryString();

        $title = 'Data Pengguna';
        $route = 'pengguna';

        $columns = [
            'name' => 'Nama Pengguna',
            'email' => 'Email',
        ];

        return view('administrasi.index', compact(
            'data', 'title', 'route', 'columns'
        ));
    }

    private function penggunaFields($edit = false)
    {
        return [
            'name' => ['Nama Pengguna', 'text'],
            'email' => ['Email', 'email'],
            'password' => ['Password', 'password', [], !$edit],
            'password_confirmation' => [
                'Konfirmasi Password', 'password', [], !$edit
            ],
        ];
    }

    public function penggunaCreate()
    {
        return view('administrasi.form', [
            'title' => 'Tambah Pengguna',
            'route' => 'pengguna',
            'fields' => $this->penggunaFields(),
            'item' => null,
        ]);
    }

    public function penggunaStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function penggunaEdit(User $pengguna)
    {
        return view('administrasi.form', [
            'title' => 'Edit Pengguna',
            'route' => 'pengguna',
            'fields' => $this->penggunaFields(true),
            'item' => $pengguna,
        ]);
    }

    public function penggunaUpdate(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($pengguna->id)
            ],

            'password' => 'nullable|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function penggunaDestroy(User $pengguna)
    {
        if (auth()->id() == $pengguna->id) {
            return back()->with('error',
                'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        $pengguna->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
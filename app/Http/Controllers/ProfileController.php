<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Menampilkan halaman Member
    public function show()
    {
        $pelanggan = Pelanggan::with('member')
            ->findOrFail(session('id_pelanggan'));

        return view('visit.member', compact('pelanggan'));
    }

    // Menyimpan atau memperbarui data Member
    public function update(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'no_tlp' => 'required|max:15',
            'alamat' => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pelanggan = Pelanggan::findOrFail(
            session('id_pelanggan')
        );

        // Simpan lokasi foto lama
        $fotoLama = $pelanggan->foto;

        // Upload foto baru jika ada
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')
                ->store('foto-member', 'public');
        }

        try {
            DB::transaction(function () use (
                $request,
                $pelanggan,
                $fotoBaru
            ) {

                $dataMember = [
                    'nama_pelanggan' => $request->nama_pelanggan,
                    'alamat_pelanggan' => $request->alamat,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'no_tlp' => $request->no_tlp,
                ];

                // Jika belum memiliki Member, buat data baru
                if (!$pelanggan->id_member) {
                    $member = Member::create($dataMember);

                    $pelanggan->id_member = $member->id_member;
                } else {
                    // Jika sudah Member, perbarui datanya
                    Member::where('id_member', $pelanggan->id_member)
                        ->update($dataMember);
                }

                // Sinkronisasi data akun dengan Member
                $pelanggan->nama_pelanggan = $request->nama_pelanggan;
                $pelanggan->no_tlp = $request->no_tlp;
                $pelanggan->alamat = $request->alamat;

                // Simpan lokasi foto baru ke database
                if ($fotoBaru) {
                    $pelanggan->foto = $fotoBaru;
                }

                $pelanggan->save();

                // Perbarui session login
                session([
                    'id_member' => $pelanggan->id_member,
                    'nama' => $pelanggan->nama_pelanggan,
                ]);
            });
        } catch (\Throwable $e) {

            // Hapus foto baru jika penyimpanan gagal
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $e;
        }

        // Hapus foto lama setelah foto baru berhasil disimpan
        if ($fotoBaru && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('member.profile')
            ->with('success', 'Data Member berhasil disimpan.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $pelanggan = Pelanggan::with('member')
            ->findOrFail(session('id_pelanggan'));

        return view('visit.member', compact('pelanggan'));
    }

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

        $fotoLama = $pelanggan->foto;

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

                if (!$pelanggan->id_member) {
                    $member = Member::create($dataMember);

                    $pelanggan->id_member = $member->id_member;
                } else {
                    Member::where('id_member', $pelanggan->id_member)
                        ->update($dataMember);
                }

                $pelanggan->nama_pelanggan = $request->nama_pelanggan;
                $pelanggan->no_tlp = $request->no_tlp;
                $pelanggan->alamat = $request->alamat;

                if ($fotoBaru) {
                    $pelanggan->foto = $fotoBaru;
                }

                $pelanggan->save();

                session([
                    'id_member' => $pelanggan->id_member,
                    'nama' => $pelanggan->nama_pelanggan,
                ]);
            });
        } catch (\Throwable $e) {

            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $e;
        }

        if ($fotoBaru && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('member.profile')
            ->with('success', 'Data Member berhasil disimpan.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'title' => 'Admin Member | My Laundry',
            'header' => 'Data Member',
            'cardtitle' => 'Tabel Member',
            'inputtitle' => 'Form Input Data Member',
            'updatetitle' => 'Form Update Data Member',
            'deletetitle' => 'Delete Data Member',
        ];

        $keyword = $request->keyword;

        $data['members'] = Member::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_pelanggan', 'like', "%{$keyword}%")
                ->orWhere('no_tlp', 'like', "%{$keyword}%");
        })->get();

        $data['keyword'] = $keyword;

        return view('admin.member', $data);
    }

    // save member baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'alamat_pelanggan' => 'required',
            'jenis_kelamin' => 'required',
            'no_tlp' => 'required|max:15',
        ]);

        Member::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat_pelanggan' => $request->alamat_pelanggan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_tlp' => $request->no_tlp,
        ]);

        return redirect()->route('admin.member.index')
            ->with('success', 'Data member berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['member'] = Member::findOrFail($id);

        return view('admin.edit_member', $data);
    }

    // update data member
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'alamat_pelanggan' => 'required',
            'jenis_kelamin' => 'required',
            'no_tlp' => 'required|max:15',
        ]);

        $member->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat_pelanggan' => $request->alamat_pelanggan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_tlp' => $request->no_tlp,
        ]);

        return redirect()->route('admin.member.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    // hapus data member
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('admin.member.index')
            ->with('success', 'Data member berhasil dihapus.');
    }
}

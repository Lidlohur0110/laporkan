<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Complaint;
use App\Models\Comment;

class CommentController extends Controller
{
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
            'komentar' => 'nullable|string',
            'file_upload' => 'nullable|file|mimes:jpg,png,pdf,doc,docx,rar,xlsx|max:10240',
        ]);

        $pengaduan = Complaint::findOrFail($id);
        $pengaduan->status = $request->status;
        if ($request->has('jenis_aduan')) {
            $pengaduan->jenis_aduan = $request->jenis_aduan;
        }
        $pengaduan->save();

        $komentar = $request->komentar;
        $hasFile = $request->hasFile('file_upload');

        // Cek jika komentar atau file memang dikirim
        if ($komentar || $hasFile) {
            // Cegah komentar duplikat
            $existing = Comment::where('complaint_id', $pengaduan->id)
                ->where('user_id', Auth::id())
                ->where('comment', $komentar)
                ->first();

            if (!$existing) {
                $attachmentPath = null;
                if ($hasFile) {
                    //$attachmentPath = $request->file('file_upload')->store('attachments', 'public');
                    if ($request->hasFile('file_upload')) {
                            $file = $request->file('file_upload');
                        
                            // Buat nama file unik
                            $filename = time() . '_' . $file->getClientOriginalName();
                        
                            // Pindahkan file ke public/storage/attachments
                            $file->move(public_path('storage/attachments'), $filename);
                        
                            // Simpan nama path ke database jika perlu
                            $attachmentPath = 'attachments/' . $filename;
                        }
                    
                }

                Comment::create([
                    'complaint_id' => $pengaduan->id,
                    'user_id' => Auth::id(),
                    'comment' => $request->komentar,
                    'attachment' => $attachmentPath,
                    'status' => $request->status,
                ]);
            }
        }

        return redirect()->route('pengaduan.edit', $id)->with('success', 'Pengaduan berhasil diperbarui.');
    }

}

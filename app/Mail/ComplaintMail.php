<?php

namespace App\Mail;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ComplaintMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pengaduan;

    public function __construct(Complaint $pengaduan)
    {
        $this->pengaduan = $pengaduan;
    }

    public function build()
    {
        return $this->subject('Kode Pengaduan Anda')
                    ->view('emails.complaint')
                    ->with([
                        'kode' => $this->pengaduan->kode,
                        'nama_aduan' => $this->pengaduan->nama_aduan,
                        'nama' => $this->pengaduan->nama_sesuai_ktp,
                        'status' => $this->pengaduan->status,
                    ]);
    }
}





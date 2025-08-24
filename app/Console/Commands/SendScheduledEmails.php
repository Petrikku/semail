<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use Illuminate\Support\Facades\Mail;

class SendScheduledEmails extends Command
{
    protected $signature = 'emails:send-scheduled';
    protected $description = 'Mengirim email yang sudah dijadwalkan';

    public function handle()
    {
        $now = now();
        $emails = Schedule::where('status', 'pending')
            ->where('tanggal_dikirim', '<=', $now)
            ->get();

        if ($emails->isEmpty()) {
            $this->info('Tidak ada email yang perlu dikirim.');
            return Command::SUCCESS;
        }

        foreach ($emails as $email) {
            Mail::raw($email->isi, function ($message) use ($email) {
                $message->to($email->email_tujuan)
                        ->subject($email->judul);
            });

            $email->update(['status' => 'sent']);
        }

        $this->info($emails->count() . ' email berhasil dikirim.');
        return Command::SUCCESS;
    }
}

<?php

namespace App\Jobs;

use App\Jobs\Job;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Bus\SelfHandling;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendReminderEmail extends Job implements SelfHandling, ShouldQueue
{
    use InteractsWithQueue, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $email = 'anowar.cst@gmail.com';
        $body_msg = "Test Queue: আপনার অ্যাকাউন্টটি সফলভাবে সক্রিয় করা হয়েছে। <br/><br/>ধন্যবাদ। <br/>হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ ";
        $data = array(
            'header' => 'Pilgrim-DB Account Verification',
            'param' => $body_msg
        );
        Mail::queue('users::message', $data, function ($message) use ($email) {
            $message->to($email)
                ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট সক্রিয়করণ');
        });

        return 'email will be sent in 5 seconds.';
    }
}

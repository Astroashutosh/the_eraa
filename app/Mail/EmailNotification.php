<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
     public $data;
    public function __construct($data)
    {
      $this->data = $data;
    }
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build() 
    {
       // return $this->view('view.name');
         return $this->from($this->data['admin_email'],'EMIRROI')->subject($this->data['subject'])->view($this->data['template'])->with('data', $this->data);
    }
}

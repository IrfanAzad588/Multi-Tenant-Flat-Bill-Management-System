<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BillPaid extends Mailable
{
    use Queueable, SerializesModels;

    public $flat;
    public $categorie;
    public $total_amount;
    public $paid_amount;
    public $due_amount;
    public $date;
    public $status;

    /**
     * Create a new message instance.
     */
    public function __construct($flat, $categorie, $total_amount, $paid_amount, $due_amount, $date, $status)
    {
        $this->flat          = $flat;
        $this->categorie     = $categorie;
        $this->total_amount  = $total_amount;
        $this->paid_amount   = $paid_amount;
        $this->due_amount    = $due_amount;
        $this->date          = $date;
        $this->status        = $status;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Bill Payment Confirmation')
                    ->markdown('emails.bill.paid');
    }
}

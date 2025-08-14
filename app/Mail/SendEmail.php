<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\View;

class SendEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $rawTemplate = View::file(resource_path('views/email_template/' . $this->data['template_name'] . '.blade.php'))->render();

        $content = $this->replacePlaceholders($rawTemplate, $this->data);

        return $this->subject($this->data['subject'])
            ->html($content); // Use raw HTML content
    }

    protected function replacePlaceholders($template, $data)
    {
        foreach ($data as $key => $value) {

            $template = str_replace("{" . $key . "}", $value, $template);
        }
        return $template;
    }
}

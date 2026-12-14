<?php

use Cloudmazing\FilamentEmailLog\Filament\Resources\EmailResource;
use Cloudmazing\FilamentEmailLog\Models\Email;

// config for Cloudmazing/FilamentEmailLog
return [

    'models' => [
        'email' => Email::class,
    ],

    'resource' => [
        'class' => EmailResource::class,
        'group' => null,
        'sort' => null,
    ],

    /**
     * Define the numbers of days to keep the emails in the log database
     */
    'keep_email_for_days' => 90,

];

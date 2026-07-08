<?php
$config = get_system_config();
return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send all email
    | messages unless another mailer is explicitly specified when sending
    | the message. All additional mailers can be configured within the
    | "mailers" array. Examples of each type of mailer are provided.
    |
     */

    'default' => 'smtp',

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers that can be used
    | when delivering an email. You may specify which one you're using for
    | your mailers below. You may also add additional mailers if needed.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "resend", "log", "array",
    |            "failover", "roundrobin"
    |
     */

    'mailers' => [

        'smtp'       => [
            'transport'    => $config && isset($config['smtp_transport']) ? $config['smtp_transport'] : env('MAIL_MAILER'),
            'url'          => env('MAIL_URL'),
            'host'         => $config && isset($config['smtp_host']) ? $config['smtp_host'] : env('MAIL_HOST'),
            'port'         => $config && isset($config['smtp_port']) ? $config['smtp_port'] : env('MAIL_PORT'),
            'encryption'   => $config && isset($config['smtp_encryption']) ? $config['smtp_encryption'] : env('MAIL_ENCRYPTION'),
            'username'     => $config && isset($config['smtp_username']) ? $config['smtp_username'] : env('MAIL_USERNAME'),
            'password'     => $config && isset($config['smtp_password']) ? $config['smtp_password'] : env('MAIL_PASSWORD'),
            'timeout'      => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses'        => [
            'transport' => 'ses',
        ],

        'postmark'   => [
            'transport' => 'mailgun',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend'     => [
            'transport' => 'resend',
        ],

        'sendmail'   => [
            'transport' => 'sendmail',
            'path'      => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log'        => [
            'transport' => 'log',
            'channel'   => env('MAIL_LOG_CHANNEL'),
        ],

        'array'      => [
            'transport' => 'array',
        ],

        'failover'   => [
            'transport' => 'failover',
            'mailers'   => [
                'smtp',
                'log',
            ],
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers'   => [
                'ses',
                'postmark',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all emails sent by your application to be sent from
    | the same address. Here you may specify a name and address that is
    | used globally for all emails that are sent by your application.
    |
     */

    'from'    => [
        'address' => $config && isset($config['system_email']) ? $config['system_email'] : env('MAIL_FROM_ADDRESS'),
        'name'    => $config && isset($config['system_title']) ? $config['system_title'] : env('APP_NAME'),
    ],

];
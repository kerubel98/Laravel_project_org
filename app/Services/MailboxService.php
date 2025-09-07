<?php

namespace App\Services;

use App\Models\Mailbox;

class MailboxService
{
    protected $provider;
    protected $providerName;
    protected $config;

    public function __construct(string $providerName, array $config){
        $this->providerName = $providerName;
        $this->config = $config;
        $this->provider = $this->createProvider();
    }


    public function createMailbox(array $data)
    {
        return Mailbox::create($data);
    }
    public function updateMailbox(Mailbox $mailbox, array $data): Mailbox
    {
        $mailbox->update($data);
        return $mailbox;
    }
    public function deleteMailbox(Mailbox $mailbox): Mailbox
    {
        $mailbox->delete();
        return $mailbox;
    }

    private function createProvider()
    {

    }
}

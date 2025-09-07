<?php

namespace App\Http\Controllers;

use App\Models\Mailbox;
use App\Http\Requests\StoreMailboxRequest;
use App\Http\Requests\UpdateMailboxRequest;
use App\Services\MailboxService;
use Google\Service\Docs\Request;

class MailboxController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $mailboxService;

    public function __construct(MailboxService $mailboxService){
        $this->mailboxService = $mailboxService;
    }
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|unique:mailboxes',
            'password' => 'required|min:8',
        ]);

        $mailbox = $this->mailboxService->createMailbox($data);

        return response()->json($mailbox, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Mailbox $mailbox)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mailbox $mailbox)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMailboxRequest $request, Mailbox $mailbox)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mailbox $mailbox)
    {
        //
    }
}

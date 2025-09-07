<?php

namespace App\Exceptions;
use Exception;

class PositionAssignmentException extends Exception
{
    /**
     * Create a new class instance.
     */

    protected $userMessage;
    protected $details;

    public function __construct($message = "", $userMessage = "Position assignment failed", $details = "", $code = 0, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->userMessage = $userMessage;
        $this->details = $details;
    }

    public function getUserMessage()
    {
        return $this->userMessage;
    }

    public function getDetails()
    {
        return $this->details;
    }

    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => $this->getUserMessage(),
                'details' => $this->getDetails()
            ], 422);
        }

        return redirect()->back()->withErrors([
            'error' => $this->getUserMessage(),
            'details' => $this->getDetails()
        ]);
    }
}

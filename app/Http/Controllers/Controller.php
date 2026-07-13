<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function currentStaffId(): ?int
    {
        return auth('staff')->id() ?? auth()->id();
    }
}

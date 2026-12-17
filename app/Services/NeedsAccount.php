<?php

namespace App\Services;

/** A visitor's link cannot be created as a trial, but may be fine once they have an account. */
class NeedsAccount extends \RuntimeException
{
}

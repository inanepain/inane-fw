<?php

declare(strict_types=1);

namespace Knot\Session;

/**
 * Login state after password verification.
 */
enum LoginChallengePhase: string {
    case Otp = 'otp';
    case Enrolment = 'enrolment';
}

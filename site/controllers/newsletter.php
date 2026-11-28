<?php

use Kirby\Toolkit\V;

/**
 * Newsletter sign-up.
 * Not connected to a provider yet: no subscriptions are created.
 *
 * No CSRF token on purpose: the form sits in the footer of every page,
 * and a token would start a session for every visitor and disable the page cache.
 * The request changes no account state; the provider's double opt-in is the real guard.
 */
return function ($kirby) {
  $email = '';
  $error = null;
  $done  = false;
  $consent = false;
  $errorField = null;

  if ($kirby->request()->is('POST')) {
    $email = trim((string)get('email', ''));
    $consent = get('consent') === 'yes';

    if (empty(get('website')) === false) {
      // Honeypot filled in: a bot. Pretend it worked.
      $email = '';
      $done  = true;
    } elseif (V::email($email) === false) {
      $error = 'Enter a valid email address, like name@example.com.';
      $errorField = 'email';
    } elseif ($consent === false) {
      $error = 'Tick the box to agree to receive the HYPERKAVKAZ newsletter.';
      $errorField = 'consent';
    } else {
      // TODO: connect a provider with double opt-in, consent evidence and unsubscribe support.
      // Record the consent wording/version and timestamp; confirm success only after acceptance.
      $error = 'Newsletter sign-up is not available yet. Please try again after launch.';
    }
  }

  return [
    'email' => $email,
    'error' => $error,
    'done'  => $done,
    'consent' => $consent,
    'errorField' => $errorField,
  ];
};

<?php

namespace App\Security\Voter;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

class StatusVoter extends Voter
{
    public const STATUS_CHANGE = 'STATUS_CHANGE';
    public const QUOTE_UPDATE = 'QUOTE_UPDATE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        // replace with your own logic
        // https://symfony.com/doc/current/security/voters.html
        return in_array($attribute, [self::STATUS_CHANGE, self::QUOTE_UPDATE])
            && $subject instanceof \App\Entity\ServiceRequest;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        // if the user is anonymous, do not grant access
        if (!$user instanceof UserInterface) {
            return false;
        }

        // ... (check conditions and return true to grant permission) ...
        if ($attribute === self::STATUS_CHANGE) {
            if (in_array('ROLE_PARTNER', $user->getRoles())) {
                return $subject->getStatus() === 0 || $subject->getStatus() === 2;
            }
            return true;
        } else if ($attribute === self::QUOTE_UPDATE) {
            if (!in_array('ROLE_PARTNER', $user->getRoles())) {
                return false;
            }
            return ($subject->getStatus() === 1);
        }

        return false;
    }
}

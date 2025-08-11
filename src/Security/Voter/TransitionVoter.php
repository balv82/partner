<?php

namespace App\Security\Voter;

use App\Entity\ServiceRequest;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

class TransitionVoter extends Voter
{
    public const TRANSITION_SUBMIT = 'submit';
    public const TRANSITION_QUOTE = 'quote';
    public const TRANSITION_ACCEPT = 'accept';
    public const TRANSITION_REJECT = 'reject';
    public const TRANSITION_REFUSE = 'refuse';
    public const TRANSITION_MODIFY = 'modify';
    public const TRANSITION_START = 'start';
    public const TRANSITION_FINISH = 'finish';
    public const TRANSITION_ARCHIVE = 'archive';

    private const PARTNER_RULES = [
        ServiceRequest::STATUS_DRAFT => ['submit'],
        ServiceRequest::STATUS_QUOTED => ['accept', 'reject', 'refuse', 'modify'],
        ServiceRequest::STATUS_READY => ['modify']
    ];

    private const ADMIN_RULES = [
        [ServiceRequest::STATUS_DRAFT, 'cancel', ServiceRequest::STATUS_CANCELLED],
        [ServiceRequest::STATUS_AWAITING_QUOTE, 'cancel', ServiceRequest::STATUS_CANCELLED],
        [ServiceRequest::STATUS_AWAITING_QUOTE, 'quote', ServiceRequest::STATUS_QUOTED],
        [ServiceRequest::STATUS_READY, 'cancel', ServiceRequest::STATUS_CANCELLED],
        [ServiceRequest::STATUS_READY, 'start', ServiceRequest::STATUS_STARTED],
        [ServiceRequest::STATUS_STARTED, 'cancel', ServiceRequest::STATUS_CANCELLED],
        [ServiceRequest::STATUS_STARTED, 'finish', ServiceRequest::STATUS_FINISHED],
        [ServiceRequest::STATUS_FINISHED, 'archive', ServiceRequest::STATUS_ARCHIVED],
    ];

    protected function supports(string $attribute, mixed $subject): bool
    {
        // replace with your own logic
        // https://symfony.com/doc/current/security/voters.html
        return in_array($attribute, [self::TRANSITION_SUBMIT, self::TRANSITION_QUOTE, self::TRANSITION_ACCEPT,
                self::TRANSITION_REJECT, self::TRANSITION_REFUSE, self::TRANSITION_MODIFY,
                self::TRANSITION_START, self::TRANSITION_FINISH, self::TRANSITION_ARCHIVE])
            && $subject instanceof \App\Entity\ServiceRequest;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        /** @var ServiceRequest $request */
        $user = $token->getUser();
        $request = $subject;

        // if the user is anonymous, do not grant access
        if (!$user instanceof UserInterface) {
            return false;
        }

        if (in_array('ROLE_PARTNER', $user->getRoles())) {
            return ($request->getStatus() === ServiceRequest::STATUS_DRAFT && $attribute === self::TRANSITION_SUBMIT) ||
                ($request->getStatus() === ServiceRequest::STATUS_QUOTED && $attribute === self::TRANSITION_ACCEPT) ||
                ($request->getStatus() === ServiceRequest::STATUS_QUOTED && $attribute === self::TRANSITION_REFUSE) ||
                ($request->getStatus() === ServiceRequest::STATUS_QUOTED && $attribute === self::TRANSITION_REJECT) ||
                ($request->getStatus() === ServiceRequest::STATUS_QUOTED && $attribute === self::TRANSITION_MODIFY) ||
                ($request->getStatus() === ServiceRequest::STATUS_READY && $attribute === self::TRANSITION_MODIFY);

        } else {
            return ($request->getStatus() === ServiceRequest::STATUS_DRAFT && $attribute === self::TRANSITION_SUBMIT) ||
                ($request->getStatus() === ServiceRequest::STATUS_QUOTED && $attribute === self::TRANSITION_ACCEPT) ||
                ($request->getStatus() === ServiceRequest::STATUS_QUOTED && $attribute === self::TRANSITION_REFUSE) ||
                ($request->getStatus() === ServiceRequest::STATUS_QUOTED && $attribute === self::TRANSITION_REJECT) ||
                ($request->getStatus() === ServiceRequest::STATUS_QUOTED && $attribute === self::TRANSITION_MODIFY) ||
                ($request->getStatus() === ServiceRequest::STATUS_READY && $attribute === self::TRANSITION_MODIFY);
        }
    }
}

<?php

namespace SportOase\Security;

use Doctrine\ORM\EntityManagerInterface;
use SportOase\Entity\User;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

class DevAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private RouterInterface $router
    ) {}

    public function supports(Request $request): ?bool
    {
        // Nur im Dev-Mode aktiv
        if ($_ENV['DEV_MODE'] !== 'true' && $_ENV['ENABLE_SSO'] !== 'false') {
            return false;
        }

        return $request->attributes->get('_route') === 'dev_login'
            && $request->request->has('role');
    }

    public function authenticate(Request $request): Passport
    {
        $role = $request->request->get('role');
        $username = 'dev_' . $role;

        return new SelfValidatingPassport(
            new UserBadge($username, function() use ($role, $username) {
                return $this->loadOrCreateDevUser($username, $role);
            })
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return new RedirectResponse($this->router->generate('sportoase_dashboard'));
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new RedirectResponse($this->router->generate('app_login'));
    }

    private function loadOrCreateDevUser(string $username, string $role): User
    {
        $user = $this->entityManager
            ->getRepository(User::class)
            ->findOneBy(['username' => $username]);

        if (!$user) {
            $user = new User();
            $user->setUsername($username);
            $user->setIservId('dev_' . uniqid());
            $user->setCreatedAt(new \DateTime());
        }

        $roleMap = [
            'admin' => ['ROLE_USER', 'ROLE_TEACHER', 'ROLE_ADMIN'],
            'teacher' => ['ROLE_USER', 'ROLE_TEACHER'],
            'user' => ['ROLE_USER'],
        ];

        $user->setEmail($username . '@localhost');
        $user->setFullName('Dev ' . ucfirst($role));
        $user->setRoles($roleMap[$role] ?? ['ROLE_USER']);
        $user->setIsActive(true);
        $user->setUpdatedAt(new \DateTime());

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }
}

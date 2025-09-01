<?php

namespace Drupal\registration\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpKernel\Event\RequestEvent;

/**
 * RegisterTitleSubscriber created to modify title of register user page.
 */
class RegisterTitleSubscriber implements EventSubscriberInterface {

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents() {
    return [
      KernelEvents::REQUEST => [['onUserRequest']],
    ];
  }

  /**
   * Sets a custom title for the user registration page.
   */
  public function onUserRequest(RequestEvent $event) {
    $request = $event->getRequest();
    $route_name = $request->attributes->get('_route');

    if ($route_name === 'user.register') {
      $request->attributes->set('_title', 'Become an Author');
    }
  }

}

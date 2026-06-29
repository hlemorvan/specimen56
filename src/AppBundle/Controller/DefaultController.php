<?php

namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Response;

class DefaultController extends Controller
{
    public function indexAction()
    {
        return $this->render('AppBundle:Default:index.html.twig', [
            'symfony_version' => \Symfony\Component\HttpKernel\Kernel::VERSION,
            'php_version'     => PHP_VERSION,
        ]);
    }
}

<?php

namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Response;

class DefaultController extends Controller
{
    public function indexAction()
    {
        return new Response('Symfony ' . \Symfony\Component\HttpKernel\Kernel::VERSION . ' / PHP ' . PHP_VERSION);
    }
}

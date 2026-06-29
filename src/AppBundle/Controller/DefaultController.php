<?php

namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Response;
use AppBundle\Entity\Page;

class DefaultController extends Controller
{
    public function indexAction()
    {
        return $this->render('AppBundle:Default:index.html.twig', [
            'symfony_version' => \Symfony\Component\HttpKernel\Kernel::VERSION,
            'php_version'     => PHP_VERSION,
        ]);
    }

    public function doctrineAction()
    {
        $em = $this->getDoctrine()->getManager();
        $pages = $em->getRepository('AppBundle:Page')->findAll();
        return new Response('Doctrine OK — ' . count($pages) . ' page(s) in DB');
    }

    public function redisAction()
    {
        $client = new \Predis\Client(['scheme' => 'tcp', 'host' => 'redis', 'port' => 6379]);
        $client->set('specimen56:ping', 'PONG');
        $value = $client->get('specimen56:ping');
        return new Response('Redis OK — ' . $value);
    }
}

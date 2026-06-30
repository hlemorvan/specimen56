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

    public function doctrineAction()
    {
        $em = $this->getDoctrine()->getManager();
        $offers = $em->getRepository('AppBundle:Offer')->findAll();
        return new Response('Doctrine OK — ' . count($offers) . ' offer(s) in DB');
    }

    public function elasticsearchAction()
    {
        $client = \Elasticsearch\ClientBuilder::create()
            ->setHosts(['elasticsearch:9200'])
            ->build();
        $info = $client->info();
        return new Response('Elasticsearch OK — v' . $info['version']['number']);
    }

    public function rabbitmqAction()
    {
        $conn = new \PhpAmqpLib\Connection\AMQPStreamConnection('rabbitmq', 5672, 'guest', 'guest');
        $channel = $conn->channel();
        $channel->queue_declare('specimen56', false, false, false, false);
        $msg = new \PhpAmqpLib\Message\AMQPMessage('Hello BSS 2016');
        $channel->basic_publish($msg, '', 'specimen56');
        $channel->close();
        $conn->close();
        return new Response('RabbitMQ OK — message published');
    }

    public function redisAction()
    {
        $client = new \Predis\Client(['scheme' => 'tcp', 'host' => 'redis', 'port' => 6379]);
        $client->set('specimen56:ping', 'PONG');
        $value = $client->get('specimen56:ping');
        return new Response('Redis OK — ' . $value);
    }
}

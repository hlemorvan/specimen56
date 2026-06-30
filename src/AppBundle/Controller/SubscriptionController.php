<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Subscription;
use AppBundle\Form\SubscriptionType;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

class SubscriptionController extends Controller
{
    public function indexAction()
    {
        $subscriptions = $this->getDoctrine()->getRepository('AppBundle:Subscription')
            ->findBy(array(), array('startDate' => 'DESC'));
        return $this->render('AppBundle:Subscription:index.html.twig', array('subscriptions' => $subscriptions));
    }

    public function newAction(Request $request)
    {
        $subscription = new Subscription();
        $form         = $this->createForm(new SubscriptionType(), $subscription);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($subscription);
            $em->flush();
            $this->publishCreatedEvent($subscription);
            return $this->redirectToRoute('subscription_list');
        }

        return $this->render('AppBundle:Subscription:new.html.twig', array('form' => $form->createView()));
    }

    private function publishCreatedEvent(Subscription $subscription)
    {
        try {
            $conn = new AMQPStreamConnection('rabbitmq', 5672, 'guest', 'guest');
            $ch   = $conn->channel();
            $ch->exchange_declare('bss', 'topic', false, true, false);
            $payload = json_encode(array(
                'subscription_id' => $subscription->getId(),
                'customer_id'     => $subscription->getCustomer()->getId(),
                'offer_id'        => $subscription->getOffer()->getId(),
                'status'          => $subscription->getStatus(),
                'start_date'      => $subscription->getStartDate()->format('Y-m-d'),
            ));
            $msg = new AMQPMessage($payload, array('content_type' => 'application/json', 'delivery_mode' => 2));
            $ch->basic_publish($msg, 'bss', 'bss.subscription.created');
            $ch->close();
            $conn->close();
        } catch (\Exception $e) {
            // Pub/sub non bloquant : on log silencieusement
        }
    }
}

<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Subscription;
use AppBundle\Form\SubscriptionType;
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
            return $this->redirectToRoute('subscription_list');
        }

        return $this->render('AppBundle:Subscription:new.html.twig', array('form' => $form->createView()));
    }
}

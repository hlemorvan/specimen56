<?php

namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;

class DashboardController extends Controller
{
    public function indexAction()
    {
        $em = $this->getDoctrine()->getManager();

        $countCustomers     = $em->createQuery('SELECT COUNT(c.id) FROM AppBundle:Customer c')->getSingleScalarResult();
        $countOffers        = $em->createQuery('SELECT COUNT(o.id) FROM AppBundle:Offer o')->getSingleScalarResult();
        $countSubscriptions = $em->createQuery('SELECT COUNT(s.id) FROM AppBundle:Subscription s')->getSingleScalarResult();

        $lastSubscriptions = $em->getRepository('AppBundle:Subscription')
            ->findBy(array(), array('startDate' => 'DESC'), 5);

        return $this->render('AppBundle:Dashboard:index.html.twig', array(
            'total_customers'     => $countCustomers,
            'total_offers'        => $countOffers,
            'total_subscriptions' => $countSubscriptions,
            'last_subscriptions'  => $lastSubscriptions,
        ));
    }
}

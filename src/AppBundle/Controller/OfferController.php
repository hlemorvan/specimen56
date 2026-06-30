<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Offer;
use AppBundle\Form\OfferType;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

class OfferController extends Controller
{
    public function indexAction()
    {
        $offers = $this->getDoctrine()->getRepository('AppBundle:Offer')->findAll();
        return $this->render('AppBundle:Offer:index.html.twig', array('offers' => $offers));
    }

    public function showAction($id)
    {
        $offer = $this->getDoctrine()->getRepository('AppBundle:Offer')->find($id);
        if (!$offer) throw $this->createNotFoundException();
        return $this->render('AppBundle:Offer:show.html.twig', array('offer' => $offer));
    }

    public function newAction(Request $request)
    {
        $offer = new Offer();
        $form  = $this->createForm(new OfferType(), $offer);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($offer);
            $em->flush();
            return $this->redirectToRoute('offer_show', array('id' => $offer->getId()));
        }

        return $this->render('AppBundle:Offer:new.html.twig', array('form' => $form->createView()));
    }
}

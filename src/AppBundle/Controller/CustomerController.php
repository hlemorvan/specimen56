<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Customer;
use AppBundle\Form\CustomerType;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

class CustomerController extends Controller
{
    public function indexAction()
    {
        $customers = $this->getDoctrine()->getRepository('AppBundle:Customer')->findAll();
        return $this->render('AppBundle:Customer:index.html.twig', array('customers' => $customers));
    }

    public function showAction($id)
    {
        $customer = $this->getDoctrine()->getRepository('AppBundle:Customer')->find($id);
        if (!$customer) throw $this->createNotFoundException();
        return $this->render('AppBundle:Customer:show.html.twig', array('customer' => $customer));
    }

    public function newAction(Request $request)
    {
        $customer = new Customer();
        $form     = $this->createForm(new CustomerType(), $customer);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($customer);
            $em->flush();
            return $this->redirectToRoute('customer_show', array('id' => $customer->getId()));
        }

        return $this->render('AppBundle:Customer:new.html.twig', array('form' => $form->createView()));
    }
}

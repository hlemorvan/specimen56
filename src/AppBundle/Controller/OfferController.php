<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Offer;
use AppBundle\Form\OfferType;
use Predis\Client as RedisClient;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

class OfferController extends Controller
{
    const CACHE_KEY = 'offers:list';
    const CACHE_TTL = 60;

    private function getRedis()
    {
        return new RedisClient(array('scheme' => 'tcp', 'host' => 'redis', 'port' => 6379));
    }

    public function indexAction()
    {
        $redis = $this->getRedis();
        $cached = $redis->get(self::CACHE_KEY);

        if ($cached !== null) {
            $offers = unserialize($cached);
        } else {
            $offers = $this->getDoctrine()->getRepository('AppBundle:Offer')->findAll();
            $redis->setex(self::CACHE_KEY, self::CACHE_TTL, serialize($offers));
        }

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
            $this->getRedis()->del(array(self::CACHE_KEY));
            $this->indexOffer($offer);
            return $this->redirectToRoute('offer_show', array('id' => $offer->getId()));
        }

        return $this->render('AppBundle:Offer:new.html.twig', array('form' => $form->createView()));
    }

    private function getEsClient()
    {
        return \Elasticsearch\ClientBuilder::create()
            ->setHosts(array('elasticsearch:9200'))
            ->build();
    }

    private function indexOffer(Offer $offer)
    {
        try {
            $this->getEsClient()->index(array(
                'index' => 'specimen56',
                'type'  => 'offer',
                'id'    => $offer->getId(),
                'body'  => array(
                    'name'        => $offer->getName(),
                    'description' => $offer->getDescription(),
                    'price'       => (float) $offer->getPrice(),
                    'type'        => $offer->getType(),
                    'active'      => $offer->isActive(),
                ),
            ));
        } catch (\Exception $e) {
            // Indexation non bloquante
        }
    }
}

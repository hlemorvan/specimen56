<?php

namespace AppBundle\DataFixtures\ORM;

use AppBundle\Entity\Customer;
use AppBundle\Entity\Offer;
use AppBundle\Entity\Subscription;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Common\Persistence\ObjectManager;

class LoadAppFixtures implements FixtureInterface
{
    public function load(ObjectManager $em)
    {
        $offersData = array(
            array('Forfait Mobile 20 Go',  'Appels illimités + 20 Go data 4G. Roaming UE inclus.',         19.99, Offer::TYPE_MOBILE),
            array('Box Internet Fibre',    "Fibre optique jusqu'à 200 Mb/s. TV incluse. Sans engagement.", 29.99, Offer::TYPE_BOX),
            array('Ligne Fixe Pro',        'Ligne fixe professionnelle. Appels illimités vers fixes FR/UE.', 14.99, Offer::TYPE_FIXE),
        );

        $offerEntities = array();
        foreach ($offersData as $data) {
            $o = (new Offer())
                ->setName($data[0])
                ->setDescription($data[1])
                ->setPrice($data[2])
                ->setType($data[3]);
            $em->persist($o);
            $offerEntities[] = $o;
        }

        $customersData = array(
            array('Dupont',  'Jean',   'jean.dupont@example.com',   '06 12 34 56 78'),
            array('Martin',  'Sophie', 'sophie.martin@example.com', '06 98 76 54 32'),
            array('Bernard', 'Luc',    'luc.bernard@example.com',   null),
        );

        $customerEntities = array();
        foreach ($customersData as $data) {
            $c = (new Customer())
                ->setLastName($data[0])
                ->setFirstName($data[1])
                ->setEmail($data[2])
                ->setPhone($data[3]);
            $em->persist($c);
            $customerEntities[] = $c;
        }

        $em->flush();

        $sub1 = (new Subscription())
            ->setCustomer($customerEntities[0])
            ->setOffer($offerEntities[0])
            ->setStatus(Subscription::STATUS_ACTIVE);

        $sub2 = (new Subscription())
            ->setCustomer($customerEntities[1])
            ->setOffer($offerEntities[1])
            ->setStatus(Subscription::STATUS_PENDING);

        $sub3 = (new Subscription())
            ->setCustomer($customerEntities[0])
            ->setOffer($offerEntities[2])
            ->setStatus(Subscription::STATUS_SUSPENDED);

        $em->persist($sub1);
        $em->persist($sub2);
        $em->persist($sub3);
        $em->flush();
    }
}

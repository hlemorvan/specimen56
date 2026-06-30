<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="subscription")
 */
class Subscription
{
    const STATUS_PENDING   = 'pending';
    const STATUS_ACTIVE    = 'active';
    const STATUS_SUSPENDED = 'suspended';

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\ManyToOne(targetEntity="Customer", inversedBy="subscriptions")
     * @ORM\JoinColumn(nullable=false)
     */
    private $customer;

    /**
     * @ORM\ManyToOne(targetEntity="Offer")
     * @ORM\JoinColumn(nullable=false)
     */
    private $offer;

    /** @ORM\Column(type="datetime") */
    private $startDate;

    /** @ORM\Column(type="string", length=20) */
    private $status;

    public function __construct()
    {
        $this->startDate = new \DateTime();
        $this->status    = self::STATUS_PENDING;
    }

    public function getId() { return $this->id; }
    public function getCustomer() { return $this->customer; }
    public function setCustomer(Customer $c) { $this->customer = $c; return $this; }
    public function getOffer() { return $this->offer; }
    public function setOffer(Offer $o) { $this->offer = $o; return $this; }
    public function getStartDate() { return $this->startDate; }
    public function getStatus() { return $this->status; }
    public function setStatus($v) { $this->status = $v; return $this; }
}

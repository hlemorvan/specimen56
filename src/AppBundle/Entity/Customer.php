<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Entity
 * @ORM\Table(name="customer")
 */
class Customer
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /** @ORM\Column(type="string", length=100) */
    private $lastName;

    /** @ORM\Column(type="string", length=100) */
    private $firstName;

    /** @ORM\Column(type="string", length=255, unique=true) */
    private $email;

    /** @ORM\Column(type="string", length=20, nullable=true) */
    private $phone;

    /** @ORM\Column(type="datetime") */
    private $createdAt;

    /** @ORM\OneToMany(targetEntity="Subscription", mappedBy="customer") */
    private $subscriptions;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->subscriptions = new ArrayCollection();
    }

    public function getId() { return $this->id; }
    public function getLastName() { return $this->lastName; }
    public function setLastName($v) { $this->lastName = $v; return $this; }
    public function getFirstName() { return $this->firstName; }
    public function setFirstName($v) { $this->firstName = $v; return $this; }
    public function getFullName() { return $this->firstName . ' ' . $this->lastName; }
    public function getEmail() { return $this->email; }
    public function setEmail($v) { $this->email = $v; return $this; }
    public function getPhone() { return $this->phone; }
    public function setPhone($v) { $this->phone = $v; return $this; }
    public function getCreatedAt() { return $this->createdAt; }
    public function getSubscriptions() { return $this->subscriptions; }
}

<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="offer")
 */
class Offer
{
    const TYPE_MOBILE = 'mobile';
    const TYPE_BOX    = 'box';
    const TYPE_FIXE   = 'fixe';

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /** @ORM\Column(type="string", length=255) */
    private $name;

    /** @ORM\Column(type="text") */
    private $description;

    /** @ORM\Column(type="decimal", precision=8, scale=2) */
    private $price;

    /** @ORM\Column(type="string", length=20) */
    private $type;

    /** @ORM\Column(type="boolean") */
    private $active;

    public function __construct()
    {
        $this->active = true;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function setName($v) { $this->name = $v; return $this; }
    public function getDescription() { return $this->description; }
    public function setDescription($v) { $this->description = $v; return $this; }
    public function getPrice() { return $this->price; }
    public function setPrice($v) { $this->price = $v; return $this; }
    public function getType() { return $this->type; }
    public function setType($v) { $this->type = $v; return $this; }
    public function isActive() { return $this->active; }
    public function setActive($v) { $this->active = $v; return $this; }
}

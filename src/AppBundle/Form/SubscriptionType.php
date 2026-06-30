<?php

namespace AppBundle\Form;

use AppBundle\Entity\Subscription;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SubscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('customer', 'entity', array(
                'class'       => 'AppBundle:Customer',
                'choice_label' => 'fullName',
            ))
            ->add('offer', 'entity', array(
                'class'        => 'AppBundle:Offer',
                'choice_label' => 'name',
            ))
            ->add('status', 'choice', array(
                'choices' => array(
                    Subscription::STATUS_PENDING   => 'En attente',
                    Subscription::STATUS_ACTIVE    => 'Actif',
                    Subscription::STATUS_SUSPENDED => 'Suspendu',
                ),
            ))
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array('data_class' => 'AppBundle\Entity\Subscription'));
    }

    public function getName() { return 'subscription'; }
}

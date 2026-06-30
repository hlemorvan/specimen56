<?php

namespace AppBundle\Form;

use AppBundle\Entity\Offer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OfferType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name',        'text')
            ->add('description', 'textarea')
            ->add('price',       'money',  array('currency' => 'EUR'))
            ->add('type',        'choice', array(
                'choices' => array(
                    Offer::TYPE_MOBILE => 'Mobile',
                    Offer::TYPE_BOX    => 'Box',
                    Offer::TYPE_FIXE   => 'Fixe',
                ),
            ))
            ->add('active', 'checkbox', array('required' => false))
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array('data_class' => 'AppBundle\Entity\Offer'));
    }

    public function getName() { return 'offer'; }
}

<?php

namespace AppBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class IndexOffersCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this->setName('app:index-offers')
             ->setDescription('Indexe toutes les offres dans Elasticsearch');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $em = $this->getContainer()->get('doctrine')->getManager();
        $offers = $em->getRepository('AppBundle:Offer')->findAll();

        $client = \Elasticsearch\ClientBuilder::create()
            ->setHosts(array('elasticsearch:9200'))
            ->build();

        $count = 0;
        foreach ($offers as $offer) {
            $client->index(array(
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
            $count++;
            $output->writeln(sprintf('  Indexé : [%d] %s', $offer->getId(), $offer->getName()));
        }

        $output->writeln(sprintf('<info>%d offre(s) indexée(s) dans Elasticsearch.</info>', $count));
    }
}

<?php

namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class SearchController extends Controller
{
    public function indexAction(Request $request)
    {
        if ($request->isXmlHttpRequest()) {
            return new JsonResponse($this->search($request->query->get('q', '')));
        }
        return $this->render('AppBundle:Search:index.html.twig');
    }

    private function search($query)
    {
        if (strlen(trim($query)) < 2) return array();

        try {
            $client = \Elasticsearch\ClientBuilder::create()
                ->setHosts(array('elasticsearch:9200'))
                ->build();

            $results = $client->search(array(
                'index' => 'specimen56',
                'type'  => 'offer',
                'body'  => array(
                    'query' => array(
                        'multi_match' => array(
                            'query'  => $query,
                            'fields' => array('name^2', 'description'),
                        ),
                    ),
                ),
            ));

            $hits = array();
            foreach ($results['hits']['hits'] as $hit) {
                $hits[] = array(
                    'id'    => $hit['_id'],
                    'name'  => $hit['_source']['name'],
                    'price' => $hit['_source']['price'],
                    'type'  => $hit['_source']['type'],
                );
            }
            return $hits;
        } catch (\Exception $e) {
            return array();
        }
    }
}

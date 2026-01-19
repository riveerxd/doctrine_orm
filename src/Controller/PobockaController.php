<?php

namespace App\Controller;

use App\Entity\Pobocka;
use App\Entity\Zamestnanec;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PobockaController extends AbstractController
{
    #[Route('/pobocka/nova', name: 'vytvorit_pobocku')]
    public function vytvorPobocku(ManagerRegistry $doctrine): Response
    {
        $entityManager = $doctrine->getManager();

        $pobocka = new Pobocka();
        $pobocka->setCisloPopisne('456');
        $pobocka->setUlice('Senovazne namesti');
        $pobocka->setMesto('Praha');
        $pobocka->setKodZeme('CZE');
        $pobocka->setJmenoVedouciho('Jan Novak');

        $entityManager->persist($pobocka);
        $entityManager->flush();

        return new Response('Pobocka byla vytvorena s ID: ' . $pobocka->getId());
    }

    #[Route('/pobocka/{id}', name: 'zobrazit_pobocku')]
    public function zobrazPobocku(ManagerRegistry $doctrine, int $id): Response
    {
        $pobocka = $doctrine->getRepository(Pobocka::class)->find($id);

        if (!$pobocka) {
            return new Response('Pobocka s ID ' . $id . ' nebyla nalezena', 404);
        }

        $html = '<h1>Pobocka #' . $pobocka->getId() . '</h1>';
        $html .= '<p>Adresa: ' . $pobocka->getUlice() . ' ' . $pobocka->getCisloPopisne() . ', ' . $pobocka->getMesto() . '</p>';
        $html .= '<p>Zeme: ' . $pobocka->getKodZeme() . '</p>';

        if ($pobocka->getJmenoVedouciho()) {
            $html .= '<p>Vedouci: ' . $pobocka->getJmenoVedouciho() . '</p>';
        }

        return new Response($html);
    }

    #[Route('/zamestnanec/novy/{pobockaId}', name: 'vytvorit_zamestnance')]
    public function vytvorZamestnance(ManagerRegistry $doctrine, int $pobockaId): Response
    {
        $entityManager = $doctrine->getManager();

        $pobocka = $entityManager->getRepository(Pobocka::class)->find($pobockaId);
        if (!$pobocka) {
            return new Response('Pobocka s ID ' . $pobockaId . ' neexistuje!', 404);
        }

        $zamestnanec = new Zamestnanec();
        $zamestnanec->setJmeno('Petr');
        $zamestnanec->setPrijmeni('Svoboda');
        $zamestnanec->setEmail('petr.svoboda@jecna.cz');
        $zamestnanec->setTelefon('+420 777 123 456');
        $zamestnanec->setPozice('Programator');
        $zamestnanec->setPobocka($pobocka);

        $entityManager->persist($zamestnanec);
        $entityManager->flush();

        return new Response(
            'Zamestnanec ' . $zamestnanec->getJmeno() . ' ' . $zamestnanec->getPrijmeni() .
            ' vytvoren s ID: ' . $zamestnanec->getId() .
            ' (pobocka: ' . $pobocka->getMesto() . ')'
        );
    }
}

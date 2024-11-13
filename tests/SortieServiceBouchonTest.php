<?php

namespace App\Tests;

use App\Entity\Etat;
use App\Entity\Participant;
use App\Entity\Sortie;
use App\Service\SortieServiceBouchon;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class SortieServiceBouchonTest extends KernelTestCase
{
    public function testNeFaitRienSiEtatEstAnnulee():void
    {
        // (1) boot the Symfony kernel
        self::bootKernel();

        // (2) use static::getContainer() to access the service container
        $container = static::getContainer();

        // (3) run some service & test the result
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $e0 = new Etat();
        $e0->setLibelle('Annulée');

        $s0 = new Sortie();
        $s0->setEtat($e0);

        $sAvant = $s0;

        $sortieServiceBouchon->testMettreAJourEtatSortie($s0);

        $this->assertEquals($sAvant, $s0);
    }

    public function testAttributsManquants(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $s01 = new Sortie();
        $s01->setNom("TestAttributsManquants1");

        $sortieServiceBouchon->testMettreAJourEtatSortie($s01);

        $this->assertTrue($s01->getEtat()->getLibelle() === 'En création');
    }

    public function testMajVersEtatHistorisee(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        /*
         * (!$sortie->getDateHeureDebut() || !$sortie->getDateLimiteInscription() || !$sortie->getDuree()
            || !$sortie->getParticipants() || !$sortie->getNbInscriptionMax() || !$sortie->getEtat())
         */
        $s1 = new Sortie();
        $s1->setNom("TestH1")
            ->setDateHeureDebut(new \DateTimeImmutable('- 1 month'))
            ->setDateLimiteInscription(new \DateTimeImmutable('- 2 months'))
            ->setDuree(5)
            ->setNbInscriptionMax(2)
            ->setEtat(new Etat());

        $sortieServiceBouchon->testMettreAJourEtatSortie($s1);

        $this->assertTrue($s1->getEtat()->getLibelle() === 'Historisée');
    }

    public function testMajVersEtatPassee(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $s2 = new Sortie();
        $s2->setNom("TestP1")
            ->setDateHeureDebut(new \DateTimeImmutable('- 1 day'))
            ->setDateLimiteInscription(new \DateTimeImmutable('- 1 month'))
            ->setDuree(60)
            ->setNbInscriptionMax(2)
            ->setEtat(new Etat());

        $sortieServiceBouchon->testMettreAJourEtatSortie($s2);

        $this->assertTrue($s2->getEtat()->getLibelle() === 'Passée');
    }

    public function testMajVersEtatEnCours(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $s3 = new Sortie();
        $s3->setNom("TestEnCours1")
            ->setDateHeureDebut(new \DateTimeImmutable('- 2 hour'))
            ->setDateLimiteInscription(new \DateTimeImmutable('- 1 month'))
            ->setDuree(200)
            ->setNbInscriptionMax(2)
            ->setEtat(new Etat());

        $sortieServiceBouchon->testMettreAJourEtatSortie($s3);

        $this->assertTrue($s3->getEtat()->getLibelle() === 'Activité en cours');
    }

    public function testEtatIncoherentPasseEnEtatEnCreation(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $e2 = new Etat();
        $e2->setLibelle('vfdf');

        $s4 = new Sortie();
        $s4->setNom("TestEnCréa1")
            ->setDateHeureDebut(new \DateTimeImmutable('+ 2 months'))
            ->setDateLimiteInscription(new \DateTimeImmutable('+ 1 month'))
            ->setDuree(60)
            ->setNbInscriptionMax(2)
            ->setEtat($e2);

        $sortieServiceBouchon->testMettreAJourEtatSortie($s4);

        $this->assertTrue($s4->getEtat()->getLibelle() === 'En création');
    }

    public function testEtatEnCreationPasseAOuvertSiParticipants(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $e3 = new Etat();
        $e3->setLibelle('En création');

        $p1 = new Participant();
        $p11 = new Participant();

        $s5 = new Sortie();
        $s5->setNom("TestEnCréaVersOuvert")
            ->setDateHeureDebut(new \DateTimeImmutable('+ 2 months'))
            ->setDateLimiteInscription(new \DateTimeImmutable('+ 1 month'))
            ->setDuree(60)
            ->setNbInscriptionMax(3)
            ->setOrganisateur($p1)
            ->addParticipant($p1)
            ->addParticipant($p11)
            ->setEtat($e3);

        $sortieServiceBouchon->testMettreAJourEtatSortie($s5);

        $this->assertTrue($s5->getEtat()->getLibelle() === 'Ouvert');
    }

    public function testEtatOuvertVersEtatClotureeSiParticipantsMaxAtteint(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $e4 = new Etat();
        $e4->setLibelle('Ouvert');

        $p2 = new Participant();
        $p3 = new Participant();

        $s6 = new Sortie();
        $s6->setNom("TestOuvertVersCloturee")
            ->setDateHeureDebut(new \DateTimeImmutable('+ 2 months'))
            ->setDateLimiteInscription(new \DateTimeImmutable('+ 1 month'))
            ->setDuree(60)
            ->setNbInscriptionMax(2)
            ->addParticipant($p2)
            ->addParticipant($p3)
            ->setEtat($e4);

        $sortieServiceBouchon->testMettreAJourEtatSortie($s6);

        $this->assertTrue($s6->getEtat()->getLibelle() === 'Cloturée');
    }

    public function testEtatOuvertVersEtatClotureeSiDateInscriptionDepassee(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $e5 = new Etat();
        $e5->setLibelle('Ouvert');

        $s7 = new Sortie();
        $s7->setNom("TestOuvertVersCloturee2")
            ->setDateHeureDebut(new \DateTimeImmutable('+ 2 weeks'))
            ->setDateLimiteInscription(new \DateTimeImmutable('- 2 days'))
            ->setDuree(60)
            ->setNbInscriptionMax(2)
            ->setEtat($e5);

        var_dump($s7);

        $sortieServiceBouchon->testMettreAJourEtatSortie($s7);

        $this->assertTrue($s7->getEtat()->getLibelle() === 'Cloturée');
    }

}

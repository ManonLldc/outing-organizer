<?php

namespace App\Tests;

use App\Entity\Etat;
use App\Entity\Sortie;
use App\Service\SortieServiceBouchon;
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

        $s1 = new Sortie();
        $s1->setNom("TestH1")
            ->setDateHeureDebut(new \DateTimeImmutable('- 1 month'))
            ->setDateLimiteInscription(new \DateTimeImmutable('- 2 months'))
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
            ->setDuree(60)
            ->setDateLimiteInscription(new \DateTimeImmutable('- 1 month'))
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
            ->setDuree(200)
            ->setDateLimiteInscription(new \DateTimeImmutable('- 1 month'))
            ->setEtat(new Etat());

        $sortieServiceBouchon->testMettreAJourEtatSortie($s3);

        $this->assertTrue($s3->getEtat()->getLibelle() === 'Activité en cours');
    }

    public function testEtatIncoherentPasseEnEtatEnCreation(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $e1 = new Etat();
        $e1->setLibelle('vfdf');

        $s4 = new Sortie();
        $s4->setNom("TestEnCréa1")
            ->setDateHeureDebut(new \DateTimeImmutable('+ 2 months'))
            ->setDuree(60)
            ->setDateLimiteInscription(new \DateTimeImmutable('+ 1 month'))
            ->setEtat(new Etat());

        $sortieServiceBouchon->testMettreAJourEtatSortie($s4);

        $this->assertTrue($s4->getEtat()->getLibelle() === 'En création');
    }

    public function testEtatEnCreationPasseAOuvertSiParticipants(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $sortieServiceBouchon = $container->get(SortieServiceBouchon::class);

        $e1 = new Etat();
        $e1->setLibelle('vfdf');

        $s4 = new Sortie();
        $s4->setNom("TestEnCréa1")
            ->setDateHeureDebut(new \DateTimeImmutable('+ 2 months'))
            ->setDuree(60)
            ->setDateLimiteInscription(new \DateTimeImmutable('+ 1 month'))
            ->setEtat(new Etat());

        $sortieServiceBouchon->testMettreAJourEtatSortie($s4);

        $this->assertTrue($s4->getEtat()->getLibelle() === 'En création');
    }

}

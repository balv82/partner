<?php

namespace App\Command;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-products',
    description: 'Add a short description for your command',
)]
class CreateProductsCommand extends Command
{
    public function __construct(private readonly EntityManagerInterface $entityManager,
                              private readonly UserPasswordHasherInterface $hasher)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $arg1 = $input->getArgument('arg1');

        $this->createProduct('Pentest (jour)', Product::ONE_SHOT, '1000.00 ', '1500.00', true);
        $this->createProduct('Audit (jour)', Product::ONE_SHOT, '1000.00 ', '1500.00', true);
        $this->createProduct('Prix horaire', Product::ONE_SHOT, '125.00 ', '171.00', true);
        $this->createProduct('Cybershield - WK', Product::SUBSCRIPTION, '29.00 ', '39.00');
        $this->createProduct('Cybershield - SRV', Product::SUBSCRIPTION, '169.00 ', '189.00');
        $this->createProduct('Cybershield - Office365', Product::SUBSCRIPTION, '4.50 ', '5.00');
        $this->createProduct('Double Authentification', Product::SUBSCRIPTION, '3.37 ', '3.75');
        $this->createProduct('Mailprotect', Product::SUBSCRIPTION, '3.50 ', '4.00');
        $this->createProduct('Keeper Vault', Product::SUBSCRIPTION, '4.50 ', '5.00');
        $this->createProduct('Data control', Product::SUBSCRIPTION, '4.50 ', '5.00');
        $this->createProduct('Backup Cloud', Product::SUBSCRIPTION, '0.25 ', '0.30');
        $this->createProduct('Full Encryption', Product::SUBSCRIPTION, '4.50 ', '5.00');
        $this->createProduct('Firebox T25 Support', Product::SUBSCRIPTION, '45.60 ', '59.00');
        $this->createProduct('Firebox T25 Basic', Product::SUBSCRIPTION, '55.15 ', '69.00');
        $this->createProduct('Firebox T25 Total', Product::SUBSCRIPTION, '76.76 ', '89.00');
        $this->createProduct('Firebox T45 Support', Product::SUBSCRIPTION, '79.10 ', '99.00');
        $this->createProduct('Firebox T45 Basic', Product::SUBSCRIPTION, '104.33 ', '119.00');
        $this->createProduct('Firebox T45 Total', Product::SUBSCRIPTION, '146.29 ', '169.00');
        $this->createProduct('Firebox T85 Support', Product::SUBSCRIPTION, '1.00 ', '1.10');
        $this->createProduct('Firebox T85 Basic', Product::SUBSCRIPTION, '176.81 ', '199.00');
        $this->createProduct('Firebox T85 Total', Product::SUBSCRIPTION, '248.48 ', '289.00');
        $this->createProduct('Shieldbox', Product::SUBSCRIPTION, '65.00 ', '80.00');
        $this->createProduct('Token Physique WG', Product::ONE_SHOT, '62.00 ', '69.00');

        $io->success('Tous les produits ont été créées !!!');

        return Command::SUCCESS;
    }

    private function createProduct(string $name, int $type, string $cost,string $price, bool $estimable = false)
    {
        $product = new Product();
        $product->setName($name);
        $product->setType($type);
        $product->setPrice($price);
        $product->setCost($cost);
        $product->setEstimable($estimable);
        $this->entityManager->persist($product);
        $this->entityManager->flush();
    }
}

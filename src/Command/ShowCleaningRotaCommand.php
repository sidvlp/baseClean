<?php

declare(strict_types=1);

namespace App\Command;

use App\Repository\CleaningRotaRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:show-cleaning-rota',
    description: 'Display a specific cleaning-plan',
    aliases: ['app:display-cleaning-rota'],
    hidden: false,
)]
class ShowCleaningRotaCommand extends Command
{
    public function __construct(
        private readonly CleaningRotaRepository $cleaningRotaRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('date', 'd', InputOption::VALUE_REQUIRED, 'Zeigt dir den aktuellen oder einen bestimmten Putzplan anzeigen. Gebe dafür enweder das Datum im Format =YYYY-MM-DD an, oder gebe kein Datum für den aktuellen Putzplan an.')
            ->addOption('list', 'l', InputOption::VALUE_NONE, 'Zeigt dir die Daten in dem Putzpläne vorhanden sind.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var string|null $dateOption */
        $dateOption = $input->getOption('date');
        $listOption = $input->getOption('list');

        if ($dateOption !== null && $listOption) {
            $output->writeln('<error>Bitte nutze entweder --date mit dem Value =YYYY-MM-DD oder --list, oder keine der beiden Optionen.</error>');

            return Command::INVALID;
        }

        if ($listOption) {
            $rotas = $this->cleaningRotaRepository->findAllDatesSorted();
            if (!$rotas) {
                $output->writeln('<comment>Keine Putzpläne vorhanden</comment>');

                return Command::FAILURE;
            }

            $output->writeln('<info>Verfügbare Putzplan-Daten:<info>');
            foreach ($rotas as $rota) {
                $output->writeln(sprintf(
                    '%s bis %s',
                    $rota->getDateValidFrom()->format('d.m.Y'),
                    $rota->getDateValidUntil()->format('d.m.Y')
                ));
            }

            return Command::SUCCESS;
        }

        if ($dateOption !== null) {
            try {
                $date = new \DateTimeImmutable($dateOption);
            } catch (\Exception) {
                $output->writeln('<error>Ungültiges Datum: '.$dateOption.'. Bitte im Format YYYY-MM-DD angeben.</error>');

                return Command::FAILURE;
            }

            $cleaningRota = $this->cleaningRotaRepository->findByDate($date);
            if ($cleaningRota === null) {
                $output->writeln('<comment>Kein Putzplan für das Datum '.$date->format('d-m-Y').' gefunden.</comment>');

                return Command::FAILURE;
            }

            $output->writeln('<comment>Putzplan für das Datum '.$date->format('d-m-Y').':</comment>');
            $output->writeln($cleaningRota->getFormattedPlan());

            return Command::SUCCESS;
        }

        // Default ohne angegebene Flags
        $today = new \DateTimeImmutable('today');
        $rota  = $this->cleaningRotaRepository->findByDate($today);

        if (!$rota) {
            $output->writeln('<comment>Aktuell ist kein gültiger Putzplan vorhanden.</comment>');

            return Command::FAILURE;
        }

        $output->writeln('<comment>Der aktuelle Putzplan:</comment>');
        $output->writeln($rota->getFormattedPlan());

        return Command::SUCCESS;
    }
}

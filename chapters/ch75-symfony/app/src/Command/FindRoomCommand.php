<?php

declare(strict_types=1);

namespace App\Command;

use App\Room\RoomFinder;
use App\Room\Wish;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('app:find-room', 'Finds the smallest room that fits')]
final readonly class FindRoomCommand
{
    public function __construct(private RoomFinder $finder) {}

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('How many people are coming?')] int $people,
        #[Option('Do you need a screen?')] bool $screen = false,
    ): int {
        $room = array_values($this->finder->find(new Wish($people, $screen)))[0] ?? null;
        if ($room === null) {
            $io->error('There is no room like that.');

            return Command::FAILURE;
        }
        $io->success("Take $room->name ($room->seats seats).");

        return Command::SUCCESS;
    }
}

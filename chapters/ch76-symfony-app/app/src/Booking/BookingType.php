<?php

declare(strict_types=1);

namespace App\Booking;

use App\Room\Room;
use App\Room\RoomFinder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class BookingType extends AbstractType
{
    public function __construct(private readonly RoomFinder $finder) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $choices = array_column($this->finder->rooms, 'slug', 'name');
        $builder
            ->add('room', ChoiceType::class, ['choices' => $choices])
            ->add('title', TextType::class)
            ->add('startsAt', DateTimeType::class, ['input' => 'datetime_immutable'])
            ->add('endsAt', DateTimeType::class, ['input' => 'datetime_immutable']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => BookingDraft::class]);
    }
}

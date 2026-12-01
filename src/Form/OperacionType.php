<?php

namespace App\Form;

use App\Entity\Coche;
use App\Entity\Operacion;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OperacionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tipo', ChoiceType::class, [
                'label' => 'Tipo de operación',
                'choices' => [
                    'Compra' => 'Compra',
                    'Venta' => 'Venta',
                ],
            ])
            ->add('cliente', null, [
                'label' => 'Nombre del cliente',
            ])
            ->add('coche', EntityType::class, [
                'class' => Coche::class,
                'label' => 'Vehículo',
                'placeholder' => 'Selecciona un coche...',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Operacion::class,
        ]);
    }
}
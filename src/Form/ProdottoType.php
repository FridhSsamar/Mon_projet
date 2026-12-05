<?php

namespace App\Form;

use App\Entity\Prodotto;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProdottoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('sku', TextType::class, [
                'label' => 'Codice SKU',
            ])
            ->add('nome', TextType::class, [
                'label' => 'Nome prodotto',
            ])
            ->add('quantita', IntegerType::class, [
                'label' => 'Quantità',
            ])
            ->add('prezzo', NumberType::class, [
                'label' => 'Prezzo (€)',
                'scale' => 2,
            ])
            ->add('salva', SubmitType::class, [
                'label' => 'Salva prodotto',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Prodotto::class,
        ]);
    }
}
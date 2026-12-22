<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Form;

use App\Entity\Product;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('productName', null, [
                'required' => false,
            ])
            ->add('productDescription', null, [
                'required' => false,
            ])
            ->add('productScreenURL', null, [
                'required' => false,
            ])
            ->add('productInstructions', null, [
                'required' => false,
            ])
            ->add('productTermsofuse', null, [
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
            'validation_groups' => false,
        ]);
    }
}

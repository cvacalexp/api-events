<?php

namespace App\Form;


use App\Entity\Action;
use Experteam\ApiCrudBundle\Form\BaseType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ActionType extends BaseType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name')
            ->add('description')
            ->add('stopCode')
            ->add('locale');
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $this->addDefaults([
            'data_class' => Action::class
        ]);

        $resolver->setDefaults($this->getDefaults());
    }
}
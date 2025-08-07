<?php

namespace App\Form;


use App\Entity\Status;
use Experteam\ApiCrudBundle\Form\BaseType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StatusType extends BaseType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name')
            ->add('description')
            ->add('locale');
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $this->addDefaults([
            'data_class' => Status::class
        ]);

        $resolver->setDefaults($this->getDefaults());
    }
}
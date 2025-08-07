<?php

namespace App\Form;


use App\Entity\Event;
use Experteam\ApiCrudBundle\Form\BaseType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventType extends BaseType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name')
            ->add('description')
            ->add('isStop')
            ->add('locale');
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $this->addDefaults([
            'data_class' => Event::class
        ]);

        $resolver->setDefaults($this->getDefaults());
    }
}
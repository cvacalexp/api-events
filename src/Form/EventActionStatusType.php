<?php

namespace App\Form;


use App\Entity\EventActionStatus;
use Experteam\ApiCrudBundle\Form\BaseType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventActionStatusType extends BaseType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder

            ->add('eventId')
            ->add('event')
            ->add('actionId')
            ->add('action')
            ->add('statusId')
            ->add('status')
            ->add('statusQmId')
            ->add('statusQm');

        $builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event) {
            $data = $event->getData();
            if (isset($data['eventId'])) {
                $data['event'] = $data['eventId'];
            }
            if (isset($data['actionId'])) {
                $data['action'] = $data['actionId'];
            }
            if (isset($data['statusId'])) {
                $data['status'] = $data['statusId'];
            }
            if (isset($data['statusQmId'])) {
                $data['statusQm'] = $data['statusQmId'];
            }

            $event->setData($data);
        });
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $this->addDefaults([
            'data_class' => EventActionStatus::class
        ]);

        $resolver->setDefaults($this->getDefaults());
    }
}
<?php

namespace Axioma\TicketBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;

class TicketReplyType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add(
                'reply',
                'textarea',
                array(
                    'label' => 'Reply',
                    'required' => true
                )
            );
    }

    /**
     * {@inheritdoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setDefaults(
            array(
                'data_class' => '\Axioma\TicketBundle\Entity\TicketReply'
            )
        );
    }

    /**
     * {@inheritdoc}
     */
    public function getName()
    {
        return 'ticket_reply';
    }
}
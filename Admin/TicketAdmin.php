<?php

namespace Axioma\TicketBundle\Admin;

use Axioma\TicketBundle\Entity\Ticket;
use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Route\RouteCollection;

/**
 * Ticket administer
 */
class TicketAdmin extends Admin
{
    protected $baseRouteName = 'ticket';
    protected $baseRoutePattern = 'ticket';
    protected $classnameLabel = 'ticket';

    /**
     * Get administer icon
     *
     * @return string
     */
    public function getIcon()
    {
        return 'support.png';
    }


    /**
     * Is debug mode enabled
     *
     * @return bool
     */
    protected function isDebugMode()
    {
        return $this->getConfigurationPool()
            ->getContainer()
            ->getParameter('kernel.debug');
    }

    /**
     * {@inheritDoc}
     */
    public function getBatchActions()
    {
        return array();
    }

    /**
     * {@inheritDoc}
     */
    protected function configureDatagridFilters(DatagridMapper $mapper)
    {
        $mapper
            ->add(
                'userName',
                null,
                array(
                    'label' => 'Пользователь'
                )
            )
            ->add(
                'subject',
                null,
                array(
                    'label' => 'Тема'
                )
            )
            ->add(
                'status',
                'doctrine_orm_choice',
                array('label' => 'Статус'),
                'choice',
                array(
                    'choices' => array(
                        Ticket::STATUS_NEW => $this->translator->trans('ticket_status_' . Ticket::STATUS_NEW),
                        Ticket::STATUS_REPLIED => $this->translator->trans('ticket_status_' . Ticket::STATUS_REPLIED),
                        Ticket::STATUS_WAITING => $this->translator->trans('ticket_status_' . Ticket::STATUS_WAITING),
                        Ticket::STATUS_CLOSED_BY_ADMIN => $this->translator->trans('ticket_status_' . Ticket::STATUS_CLOSED_BY_ADMIN),
                        Ticket::STATUS_CLOSED_BY_USER => $this->translator->trans('ticket_status_' . Ticket::STATUS_CLOSED_BY_USER),
                    )
                )
            );
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add(
                'user',
                null,
                array(
                    'label' => 'Пользователь',
                    'sortable' => true
                )
            )
            ->add(
                'userName',
                null,
                array(
                    'label' => 'Имя пользователя',
                    'sortable' => true
                )
            )
            ->add(
                'subject',
                null,
                array(
                    'label' => 'Тема',
                    'sortable' => true
                )
            )
            ->add(
                'commentedAt',
                null,
                array(
                    'label' => 'Последний комментарий',
                    'sortable' => true
                )
            )
            ->add(
                'status',
                null,
                array(
                    'label' => 'Статус',
                    'sortable' => true,
                    'template' => 'TicketBundle:Admin:status.html.twig'
                )
            )
            ->add(
                '_action',
                '_action',
                array(
                    'label' => 'Действия',
                    'actions' => array(
                        'view' => array(),
                    )
                )
            );
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
            ->add(
                'id',
                'genemu_plain',
                array(
                    'label' => 'ID',
                )
            )
            ->add(
                'userName',
                'genemu_plain',
                array(
                    'label' => 'Пользователь',
                )
            )
            ->add(
                'subject',
                'genemu_plain',
                array(
                    'label' => 'Тема',
                )
            )
            ->add(
                'body',
                'genemu_plain',
                array(
                    'label' => 'Сообщение',
                )
            );
    }

    /**
     * {@inheritDoc}
     */
    public function configureRoutes(RouteCollection $route)
    {
        $route->remove('show');
        $route->add(
            'show',
            '{id}/show',
            array('_controller' => 'TicketBundle:TicketAdmin:edit'),
            array('id' => '\d+')
        );

        $route->remove('edit');
        $route->add(
            'edit',
            '{id}/show',
            array('_controller' => 'TicketBundle:TicketAdmin:edit'),
            array('id' => '\d+')
        );

        $route->remove('delete');
        $route->add(
            'close',
            '{id}/close',
            array('_controller' => 'TicketBundle:TicketAdmin:close'),
            array('id' => '\d+')
        );

        if (!$this->isDebugMode()) {
            $route->remove('create');
        }
    }
}
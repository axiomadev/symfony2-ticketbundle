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
        return 'bundles/ticket/icons/support.png';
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
            ->add('userName')
            ->add('subject')
            ->add(
                'status',
                'doctrine_orm_choice',
                array(),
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
                    'sortable' => true
                )
            )
            ->add(
                'userName',
                null,
                array(
                    'sortable' => true
                )
            )
            ->add(
                'subject',
                null,
                array(
                    'sortable' => true
                )
            )
            ->add(
                'commentedAt',
                null,
                array(
                    'sortable' => true
                )
            )
            ->add(
                'status',
                null,
                array(
                    'sortable' => true,
                    'template' => 'TicketBundle:Admin:status.html.twig'
                )
            )
            ->add(
                '_action',
                '_action',
                array(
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
                'genemu_plain'
            )
            ->add(
                'userName',
                'genemu_plain'
            )
            ->add(
                'subject',
                'genemu_plain'
            )
            ->add(
                'attachment',
                'genemu_plain'
            )
            ->add(
                'body',
                'genemu_plain'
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

        $route->add(
            'download',
            '{id}/download',
            array('_controller' => 'TicketBundle:TicketAdmin:download'),
            array('id' => '\d+')
        );

        if (!$this->isDebugMode()) {
            $route->remove('create');
        }
    }
}
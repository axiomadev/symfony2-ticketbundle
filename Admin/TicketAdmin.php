<?php

namespace Axioma\TicketBundle\Admin;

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
                null,
                array(
                    'label' => 'Статус'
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
                    'sortable' => true
                )
            )
            ->add(
                '_action',
                '_action',
                array(
                    'label' => 'Действия',
                    'actions' => array(
                        'edit' => array(),
                        'delete' => array()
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
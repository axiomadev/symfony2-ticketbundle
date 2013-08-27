<?php

namespace Axioma\TicketBundle\Listener;

use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\LifecycleEventArgs;

use Axioma\TicketBundle\Entity\Ticket;
use Axioma\TicketBundle\Entity\TicketReply;

class AxiomaDoctrineListener implements EventSubscriber
{
    public function getSubscribedEvents()
    {
        return array(
            'postPersist'
        );
    }

    /**
     * @param LifecycleEventArgs $args
     */
    public function postPersist($args)
    {
        $entity = $args->getEntity();
        $em = $args->getEntityManager();

        if ($entity instanceof TicketReply) {
            /** @var Ticket $ticket */
            $ticket = $entity->getTicket();
            $ticket->setCommentedAt($entity->getCreatedAt());

            $admin = $entity->getAdmin();
            if (empty($admin)) {
                $ticket->setStatus(Ticket::STATUS_WAITING);
            } else {
                $ticket->setStatus(Ticket::STATUS_REPLIED);
            }

            $em->flush($ticket);
        }
    }

}
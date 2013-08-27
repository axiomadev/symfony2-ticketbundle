<?php

namespace Axioma\TicketBundle\Entity;


use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping AS ORM;
use Doctrine\Common\Collections\ArrayCollection;
use FOS\UserBundle\Entity\User as AbstractedUser;

/**
 * @ORM\Entity()
 * @ORM\Table(name="users")
 */

class User extends AbstractedUser
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @ORM\OneToMany(targetEntity="Axioma\TicketBundle\Entity\Ticket", mappedBy="user")
     */
    protected $tickets;

    /**
     * @ORM\OneToMany(targetEntity="Axioma\TicketBundle\Entity\TicketReply", mappedBy="admin")
     */
    protected $adminReplies;


    /**
     * Constructor
     */
    public function __construct()
    {
        $this->tickets = new ArrayCollection();
        $this->adminReplies = new ArrayCollection();

        return parent::__construct();
    }

    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Add ticket
     *
     * @param \Axioma\TicketBundle\Entity\Ticket $tickets
     * @return User
     */
    public function addTicket(\Axioma\TicketBundle\Entity\Ticket $tickets)
    {
        $this->tickets[] = $tickets;

        return $this;
    }

    /**
     * Remove ticket
     *
     * @param \Axioma\TicketBundle\Entity\Ticket $ticket
     */
    public function removeTicket(\Axioma\TicketBundle\Entity\Ticket $ticket)
    {
        $this->tickets->removeElement($ticket);
    }

    /**
     * Get tickets
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getTickets()
    {
        return $this->tickets;
    }

    /**
     * Add admin reply
     *
     * @param \Axioma\TicketBundle\Entity\Ticket $ticket
     * @return User
     */
    public function addAdminReply(\Axioma\TicketBundle\Entity\Ticket $ticket)
    {
        $this->adminReplies[] = $ticket;

        return $this;
    }

    /**
     * Remove admin reply
     *
     * @param \Axioma\TicketBundle\Entity\Ticket $ticket
     */
    public function removeAdminReply(\Axioma\TicketBundle\Entity\Ticket $ticket)
    {
        $this->adminReplies->removeElement($ticket);
    }

    /**
     * Get admin replies
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getAdminReplies()
    {
        return $this->adminReplies;
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return '' . $this->getId();
    }
}
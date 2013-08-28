<?php

namespace Axioma\TicketBundle\Entity;

use Axioma\TicketBundle\Model\TicketUserInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * TicketReply
 *
 * @ORM\Table(name="ticket_replies")
 * @ORM\HasLifecycleCallbacks
 * @ORM\Entity(repositoryClass="Axioma\TicketBundle\Entity\Repository\TicketReplyRepository")
 */
class TicketReply
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @ORM\ManyToOne(targetEntity="Axioma\TicketBundle\Entity\Ticket", inversedBy="replies")
     * @ORM\JoinColumn(name="ticket_id", referencedColumnName="id", nullable=false)
     */
    private $ticket;

    /**
     * @var string
     *
     * @ORM\Column(name="reply", type="text")
     * @Assert\NotBlank
     */
    private $reply;

//    /**
//     * @ORM\ManyToOne(targetEntity="Axioma\TicketBundle\Entity\User", inversedBy="adminReplies")
//     * @ORM\JoinColumn(name="admin_id", referencedColumnName="id", nullable=true, onDelete="SET NULL")
//     */
    /**
     * @var TicketUserInterface
     * @ORM\ManyToOne(targetEntity="Axioma\TicketBundle\Model\TicketUserInterface")
     */
    private $admin;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created_at", type="datetime")
     */
    private $createdAt;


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
     * Set ticket
     *
     * @param string $ticket
     * @return TicketReply
     */
    public function setTicket($ticket)
    {
        $this->ticket = $ticket;

        return $this;
    }

    /**
     * Get ticket
     *
     * @return string
     */
    public function getTicket()
    {
        return $this->ticket;
    }

    /**
     * Set reply
     *
     * @param string $reply
     * @return TicketReply
     */
    public function setReply($reply)
    {
        $this->reply = $reply;

        return $this;
    }

    /**
     * Get reply
     *
     * @return string
     */
    public function getReply()
    {
        return $this->reply;
    }

    /**
     * Set admin
     *
     * @param \Axioma\TicketBundle\Model\TicketUserInterface $admin
     * @return TicketReply
     */
    public function setAdmin(TicketUserInterface $admin)
    {
        $this->admin = $admin;

        return $this;
    }

    /**
     * Get admin
     *
     * @return \Axioma\TicketBundle\Model\TicketUserInterface
     */
    public function getAdmin()
    {
        return $this->admin;
    }

    /**
     * @ORM\PrePersist
     */
    public function setCreatedAt()
    {
        $this->createdAt = new \Datetime();
    }

    /**
     * Get createdAt
     *
     * @return \DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return '' . $this->getReply();
    }
}

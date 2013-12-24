<?php

namespace Axioma\TicketBundle\Entity;

use Axioma\TicketBundle\Model\TicketUserInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Axioma\TicketBundle\Entity\AttachModel;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\MappedSuperclass
 * @ORM\HasLifecycleCallbacks
 */
class Ticket extends AttachModel
{
    /**
     * List of available statuses
     */
    const STATUS_NEW = 'new';
    const STATUS_REPLIED = 'replied';
    const STATUS_WAITING = 'waiting';
    const STATUS_CLOSED_BY_ADMIN = 'closed_by_admin';
    const STATUS_CLOSED_BY_USER = 'closed_by_user';

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @var TicketUserInterface
     * @ORM\ManyToOne(targetEntity="Axioma\TicketBundle\Model\TicketUserInterface")
     */
    protected $user;

    /**
     * @var string
     *
     * @ORM\Column(name="user_name", type="string", length=255)
     */
    private $userName;

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @ORM\Column(name="subject", type="string", length=255)
     */
    private $subject;

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @ORM\Column(name="body", type="text")
     */
    private $body;

    /**
     * @var string
     *
     * @ORM\Column(name="status", type="string", length=16)
     */
    private $status = self::STATUS_NEW;

    /**
     * @var string|UploadedFile
     * @ORM\Column(name="attachment", type="string", length=255, nullable=true)
     * @Assert\File(
     *      mimeTypes={"text/plain", "text/html", "application/msword", "application/zip", "application/vnd.ms-excel", "application/pdf", "image/jpeg", "image/png", "image/gif", "image/bmp", "image/x-bmp", "image/x-bitmap", "image/x-xbitmap", "image/x-win-bitmap", "image/x-windows-bmp", "image/ms-bmp", "image/x-ms-bmp", "application/bmp", "application/x-bmp", "application/x-win-bitmap"}
     * )
     */
    private $attachment;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="commented_at", type="datetime", nullable=true)
     */
    private $commentedAt;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created_at", type="datetime")
     */
    private $createdAt;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="updated_at", type="datetime")
     */
    private $updatedAt;

    /**
     * @ORM\OneToMany(targetEntity="Axioma\TicketBundle\Entity\TicketReply", mappedBy="ticket", cascade="persist")
     * @var ArrayCollection
     */
    protected $replies;

    public function __construct()
    {
        $this->replies = new ArrayCollection();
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
     * Set userName
     *
     * @param string $userName
     * @return Ticket
     */
    public function setUserName($userName)
    {
        $this->userName = $userName;

        return $this;
    }

    /**
     * Get userName
     *
     * @return string
     */
    public function getUserName()
    {
        return $this->userName;
    }

    /**
     * Set subject
     *
     * @param string $subject
     * @return Ticket
     */
    public function setSubject($subject)
    {
        $this->subject = $subject;

        return $this;
    }

    /**
     * Get subject
     *
     * @return string
     */
    public function getSubject()
    {
        return $this->subject;
    }

    /**
     * Set body
     *
     * @param string $body
     * @return Ticket
     */
    public function setBody($body)
    {
        $this->body = $body;

        return $this;
    }

    /**
     * Get body
     *
     * @return string
     */
    public function getBody()
    {
        return $this->body;
    }

    /**
     * Set status
     *
     * @param string $status
     * @return Ticket
     */
    public function setStatus($status)
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get status
     *
     * @return string
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set commentedAt
     *
     * @param \DateTime $commentedAt
     * @return Ticket
     */
    public function setCommentedAt($commentedAt)
    {
        $this->commentedAt = $commentedAt;

        return $this;
    }

    /**
     * Get commentedAt
     *
     * @return \DateTime
     */
    public function getCommentedAt()
    {
        return $this->commentedAt;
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
     * @ORM\PreUpdate
     * @ORM\PrePersist
     */
    public function setUpdatedAt()
    {
        $this->updatedAt = new \Datetime();
    }

    /**
     * Get updatedAt
     *
     * @return \DateTime
     */
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    /**
     * Set user
     *
     * @param \Axioma\TicketBundle\Model\TicketUserInterface $user
     * @return Ticket
     */
    public function setUser(TicketUserInterface $user)
    {
        $this->user = $user;

        // Automatically update username
        $this->userName = $user->getUsername();

        return $this;
    }

    /**
     * Get user
     *
     * @return \Axioma\TicketBundle\Model\TicketUserInterface
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * @return ArrayCollection
     */
    public function getReplies()
    {
        return $this->replies;
    }

    /**
     * Set replies
     *
     * @param ArrayCollection $replies
     * @return Ticket
     */
    public function setReplies(ArrayCollection $replies)
    {
        $this->replies = $replies;

        return $this;
    }

    /**
     * Set attachment
     *
     * @param UploadedFile $attachment
     * @return Ticket
     */
    public function setAttachment($attachment)
    {
        if ($attachment) {
            $this->attachment = $attachment;
        }

        return $this;
    }

    /**
     * Get attachment
     *
     * @return string|UploadedFile
     */
    public function getAttachment()
    {
        return $this->attachment;
    }

    /**
     * {@inheritDoc}
     */
    public function getUploadPath()
    {
        return '/tickets';
    }

    /**
     * {@inheritDoc}
     */
    public function getFileUploadPath()
    {
        return $this->getRootWebPath() . $this->getAttachment();
    }

    /**
     * @ORM\PreUpdate
     * @ORM\PrePersist
     */
    public function uploadMyFile()
    {
        $movedPath = $this->uploadFile($this->attachment);
        if ($movedPath !== false) {
            $this->attachment = $movedPath;
        }
    }

    /**
     * @ORM\PreRemove
     */
    public function deleteMyFile()
    {
        $this->removeFile($this->attachment);
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return '' . $this->getSubject();
    }
}
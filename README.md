Axioma Ticket Bundle
======================

The Bundle adds simple ticket system to your application fully prepared for extending.
You need to create 2 entities, which extends bundle's entities.

Features
-------------

    - Adds fully functional section to the SonataAdmin
    - ...............

Installation
-------------
    1. Download TicketBundle using composer
    2. Enable the Bundle
    3. Update config.yml
    4. Install assets
    5. Update User entity
    6. Create 2 entities (Ticket, TicketReply)
    7. Update database schema
    8. Add service for sonata dashboard


    - Add line to the block "require":
        "axioma/ticket-bundle": "dev-extending"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/ticket-bundle":{ "type":"git", "url":"git@lab.axioma.lv:symfony2/ticketbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\TicketBundle\TicketBundle(),"

    - Add 4 lines in app/config/config.yml doctrine section:
        doctrine:
            .................
            orm:
            .................
                resolve_target_entities:
                    Axioma\TicketBundle\Model\TicketUserInterface: Path\To\Your\Entity\User
                    Axioma\TicketBundle\Entity\TicketReply: Path\To\Your\Entity\TicketReply
                    Axioma\TicketBundle\Entity\Ticket: Path\To\Your\Entity\Ticket

    - Add 2 lines in app/config/config.yml twig globals section (you can set required format):
        twig:
            globals:
                ticket_date_format: "d.m.Y"
                ticket_datetime_format: "H:i:s d.m.Y"

    - Install new assets:
        php app/console assets:publish web --symlink

    - Add "use" and "implements" blocks to the User entity:
        "use Axioma\TicketBundle\Model\TicketUserInterface;"
        "class User extends AbstractedUser implements TicketUserInterface"

    - Create entity Ticket:
        use Doctrine\ORM\Mapping as ORM;
        use Axioma\TicketBundle\Entity\Ticket as BaseTicket;

        /**
         * Ticket
         *
         * @ORM\Table(name="tickets")
         * @ORM\Entity()
         */

        class Ticket extends BaseTicket
        {
        }

    - Create entity TicketReply:
        use Doctrine\ORM\Mapping as ORM;
        use Axioma\TicketBundle\Entity\TicketReply as BaseTicketReply;

        /**
         * Ticket
         *
         * @ORM\Table(name="tickets_replies")
         * @ORM\Entity()
         */

        class TicketReply extends BaseTicketReply
        {
        }

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - Update services.yml in your Admin bundle - add service for tickets section
        axioma.ticket.admin.ticket:
            class: Axioma\TicketBundle\Admin\TicketAdmin
            arguments: [null, Axioma\TicketBundle\Entity\Ticket, TicketBundle:TicketAdmin]
            tags:
                - { name: sonata.admin, manager_type: orm, group: %sonata.user.admin.groupname%, label: 'Тикеты' }



Fixtures
-------------
    Example for testing purposes available here: http://lab.axioma.lv/symfony2/ticketbundle/wikis/fixtures
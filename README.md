Axioma Ticket Bundle
======================

The Bundle adds simple ticket system to your application.

Features
-------------

    - Adds fully functional section to the SonataAdmin
    - ...............

Installation
-------------
    1. Download TicketBundle using composer
    2. Enable the Bundle
    3. Update config.yml
    4. Update User entity
    5. Update database schema
    6. Install assets


    - Add line to the block "require":
        "axioma/ticket-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/ticket-bundle":{ "type":"git", "url":"git@lab.axioma.lv:symfony2/ticketbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\TicketBundle\TicketBundle(),"

    - Add 2 lines in app/config/config.yml doctrine section:
        doctrine:
            .................
            orm:
            .................
                resolve_target_entities:
                    Axioma\TicketBundle\Model\TicketUserInterface: Path\To\Your\Entity\User

    - Add 2 lines in app/config/config.yml twig globals section (you can set required format):
        twig:
            globals:
                ticket_date_format: "d.m.Y"
                ticket_datetime_format: "H:i:s d.m.Y"

    - Add "use" and "implements" blocks to the User entity:
        "use Axioma\TicketBundle\Model\TicketUserInterface;"
        "class User extends AbstractedUser implements TicketUserInterface"

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - Install new assets:
        php app/console assets:publish web --symlink

Fixtures
-------------
    Example for testing purposes available here: http://lab.axioma.lv/symfony2/ticketbundle/wikis/fixtures
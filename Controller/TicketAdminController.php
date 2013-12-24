<?php

namespace Axioma\TicketBundle\Controller;

use Sonata\AdminBundle\Controller\CRUDController as BaseController;
use Sonata\AdminBundle\Exception\ModelManagerException;
use Symfony\Component\Form\FormConfigBuilder;
use Symfony\Component\Routing\Exception\InvalidParameterException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

use Axioma\TicketBundle\Entity\Ticket;
use Axioma\TicketBundle\Entity\TicketReply;
use Axioma\TicketBundle\Form\Type\TicketReplyType;

class TicketAdminController extends BaseController
{
    /**
     * @param $id
     * @return Response
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     */
    public function downloadAction($id)
    {
        /** @var Ticket $object */
        $object = $this->admin->getObject($id);

        if (!$object) {
            throw new NotFoundHttpException(sprintf('unable to find the object with id : %s', $id));
        }

        if (!$object->getAttachment()) {
            throw new NotFoundHttpException(sprintf('Object with id %s has no attachment', $id));
        }

        $content = file_get_contents($object->getFileUploadPath());

        $response = new Response();

        $type = 'application/octet-stream';
        if (function_exists('finfo_open') && function_exists('finfo_file')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $type = finfo_file($finfo, $object->getFileUploadPath());
        }

        $response->headers->set('Content-Type', $type);
        $response->headers->set('Content-Disposition', 'attachment;filename="'.basename($object->getAttachment()));

        $response->setContent($content);
        return $response;
    }

    /**
     * @param $id
     * @return RedirectResponse|Response
     * @throws \Symfony\Component\Security\Core\Exception\AccessDeniedException
     * @throws \Symfony\Component\Routing\Exception\InvalidParameterException
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     */
    public function closeAction($id)
    {
        /** @var Ticket $object */
        $object = $this->admin->getObject($id);

        if (!$object) {
            throw new NotFoundHttpException(sprintf('unable to find the object with id : %s', $id));
        }

        if (false === $this->admin->isGranted('CLOSE', $object)) {
            throw new AccessDeniedException();
        }

        $forbiddenStatuses = array(
            Ticket::STATUS_CLOSED_BY_ADMIN,
            Ticket::STATUS_CLOSED_BY_USER,
        );
        if (in_array($object->getStatus(), $forbiddenStatuses)) {
            throw new InvalidParameterException('object should not be in status "' . implode('", "', $forbiddenStatuses) . '"');
        }

        try{

            $object->setStatus(Ticket::STATUS_CLOSED_BY_ADMIN);

            $this->admin->update($object);

            $this->addFlash('sonata_flash_success', 'flash_delete_success');

        } catch(ModelManagerException $e){

            $this->addFlash('sonata_flash_error', 'flash_delete_error');
        }
        return $this->redirectTo($object);
    }

    /**
     * return the Response object associated to the edit action
     *
     *
     * @param mixed $id
     *
     * @throws \Symfony\Component\Security\Core\Exception\AccessDeniedException
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     *
     * @return Response
     */
    public function editAction($id = null)
    {
        // the key used to lookup the template
        $templateKey = 'edit';

        $id = $this->get('request')->get($this->admin->getIdParameter());

        $object = $this->admin->getObject($id);

        if (!$object) {
            throw new NotFoundHttpException(sprintf('unable to find the object with id : %s', $id));
        }

        if (false === $this->admin->isGranted('EDIT', $object)) {
            throw new AccessDeniedException();
        }

        $this->admin->setSubject($object);

        /** @var $form \Symfony\Component\Form\Form */
        $reply = new TicketReply();
        $reply->setAdmin($this->getUser());
        $reply->setTicket($object);

        $form = $this->createForm(new TicketReplyType(), $reply);

        if ($this->getRestMethod() == 'POST') {
            $form->submit($this->get('request'));

            $isFormValid = $form->isValid();

            // persist if the form was valid and if in preview mode the preview was approved
            if ($isFormValid && (!$this->isInPreviewMode() || $this->isPreviewApproved())) {

                $this->admin->create($reply);

                $object->setStatus(Ticket::STATUS_REPLIED);
                $this->admin->update($object);

                $this->addFlash('sonata_flash_success', 'flash_edit_success');

                if ($this->isXmlHttpRequest()) {
                    return $this->renderJson(array(
                            'result'    => 'ok',
                            'objectId'  => $this->admin->getNormalizedIdentifier($object)
                        ));
                }

                // redirect to edit mode
                return $this->redirectTo($object);
            }

            // show an error message if the form failed validation
            if (!$isFormValid) {
                if (!$this->isXmlHttpRequest()) {
                    $this->addFlash('sonata_flash_error', 'flash_edit_error');
                }
            } elseif ($this->isPreviewRequested()) {
                // enable the preview template if the form was valid and preview was requested
                $templateKey = 'preview';
            }
        }

        $view = $form->createView();

        // set the theme for the current Admin Form
        $this->get('twig')->getExtension('form')->renderer->setTheme($view, $this->admin->getFormTheme());

        return $this->render('TicketBundle:Admin:edit.html.twig', array(
                'action' => 'edit',
                'form'   => $view,
                'object' => $object,
            ));
    }
}
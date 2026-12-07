<?php
declare(strict_types=1);
namespace App\Controller\Backoffice;

use App\Model\Manager\CommentManager;
use App\Service\Http\Request;
use App\Service\Http\Session;
use App\Service\Security\Token;
use App\View\View;

final class BackCommentController
{
    private CommentManager $commentManager;
    private View $view;
    private Session $session;
    private Token $token;
    private ?string $userSession;
    private ?string $adminSession;
    public function __construct(CommentManager $commentManager, View $view, Session $session, Token $token)
    {
        $this->commentManager = $commentManager;
        $this->view = $view;
        $this->session = $session;
        $this->token = $token;
    }
    /**
     * display AllComments page
     *
     * @param integer $perpage
     * @return void
     */
    public function allCommentsBackAction(int $perpage): void
    {
        $this->userSession =  $this->session->getSessionName('user');
        $this->adminSession =  $this->session->getSessionName('admin');
        if (($this->userSession === null && $this->adminSession === null) || $this->userSession !== null) {
            header('Location: /?page=login');
            exit();
        } elseif (empty($perpage)) {
            header('Location: /?page=allCommentsBack&perpage=1');
            exit();
        }
        $this->session->setSession('token', $this->token->createSessionToken());
        $paginationComments = $this->commentManager->paginationComments($perpage);
        $this->view->render('backoffice', 'allCommentsBack', ["paginationComments" => $paginationComments]);
    }
    /**
     * method to valide Comment
     *
     * @param integer $idComment
     * @param integer $perpage
     * @return void
     */
    public function valideCommentBackAction(int $idComment, int $perpage): void
    {
        $val = $this->commentManager->valideComment($idComment);
        $paginationComments = $this->commentManager->paginationComments($perpage);
        $this->view->render('backoffice', 'allCommentsBack', ["paginationComments" => $paginationComments, 'val' => $val]);
    }
    /**
     * method to delete Comment
     *
     * @param integer $idComment
     * @param integer $perpage
     * @return void
     */
    public function deleteCommentBackAction(int $idComment, int $perpage): void
    {
        $this->userSession =  $this->session->getSessionName('user');
        $this->adminSession =  $this->session->getSessionName('admin');
        if (($this->userSession === null && $this->adminSession === null) || $this->userSession !== null) {
            header('Location: /?page=login');
            exit();
        }
        $request = new Request();
        if ($this->token->compareTokens($this->session->getSessionName('token'), $request->getPost()->getName('token')) !== false) {
            header('Location: /?page=allCommentsBack&perpage=1');
            exit();
        }
        $del = $this->commentManager->deleteComment($idComment);
        $paginationComments = $this->commentManager->paginationComments($perpage);
        $this->view->render('backoffice', 'allCommentsBack', ["paginationComments" => $paginationComments, 'del' => $del]);
    }
}

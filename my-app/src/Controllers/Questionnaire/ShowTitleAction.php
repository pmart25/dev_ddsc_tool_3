<?php

declare(strict_types=1);

namespace App\Controllers\Questionnaire;

use App\Models\QuestionnaireRepository;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Yiisoft\Router\CurrentRoute;
use Yiisoft\View\WebView;

final class ShowTitleAction implements RequestHandlerInterface
{
    public function __construct(
        private readonly QuestionnaireRepository $repository,
        private readonly ResponseFactoryInterface $responseFactory,
        private readonly WebView $view,
        private readonly CurrentRoute $currentRoute,
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $id = (int) ($this->currentRoute->getArgument('id') ?? 0);
        $item = $this->repository->findTitleById($id, allowDraft: false);

        if ($item === null) {
            $response = $this->responseFactory->createResponse(404);
            $response->getBody()->write('Questionnaire not found');
            return $response;
        }

        $html = $this->view->render(
            dirname(__DIR__, 3) . '/views/questionnaire/title.php',
            ['title' => $item->title]
        );

        $response = $this->responseFactory->createResponse(200);
        $response->getBody()->write($html);
        return $response;
    }
}
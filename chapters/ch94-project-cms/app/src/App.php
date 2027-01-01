<?php

declare(strict_types=1);

namespace Cms;

use InvalidArgumentException;

final readonly class App
{
    public function __construct(
        private Auth $auth,
        private Articles $articles,
        private ArticleAccess $access,
        private Pictures $pictures,
        private View $view,
    ) {}

    public function handle(Request $request): Response
    {
        try {
            if ($request->method === 'POST') {
                $this->auth->checkCsrf($request);
            }

            return $this->route($request);
        } catch (HttpError $problem) {
            return $this->view->page('error', ['title' => $problem->getMessage()], $problem->status);
        }
    }

    private function route(Request $request): Response
    {
        $route = "$request->method $request->path";
        $id = preg_match('~/articles/(\d{1,9})(/|$)~D', $request->path, $m) === 1 ? (int) $m[1] : 0;

        return match (true) {
            $route === 'GET /' => $this->view->page('home', ['articles' => $this->articles->published()]),
            $route === 'GET /login' => $this->view->page('login', ['title' => 'Log in', 'problem' => null]),
            $route === 'POST /login' => $this->logIn($request),
            $route === 'POST /logout' => $this->logOut(),
            $route === 'GET /articles/new' => $this->form($this->needUser(), null),
            $route === 'POST /articles' => $this->create($request, $this->needUser()),
            $route === "GET /articles/$id" => $this->show($id),
            $route === "GET /articles/$id/edit" => $this->form($this->needUser(), $this->changeable($id)),
            $route === "POST /articles/$id" => $this->change($request, $this->changeable($id)),
            $route === "POST /articles/$id/publish" => $this->publish($id),
            str_starts_with($route, 'GET /pictures/') => $this->pictures->send(substr($request->path, 10)),
            default => throw new HttpError(404, 'We could not find this page.'),
        };
    }

    private function logIn(Request $request): Response
    {
        return $this->auth->logIn($request->text('email'), $request->text('password'), time())
            ? Response::redirect('/')
            : $this->view->page('login', ['title' => 'Log in', 'problem' => 'This did not work. Please check your details, or try again in 15 minutes.'], 422);
    }

    private function logOut(): Response
    {
        $this->auth->logOut();

        return Response::redirect('/');
    }

    private function show(int $id): Response
    {
        $article = $this->articles->find($id);
        if ($article === null || !$this->access->canRead($this->auth->user(), $article)) {
            throw new HttpError(404, 'We could not find this article.');
        }

        return $this->view->page('article', [
            'title' => $article->title,
            'article' => $article,
            'canChange' => $this->access->canChange($this->auth->user(), $article),
            'canPublish' => !$article->published && $this->access->canPublish($this->auth->user()),
        ]);
    }

    private function create(Request $request, User $user): Response
    {
        try {
            $picture = $this->pictures->store($request->files['picture'] ?? null);
            $id = $this->articles->create($user->id, $request->text('title'), $request->text('text'), $picture);
        } catch (InvalidArgumentException $problem) {
            return $this->form($user, null, $request, $problem->getMessage());
        }

        return Response::redirect("/articles/$id");
    }

    private function change(Request $request, Article $article): Response
    {
        try {
            $this->articles->change($article->id, $request->text('title'), $request->text('text'));
        } catch (InvalidArgumentException $problem) {
            return $this->form($this->needUser(), $article, $request, $problem->getMessage());
        }

        return Response::redirect("/articles/$article->id");
    }

    private function publish(int $id): Response
    {
        if (!$this->access->canPublish($this->needUser())) {
            throw new HttpError(403, 'Only editors may publish.');
        }
        $this->articles->publish($id);

        return Response::redirect("/articles/$id");
    }

    private function form(User $user, ?Article $article, ?Request $request = null, ?string $problem = null): Response
    {
        return $this->view->page('form', [
            'title' => $article === null ? 'New article' : 'Change the article',
            'action' => $article === null ? '/articles' : "/articles/$article->id",
            'withPicture' => $article === null,
            'values' => ['title' => $request?->text('title') ?? $article->title ?? '', 'text' => $request?->text('text') ?? $article->text ?? ''],
            'problem' => $problem,
        ], $problem === null ? 200 : 422);
    }

    private function needUser(): User
    {
        return $this->auth->user() ?? throw new HttpError(401, 'Please log in first.');
    }

    private function changeable(int $id): Article
    {
        $user = $this->needUser();
        $article = $this->articles->find($id);

        return $article !== null && $this->access->canChange($user, $article) ? $article : throw new HttpError(404, 'We could not find this article.');
    }
}

<?php
class BlogController extends Controller
{
    public function index(): void
    {
        $this->view('blog/index', ['title' => 'Community Blog', 'blogs' => (new Blog())->all(), 'errors' => []]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Csrf::requireValid();
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $errors = [];
        if ($title === '') { $errors['title'] = 'Title is required.'; }
        if ($content === '') { $errors['content'] = 'Content is required.'; }
        if ($errors) {
            $this->json(['success' => false, 'errors' => $errors], 422);
        }
        (new Blog())->create(Auth::id(), $title, $content);
        $this->json(['success' => true, 'message' => 'Blog posted successfully.', 'blogs' => (new Blog())->all()]);
    }

    public function delete(string $id): void
    {
        Auth::requireLogin();
        Csrf::requireValid();
        $blogModel = new Blog();
        $blog = $blogModel->find((int)$id);
        if (!$blog) {
            $this->json(['success' => false, 'message' => 'Blog post not found.'], 404);
        }
        if (!Auth::isAdmin() && (int)$blog['user_id'] !== Auth::id()) {
            $this->json(['success' => false, 'message' => 'You can delete only your own post.'], 403);
        }
        $blogModel->delete((int)$id);
        $this->json(['success' => true, 'message' => 'Blog deleted successfully.', 'blogs' => $blogModel->all()]);
    }
}

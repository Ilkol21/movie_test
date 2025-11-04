<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTagRequest;
use App\Models\Tag;
use App\Repositories\Tag\TagRepositoryInterface;

class TagController extends Controller
{
    public function __construct(protected TagRepositoryInterface $tagRepository) {}

    public function index()
    {
        $tags = $this->tagRepository->getAllPaginated(20);
        return view('admin.tags.index', compact('tags'));
    }

    public function store(StoreTagRequest $request)
    {
        $this->tagRepository->create($request->validated());
        return redirect()->route('admin.tags.index')->with('success', 'Тег створено.');
    }

    public function destroy(Tag $tag)
    {
        $this->tagRepository->delete($tag->id);
        return redirect()->route('admin.tags.index')->with('success', 'Тег видалено.');
    }
}

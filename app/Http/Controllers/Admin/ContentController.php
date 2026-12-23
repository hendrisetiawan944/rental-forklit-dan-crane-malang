<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\News;
use App\Models\Service;
use App\Support\MediaStorage;
use App\Support\RichContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContentController extends Controller
{
    private function model(string $type): Service|Article|News
    {
        return match ($type) {
            'services' => new Service,
            'articles' => new Article,
            'news' => new News,
            default => abort(404),
        };
    }

    private function type(Request $request): string
    {
        $type = $request->route()->defaults['type'] ?? null;
        abort_unless(in_array($type, ['services', 'articles', 'news'], true), 404);

        return $type;
    }

    private function rules(string $type, ?int $id = null): array
    {
        $table = $type;
        $rules = [
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:210', Rule::unique($table, 'slug')->ignore($id)],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:3072'],
            'image_url' => ['nullable', 'url', 'max:2048'],
        ];

        if ($type === 'services') {
            return $rules + [
                'category' => ['nullable', 'string', 'max:120'],
                'brand_model' => ['nullable', 'string', 'max:190'],
                'description' => ['nullable', 'string'],
                'specifications' => ['nullable', 'string'],
                'capacity' => ['nullable', 'string', 'max:120'],
                'price_label' => ['nullable', 'string', 'max:120'],
                'daily_rate' => ['nullable', 'integer', 'min:0'],
                'operator_daily_rate' => ['nullable', 'integer', 'min:0'],
                'delivery_fee' => ['nullable', 'integer', 'min:0'],
                'pickup_fee' => ['nullable', 'integer', 'min:0'],
                'is_published' => ['nullable', 'boolean'],
            ];
        }

        return $rules + [
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('type', $type === 'articles' ? 'article' : 'news')],
        ];
    }

    public function index(Request $request): View
    {
        $type = $this->type($request);

        return view('admin.content.index', [
            'type' => $type,
            'items' => ($type === 'services' ? $this->model($type) : $this->model($type)->with('category'))->latest()->paginate(12)->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        $type = $this->type($request);
        $this->model($type);

        return view('admin.content.form', ['type' => $type, 'item' => null, 'categories' => $this->categories($type)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $type = $this->type($request);
        $model = $this->model($type);
        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);
        $data = $request->validate($this->rules($type));
        $imageUrl = trim((string) ($data['image_url'] ?? ''));
        unset($data['image_url']);
        if ($type !== 'services') {
            $data['content'] = RichContent::sanitize($data['content']);
        }

        if (in_array($type, ['articles', 'news'], true) && empty($data['category_id'])) {
            $categoryName = trim((string) $request->input('new_category'));
            if ($categoryName !== '') {
                $category = Category::firstOrCreate(
                    ['slug' => Str::slug($categoryName)],
                    ['name' => $categoryName, 'type' => $type === 'articles' ? 'article' : 'news']
                );
                abort_unless($category->type === ($type === 'articles' ? 'article' : 'news'), 422);
                $data['category_id'] = $category->id;
            }
        }

        unset($data['image']);
        if ($request->hasFile('image')) {
<<<<<<< HEAD
            $data['image'] = MediaStorage::upload($request->file('image'), $type);
=======
            $data['image'] = $request->file('image')->store('content', config('filesystems.media_disk', 'public'));
        } elseif ($imageUrl !== '') {
            $data['image'] = $imageUrl;
>>>>>>> origin/main
        }

        if ($type === 'services') {
            $data['is_published'] = $request->boolean('is_published');
        } else {
            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? now())
                : null;
        }

        $model->create($data);

        return redirect()->route("admin.{$type}.index")->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(Request $request, int $id): View
    {
        $type = $this->type($request);
        $item = $this->model($type)->findOrFail($id);

        return view('admin.content.form', ['type' => $type, 'item' => $item, 'categories' => $this->categories($type)]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $type = $this->type($request);
        $model = $this->model($type)->findOrFail($id);
        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);
        $data = $request->validate($this->rules($type, $model->id));
        $imageUrl = trim((string) ($data['image_url'] ?? ''));
        unset($data['image_url']);
        if ($type !== 'services') {
            $data['content'] = RichContent::sanitize($data['content']);
        }

        if (in_array($type, ['articles', 'news'], true) && empty($data['category_id'])) {
            $categoryName = trim((string) $request->input('new_category'));
            if ($categoryName !== '') {
                $category = Category::firstOrCreate(
                    ['slug' => Str::slug($categoryName)],
                    ['name' => $categoryName, 'type' => $type === 'articles' ? 'article' : 'news']
                );
                abort_unless($category->type === ($type === 'articles' ? 'article' : 'news'), 422);
                $data['category_id'] = $category->id;
            }
        }

        unset($data['image']);
        $oldImage = $model->image;
        $hasNewImage = false;
        if ($request->hasFile('image')) {
<<<<<<< HEAD
            $data['image'] = MediaStorage::upload($request->file('image'), $type);
            $hasNewImage = true;
=======
            if ($model->image && ! filter_var($model->image, FILTER_VALIDATE_URL)) {
                Storage::disk(config('filesystems.media_disk', 'public'))->delete($model->image);
            }
            $data['image'] = $request->file('image')->store('content', config('filesystems.media_disk', 'public'));
        } elseif ($imageUrl !== '') {
            if ($model->image && ! filter_var($model->image, FILTER_VALIDATE_URL)) {
                Storage::disk(config('filesystems.media_disk', 'public'))->delete($model->image);
            }
            $data['image'] = $imageUrl;
>>>>>>> origin/main
        }

        if ($type === 'services') {
            $data['is_published'] = $request->boolean('is_published');
        } else {
            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? $model->published_at ?? now())
                : null;
        }

        $model->update($data);

        if ($hasNewImage && $oldImage && $oldImage !== $data['image']) {
            MediaStorage::delete($oldImage);
        }

        return redirect()->route("admin.{$type}.index")->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $type = $this->type($request);
        $model = $this->model($type)->findOrFail($id);

<<<<<<< HEAD
        if ($model->image) {
            MediaStorage::delete($model->image);
=======
        if ($model->image && ! filter_var($model->image, FILTER_VALIDATE_URL)) {
            Storage::disk(config('filesystems.media_disk', 'public'))->delete($model->image);
>>>>>>> origin/main
        }

        $model->delete();

        return back()->with('success', 'Konten berhasil dihapus.');
    }

    private function categories(string $type)
    {
        if (! in_array($type, ['articles', 'news'], true)) {
            return collect();
        }

        return Category::where('type', $type === 'articles' ? 'article' : 'news')->orderBy('name')->get();
    }
}

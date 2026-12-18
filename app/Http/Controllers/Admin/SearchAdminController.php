<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Contact;
use App\Models\News;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchAdminController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']]);
        $term = trim($data['q']);
        $like = '%' . $term . '%';

        return view('admin.search', [
            'term' => $term,
            'services' => Service::where(function ($query) use ($like) {
                $query->where('title', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('brand_model', 'like', $like)
                    ->orWhere('slug', 'like', $like);
            })->latest()->take(8)->get(),
            'articles' => Article::where(function ($query) use ($like) {
                $query->where('title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhere('slug', 'like', $like)
                    ->orWhereHas('category', fn ($category) => $category->where('name', 'like', $like));
            })->latest()->take(8)->get(),
            'news' => News::where(function ($query) use ($like) {
                $query->where('title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhere('slug', 'like', $like)
                    ->orWhereHas('category', fn ($category) => $category->where('name', 'like', $like));
            })->latest()->take(8)->get(),
            'contacts' => Contact::where(function ($query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->orWhere('message', 'like', $like);
            })->latest()->take(8)->get(),
        ]);
    }
}

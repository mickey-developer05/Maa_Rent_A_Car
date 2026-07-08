<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Services\FileUploader;
use DOMDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $page_data['blogs'] = Blog::paginate(20);
        return view('admin::blog.index', $page_data);
    }

    public function create()
    {
        return view('admin::blog.create');
    }

    public function store(Request $request)
    {
        $slug = Str::slug($request->title);
        $request->merge(['slug' => $slug]);

        $request->validate([
            'title'             => 'required|unique:blogs,title',
            'slug'              => 'unique:blogs,slug,',
            'description'       => 'required|string',
            'short_description' => 'required|string',
            'thumbnail'         => 'file|mimes:png,jpg,jpeg',
            'banner'            => 'file|mimes:png,jpg,jpeg',
        ], [
            'slug.unique' => 'Slug is not acceptable.',
        ]);

        $data['title']             = htmlspecialchars($request->title);
        $data['slug']              = htmlspecialchars($request->slug);
        $data['short_description'] = htmlspecialchars($request->short_description);
        $data['description']       = $this->parseContent("blogs/content/{$data['slug']}", $request->description);
        $data['thumbnail']         = FileUploader::uploadImage($request->thumbnail, "blogs/thumbnail");
        $data['banner']            = FileUploader::uploadImage($request->banner, "blogs/banner");
        $data['author_id']         = auth()->user()->id;

        // insert data in blogs table
        Blog::create($data);

        return to_route('admin.blogs')->with('success', translate('Blog has been created.'));
    }

    public function update(Request $request, $slug)
    {
        $blog = Blog::where('slug', $slug)->first();

        $slug = Str::slug($request->title);
        $request->merge(['slug' => $slug]);

        $request->validate([
            'title'             => 'required|string|unique:blogs,title,' . $blog->id,
            'slug'              => 'required|string|unique:blogs,slug,' . $blog->id,
            'description'       => 'required|string',
            'short_description' => 'required|string',
            'thumbnail'         => 'nullable|file|mimes:png,jpg,jpeg',
            'banner'            => 'nullable|file|mimes:png,jpg,jpeg',
        ], [
            'slug.unique' => 'Title is not acceptable.',
        ]);

        $data['title']             = htmlspecialchars($request->title);
        $data['slug']              = htmlspecialchars($request->slug);
        $data['short_description'] = htmlspecialchars($request->short_description);
        $data['author_id']         = auth()->user()->id;

        if ($request->filled('description')) {
            $data['description'] = $this->parseContent("blogs/content/{$data['slug']}", $request->description);
        }

        if ($request->thumbnail) {
            $data['thumbnail'] = FileUploader::uploadImage($request->thumbnail, "blog/thumbnail");
            remove_file($blog->thumbnail);
        }

        if ($request->banner) {
            $data['banner'] = FileUploader::uploadImage($request->banner, "blog/banner");
            remove_file($blog->banner);
        }

        // insert data in blogs table
        $blog->update($data);
        return to_route('admin.blogs')->with('success', translate('Blog has been created.'));
    }

    public function edit($slug)
    {
        $page_data['blog'] = Blog::where('slug', $slug)->first();
        return view('admin::blog.edit', $page_data);
    }

    public function delete($slug)
    {
        $blog = Blog::where('slug', $slug);
        remove_file($blog->thumbnail);
        remove_file($blog->banner);
        $blog->delete();

        return back()->with('success', translate('Blog has been deleted.'));
    }

    public static function parseContent($path, $HTML)
    {
        if (! $HTML) {
            return null;
        }

        $directory = public_path("upload/{$path}");

        // editor images upload dir
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }

        // process editor images and upload
        $content = $HTML;
        $dom     = new DOMDocument();
        $dom->loadHTML($content);
        $images = $dom->getElementsByTagName('img');

        foreach ($images as $image) {
            // Check if the src attribute contains base64 data
            $src = $image->getAttribute('src');
            if (strpos($src, 'data:image') === 0) {
                $mime      = explode(';', $src)[0];
                $extension = explode('/', $mime)[1];
                if ($extension === 'svg+xml') {
                    $extension = 'svg';
                }

                // Extract base64 data and validate
                $data = base64_decode(explode(',', $src)[1]);
                if ($data !== false) {
                    $imgName = "upload/{$path}/" . Str::random(20) . ".{$extension}";

                    file_put_contents(public_path($imgName), $data);
                    $image->removeAttribute('src');
                    $image->setAttribute('src', asset($imgName));
                } else {
                    return 'Something went wrong.';
                }
            }
        }
        $content = $dom->saveHTML();
        return $content;
    }

}

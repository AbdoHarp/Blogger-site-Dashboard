<?php

namespace App\Http\Controllers\Admin\Categories;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryFormRequest;
use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private const UPLOAD_PATH = 'uploads/category/';

    public function index()
    {
        $category = Category::query()
            ->when(request('search'), fn ($q, $search) => $q->where('name', 'like', '%' . $search . '%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        return view('admin/category/index', compact('category'));
    }

    public function create()
    {
        return view('admin/category/create');
    }

    public function store(CategoryFormRequest $request)
    {
        $data = $request->validated();
        $category = new Category;
        $category->name = $data['name'];
        $category->slug = Str::slug($data['slug']);
        $category->description = $data['description'];
        if ($request->hasFile('image')) {
            $category->image = $this->uploadImage($request->file('image'));
        }
        $category->meta_title = $data['meta_title'];
        $category->meta_description = $data['meta_description'];
        $category->meta_keyword = $data['meta_keyword'];
        $category->navbar_status = $request->navbar_status == true ? '1' : '0';
        $category->status = $request->status == true ? '1' : '0';
        $category->created_by = Auth::user()->id;
        $category->save();
        return redirect('admin/category')->with('message', 'Category Added Successfully');
    }

    public function edit($category_id)
    {
        $category = Category::findOrFail($category_id);
        return view('admin/category/edit', compact('category'));
    }

    public function update(CategoryFormRequest $request, $category_id)
    {
        $data = $request->validated();
        $category = Category::findOrFail($category_id);
        $category->name = $data['name'];
        $category->slug = Str::slug($data['slug']);
        $category->description = $data['description'];
        if ($request->hasFile('image')) {
            $this->deleteImage($category->image);
            $category->image = $this->uploadImage($request->file('image'));
        }
        $category->meta_title = $data['meta_title'];
        $category->meta_description = $data['meta_description'];
        $category->meta_keyword = $data['meta_keyword'];
        $category->navbar_status = $request->navbar_status == true ? '1' : '0';
        $category->status = $request->status == true ? '1' : '0';
        $category->update();
        return redirect('admin/category')->with('message', 'Category Updated Successfully');
    }

    public function destroy($category_id)
    {
        $category = Category::find($category_id);
        if (!$category) {
            return redirect('admin/category')->with('message', 'No Category id found');
        }

        $this->deleteImage($category->image);
        $category->post()->delete();
        $category->delete();
        return redirect('admin/category')->with('message', 'Category and its posts deleted successfully');
    }

    /**
     * Store the uploaded image under public/uploads/category with a random
     * name and an extension guessed from the file contents (not the client).
     */
    private function uploadImage(UploadedFile $file): string
    {
        $filename = $file->hashName();
        $file->move(public_path(self::UPLOAD_PATH), $filename);
        return self::UPLOAD_PATH . $filename;
    }

    /**
     * $path is stored relative to public/, e.g. "uploads/category/abc.jpg".
     */
    private function deleteImage(?string $path): void
    {
        if (!$path || !str_starts_with($path, self::UPLOAD_PATH)) {
            return;
        }
        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}

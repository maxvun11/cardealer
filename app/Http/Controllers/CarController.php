<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CarCategory;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarController extends Controller
{
    private const MODEL_RULES = [
        'modelDesc' => 'required|string|max:191',
        'modelDesc2' => 'nullable|string|max:191',
        'modelDesc3' => 'nullable|string|max:191',
    ];

    public function showHome()
    {
        $featured = Brand::has('categories')->with('categories')->take(4)->get();

        return view('homePage', compact('featured'));
    }

    public function showAllCar()
    {
        $brands = Brand::with('categories')->get();

        return view('viewCarPage', compact('brands'));
    }

    public function showCarDetail(CarCategory $category)
    {
        return view('carDetailPage', compact('category'));
    }

    public function showUpdatePage()
    {
        $brands = Brand::paginate(4);

        return view('updateCarPage', compact('brands'));
    }

    public function showCategoryUpdatePage(Brand $brand)
    {
        $categories = $brand->categories()->with('carModels')->paginate(4);

        return view('updateModelPage', compact('brand', 'categories'));
    }

    public function showCreateModelPage(Brand $brand)
    {
        return view('createCarFormPage', compact('brand'));
    }

    public function showUpdateModelPage(CarModel $carModel)
    {
        $category = $carModel->category;
        $categories = $category->brand->categories;

        return view('updateCarFormPage', compact('carModel', 'category', 'categories'));
    }

    public function createBrand(Request $request)
    {
        $request->merge(['brand' => $request->str('brand')->upper()->value()]);

        $validated = $request->validate([
            'brand' => 'required|string|max:191|unique:brands,brandName',
            'brand_desc' => 'required|string|max:191',
            'brandImageURL' => 'required|url:http,https|max:191',
        ]);

        Brand::create([
            'brandName' => $validated['brand'],
            'description' => $validated['brand_desc'],
            'brandImageURL' => $validated['brandImageURL'],
        ]);

        return redirect()->route('updateCar')->with('success', 'Brand created successfully.');
    }

    public function createCar(Request $request, Brand $brand)
    {
        $isNewCategory = $request->input('category_id') === 'new';

        $validated = $request->validate([
            'category_id' => ['required', Rule::when(! $isNewCategory, ['integer', $this->categoryOf($brand->id)])],
            'category' => ['exclude_unless:category_id,new', 'required', 'string', 'max:191', Rule::unique('car_categories', 'categoryName')->where('brand_id', $brand->id)],
            'brochureLink' => 'exclude_unless:category_id,new|required|url:http,https|max:191',
            'imageURL' => 'exclude_unless:category_id,new|required|url:http,https|max:191',
            'model' => ['required', 'string', 'max:191', $this->uniqueModelName($request)],
            ...self::MODEL_RULES,
        ]);

        $category = $isNewCategory
            ? $brand->categories()->create([
                'categoryName' => $validated['category'],
                'brochureLink' => $validated['brochureLink'],
                'imageURL' => $validated['imageURL'],
            ])
            : CarCategory::findOrFail($validated['category_id']);

        $category->carModels()->create($this->modelAttributes($validated));

        return redirect()->route('updateCategory', $brand)->with('success', 'Car created successfully.');
    }

    public function updateCar(Request $request, CarModel $carModel)
    {
        $category = $carModel->category;

        $validated = $request->validate([
            'category_id' => ['required', 'integer', $this->categoryOf($category->brand_id)],
            'brochureLink' => 'required|url:http,https|max:191',
            'imageURL' => 'required|url:http,https|max:191',
            'model' => ['required', 'string', 'max:191', $this->uniqueModelName($request)->ignore($carModel)],
            ...self::MODEL_RULES,
        ]);

        // The form shows the current category's media, so a move must not write it to the target category.
        $category->update([
            'brochureLink' => $validated['brochureLink'],
            'imageURL' => $validated['imageURL'],
        ]);

        $carModel->update([
            ...$this->modelAttributes($validated),
            'car_categories_id' => $validated['category_id'],
        ]);

        return redirect()->route('updateCategory', $category->brand_id)->with('success', 'Car updated successfully.');
    }

    public function deleteBrand(Brand $brand)
    {
        $brand->delete();

        return redirect()->back()->with('success', 'Brand deleted successfully.');
    }

    public function deleteCategory(CarCategory $category)
    {
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully.');
    }

    public function deleteCar(CarModel $carModel)
    {
        $carModel->delete();

        return redirect()->back()->with('success', 'Car deleted successfully.');
    }

    private function categoryOf(int $brandId)
    {
        return Rule::exists('car_categories', 'id')->where('brand_id', $brandId);
    }

    private function uniqueModelName(Request $request)
    {
        return Rule::unique('car_models', 'modelName')->where('car_categories_id', $request->integer('category_id'));
    }

    private function modelAttributes(array $validated): array
    {
        return [
            'modelName' => $validated['model'],
            'description' => $validated['modelDesc'],
            'description2' => $validated['modelDesc2'] ?? null,
            'description3' => $validated['modelDesc3'] ?? null,
        ];
    }
}

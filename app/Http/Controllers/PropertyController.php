<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Review;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    // Публичные методы - без аутентификации
    public function index()
    {
        $reviews = Review::where('is_approved', true)
            ->latest()
            ->take(10)
            ->get();

        $cities = ['Москва', 'Санкт-Петербург', 'Новосибирск', 'Краснодар', 'Казань'];

        // Проверяем наличие недвижимости в каждом городе
        $citiesWithProperties = [];
        foreach ($cities as $city) {
            $hasProperties = Property::where('city', $city)
                ->where('is_available', true)
                ->exists();

            $citiesWithProperties[] = [
                'name' => $city,
                'has_properties' => $hasProperties
            ];
        }

        $featuredProperties = Property::where('is_available', true)
            ->latest()
            ->take(3)
            ->get();

        return view('index', compact('reviews', 'citiesWithProperties', 'featuredProperties'));
    }

    public function showByCity($city)
    {
        $properties = Property::where('city', $city)
            ->where('is_available', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12); // Добавляем пагинацию по 12 объектов на страницу

        return view('properties.city', compact('properties', 'city'));
    }

    public function show($id)
    {
        $property = Property::findOrFail($id);
        return view('properties.show', compact('property'));
    }

    // Методы админки - будут защищены через маршруты
    public function adminIndex()
    {
        $properties = Property::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        $cities = ['Москва', 'Санкт-Петербург', 'Новосибирск', 'Краснодар', 'Казань'];
        $types = [
            'apartment' => 'Квартира',
            'house' => 'Дом',
            'commercial' => 'Коммерческая',
            'land' => 'Земельный участок'
        ];

        return view('admin.properties.create', compact('cities', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'price' => 'required|numeric|min:0',
            'area' => 'required|numeric|min:0',
            'rooms' => 'nullable|integer|min:0',
            'type' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Обработка изображений
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $imagePaths[] = $path;
            }
        }

        $validated['images'] = $imagePaths;
        $validated['is_available'] = $request->has('is_available');

        Property::create($validated);

        return redirect()->route('admin.properties')->with('success', 'Объект недвижимости успешно добавлен');
    }

    public function edit($id)
    {
        $property = Property::findOrFail($id);
        $cities = ['Москва', 'Санкт-Петербург', 'Новосибирск', 'Краснодар', 'Казань'];
        $types = [
            'apartment' => 'Квартира',
            'house' => 'Дом',
            'commercial' => 'Коммерческая',
            'land' => 'Земельный участок'
        ];

        return view('admin.properties.edit', compact('property', 'cities', 'types'));
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'price' => 'required|numeric|min:0',
            'area' => 'required|numeric|min:0',
            'rooms' => 'nullable|integer|min:0',
            'type' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        // Обработка новых изображений
        $imagePaths = $property->images ?? [];
        if ($request->hasFile('images')) {
            // Сохраняем новые изображения
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $imagePaths[] = $path;
            }
        }

        $validated['images'] = $imagePaths;
        $validated['is_available'] = $request->has('is_available');

        $property->update($validated);

        return redirect()->route('admin.properties')->with('success', 'Объект недвижимости успешно обновлен');
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);

        // Удаляем изображения
        if ($property->images) {
            foreach ($property->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $property->delete();

        return redirect()->route('admin.properties')->with('success', 'Объект недвижимости удален');
    }

    public function removeImage(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        $imagePath = $request->image_path;

        $currentImages = $property->images ?? [];
        $updatedImages = array_filter($currentImages, function($image) use ($imagePath) {
            return $image !== $imagePath;
        });

        // Удаляем файл с сервера
        Storage::disk('public')->delete($imagePath);

        // Обновляем свойство
        $property->update(['images' => array_values($updatedImages)]);

        return response()->json(['success' => true]);
    }
}
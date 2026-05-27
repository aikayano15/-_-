<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio;
use App\Models\Appointment;
use App\Models\Master; // Підключили нову модель
use Illuminate\Support\Facades\Storage;

class SiteController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::latest()->take(6)->get();
        $masters = Master::all(); // Беремо всіх майстрів з бази
        return view('home', compact('portfolios', 'masters'));
    }

    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'idea_description' => 'required|string',
        ]);
        Appointment::create($validated);
        return redirect()->back()->with('success', 'Дякуємо! Заявку прийнято.');
    }

    public function admin()
    {
        $appointments = Appointment::latest()->get();
        $portfolios = Portfolio::latest()->get();
        $masters = Master::latest()->get(); // Передаємо майстрів в адмінку
        return view('admin', compact('appointments', 'portfolios', 'masters'));
    }

    // --- ЛОГІКА ПОРТФОЛІО ---
    public function storePortfolio(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'style' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);
        $path = '';
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('portfolio', 'public');
        }
        Portfolio::create([
            'title' => $request->title, 'style' => $request->style,
            'description' => $request->description, 'image_path' => $path, 
        ]);
        return redirect()->back()->with('portfolio_success', 'Нову роботу успішно додано!');
    }

    public function destroyPortfolio($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        if ($portfolio->image_path) { Storage::disk('public')->delete($portfolio->image_path); }
        $portfolio->delete();
        return redirect()->back()->with('portfolio_success', 'Роботу видалено.');
    }

    // --- ЛОГІКА ЗАЯВОК ---
    public function updateAppointmentStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();
        return redirect()->back()->with('portfolio_success', 'Статус оновлено.');
    }

    // --- НОВА ЛОГІКА МАЙСТРІВ ---
    public function storeMaster(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'experience' => 'required|string|max:255',
            'styles' => 'required|string|max:255',
            'bio' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $path = '';
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('masters', 'public'); // Зберігаємо в папку masters
        }

        Master::create([
            'name' => $request->name,
            'experience' => $request->experience,
            'styles' => $request->styles,
            'bio' => $request->bio,
            'image_path' => $path, 
        ]);

        return redirect()->back()->with('portfolio_success', 'Нового майстра успішно додано!');
    }

    public function destroyMaster($id)
    {
        $master = Master::findOrFail($id);
        if ($master->image_path) { Storage::disk('public')->delete($master->image_path); }
        $master->delete();
        return redirect()->back()->with('portfolio_success', 'Майстра видалено.');
    }
}
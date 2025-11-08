<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;

class ConsultationController extends Controller
{
    // Публичный метод для создания заявки
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|in:Москва,Санкт-Петербург,Новосибирск,Краснодар,Казань'
        ]);

        Consultation::create($validated);

        // Редирект с параметром успеха
        return redirect()->back()->with('success', 'Заявка отправлена!')->with('consultation_success', true);
    }

    // Методы админки (защищены через маршруты)
    public function adminIndex()
    {
        $consultations = Consultation::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.consultations', compact('consultations'));
    }

    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        return redirect()->route('admin.consultations')->with('success', 'Заявка удалена');
    }

    public function markAsProcessed($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->update(['processed' => true]);

        return redirect()->route('admin.consultations')->with('success', 'Заявка отмечена как обработанная');
    }
}
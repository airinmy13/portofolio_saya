<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Experience;
use App\Models\Work;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $experienceCount = Experience::count();
        $workCount = Work::count();
        $certificateCount = Certificate::count();
        return view('admin.dashboard', compact('experienceCount', 'workCount', 'certificateCount'));
    }

    // --- Experiences ---
    public function experiences()
    {
        $experiences = Experience::orderBy('order')->get();
        return view('admin.experiences.index', compact('experiences'));
    }

    public function experienceCreate() { return view('admin.experiences.create'); }

    public function experienceStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'company' => 'required',
            'period' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('experiences', 'public');
        }

        Experience::create($data);
        return redirect()->route('admin.experiences')->with('success', 'Experience created.');
    }

    public function experienceEdit(Experience $experience) { return view('admin.experiences.edit', compact('experience')); }

    public function experienceUpdate(Request $request, Experience $experience)
    {
        $data = $request->validate([
            'title' => 'required',
            'company' => 'required',
            'period' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($experience->image) Storage::disk('public')->delete($experience->image);
            $data['image'] = $request->file('image')->store('experiences', 'public');
        }

        $experience->update($data);
        return redirect()->route('admin.experiences')->with('success', 'Experience updated.');
    }

    public function experienceDestroy(Experience $experience)
    {
        if ($experience->image) Storage::disk('public')->delete($experience->image);
        $experience->delete();
        return back()->with('success', 'Experience deleted.');
    }

    // --- Works ---
    public function works()
    {
        $works = Work::orderBy('order')->get();
        return view('admin.works.index', compact('works'));
    }

    public function workCreate() { return view('admin.works.create'); }

    public function workStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'link' => 'nullable|url',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('works', 'public');
        }

        Work::create($data);
        return redirect()->route('admin.works')->with('success', 'Work created.');
    }

    public function workEdit(Work $work) { return view('admin.works.edit', compact('work')); }

    public function workUpdate(Request $request, Work $work)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'link' => 'nullable|url',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($work->image) Storage::disk('public')->delete($work->image);
            $data['image'] = $request->file('image')->store('works', 'public');
        }

        $work->update($data);
        return redirect()->route('admin.works')->with('success', 'Work updated.');
    }

    public function workDestroy(Work $work)
    {
        if ($work->image) Storage::disk('public')->delete($work->image);
        $work->delete();
        return back()->with('success', 'Work deleted.');
    }

    // --- Certificates ---
    public function certificates()
    {
        $certificates = Certificate::orderBy('order')->get();
        return view('admin.certificates.index', compact('certificates'));
    }

    public function certificateCreate() { return view('admin.certificates.create'); }

    public function certificateStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'issued_by' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('certificates', 'public');
        }

        Certificate::create($data);
        return redirect()->route('admin.certificates')->with('success', 'Certificate created.');
    }

    public function certificateEdit(Certificate $certificate) { return view('admin.certificates.edit', compact('certificate')); }

    public function certificateUpdate(Request $request, Certificate $certificate)
    {
        $data = $request->validate([
            'title' => 'required',
            'issued_by' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($certificate->image) Storage::disk('public')->delete($certificate->image);
            $data['image'] = $request->file('image')->store('certificates', 'public');
        }

        $certificate->update($data);
        return redirect()->route('admin.certificates')->with('success', 'Certificate updated.');
    }

    public function certificateDestroy(Certificate $certificate)
    {
        if ($certificate->image) Storage::disk('public')->delete($certificate->image);
        $certificate->delete();
        return back()->with('success', 'Certificate deleted.');
    }
}

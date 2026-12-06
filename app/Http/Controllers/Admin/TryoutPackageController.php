<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TryoutPackageRequest;
use App\Models\TryoutPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TryoutPackageController extends Controller
{
    public function index(Request $request): View
    {
        $query = TryoutPackage::query()
            ->withCount(['questions', 'publishedQuestions', 'examSessions']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        $packages = $query->latest()->paginate(10)->withQueryString();

        return view('admin.packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('admin.packages.create');
    }

    public function store(TryoutPackageRequest $request): RedirectResponse
    {
        TryoutPackage::create($request->validated());

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket tryout baru berhasil ditambahkan.');
    }

    public function edit(TryoutPackage $package): View
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(TryoutPackageRequest $request, TryoutPackage $package): RedirectResponse
    {
        $package->update($request->validated());

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket tryout berhasil diperbarui.');
    }

    public function destroy(TryoutPackage $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket tryout berhasil dihapus.');
    }
}

<?php
namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->get();
        $stats    = [
            'total'    => $packages->count(),
            'active'   => $packages->where('is_active', true)->count(),
            'disabled' => $packages->where('is_active', false)->count(),
            'avg_price' => $packages->count() ? round($packages->avg('price'), 2) : 0,
        ];

        return view('package.index', compact('packages', 'stats'));
    }

    public function create()
    {
        return view('package.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required',
            'duration'   => 'required|integer',
            'price'      => 'required|numeric',
            'grace_time' => 'nullable|integer',
        ]);

        $data['is_active'] = $request->has('is_active');

        Package::create($data);

        return back()->with('success', 'Package Created');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('package.create', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $data = $request->validate([
            'name'       => 'required',
            'duration'   => 'required|integer',
            'price'      => 'required|numeric',
            'grace_time' => 'nullable|integer',
        ]);

        $data['is_active'] = $request->has('is_active');

        $package->update($data);

        return redirect()->route('package.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        Package::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}

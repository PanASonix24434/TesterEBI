<?php

namespace App\Http\Controllers\Systems;

use App\Http\Controllers\Controller;
use App\Http\Requests\Systems\ModuleRequest;
use App\Models\Systems\Module;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with('childs')
            ->orderBy('order')
            ->get();

        return view('systems.modules.index', compact('modules'));
    }

    public function create()
    {
        $parents = Module::whereNull('parent_id')
            ->orderBy('order')
            ->get();

        $selectedParent = request('parent_id');

        return view('systems.modules.create', compact('parents', 'selectedParent'));
    }

    public function store(ModuleRequest $request)
    {
        $data = $request->validated();

        // mimic seeder uniqueness rule by name
        // if (Module::where('name', $data['name'])->exists()) {
        //     return back()
        //         ->withInput()
        //         ->with('error', 'Module name already exists.');
        // }

        $module = new Module();
        $module->fill($data);
        $module->created_by = auth()->id();
        $module->created_at = now(); // timestamps=false
        $module->save();

        // ✅ same behavior as seeder: attach admin user to pivot
        $admin = \App\Models\User::getAdminUser();
        $module->users()->syncWithoutDetaching([$admin->id]);

        return redirect()
            ->route('modules.index')
            ->with('success', 'Module created.');
    }

    public function edit(Module $module)
    {
        $parents = Module::whereNull('parent_id')
            ->where('id', '!=', $module->id)
            ->orderBy('order')
            ->get();

        return view('systems.modules.edit', compact('module', 'parents'));
    }

    public function update(ModuleRequest $request, Module $module)
    {
        $data = $request->validated();

        // prevent duplicate name on update
        if (
            Module::where('name', $data['name'])
                ->where('id', '!=', $module->id)
                ->exists()
        ) {
            return back()
                ->withInput()
                ->with('error', 'Module name already exists.');
        }

        $module->fill($data);
        $module->save();

        // ✅ keep admin attached (safe, prevents duplicates)
        $admin = \App\Models\User::getAdminUser();
        $module->users()->syncWithoutDetaching([$admin->id]);

        return redirect()
            ->route('modules.index')
            ->with('success', 'Module updated.');
    }

    public function destroy(Module $module)
    {
        if ($module->childs()->exists()) {
            return back()->with('error', 'Cannot delete module with children.');
        }

        $module->roles()->detach();
        $module->users()->detach();
        $module->delete();

        return redirect()
            ->route('modules.index')
            ->with('success', 'Module deleted.');
    }
}

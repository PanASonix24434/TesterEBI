<?php

namespace App\Http\Controllers\Systems;

use App\Http\Controllers\Controller;
use App\Http\Requests\CodeMasterRequest;
use App\Models\CodeMaster;
use Illuminate\Http\Request;

class CodeMasterController extends Controller
{
    public function index(Request $request)
    {
        $q = CodeMaster::query();

        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }

        if ($request->filled('code')) {
            $q->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->filled('name')) {
            $q->where(function ($sub) use ($request) {
                $sub->where('name', 'like', '%' . $request->name . '%')
                    ->orWhere('name_ms', 'like', '%' . $request->name . '%');
            });
        }

        $codeMasters = $q->orderBy('type')
            ->orderBy('order')
            ->paginate(15)
            ->withQueryString();

        $types = CodeMaster::select('type')->distinct()->orderBy('type')->pluck('type');

        return view('systems.code_masters.index', compact('codeMasters', 'types'));
    }

    public function create()
    {
        $types = \App\Models\CodeMaster::select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('systems.code_masters.create', compact('types'));
    }

    public function store(CodeMasterRequest $request)
    {
        $data = $request->validated();

        $cm = new CodeMaster();
        $cm->fill($data);
        $cm->created_by = auth()->id();
        $cm->updated_by = auth()->id();
        $cm->save();

        return redirect()->route('code-masters.index')
            ->with('success', 'CodeMaster created.');
    }

    public function edit(\App\Models\CodeMaster $code_master)
    {
        $types = \App\Models\CodeMaster::select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('systems.code_masters.edit', [
            'codeMaster' => $code_master,
            'types' => $types,
        ]);
    }

    public function update(CodeMasterRequest $request, CodeMaster $code_master)
    {
        $data = $request->validated();

        $code_master->fill($data);
        $code_master->updated_by = auth()->id();
        $code_master->save();

        return redirect()->route('code-masters.index')
            ->with('success', 'CodeMaster updated.');
    }

    public function destroy(CodeMaster $code_master)
    {
        $code_master->delete();
        return back()->with('success', 'CodeMaster deleted.');
    }
}

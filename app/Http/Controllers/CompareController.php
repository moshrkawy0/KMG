<?php

namespace App\Http\Controllers;

use App\Models\TractorModel;

class CompareController extends Controller
{
    public function index()
    {
        $slugs   = session()->get('compare', []);
        $models  = TractorModel::whereIn('slug', $slugs)
            ->with(['images', 'tractorType.brand'])
            ->get();

        return view('compare.index', compact('models'));
    }

    public function add(TractorModel $model)
    {
        $compare = session()->get('compare', []);

        if (count($compare) >= 2) {
            return back()->with('error', 'You can only compare 2 tractors at a time!');
        }

        if (!in_array($model->slug, $compare)) {
            $compare[] = $model->slug;
            session()->put('compare', $compare);
        }

        return back()->with('success', $model->name . ' added to compare!');
    }

    public function remove(TractorModel $model)
    {
        $compare = session()->get('compare', []);
        $compare = array_filter($compare, fn($s) => $s !== $model->slug);
        session()->put('compare', array_values($compare));

        return back()->with('success', $model->name . ' removed from compare!');
    }

    public function clear()
    {
        session()->forget('compare');
        return back()->with('success', 'Compare list cleared!');
    }
}
